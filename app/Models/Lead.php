<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Lead extends Model
{
    //
     protected $fillable = [
        'name',
        'email',
        'phone',
        'status',
        'assigned_to',
         'note',
    'followup_date'
    ];
    public function customer()
{
    return $this->hasOne(Customer::class);
}

public function assignedUser()
{
    return $this->belongsTo(User::class, 'assigned_to');
}
public function followUps()
{
    return $this->hasMany(\App\Models\FollowUp::class);
}

}

