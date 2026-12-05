<?php

namespace App\Models;

use App\Support\ImageUrl;
use Illuminate\Database\Eloquent\Model;

class Gallery extends Model
{
    protected $fillable = [
        'title',
        'image',
        'description',
    ];

    public function getImageUrlAttribute(): ?string
    {
        return ImageUrl::resolve($this->image);
    }
}
