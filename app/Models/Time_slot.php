<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Booking;

class Time_slot extends Model
{
    public function booking() {
        return $this->belongsTo(Booking::class, 'booking_id');
    }

    public function bookingType() {
        return $this->belongsTo(Booking_type::class, 'bookingtype_id');
    }
}
