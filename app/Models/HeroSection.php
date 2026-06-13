<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class HeroSection extends Model
{
    use HasFactory;

    protected $fillable = [
        'title_en',
        'title_ar',
        'title_zh',

        'highlight_text_en',
        'highlight_text_ar',
        'highlight_text_zh',

        'description_en',
        'description_ar',
        'description_zh',
        'des_en',
        'des_ar',
        'des_zh',


    ];
}
