<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use App\Support\ImageUrl;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Article extends Model
{
    protected $fillable = [
        'title',
        'slug',
        'excerpt',
        'content',
        'image',
        'published_at',
    ];

    protected function casts(): array
    {
        return [
            'published_at' => 'date',
        ];
    }

    /** Hanya artikel yang tanggal publikasinya sudah tiba. */
    public function scopePublished(Builder $query): Builder
    {
        return $query->whereDate('published_at', '<=', now()->toDateString());
    }

    public function getImageUrlAttribute(): ?string
    {
        return ImageUrl::resolve($this->image);
    }

    /** Ringkasan: pakai excerpt, jika kosong ambil dari isi artikel. */
    public function getSummaryAttribute(): string
    {
        return $this->excerpt ?: Str::limit(strip_tags($this->content), 140);
    }
}
