<?php

namespace App\Models;

use App\Support\ImageUrl;
use Illuminate\Database\Eloquent\Model;

class CompanyProfile extends Model
{
    protected $fillable = [
        'name',
        'tagline',
        'description',
        'vision',
        'mission',
        'address',
        'whatsapp',
        'email',
        'hours',
        'tiktok_handle',
        'logo',
    ];

    /** Profil toko hanya satu baris. Mengembalikan null bila belum ada. */
    public static function current(): ?self
    {
        return static::query()->orderBy('id')->first();
    }

    /** Nomor WA format internasional tanpa "+", mis. 0882-1202-5096 -> 62882... */
    public function getWhatsappInternationalAttribute(): ?string
    {
        $digits = preg_replace('/\D+/', '', (string) $this->whatsapp);

        if ($digits === '') {
            return null;
        }

        if (str_starts_with($digits, '0')) {
            return '62' . substr($digits, 1);
        }

        return $digits;
    }

    public function getTiktokUrlAttribute(): ?string
    {
        $handle = ltrim((string) $this->tiktok_handle, '@');

        return $handle === '' ? null : 'https://www.tiktok.com/@' . $handle;
    }

    public function getLogoUrlAttribute(): ?string
    {
        return ImageUrl::resolve($this->logo);
    }

    /** Misi disimpan satu poin per baris. */
    public function getMissionListAttribute(): array
    {
        return array_values(array_filter(array_map(
            'trim',
            preg_split('/\r\n|\r|\n/', (string) $this->mission) ?: []
        )));
    }
}
