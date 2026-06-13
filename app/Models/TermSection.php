<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TermSection extends Model
{
    use HasFactory;
       protected $fillable = [
        'key',
        'title_en', 'title_ar', 'title_zh',
        'content_en', 'content_ar', 'content_zh',
        'order'
    ];
}
