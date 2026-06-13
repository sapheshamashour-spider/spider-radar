<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Learning extends Model
{
    use HasFactory;
    protected $fillable = [
        'plan_category_id',
        'title_en',
        'title_ar',
        'title_zh',

        'des_en',
        'des_ar',
        'des_zh',

        'article_en',
        'article_ar',
        'article_zh',

        'video_url',
        'video_time',
        'lesson',

        'sort',
        'status',
    ];

        public function category()
    {
        return $this->belongsTo(PlanCategory::class, 'plan_category_id');
    }
}

