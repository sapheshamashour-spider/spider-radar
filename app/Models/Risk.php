<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Risk extends Model
{
         protected $fillable = [
        'value_en', 'value_ar', 'value_zh',
    ];
}
