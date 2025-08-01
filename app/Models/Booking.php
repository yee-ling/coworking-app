<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Models\Time_slot;
use App\Models\Booking_type;
use App\Models\User;

class Booking extends Model
{
    use SoftDeletes; 
    
    public function timeSlots() {
        return $this->hasMany(Time_slot::class);
    }

    public function bookingType() {
        return $this->belongsTo(Booking_type::class, 'bookingtype_id');
    }

    public function user() {
        return $this->belongsTo(User::class);
    }
}
