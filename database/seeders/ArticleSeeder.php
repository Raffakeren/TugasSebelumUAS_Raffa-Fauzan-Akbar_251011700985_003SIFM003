<?php

namespace Database\Seeders;

use App\Models\Article;
use Illuminate\Database\Seeder;

class ArticleSeeder extends Seeder
{
    public function run(): void
    {
        $articles = [
            [
                'title'   => '5 Tips Memilih Aksesoris Thrift yang Awet',
                'slug'    => '5-tips-memilih-aksesoris-thrift-yang-awet',
                'excerpt' => 'Panduan singkat mengecek kondisi topi, tas, dan sabuk bekas sebelum membeli.',
                'content' => "Belanja thrift itu seru, tapi tetap perlu teliti. Berikut lima hal yang selalu kami cek sebelum sebuah barang masuk rak.\n\n1. Periksa jahitan. Jahitan yang rapat dan tidak lepas menandakan barang masih kuat dipakai lama.\n\n2. Cek bahan. Untuk kulit, pastikan tidak retak. Untuk kanvas atau katun, pastikan tidak ada bagian yang menipis.\n\n3. Perhatikan aroma. Barang preloved yang sudah dicuci tidak berbau apek.\n\n4. Uji bagian yang bergerak: resleting, gesper, engsel kacamata, dan pengait kalung.\n\n5. Tanyakan grade. Kami menulis kondisi apa adanya, dari Grade A sampai C, supaya kamu tahu persis apa yang dibeli.",
                'image'   => 'tote-bag-kanvas.jpeg',
                'days'    => 3,
            ],
            [
                'title'   => 'Cara Merawat Barang Kulit Bekas agar Tetap Lentur',
                'slug'    => 'cara-merawat-barang-kulit-bekas',
                'excerpt' => 'Sabuk dan dompet kulit thrift bisa awet bertahun-tahun dengan perawatan sederhana.',
                'content' => "Barang kulit thrift punya karakter yang tidak ditemukan di barang baru. Agar tetap lentur dan tidak retak, lakukan perawatan sederhana berikut.\n\nBersihkan permukaan dengan kain lembap, lalu keringkan di tempat teduh. Hindari menjemur langsung di bawah matahari. Oleskan pelembap kulit secukupnya setiap dua sampai tiga bulan.\n\nSimpan sabuk dengan digulung atau digantung, dan simpan dompet jauh dari tempat lembap. Dengan cara ini, kulit tetap nyaman dipakai sehari-hari.",
                'image'   => 'dompet-kulit-lipat.jpeg',
                'days'    => 10,
            ],
            [
                'title'   => 'Kenapa Thrift Baik untuk Lingkungan?',
                'slug'    => 'kenapa-thrift-baik-untuk-lingkungan',
                'excerpt' => 'Memberi barang bagus kesempatan kedua berarti mengurangi limbah fashion.',
                'content' => "Industri fashion menghasilkan limbah dalam jumlah besar. Setiap barang yang dipakai ulang berarti satu barang yang tidak berakhir di tempat pembuangan.\n\nSelain mengurangi limbah, thrift juga menghemat sumber daya yang dibutuhkan untuk memproduksi barang baru. Kamu mendapat gaya yang tidak pasaran, dan bumi ikut diuntungkan.\n\nDi Raffa Thrift, kami percaya satu barang punya satu cerita, dan cerita itu layak dilanjutkan oleh pemilik berikutnya.",
                'image'   => 'topi-trucker-vintage.jpeg',
                'days'    => 20,
            ],
        ];

        foreach ($articles as $item) {
            // Foto contoh memakai file yang sudah ada di public/images/products (ikut ke GitHub).
            $image = is_file(public_path('images/products/' . $item['image']))
                ? 'images/products/' . $item['image']
                : null;

            Article::updateOrCreate(
                ['slug' => $item['slug']],
                [
                    'title'        => $item['title'],
                    'excerpt'      => $item['excerpt'],
                    'content'      => $item['content'],
                    'image'        => $image,
                    'published_at' => now()->subDays($item['days'])->toDateString(),
                ]
            );
        }
    }
}
