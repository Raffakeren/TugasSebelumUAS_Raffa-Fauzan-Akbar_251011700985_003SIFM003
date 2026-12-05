<?php

namespace App\Providers;

use App\Models\CompanyProfile;
use Carbon\Carbon;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\ServiceProvider;
use Throwable;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Pagination memakai tampilan Bootstrap 5.
        Paginator::useBootstrapFive();

        // Tanggal berbahasa Indonesia (dipakai di artikel & laporan PDF).
        Carbon::setLocale(config('app.locale', 'id'));

        $this->applyCompanyProfileFromDatabase();
    }

    /**
     * Data profil perusahaan dari database menimpa nilai default di config/company.php.
     * Dengan begitu seluruh halaman UTS (header, footer, tentang, kontak, tombol WhatsApp)
     * otomatis memakai data terbaru yang diubah admin, tanpa mengubah view satu per satu.
     */
    private function applyCompanyProfileFromDatabase(): void
    {
        try {
            $profile = CompanyProfile::current();
        } catch (Throwable $e) {
            // Tabel belum ada (mis. saat `php artisan migrate` pertama kali) -> pakai config bawaan.
            return;
        }

        if (! $profile) {
            return;
        }

        $values = [
            'name'             => $profile->name,
            'tagline'          => $profile->tagline,
            'address'          => $profile->address,
            'hours'            => $profile->hours,
            'email'            => $profile->email,
            'whatsapp'         => $profile->whatsapp_international,
            'whatsapp_display' => $profile->whatsapp,
            'tiktok'           => $profile->tiktok_url,
            'tiktok_handle'    => $profile->tiktok_handle,
            'logo_url'         => $profile->logo_url,
        ];

        foreach ($values as $key => $value) {
            if (filled($value)) {
                config(["company.{$key}" => $value]);
            }
        }
    }
}
