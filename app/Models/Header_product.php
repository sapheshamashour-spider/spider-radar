<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Header_product extends Model
{
    use HasFactory;

    protected $fillable = [
        'title_en', 'title_ar', 'title_zh',
        'des_en', 'des_ar', 'des_zh',
    ];
}
