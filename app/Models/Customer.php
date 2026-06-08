<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Customer extends Model
{
     protected $fillable = [
        'lead_id',
        'name',
        'email',
        'phone',
        'address',
    ];

    public function lead()
    {
        return $this->belongsTo(Lead::class);
    }
    
}