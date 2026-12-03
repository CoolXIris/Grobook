# Google Drive file storage

Grobook stores manuscript PDFs, revision PDFs, generated quality-card PDFs, and generated ZIP archives in the My Drive of one Gmail account connected by the Ketua DLS. The account is authorized through the Google OAuth client already used for login. Files are created in the Drive root; no Shared Drive, service-account key, Drive folder, or additional Drive environment variable is needed.

The database stores Drive file IDs in the existing `file_path` and `pdf_path` columns as `drive:<file-id>`. Downloads continue to pass through Grobook's publication authorization checks. Drive files are private and aren't shared with public links.

## Connect the storage account

1. In the Google Cloud project used for Google login, enable the Google Drive API.
2. In Google Auth Platform, add the `https://www.googleapis.com/auth/drive.file` scope to the OAuth consent configuration. Google classifies it as a narrow, non-sensitive scope for files created by or explicitly opened with the app ([scope guide](https://developers.google.com/workspace/drive/api/guides/api-specific-auth)).
3. Confirm the existing OAuth client still has the redirect URI configured in `GOOGLE_REDIRECT_URI`. For ongoing access, publish the OAuth app as **In production**: Google says refresh tokens for an external app left in **Testing** expire after seven days when Drive scopes are requested ([OAuth token guidance](https://developers.google.com/identity/protocols/oauth2)).
4. Apply the database migration with `php artisan migrate --force`.
5. Sign in to Grobook as Ketua DLS, open **Penyimpanan Google Drive**, and connect the dedicated Gmail account. Use the same Gmail account if you reconnect later; files remain owned by that account.

The refresh token is encrypted in the `google_drive_connections` table with Laravel's application key. Keep `APP_KEY` stable and protect the database backup. The existing Google login settings (`GOOGLE_CLIENT_ID`, `GOOGLE_CLIENT_SECRET`, and `GOOGLE_REDIRECT_URI`) remain required; there are no `GOOGLE_DRIVE_*` environment values.

## Move existing local files

After connecting the Gmail account, migrate existing manuscript, revision, and quality-card PDFs:

```sh
php artisan files:migrate-to-google-drive --delete-local
```

The command uploads each file and updates its database reference. With `--delete-local`, it asks for confirmation and removes each local copy only after the reference is saved. Omit that option to retain local backups.

ZIP archives are assembled in the operating system's temporary directory on first download, uploaded to the connected Drive, and reused on later downloads. Temporary files are removed after use.
