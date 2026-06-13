<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PromoBanner extends Model
{
       protected $fillable = [
        'title_en','title_ar','title_zh',
        'end_date', 'page',
        'is_active'
    ];
}
