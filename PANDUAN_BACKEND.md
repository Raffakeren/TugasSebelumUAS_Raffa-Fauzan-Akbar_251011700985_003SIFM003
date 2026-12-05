# Panduan Backend Raffa Thrift (Tugas Project Sebelum UAS)

Paket ini adalah **tambahan file** untuk proyek Laravel Anda. Struktur folder di dalam ZIP sama
dengan struktur proyek, jadi cukup diekstrak **ke dalam folder proyek** (folder yang berisi file `artisan`)
dan pilih *Replace / Timpa* untuk file yang sudah ada.

Akun admin default: **admin@raffathrift.com** / **password123**

---

## 1. Urutan perintah di Laragon (Terminal Laragon, di folder proyek)

```bash
cd C:\laragon\www\raffa-thrift

# 1. Kunci versi PHP di composer agar cocok dengan Wasmer (PHP 8.3), lalu pasang DomPDF
composer config platform.php 8.3.0
composer require barryvdh/laravel-dompdf

# 2. Ekstrak ZIP ini ke folder proyek, pilih "Replace / Timpa" bila ditanya.
#    (file yang ditimpa: routes/web.php, bootstrap/app.php, AppServiceProvider,
#     PageController, Product.php, DatabaseSeeder, header/footer/logo/home/about,
#     config/database.php, .gitignore)

# 3. (Disarankan) pakai MySQL Laragon -> lihat bagian 2. Lalu bersihkan cache:
php artisan optimize:clear

# 4. Buat tabel baru + isi data contoh (admin, profil, produk, artikel, galeri)
php artisan migrate --seed

# 5. Hubungkan folder upload agar gambar bisa tampil di browser
php artisan storage:link

# 6. Jalankan
php artisan serve
```

Buka:
- Website : http://127.0.0.1:8000
- Admin   : http://127.0.0.1:8000/admin/login

> `migrate --seed` aman dijalankan di database yang sudah berisi produk UTS: tabel lama tidak
> dihapus, produk memakai `updateOrCreate`. Jangan pakai `migrate:fresh` kecuali ingin menghapus semua data.

> Jika memakai Laragon Auto Virtual Host (mis. `http://raffa-thrift.test`), gambar tetap benar
> karena URL dibuat dari host yang sedang dipakai.

## 2. Pindah dari SQLite ke MySQL Laragon (disarankan, karena tugas meminta file .sql)

1. Nyalakan Apache & MySQL di Laragon.
2. Buat database: `mysql -u root -e "CREATE DATABASE raffa_thrift CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci"`
3. Ubah `.env`:
   ```
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=raffa_thrift
   DB_USERNAME=root
   DB_PASSWORD=
   ```
4. `php artisan config:clear` lalu `php artisan migrate --seed`

Pastikan ekstensi PHP `mbstring`, `dom`, `fileinfo`, `gd` aktif (default Laragon sudah aktif; dibutuhkan DomPDF).

## 3. Export database ke .sql (untuk pengumpulan)

```bash
mysqldump -u root raffa_thrift > raffa_thrift.sql
```
Alternatif: HeidiSQL -> klik kanan database -> *Export database as SQL*.

## 4. Peta file yang ditambahkan

| Fitur | File |
|---|---|
| Auth manual (Session + Hash) | `app/Http/Controllers/Admin/AuthController.php` |
| Middleware pelindung `/admin/*` | `app/Http/Middleware/AdminAuthMiddleware.php`, alias `admin.auth` di `bootstrap/app.php` |
| Akun admin default | `database/seeders/AdminSeeder.php` |
| Tabel & model | migrations `2026_11_01_*`, `app/Models/{CompanyProfile,Article,Gallery,Product}.php` |
| Dashboard | `Admin/DashboardController.php`, `views/admin/dashboard.blade.php` |
| CRUD | `Admin/{CompanyProfile,Article,Product,Gallery}Controller.php`, `views/admin/*` |
| Upload & hapus gambar lama | `Admin/Concerns/HandlesFilesAndSlugs.php` |
| Pesan validasi Indonesia | `lang/id/validation.php` |
| Export PDF | `Admin/ReportController.php`, `views/admin/reports/products.blade.php` |
| Halaman publik dinamis | `ArticleController`, `GalleryController`, `PageController`, `views/pages/*` |
| Profil DB -> seluruh website | `AppServiceProvider::applyCompanyProfileFromDatabase()` |

**Cara integrasi dengan UTS:** data di menu *Profil Perusahaan* otomatis menimpa `config/company.php`
saat aplikasi boot, jadi header, footer, kontak, tombol WhatsApp, dan halaman Tentang Kami langsung
mengikuti database tanpa mengubah view satu per satu. Foto produk lama di `public/images/products`
tetap dipakai sebagai cadangan bila produk belum punya foto upload.

## 5. Daftar URL

| URL | Keterangan |
|---|---|
| `/admin/login` | Login |
| `/admin/dashboard` | Dashboard + kartu statistik |
| `/admin/profile` | Edit profil perusahaan |
| `/admin/articles` | CRUD artikel |
| `/admin/products` | CRUD produk + tombol **Export PDF** |
| `/admin/products/export-pdf` | PDF (tambah `?preview=1` untuk tampil di browser, `?category=tas` untuk filter) |
| `/admin/galleries` | CRUD galeri |
| `/artikel`, `/artikel/{slug}`, `/galeri` | Halaman publik baru |

## 6. Skenario video screen recording (sesuai ketentuan tugas)

1. Buka `/admin/dashboard` tanpa login -> otomatis ke halaman login (bukti middleware)
2. **Login** dengan akun admin
3. **Dashboard**: tunjukkan kartu Artikel / Produk / Galeri
4. **Tambah data**: tambah Produk (isi form kosong dulu untuk menunjukkan **validasi**, lalu isi benar)
5. **Upload gambar**: pilih foto JPG/PNG/WEBP, tampil pratinjau; coba file > 2 MB atau PDF untuk validasi file
6. **Ubah data**: edit produk, ganti foto (foto lama terhapus dari `storage/app/public/products`)
7. **Hapus data**: hapus produk atau artikel (konfirmasi muncul)
8. **Cetak PDF**: menu Produk -> *Export PDF*
9. Tunjukkan perubahan tampil di website publik (`/produk`, `/artikel`, `/galeri`)
10. **Logout**

## 7. Catatan

- Saya tidak dapat menjalankan PHP di lingkungan penyusunan, jadi kode ini belum pernah dieksekusi.
  Kode sudah diperiksa secara statis (kurung, direktif Blade, nama route), tetapi **jalankan alur di bagian 6 sekali
  sebelum merekam video** dan kirim pesan error bila ada.
- Tes lama `test_gambar_produk_memakai_svg_bawaan` di `tests/Feature/WebsiteTest.php` sudah tidak sesuai dengan
  folder foto Anda (isinya `.jpeg`, bukan `.svg`), jadi gagal sebelum perubahan ini. Bukan akibat kode baru.
- Ganti password admin sebelum situs publik diakses orang lain (lihat panduan deploy).
