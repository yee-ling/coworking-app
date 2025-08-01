<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Time_slot;
use App\Models\Booking_type;
use App\Models\Booking;
use Carbon\Carbon;
use Carbon\CarbonPeriod;

class TimeSlotController extends Controller
{
    //
    public function index()
    {
        $time_slots = Time_slot::all();
        $booking_types = Booking_type::all();

        $startPeriod = Carbon::parse('9:00');
        $endPeriod = Carbon::parse('18:00');

        $period = CarbonPeriod::create($startPeriod, '1 hour', $endPeriod);
        $hours = [];
        foreach ($period as $hour) {
            $hours[] = $hour->format('H:i');
        }

        return view('time_slots', compact('time_slots', 'booking_types', 'hours'));

    }

    //
    public function create()
    {
        // $time_slots = Time_slot::all();
    }
    
    //
    public function store(Request $request)
    {
        $time_slot = new Time_slot();
        $time_slot->bookingtype_id = $request->bookingtype_id;
        $time_slot->start_time = $request->start_time;
        $time_slot->end_time = $request->end_time;
        $time_slot->availability_status = $request->availability_status;

        $booking->save();
        return redirect('bookings_meeting_rooms');

    }
}
