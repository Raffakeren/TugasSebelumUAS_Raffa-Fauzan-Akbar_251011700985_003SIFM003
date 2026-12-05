# Panduan Deploy ke Wasmer (Bonus)

Alur: **GitHub Public -> Import di wasmer.io -> aktifkan MySQL -> impor file .sql**.
Wasmer mendeteksi proyek Laravel secara otomatis (dari `composer.json`/`artisan`), jadi
**tidak perlu `wasmer.toml`** untuk alur Import from GitHub. Variabel database dikirim otomatis
oleh Wasmer.

> Tampilan dashboard Wasmer bisa berubah. Bila nama tombol berbeda dari panduan ini, ikuti
> dokumentasi resmi: https://docs.wasmer.io/edge/git dan https://docs.wasmer.io/edge/learn/databases

## A. Persiapan di komputer lokal

1. **Pastikan `composer.lock` ikut ter-update** (setelah `composer require barryvdh/laravel-dompdf`).
   Wasmer memasang dependensi dari `composer.lock`.
2. **Aset CSS/JS harus ikut ke GitHub.** Jalankan `npm run build` sekali. File ZIP ini sudah
   menghapus baris `/public/build` dari `.gitignore` agar hasil build ter-commit.
3. **Variabel DB Wasmer**: Wasmer menyuntikkan `DB_HOST`, `DB_PORT`, `DB_NAME`, `DB_USERNAME`,
   `DB_PASSWORD`. Laravel membaca `DB_DATABASE`, jadi `config/database.php` di ZIP ini sudah diubah
   menjadi `env('DB_DATABASE', env('DB_NAME', 'laravel'))`.
4. **Export database lokal** (MySQL Laragon) ke file SQL:
   ```bash
   mysqldump -u root raffa_thrift > raffa_thrift.sql
   ```
   File ini juga dikumpulkan sebagai syarat tugas. Jangan commit jika berisi data pribadi.
5. Ambil nilai `APP_KEY` dari `.env` lokal Anda (untuk langkah C), atau buat baru:
   `php artisan key:generate --show`

## B. Upload ke GitHub (Public)

```bash
git init
git add .
git commit -m "Backend company profile Raffa Thrift"
git branch -M main
git remote add origin https://github.com/<username>/<nama-repo>.git
git push -u origin main
```
`.env` sudah ada di `.gitignore`, jadi tidak ikut terupload. Pastikan repository berstatus **Public**.

## C. Deploy di Wasmer

1. Daftar/login di https://wasmer.io (bisa dengan akun GitHub), lalu izinkan akses ke repository.
2. **New project -> Import from GitHub** -> pilih repository Anda, branch `main`.
3. Pilih preset **Laravel**.
4. Pada bagian **Enable Database**, aktifkan dan pilih **MySQL**.
5. Isi **Environment Variables**:

   | Nama | Nilai |
   |---|---|
   | `APP_NAME` | `Raffa Thrift` |
   | `APP_ENV` | `production` |
   | `APP_DEBUG` | `false` |
   | `APP_KEY` | isi dari langkah A.5 (diawali `base64:`) |
   | `APP_URL` | `https://<nama-app>.wasmer.app` (isi setelah URL diketahui, lalu redeploy) |
   | `APP_LOCALE` / `APP_FALLBACK_LOCALE` | `id` |
   | `DB_CONNECTION` | `mysql` |
   | `SESSION_DRIVER` | `database` |
   | `CACHE_STORE` | `database` |
   | `QUEUE_CONNECTION` | `sync` |
   | `LOG_CHANNEL` | `stderr` |

   `DB_HOST`, `DB_PORT`, `DB_NAME`, `DB_USERNAME`, `DB_PASSWORD` **diisi otomatis** oleh Wasmer; jangan ditimpa.
6. Klik **Deploy**. Setelah selesai Anda mendapat URL seperti `https://<nama-app>-<akun>.wasmer.app`.

## D. Impor database (.sql) ke database Wasmer

Di dashboard app -> bagian **Database**, lihat host, port, nama database, username, dan password.
Lalu dari Terminal Laragon:

```bash
mysql -h <DB_HOST> -P <DB_PORT> -u <DB_USERNAME> -p<DB_PASSWORD> <DB_NAME> < raffa_thrift.sql
```
Alternatif tanpa terminal: **HeidiSQL** -> New session dengan host/port/user/password tersebut ->
buka database -> *File -> Run SQL file* -> pilih `raffa_thrift.sql`.

File SQL sudah berisi tabel, akun admin, dan data contoh karena dibuat dari database lokal yang sudah di-seed.
Muat ulang URL Wasmer; website dan `/admin/login` seharusnya langsung berfungsi.

> Bila Wasmer menyediakan akses shell (`wasmer ssh` atau terminal di dashboard), alternatifnya
> menjalankan `php artisan migrate --force --seed` langsung di server menggantikan impor .sql.

## E. Setelah online

1. **Ganti password admin** (repo Public berarti `password123` diketahui semua orang). Cara cepat di lokal
   sebelum export, atau lewat HeidiSQL di database Wasmer: ubah kolom `password` dengan hash baru dari
   ```bash
   php artisan tinker --execute="echo Hash::make('PasswordBaruAnda');"
   ```
2. Uji: login, dashboard, tambah data, Export PDF.
3. Salin URL ke lembar identitas pengumpulan.

## F. Batasan yang perlu diketahui

- **Foto upload tidak permanen.** Gambar hasil upload admin disimpan di `storage/app/public` pada
  disk container, yang bisa hilang saat redeploy, dan symlink `storage:link` tidak otomatis ada.
  Foto contoh (produk, artikel, galeri) aman karena memakai folder `public/images/products` yang ikut
  ke GitHub. Untuk video demo, lakukan upload di versi **lokal**. Bila ingin upload permanen di online,
  Wasmer menyediakan Volumes: https://docs.wasmer.io/edge/learn/volumes
- **PDF**: bila Export PDF gagal di server, periksa log (`LOG_CHANNEL=stderr`) karena DomPDF perlu
  menulis cache font ke folder sementara.
- **Versi PHP**: Wasmer memakai PHP 8.3. Itu sebabnya `composer config platform.php 8.3.0` dianjurkan sebelum
  `composer require`, supaya `composer.lock` tidak berisi paket yang butuh PHP lebih baru.

## G. Isi lembar identitas pengumpulan

```
PROJECT REKAYASA WEB
Nama: ...
NIM: ...
Kelas: ...
Judul Project: Backend Company Profile Raffa Thrift (Laravel)
Link GitHub: https://github.com/<username>/<repo>
Link Google Drive (Video Demo): https://drive.google.com/...
Link Hosting Wasmer (Bonus): https://<nama-app>-<akun>.wasmer.app
```
