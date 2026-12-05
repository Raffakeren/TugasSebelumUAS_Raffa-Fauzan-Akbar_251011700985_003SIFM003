<?php

namespace Database\Seeders;

use App\Models\CompanyProfile;
use Illuminate\Database\Seeder;

class CompanyProfileSeeder extends Seeder
{
    /** Isi awal profil toko (hanya dibuat jika tabel masih kosong). */
    public function run(): void
    {
        if (CompanyProfile::query()->exists()) {
            return;
        }

        CompanyProfile::create([
            'name'          => 'Raffa Thrift',
            'tagline'       => 'Aksesoris pakaian preloved pilihan — satu barang, satu cerita',
            'description'   => "Raffa Thrift adalah toko yang bergerak di bidang aksesoris pakaian thrift: topi, tas, sabuk, kacamata, jam tangan, dompet, syal, dan perhiasan. Semua barang kami pilih sendiri, kami cek kondisinya, lalu kami bersihkan sebelum dipajang.\n\nThrift berarti memberi barang bagus kesempatan kedua. Kamu mendapat gaya yang tidak pasaran dengan harga terjangkau, dan barang tetap beredar alih-alih menumpuk di lemari.",
            'vision'        => 'Membuat gaya berkarakter terjangkau untuk semua orang.',
            'mission'       => "Menyeleksi barang thrift berkualitas dengan standar ketat.\nMenjaga kebersihan dan kondisi barang melalui pencucian dan sanitasi.\nMenjual dengan harga jujur dan deskripsi kondisi yang transparan.\nMemperpanjang umur barang untuk mengurangi limbah fashion.",
            'address'       => 'Depok, Jawa Barat (lihat pin lokasi di Google Maps)',
            'whatsapp'      => '0882-1202-5096',
            'email'         => 'halo@raffathrift.example',
            'hours'         => 'Setiap hari, 10.00 – 21.00 WIB',
            'tiktok_handle' => '@humoncylus',
        ]);
    }
}
