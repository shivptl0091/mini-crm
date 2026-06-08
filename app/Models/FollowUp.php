<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FollowUp extends Model
{
    //
      protected $fillable = [
        'user_id',
        'lead_id',
        'note',
        'status',
        'followup_date'
    ];

     public function lead()
    {
        return $this->belongsTo(Lead::class);
    }
    
}
