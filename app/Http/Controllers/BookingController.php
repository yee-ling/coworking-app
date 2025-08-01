<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Booking;
use App\Models\Booking_type;
use App\Models\User;
use App\Models\Time_slot;
use Carbon\Carbon;

class BookingController extends Controller
{
    public function index()
    {
        $booking_types = Booking_type::where('category_id', '=', 1)->get();

        return view('bookings_day_pass', compact('booking_types'));
    }

    public function index2()
    {
        $booking_types = Booking_type::where('category_id', '=', 2)->get();

        return view('bookings_meeting_rooms', compact('booking_types'));
    }

    //
    public function create()
    {
        $bookings = Booking::all();
        $booking_types = Booking_type::where('category_id', '=', 1)->get();
        return view('add_daypass', compact('bookings', 'booking_types'));
    }

    //
    public function create2(Booking_type $booking_type)
    {
        $bookings = Booking::where('bookingtype_id', $booking_type->id)->get();

        $disabledTimeslot = [];

        // $bookedTimeslot = Time_slot::where('bookingtype_id', '=', $booking_type->id)->get();
        $bookedTimeslot = Time_slot::where('bookingtype_id', $booking_type->id)
        ->whereNotNull('booking_id')
        ->get();

        foreach($bookedTimeslot as $time_slot) {

            $booking = $time_slot->booking;

            if(!$booking) {
                continue;
            }

            $booking_date = $booking->booking_date;

            $startBooked = Carbon::parse($time_slot->start_time);
            $endBooked = Carbon::parse($time_slot->end_time);

            $disabledTimeslot[] = [
                'start' => $startBooked->format('H:i'),
                'end' => $endBooked->format('H:i'),
                'booking_date' => $booking_date,
            ];

        }
        
        return view('add_meetingroom', compact('bookings', 'booking_type', 'disabledTimeslot'));
    }

    //
    public function store(Request $request)
    {
        $booking = new Booking();
        $booking->bookingtype_id = $request->bookingtype_id;
        $booking->booking_date = $request->booking_date;
        $booking->total = $request->total;
        $booking->user_id = Auth::id();

        $booking->save();
        return redirect('/bookings_day_pass');

    }

    //
    public function store2(Request $request)
    {
        $booking = new Booking();
        $booking->bookingtype_id = $request->bookingtype_id;
        $booking->booking_date = $request->booking_date;
        
        $start = Carbon::parse($request->start_time);
        $end = Carbon::parse($request->end_time);

        $diffInHours = $start->diffInHours($end);
        $total = $request->total * $diffInHours;

        $booking->total = $total;
        $booking->user_id = Auth::id();
        $booking->save();

        //check if time slots range are already booked 
        $timeSlotOverlap = Time_slot::join('bookings', 'time_slots.booking_id', '=', 'bookings.id')
        ->where('bookings.booking_date', $request->booking_date) // Use booking_date from bookings table
        ->where(function($query) use ($start, $end) {
            $query->where(function($query) use ($start, $end) {
                // Check if new start time overlaps with existing time slots' end times
                $query->where('time_slots.start_time', '<', $end) // New booking starts before the other ends
                      ->where('time_slots.end_time', '>', $start); // New booking ends after the other starts
            });
        })
        ->exists();

        if ($timeSlotOverlap) {
            return redirect()->back()->withErrors(['error' => 'Selected time slot is already booked']);
        }

        $time_slot = new Time_slot();
        $time_slot->booking_id = $booking->id;
        $time_slot->bookingtype_id = $request->bookingtype_id;
        $time_slot->start_time = $request->start_time;
        $time_slot->end_time = $request->end_time;
        $time_slot->availability_status = 0;
        $time_slot->save();

        return redirect('/bookings_meeting_rooms');

    }

    //
    public function delete(Booking $booking)
    {
        if($booking) {

            $time_slot = $booking->timeSlot;

            foreach($booking->timeSlots as $time_slot) {
                $time_slot->availability_status = 1;
                $time_slot->save();
            }

            $booking->delete();
        }

        return redirect('/mybookings');
    }

    //
    public function show() 
    {
        $today = Carbon::now();

        $todayBookings = Booking::with(['user', 'bookingType', 'timeSlots'])
        ->where('booking_date', '=', $today->toDateString())
        ->get();

        return view('/dashboard', compact('todayBookings'));
    }
    
}
