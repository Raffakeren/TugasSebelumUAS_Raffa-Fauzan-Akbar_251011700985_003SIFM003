<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class ProductSeeder extends Seeder
{
    /**
     * 10 produk contoh Raffa Thrift. Ganti nama, harga, dan deskripsi sesuai stok asli.
     * Slug (dari nama) menentukan nama file foto: public/images/products/{slug}.jpg
     */
    public function run(): void
    {
        $products = [
            [
                'name' => 'Topi Trucker Vintage', 'category' => 'headwear', 'price' => 45000, 'grade' => 'A', 'size' => 'Adjustable', 'is_featured' => true,
                'summary' => 'Topi jaring gaya 90-an dengan strap belakang yang bisa diatur.',
                'description' => 'Topi trucker preloved dengan bagian depan tebal dan jaring di belakang sehingga adem dipakai seharian. Warna masih pekat dan bentuk visor tetap rapi. Mudah dipadukan dengan kaos atau kemeja.',
                'features' => ['Strap snapback, muat berbagai ukuran kepala', 'Jaring belakang untuk sirkulasi udara', 'Visor masih kaku dan tidak melengkung', 'Sudah dicuci dan disanitasi'],
            ],
            [
                'name' => 'Beanie Rajut Kabel', 'category' => 'headwear', 'price' => 35000, 'grade' => 'A', 'size' => 'All size',
                'summary' => 'Kupluk rajut motif kabel, hangat dan elastis.',
                'description' => 'Beanie rajut tebal dengan pola kabel klasik. Bahan lembut, tidak gatal, dan elastisitasnya masih bagus. Cocok untuk gaya santai maupun layering outfit.',
                'features' => ['Rajutan tebal dan hangat', 'Bahan elastis, nyaman di kepala', 'Tidak ada bagian berbulu atau melar', 'Bisa dilipat untuk dua gaya pakai'],
            ],
            [
                'name' => 'Tote Bag Kanvas', 'category' => 'tas', 'price' => 65000, 'grade' => 'A', 'size' => '38 x 40 cm', 'is_featured' => true,
                'summary' => 'Tas kanvas tebal berkapasitas besar untuk kuliah dan harian.',
                'description' => 'Tote bag kanvas dengan jahitan kuat dan tali panjang yang nyaman di bahu. Muat laptop 14 inci, buku, dan botol minum. Ada sedikit patina khas barang preloved yang justru menambah karakter.',
                'features' => ['Kanvas tebal dengan jahitan ganda', 'Tali bahu panjang dan kuat', 'Muat laptop 14 inci', 'Kantong dalam dengan resleting'],
            ],
            [
                'name' => 'Sabuk Kulit Hitam', 'category' => 'pelengkap', 'price' => 55000, 'grade' => 'A', 'size' => 'L (95–105 cm)',
                'summary' => 'Sabuk kulit hitam doff dengan gesper logam sikat.',
                'description' => 'Sabuk kulit berwarna hitam doff dengan gesper logam bertekstur sikat. Kulit masih lentur dan tidak retak. Cocok untuk celana kerja maupun jeans.',
                'features' => ['Kulit lentur, tanpa retak', 'Gesper logam kokoh', 'Lima lubang pengatur', 'Tampilan hitam doff, tidak mengilap berlebihan'],
            ],
            [
                'name' => 'Kacamata Retro Frame', 'category' => 'pelengkap', 'price' => 75000, 'grade' => 'A', 'size' => 'All size', 'is_featured' => true,
                'summary' => 'Kacamata hitam bingkai tebal bergaya retro.',
                'description' => 'Kacamata hitam dengan bingkai tebal bergaya klasik dan lensa gelap yang bebas goresan dalam. Engsel masih kencang dan nyaman dipakai lama. Memberi sentuhan vintage pada outfit apa pun.',
                'features' => ['Bingkai tebal dan kokoh', 'Lensa gelap tanpa goresan berarti', 'Engsel masih kencang', 'Cocok untuk wajah oval maupun bulat'],
            ],
            [
                'name' => 'Jam Tangan Klasik', 'category' => 'perhiasan', 'price' => 185000, 'grade' => 'A-', 'size' => 'Strap 18–22 cm', 'is_featured' => true,
                'summary' => 'Jam analog casing perak dengan strap kulit hitam.',
                'description' => 'Jam tangan analog dengan wajah minimalis dan casing warna perak. Mesin sudah dicek dan berjalan akurat. Terdapat goresan halus pada casing yang wajar untuk barang preloved.',
                'features' => ['Mesin diuji dan berjalan normal', 'Wajah minimalis, mudah dibaca', 'Strap kulit hitam dengan lubang pengatur', 'Baterai baru sudah terpasang'],
            ],
            [
                'name' => 'Syal Flanel Kotak', 'category' => 'pelengkap', 'price' => 40000, 'grade' => 'B+', 'size' => '180 x 30 cm',
                'summary' => 'Syal flanel motif kotak dengan rumbai di ujung.',
                'description' => 'Syal flanel lembut dengan motif kotak monokrom dan rumbai di kedua ujung. Hangat dipakai dan mudah dipadukan dengan jaket atau kemeja. Ada sedikit bulu halus akibat pemakaian.',
                'features' => ['Bahan flanel lembut', 'Panjang cukup untuk dililit dua kali', 'Rumbai di kedua ujung', 'Motif kotak netral'],
            ],
            [
                'name' => 'Dompet Kulit Lipat', 'category' => 'pelengkap', 'price' => 60000, 'grade' => 'A', 'size' => '11 x 9 cm', 'is_featured' => true,
                'summary' => 'Dompet lipat dua dari kulit dengan banyak slot kartu.',
                'description' => 'Dompet kulit model lipat dua dengan slot kartu, satu kantong uang, dan satu kantong koin. Jahitan masih rapat dan kulit tidak mengelupas. Ukurannya ramping dan muat di saku belakang.',
                'features' => ['Enam slot kartu', 'Kantong uang kertas dan koin', 'Jahitan rapat, kulit tidak mengelupas', 'Ramping dan muat di saku'],
            ],
            [
                'name' => 'Kalung Rantai Silver', 'category' => 'perhiasan', 'price' => 50000, 'grade' => 'A', 'size' => '50 cm',
                'summary' => 'Kalung rantai warna perak dengan bandul tag kecil.',
                'description' => 'Kalung rantai berwarna perak dengan bandul tag kecil yang bisa dipadukan dengan kaos polos maupun kemeja terbuka. Pengait masih kuat dan warna belum kusam.',
                'features' => ['Rantai halus dengan pengait kokoh', 'Bandul tag minimalis', 'Panjang 50 cm', 'Warna tidak kusam'],
            ],
            [
                'name' => 'Bucket Hat Washed', 'category' => 'headwear', 'price' => 50000, 'grade' => 'A-', 'size' => 'M–L',
                'summary' => 'Topi bucket katun dengan efek washed abu-abu.',
                'description' => 'Bucket hat katun dengan efek washed yang memberi kesan lawas. Bagian pinggir lebar melindungi dari matahari dan mudah dilipat masuk tas. Tersedia dalam warna abu-abu charcoal.',
                'features' => ['Katun adem dengan efek washed', 'Pinggir lebar, melindungi dari matahari', 'Mudah dilipat dan dibawa', 'Jahitan rapi dan kuat'],
            ],
        ];

        foreach ($products as $data) {
            $data['slug'] = Str::slug($data['name']);
            Product::updateOrCreate(['slug' => $data['slug']], $data);
        }
    }
}
