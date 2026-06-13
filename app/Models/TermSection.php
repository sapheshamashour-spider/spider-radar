<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TermSection extends Model
{
       protected $fillable = [
        'key',
        'title_en', 'title_ar', 'title_zh',
        'content_en', 'content_ar', 'content_zh',
        'order'
    ];
}
