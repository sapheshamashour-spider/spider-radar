<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PlanCategory extends Model
{
    protected $guarded = [];

    public function plans()
    {
        return $this->hasMany(Plan::class)->orderBy('sort');
    }
}
