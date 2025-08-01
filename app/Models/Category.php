<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    public function booking_types() {
        return $this->hasMany(Booking_type::class);
    }
}
