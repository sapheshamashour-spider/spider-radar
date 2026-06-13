<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Header_product extends Model
{

    protected $fillable = [
        'title_en', 'title_ar', 'title_zh',
        'des_en', 'des_ar', 'des_zh',
    ];
}
