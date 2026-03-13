<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Orchid\Screen\AsSource;

class About extends Model
{
    use AsSource, HasFactory;
    protected $table = 'about';
    protected $fillable = [
        'title',
        'description',
        'items'
    ];

    protected $casts = [
        'items' => 'array'
    ];
}
