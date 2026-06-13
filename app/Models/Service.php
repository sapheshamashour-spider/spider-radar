<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Service extends Model
{
  protected $fillable = [
        'title_ar',
        'title_en',
        'title_zh',
        'description_ar',
        'description_en',
        'description_zh',
        'icon',
        'sort_order',
        'status',
    ];

    public function getTitleAttribute()
    {
        $locale = app()->getLocale();

        return match ($locale) {
            'ar' => $this->title_ar,
            'zh' => $this->title_zh,
            default => $this->title_en,
        };
    }

    public function getDescriptionAttribute()
    {
        $locale = app()->getLocale();

        return match ($locale) {
            'ar' => $this->description_ar,
            'zh' => $this->description_zh,
            default => $this->description_en,
        };
    }
}
