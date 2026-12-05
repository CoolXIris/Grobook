<?php

namespace App\Services;

use App\Enums\Role;
use App\Models\GoogleDriveConnection;
use App\Models\User;
use Google\Client;
use Google\Http\MediaFileUpload;
use Google\Service\Drive;
use Google\Service\Drive\DriveFile;
use Google\Service\Drive\Permission;
use Google\Service\Exception as GoogleServiceException;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use RuntimeException;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use Symfony\Component\HttpFoundation\HeaderUtils;
use Symfony\Component\HttpFoundation\StreamedResponse;

class GoogleDriveStorage
{
    private ?Client $client = null;

    private ?Drive $drive = null;

    public function isDrivePath(?string $path): bool
    {
        return $path !== null && (str_starts_with($path, 'drive:') || str_starts_with($path, 'gdrive:'));
    }

    public function driveViewUrl(?string $path): ?string
    {
        if (! $this->isDrivePath($path)) {
            return null;
        }

        return 'https://drive.google.com/file/d/'.$this->fileId((string) $path).'/view';
    }

    public function assertConfigured(): void
    {
        if (! config('services.google.client_id') || ! config('services.google.client_secret')) {
            throw new RuntimeException('Konfigurasi login Google belum lengkap. Periksa GOOGLE_CLIENT_ID dan GOOGLE_CLIENT_SECRET.');
        }

        $connection = GoogleDriveConnection::query()->first();

        if ($connection !== null && is_string($connection->refresh_token) && $connection->refresh_token !== '') {
            return;
        }

        $ketuaDls = $this->defaultKetuaDlsUser();

        if ($ketuaDls === null) {
            throw new RuntimeException('Belum ada akun Google Drive yang terhubung. Silakan login sebagai Ketua DLS atau hubungkan akun di menu Penyimpanan Google Drive.');
        }
    }

    private function defaultKetuaDlsUser(): ?User
    {
        return User::withAssignedRole(Role::KetuaDls)
            ->where(function ($query) {
                $query->whereNotNull('google_refresh_token')
                    ->orWhereNotNull('google_access_token');
            })
            ->orderByRaw('CASE WHEN google_refresh_token IS NOT NULL THEN 0 ELSE 1 END')
            ->orderBy('id')
            ->first();
    }

    private const ROOT_FOLDER_NAME = 'Grobook BPS Sumsel';

    public function uploadUploadedFile(UploadedFile $file, string $name, string $folderPath = ''): string
    {
        $path = $file->getRealPath();

        if (! is_string($path) || $path === '') {
            throw new RuntimeException('File unggahan tidak dapat dibaca.');
        }

        return $this->uploadLocalFile($path, $name, $file->getMimeType() ?: 'application/octet-stream', $folderPath);
    }

    public function uploadContents(string $contents, string $name, string $mimeType, string $folderPath = ''): string
    {
        $temporaryPath = tempnam(sys_get_temp_dir(), 'grobook-');

        if ($temporaryPath === false) {
            throw new RuntimeException('File sementara untuk unggahan Google Drive tidak dapat dibuat.');
        }

        try {
            $written = file_put_contents($temporaryPath, $contents);

            if ($written === false || $written !== strlen($contents)) {
                throw new RuntimeException('File sementara untuk unggahan Google Drive tidak dapat ditulis.');
            }

            return $this->uploadLocalFile($temporaryPath, $name, $mimeType, $folderPath);
        } finally {
            @unlink($temporaryPath);
        }
    }

    public function uploadLocalFile(string $path, string $name, string $mimeType, string $folderPath = ''): string
    {
        if (! is_file($path) || ! is_readable($path)) {
            throw new RuntimeException("File lokal tidak ditemukan atau tidak bisa dibaca: {$path}");
        }

        $name = $this->safeDriveName($name);
        $client = $this->client();
        $parentFolderId = $this->ensureFolderPath($folderPath);

        $client->setDefer(true);

        try {
            $metadata = new DriveFile([
                'name' => $name,
                'parents' => [$parentFolderId],
            ]);

            $request = $this->drive()->files->create($metadata, [
                'fields' => 'id,name,mimeType,size',
            ]);

            $chunkSize = 1024 * 1024;
            $media = new MediaFileUpload($client, $request, $mimeType, null, true, $chunkSize);
            $media->setFileSize((int) filesize($path));

            $handle = fopen($path, 'rb');

            if ($handle === false) {
                throw new RuntimeException('File untuk unggahan Google Drive tidak dapat dibuka.');
            }

            try {
                $result = false;

                while ($result === false && ! feof($handle)) {
                    $chunk = fread($handle, $chunkSize);

                    if ($chunk === false) {
                        throw new RuntimeException('File gagal dibaca saat diunggah ke Google Drive.');
                    }

                    if ($chunk === '' && feof($handle)) {
                        break;
                    }

                    $result = $media->nextChunk($chunk);
                }
            } finally {
                fclose($handle);
            }
        } finally {
            $client->setDefer(false);
        }

        if ($result === false || ! $result->getId()) {
            throw new RuntimeException('Google Drive tidak mengembalikan ID file setelah unggahan.');
        }

        try {
            $this->drive()->permissions->create($result->getId(), new Permission([
                'role' => 'reader',
                'type' => 'anyone',
            ]));
        } catch (\Throwable) {
            // Biarkan unggahan tetap berhasil walaupun pengaturan izin publik gagal
        }

        return 'drive:'.$result->getId();
    }

    public function exists(string $path): bool
    {
        if (! $this->isDrivePath($path)) {
            return Storage::disk('local')->exists($path);
        }

        try {
            return $this->drive()->files->get($this->fileId($path), [
                'fields' => 'id',
            ])->getId() !== null;
        } catch (GoogleServiceException $exception) {
            if ((int) $exception->getCode() === 404) {
                return false;
            }

            throw $exception;
        }
    }

    /**
     * Return a response that streams Drive files through the application's authorization layer.
     */
    public function response(string $path, string $name, string $mimeType, bool $download = false): BinaryFileResponse|StreamedResponse
    {
        $disposition = HeaderUtils::makeDisposition($download ? 'attachment' : 'inline', $name);
        $headers = [
            'Content-Type' => $mimeType,
            'Content-Disposition' => $disposition,
            'Cache-Control' => 'private, no-store',
            'X-Content-Type-Options' => 'nosniff',
        ];

        if (! $this->isDrivePath($path)) {
            abort_unless(Storage::disk('local')->exists($path), 404, 'File tidak ditemukan.');

            $absolutePath = Storage::disk('local')->path($path);

            return $download
                ? response()->download($absolutePath, $name, $headers)
                : response()->file($absolutePath, $headers);
        }

        $body = $this->drive()->files->get($this->fileId($path), [
            'alt' => 'media',
        ])->getBody();

        return response()->stream(function () use ($body): void {
            while (! $body->eof() && ! connection_aborted()) {
                echo $body->read(1024 * 1024);

                if (ob_get_level() > 0) {
                    ob_flush();
                }

                flush();
            }
        }, 200, $headers);
    }

    /**
     * Copy a stored file into an OS temporary file for ZIP assembly.
     * Remote temporary files are appended to $temporaryPaths for cleanup.
     *
     * @param  array<int, string>  $temporaryPaths
     */
    public function localPathForZip(string $path, array &$temporaryPaths): string
    {
        if (! $this->isDrivePath($path)) {
            abort_unless(Storage::disk('local')->exists($path), 404, 'File tidak ditemukan.');

            return Storage::disk('local')->path($path);
        }

        $temporaryPath = tempnam(sys_get_temp_dir(), 'grobook-');

        if ($temporaryPath === false) {
            throw new RuntimeException('File sementara untuk ZIP tidak dapat dibuat.');
        }

        $handle = fopen($temporaryPath, 'wb');

        if ($handle === false) {
            @unlink($temporaryPath);

            throw new RuntimeException('File sementara untuk ZIP tidak dapat dibuka.');
        }

        try {
            $body = $this->drive()->files->get($this->fileId($path), [
                'alt' => 'media',
            ])->getBody();

            while (! $body->eof()) {
                $chunk = $body->read(1024 * 1024);

                if ($chunk === '') {
                    continue;
                }

                $written = fwrite($handle, $chunk);

                if ($written === false || $written !== strlen($chunk)) {
                    throw new RuntimeException('File dari Google Drive gagal ditulis ke file sementara ZIP.');
                }
            }
        } catch (\Throwable $exception) {
            fclose($handle);
            @unlink($temporaryPath);

            throw $exception;
        }

        fclose($handle);
        $temporaryPaths[] = $temporaryPath;

        return $temporaryPath;
    }

    public function delete(string $path): void
    {
        if (! $this->isDrivePath($path)) {
            Storage::disk('local')->delete($path);

            return;
        }

        $this->drive()->files->delete($this->fileId($path));
    }

    private function client(): Client
    {
        if ($this->client !== null) {
            return $this->client;
        }

        $this->assertConfigured();

        $client = new Client;
        $client->setApplicationName((string) config('app.name'));
        $client->setClientId((string) config('services.google.client_id'));
        $client->setClientSecret((string) config('services.google.client_secret'));
        $client->setAccessType('offline');
        $client->setScopes([Drive::DRIVE_FILE]);

        $connection = GoogleDriveConnection::query()->first();

        if ($connection !== null && is_string($connection->refresh_token) && $connection->refresh_token !== '') {
            $refreshToken = $connection->refresh_token;
            $accessToken = null;
        } else {
            $ketuaDls = $this->defaultKetuaDlsUser();
            $refreshToken = $ketuaDls?->google_refresh_token;
            $accessToken = $ketuaDls?->google_access_token;
        }

        if (is_string($refreshToken) && $refreshToken !== '') {
            try {
                $token = $client->fetchAccessTokenWithRefreshToken($refreshToken);
            } catch (\Throwable $exception) {
                throw new RuntimeException('Akun Google Drive Grobook tidak dapat diakses. Hubungkan ulang akun Drive dari pengaturan.', previous: $exception);
            }

            if (! is_array($token) || ! isset($token['access_token']) || isset($token['error'])) {
                throw new RuntimeException('Izin Google Drive Grobook sudah tidak berlaku. Hubungkan ulang akun Drive dari pengaturan.');
            }

            $token['refresh_token'] ??= $refreshToken;
            $client->setAccessToken($token);

            if ($connection === null && isset($ketuaDls)) {
                $ketuaDls->update([
                    'google_access_token' => $token['access_token'],
                    'google_token_expires_at' => isset($token['expires_in']) ? now()->addSeconds((int) $token['expires_in']) : $ketuaDls->google_token_expires_at,
                ]);
            }
        } elseif (is_string($accessToken) && $accessToken !== '') {
            $client->setAccessToken(['access_token' => $accessToken]);
        } else {
            throw new RuntimeException('Akun Google Drive belum terhubung.');
        }

        return $this->client = $client;
    }

    private function drive(): Drive
    {
        return $this->drive ??= new Drive($this->client());
    }

    private function fileId(string $path): string
    {
        $id = str_starts_with($path, 'gdrive:')
            ? substr($path, strlen('gdrive:'))
            : substr($path, strlen('drive:'));

        if ($id === '') {
            throw new RuntimeException('Referensi file Google Drive tidak memiliki ID.');
        }

        return $id;
    }

    private function ensureFolderPath(string $folderPath): string
    {
        $parentId = $this->findOrCreateFolder(self::ROOT_FOLDER_NAME, null);

        $segments = array_values(array_filter(explode('/', trim($folderPath, '/'))));
        foreach ($segments as $segment) {
            $parentId = $this->findOrCreateFolder($segment, $parentId);
        }

        return $parentId;
    }

    private function findOrCreateFolder(string $folderName, ?string $parentId): string
    {
        $escapedName = str_replace("'", "\\'", $folderName);
        $query = "mimeType='application/vnd.google-apps.folder' and name='{$escapedName}' and trashed=false";
        if ($parentId !== null) {
            $query .= " and '{$parentId}' in parents";
        } else {
            $query .= " and 'root' in parents";
        }

        $existing = $this->drive()->files->listFiles([
            'q' => $query,
            'fields' => 'files(id,name)',
            'pageSize' => 1,
        ]);

        $files = $existing->getFiles();
        if (is_array($files) && isset($files[0]) && $files[0]->getId()) {
            return $files[0]->getId();
        }

        $folderMeta = new DriveFile([
            'name' => $folderName,
            'mimeType' => 'application/vnd.google-apps.folder',
            ...($parentId !== null ? ['parents' => [$parentId]] : []),
        ]);

        $created = $this->drive()->files->create($folderMeta, ['fields' => 'id']);

        return $created->getId();
    }

    private function safeDriveName(string $name): string
    {
        $name = trim(str_replace(["\0", '/', '\\'], ['', '-', '-'], $name));

        return $name !== '' ? $name : 'grobook-file';
    }
}
