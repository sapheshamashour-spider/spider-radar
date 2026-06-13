<?php

use App\Models\Setting;

if (!function_exists('setting')) {

    function setting($key)
    {
        return Setting::where('key', $key)
            ->where('locale', app()->getLocale())
            ->value('value');
    }

}

if (!function_exists('settingByLang')) {

    function settingByLang($key, $lang)
    {
        return Setting::where('key', $key)
            ->where('locale', $lang)
            ->value('value');
    }

}

if (!function_exists('pointTitle')) {

    function pointTitle($item)
    {
        $lang = app()->getLocale();

        if ($lang == 'ar') return $item->title_ar;
        if ($lang == 'zh') return $item->title_zh;

        return $item->title_en;
    }

}
