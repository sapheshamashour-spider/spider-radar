<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LegalItem extends Model
{
    use HasFactory;
    protected $fillable = [
    'title_ar',
    'title_en',
    'title_zh',
    'side',
    'status'
];
}
