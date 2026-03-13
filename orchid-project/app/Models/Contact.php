<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Orchid\Attachment\Attachable;
use Orchid\Screen\AsSource;

class Contact extends Model
{
    use AsSource, Attachable, HasFactory;
    protected $table = 'contact';
    protected $fillable = [
        'logo_light',
        'logo_dark',
        'address',
        'email',
        'rights',
        'about',
    ];
    protected $casts = [
        'logo_light' => 'array',
        'logo_dark' => 'array',
    ];
}
