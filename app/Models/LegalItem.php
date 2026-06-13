<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LegalItem extends Model
{
    protected $fillable = [
    'title_ar',
    'title_en',
    'title_zh',
    'side',
    'status'
];
}
