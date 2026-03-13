<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Orchid\Attachment\Attachable;
use Orchid\Screen\AsSource;

class HomeSeo extends Model
{
    use AsSource, Attachable, HasFactory;

    protected $table = 'home_seo';

    protected $fillable = [
        'meta_title',
        'meta_description',
        'meta_keywords',
        'og_description',
        'og_image',
    ];

    protected $casts = [
        'og_image' => 'array',
    ];

    public function getOgImageUrlAttribute(): ?string
    {
        return image_url($this->og_image);
    }
}
