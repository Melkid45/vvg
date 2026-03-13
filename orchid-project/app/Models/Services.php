<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Orchid\Screen\AsSource;

class Services extends Model
{
    use AsSource, HasFactory;
    protected $table = 'services';
    protected $fillable = [
        'title',
        'description',
        'items'
    ];
    protected $casts = [
        'items' => 'array'
    ];
}
