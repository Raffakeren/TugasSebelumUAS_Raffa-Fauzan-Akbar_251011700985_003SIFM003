<?php

namespace App\Models;

use App\Support\ImageUrl;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    /**
     * Kategori produk. Kunci disimpan di database (kolom `category`).
     */
    public const CATEGORIES = [
        'headwear'  => 'Topi & Headwear',
        'tas'       => 'Tas',
        'pelengkap' => 'Pelengkap Outfit',
        'perhiasan' => 'Jam & Perhiasan',
    ];

    protected $fillable = [
        'name',
        'slug',
        'category',
        'summary',
        'description',
        'features',
        'price',
        'grade',
        'size',
        'image',
        'is_featured',
    ];

    protected function casts(): array
    {
        return [
            'features'    => 'array',
            'price'       => 'integer',
            'is_featured' => 'boolean',
        ];
    }

    public function getCategoryLabelAttribute(): string
    {
        return self::CATEGORIES[$this->category] ?? ucfirst($this->category);
    }

    /** Harga dalam format rupiah, mis. "Rp 85.000". */
    public function getPriceLabelAttribute(): string
    {
        return 'Rp ' . number_format($this->price, 0, ',', '.');
    }

    /** Nomor tag, mis. "001". */
    public function getTagNumberAttribute(): string
    {
        return str_pad((string) $this->id, 3, '0', STR_PAD_LEFT);
    }

    /** Tautan WhatsApp dengan pesan otomatis tentang produk ini. */
    public function getWhatsappUrlAttribute(): string
    {
        $text = "Halo Raffa Thrift, saya tertarik dengan {$this->name} ({$this->price_label}). Apakah masih tersedia?";

        return 'https://wa.me/' . config('company.whatsapp') . '?text=' . rawurlencode($text);
    }

    /**
     * URL gambar produk.
     *
     * Prioritas:
     * 1. Foto hasil upload admin (kolom `image`, disimpan di storage/app/public).
     * 2. Foto lama dari UTS di public/images/products/{slug}.(webp|jpg|jpeg|png|svg).
     */
    public function getImageUrlAttribute(): ?string
    {
        if ($this->image) {
            return ImageUrl::resolve($this->image);
        }

        foreach (['webp', 'jpg', 'jpeg', 'png', 'svg'] as $ext) {
            $path = "images/products/{$this->slug}.{$ext}";

            if (file_exists(public_path($path))) {
                return asset($path);
            }
        }

        return null;
    }
}
