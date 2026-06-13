<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Plan extends Model
{
    protected $fillable = [
        'plan_category_id',

        'title_en',
        'title_ar',
        'title_zh',

        'price_before_discount',
        'discount_percentage',
        'subscription_days',
        'trial_days',

        'enable_trial',
        'enable_subscribe',


        'des_en',
        'des_ar',
        'des_zh',


        'features_en',
        'features_ar',
        'features_zh',

        'button_text_en',
        'button_text_ar',
        'button_text_zh',

        'button_two_text_en',
        'button_two_text_ar',
        'button_two_text_zh',

        'image',
        'sort',
        'status',
    ];

    protected $casts = [
        'enable_trial' => 'boolean',
        'enable_subscribe' => 'boolean',
        'price_before_discount' => 'decimal:2',
    ];

    public function category()
    {
        return $this->belongsTo(PlanCategory::class, 'plan_category_id');
    }

    public function getPriceAfterDiscountAttribute()
    {
        $price = (float) $this->price_before_discount;
        $discount = (float) $this->discount_percentage;

        if ($discount <= 0) {
            return number_format($price, 2, '.', '');
        }

        $final = $price - (($price * $discount) / 100);

        return number_format($final, 2, '.', '');
    }

    public function getTrialLabelAttribute()
    {
        if ((int) $this->trial_days > 0) {
            return $this->trial_days . ' Days Trial';
        }

        return 'Trial Period';
    }
}
