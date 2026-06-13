<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Faq extends Model
{
    use HasFactory;
       protected $fillable = [
        'title_ar',
        'title_en',
        'title_zh',
        'description_ar',
        'description_en',
        'description_zh',
        'sort_order',
        'status',


    ];
}
