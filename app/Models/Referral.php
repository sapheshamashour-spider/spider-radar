<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Referral  extends Model
{

  protected $fillable = [
        'code',
        'created_by',
        'status'
    ];
    
    
    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }
    

}
