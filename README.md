# Raffa Thrift — Website Toko Aksesoris Pakaian Thrift

Website toko **Raffa Thrift** (aksesoris pakaian thrift) dibangun dengan **Laravel 13**, Blade, dan Bootstrap 5.
Tema **abu-abu & hitam doff** dengan konsep *label gantung* (hang tag).

## Fitur

| Halaman | Isi |
|---|---|
| **Beranda** | Hero, **5 produk pilihan**, tombol *Lihat Produk*, keunggulan toko, ajakan chat |
| **Tentang Kami** | Profil toko, visi & nilai, cara belanja, lokasi + peta Google Maps |
| **Produk** | **10 produk dibagi 2 halaman** (5 per halaman) dengan tombol *Berikutnya* / *Sebelumnya* |
| **Pop-up detail produk** | Klik *Lihat Detail* → muncul pop-up berisi foto, harga, ukuran, grade, deskripsi, fitur |
| **Pop-up WhatsApp** | Tombol WA mengambang di semua halaman → klik → pop-up → *Mulai Chat* ke 0882-1202-5096 |
| **Kontak** | Formulir (tersimpan di tabel `contact_messages`), WhatsApp, TikTok, alamat, peta |

Tombol WhatsApp di dalam pop-up produk mengirim pesan otomatis: *"Halo Raffa Thrift, saya tertarik dengan {nama produk} ({harga}). Apakah masih tersedia?"*

## Kebutuhan

| Perangkat lunak | Versi | Catatan |
|---|---|---|
| PHP | 8.3 atau lebih baru | ekstensi `pdo_sqlite`, `sqlite3`, `mbstring`, `openssl`, `fileinfo`, `curl`, `zip` aktif |
| Composer | 2.x | https://getcomposer.org |
| Node.js | 20 LTS atau lebih baru (termasuk npm) | https://nodejs.org |
| VS Code | terbaru | ekstensi: *PHP Intelephense*, *Laravel Blade Snippets* |

Cek di terminal: `php -v`, `composer -V`, `node -v`.

> Pengguna Windows: paling mudah memakai **Laragon** atau **XAMPP** (PHP 8.3+), lalu pasang Composer dan Node.js.

## Menjalankan di VS Code

1. Ekstrak file ZIP, lalu di VS Code pilih **File → Open Folder…** → pilih folder `raffa-thrift`.
2. Buka terminal: **Terminal → New Terminal** (`` Ctrl+` ``).
3. Jalankan perintah berikut **satu per satu**:

```bash
# 1. Pasang dependensi PHP
composer install

# 2. Salin file pengaturan
#    Windows (CMD / PowerShell):
copy .env.example .env
#    macOS / Linux:
# cp .env.example .env

# 3. Buat kunci aplikasi
php artisan key:generate

# 4. Buat file database SQLite (kosong)
#    Windows PowerShell:
New-Item database/database.sqlite -ItemType File
#    Windows CMD:
# type nul > database\database.sqlite
#    macOS / Linux:
# touch database/database.sqlite

# 5. Buat tabel dan isi 10 produk contoh
php artisan migrate --seed

# 6. Pasang dependensi front-end
npm install
```

> Cara singkat: `composer setup` menjalankan langkah 1–6 sekaligus.

4. Jalankan website. Buka **dua terminal** (klik ikon **+** di panel terminal):

```bash
# Terminal 1 — server Laravel
php artisan serve

# Terminal 2 — Vite (CSS & JS, otomatis reload saat file diubah)
npm run dev
```

5. Buka **http://127.0.0.1:8000** di browser.

Jika tidak ingin menjalankan Vite terus-menerus: jalankan `npm run build` sekali, lalu cukup `php artisan serve`.

### Menjalankan tes

```bash
php artisan test
```

## Mengubah data toko

Semua info toko ada di **`config/company.php`**:

- `whatsapp` / `whatsapp_display` — nomor WhatsApp (sudah diisi 0882-1202-5096)
- `tiktok` / `tiktok_handle` — akun TikTok `@humoncylus`
- `maps_url` / `maps_embed` — lokasi Google Maps (sudah diisi dari pin Anda)
- `address`, `hours`, `email` — **GANTI** dengan alamat lengkap, jam buka, dan email asli

Teks halaman *Tentang Kami* ada di `resources/views/pages/about.blade.php`.

## Mengubah / menambah produk

Data 10 produk ada di **`database/seeders/ProductSeeder.php`** (nama, harga, grade, ukuran, deskripsi, fitur).
Setelah mengedit, jalankan ulang:

```bash
php artisan migrate:fresh --seed
```

> `migrate:fresh` menghapus semua data lama (termasuk pesan kontak) lalu mengisi ulang dari seeder.

Beranda menampilkan 5 produk yang bertanda `'is_featured' => true`. Halaman Produk menampilkan 5 produk per halaman — ubah angka di `app/Http/Controllers/ProductController.php` (`paginate(5)`) bila ingin jumlah lain.

## Mengganti ilustrasi dengan foto asli

Saat ini tiap produk memakai ilustrasi SVG bawaan di `public/images/products/`.
Untuk memakai foto asli, taruh file dengan **nama = slug produk** (mis. `topi-trucker-vintage.jpg`) di folder yang sama.
Foto otomatis menggantikan ilustrasi. Daftar nama file ada di `public/images/products/PETUNJUK.txt`.

## Logo

File logo: `public/images/logo.svg` (juga dipakai sebagai favicon `public/favicon.svg`).
Versi di dalam halaman ada di `resources/views/partials/logo.blade.php`.
Konsepnya label gantung dengan lubang tali dan monogram **R**.

## Struktur folder penting

```
app/Http/Controllers/     PageController, ProductController, ContactController
app/Models/Product.php    model produk (harga, grade, link WhatsApp, URL gambar)
config/company.php        data toko (WA, TikTok, Maps, alamat)
database/seeders/         ProductSeeder (10 produk)
resources/views/
  layouts/app.blade.php   kerangka halaman
  pages/                  home, about, products, contact
  partials/               header, footer, logo, product-card, product-modal, whatsapp, ticker
resources/css/app.css     seluruh gaya (tema abu-abu & hitam doff)
resources/js/app.js       pop-up WhatsApp
routes/web.php            daftar route
```

## Masalah umum

| Pesan / gejala | Solusi |
|---|---|
| `Vite manifest not found` | Jalankan `npm run dev` (biarkan menyala) atau `npm run build` |
| `could not find driver` | Aktifkan ekstensi `pdo_sqlite` dan `sqlite3` di `php.ini`, lalu restart terminal |
| `Database file ... does not exist` | Buat file `database/database.sqlite` (langkah 4) |
| `No application encryption key` | Jalankan `php artisan key:generate` |
| Port 8000 terpakai | `php artisan serve --port=8080` |
| Tampilan tidak berubah setelah edit | Pastikan `npm run dev` berjalan, lalu refresh keras (`Ctrl+F5`) |
