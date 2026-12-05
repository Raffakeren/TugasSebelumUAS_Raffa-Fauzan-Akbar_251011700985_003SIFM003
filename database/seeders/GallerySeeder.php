<?php

namespace Database\Seeders;

use App\Models\Gallery;
use Illuminate\Database\Seeder;

class GallerySeeder extends Seeder
{
    public function run(): void
    {
        $items = [
            ['Rak Topi Pilihan',    'Deretan topi trucker, beanie, dan bucket hat yang siap dipakai.', 'topi-trucker-vintage.jpeg'],
            ['Koleksi Tas Kanvas',  'Tote bag kanvas tebal untuk kuliah dan aktivitas harian.',        'tote-bag-kanvas.jpeg'],
            ['Sabuk Kulit',         'Sabuk kulit hitam doff dengan gesper logam sikat.',               'sabuk-kulit-hitam.jpeg'],
            ['Kacamata Retro',      'Bingkai tebal bergaya retro, lensa bebas goresan.',               'kacamata-retro-frame.jpeg'],
            ['Jam Tangan Klasik',   'Jam analog casing perak yang mesinnya sudah diuji.',              'jam-tangan-klasik.jpeg'],
            ['Dompet Kulit',        'Dompet lipat ramping dengan enam slot kartu.',                    'dompet-kulit-lipat.jpeg'],
        ];

        foreach ($items as [$title, $description, $file]) {
            $path = 'images/products/' . $file;

            // Lewati jika foto contoh tidak tersedia.
            if (! is_file(public_path($path))) {
                continue;
            }

            Gallery::updateOrCreate(
                ['image' => $path],
                ['title' => $title, 'description' => $description]
            );
        }
    }
}
