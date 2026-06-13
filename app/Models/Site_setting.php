<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Site_setting extends Model
{

    protected $fillable = [
        'site_name',
        'logo',
        'favicon',

    ];
}
