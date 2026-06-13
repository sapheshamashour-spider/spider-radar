<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Spatie\Permission\Models\Role as OriginalRole;


class Role extends Model
{

    protected $fillable = [
        'name',
        'guard_name',
        'updated_at',
        'created_at'
    ];


    public function users()
    {
        return $this->hasMany(User::class);
    }
}
