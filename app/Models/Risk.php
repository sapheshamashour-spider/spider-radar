<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Risk extends Model
{
    use HasFactory;
         protected $fillable = [
        'value_en', 'value_ar', 'value_zh',
    ];
}
