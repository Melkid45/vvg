<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Orchid\Screen\AsSource;

class Price extends Model
{
    use AsSource, HasFactory;
    protected $table= 'price';
    protected $fillable = [
        'title',
        'soft_title',
    ];
}
