<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Booking_type;
use App\Models\Category;
// use Illuminate\Support\Facades\Auth;
// use Illuminate\Support\Facades\Storage;


class BookingTypeController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $booking_types = Booking_type::all();
        $categories = Category::all();
        return view('bookingtypes', compact('booking_types', 'categories'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $categories = Category::all(); //Get all categories 
        return view('add_bookingtype', compact('categories'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $booking_type = new Booking_type();
        $booking_type->space_name = $request->space_name;
        $booking_type->location = $request->location;
        $booking_type->description = $request->description;
        $booking_type->price = $request->price;
        $booking_type->category_id = $request->category_id;

        $booking_type->save();
        return redirect('/bookingtypes');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Booking_type $booking_type)
    {
        // return view('edit_bookingtype', compact('booking_type'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Booking_type $booking_type)
    {
        $booking_type->space_name = $request->space_name;
        $booking_type->location = $request->location;
        $booking_type->description = $request->description;
        $booking_type->price = $request->price;
        $booking_type->category_id = $request->category_id;

        $booking_type->save();
        return redirect('/bookingtypes');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Booking_type $booking_type)
    {
        $booking_type->delete();
        return redirect('/bookingtypes');
    }
}
