# Notifikasi Web Push

Grobook menyimpan subscription per akun dan perangkat, lalu mengirim notifikasi proses publikasi melalui Web Push. Browser dapat menampilkan push saat tab atau browser ditutup selama browser/OS mengizinkan aktivitas push, perangkat tersambung ke internet, dan situs menggunakan HTTPS (localhost untuk pengembangan).

## Menyiapkan server

1. Jalankan migrasi database: `php artisan migrate`.
2. Buat sepasang kunci VAPID: `php artisan webpush:generate-keys`.
3. Simpan `VAPID_PUBLIC_KEY` dan `VAPID_PRIVATE_KEY` sebagai environment variables server. Atur `VAPID_SUBJECT` ke URL situs atau alamat kontak yang bisa dihubungi. Jangan commit private key.
4. Pastikan `APP_URL` menggunakan URL HTTPS yang sama dengan situs.
5. Deploy `public/sw.js`, lalu minta setiap pengguna memilih **Aktifkan notifikasi** pada header Grobook dan mengizinkan notifikasi browser.

Jika perintah pembuatan key gagal pada Windows dengan pesan OpenSSL `Unable to create the key`, pastikan instalasi PHP menyertakan `extras/ssl/openssl.cnf`. Perintah Grobook akan mencoba menemukan file tersebut relatif ke `php.exe`. Jika PHP berada di lokasi khusus, atur environment `OPENSSL_CONF` ke path absolut file konfigurasi itu lalu jalankan ulang perintah.

Untuk tiap perpindahan status, notifikasi juga disimpan di tabel `notifications`; jika pengguna belum berlangganan push, notifikasi perangkat akan dilewati.

## Penerima

- Pengajuan baru: Ketua Tim dari tim terkait.
- Persetujuan Ketua Tim: anggota Tim Pembuat Naskah dan semua Petugas DLS.
- Permintaan revisi: anggota Tim Pembuat Naskah.
- Pengajuan ulang revisi: Ketua Tim atau Petugas DLS sesuai tahap review berikutnya.
- Review DLS selesai: anggota Tim Pembuat Naskah, Ketua Tim, dan Ketua DLS.
- Persetujuan final: anggota Tim Pembuat Naskah, Ketua Tim, Petugas DLS, dan Ketua DLS.
