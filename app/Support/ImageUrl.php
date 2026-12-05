<?php

namespace App\Support;

class ImageUrl
{
    /**
     * Ubah path gambar di database menjadi URL.
     *
     * - "images/..."  -> file statis di folder public/ (foto contoh yang ikut ke GitHub)
     * - lainnya       -> hasil upload admin di storage/app/public (diakses lewat /storage)
     */
    public static function resolve(?string $path): ?string
    {
        if (blank($path)) {
            return null;
        }

        return str_starts_with($path, 'images/')
            ? asset($path)
            : asset('storage/' . $path);
    }
}
