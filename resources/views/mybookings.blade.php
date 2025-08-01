<x-app-layout>

    <div class="container mt-5">
        <h2>Welcome {{ $user->name }} !</h2>

        <div class="row justify-content-center">
            <div class="col-8">
                <!-- Display Active Bookings -->
                @if(!count($user->bookings))
                    <h3>You haven't created any bookings</h3>
                @else
                    @foreach($user->bookings as $booking)
                        @if($booking->bookingtype_id == 1)
                            @if($booking->booking_date < now()->toDateString())
                            <div class="card mt-5">
                                <h5 class="card-header bg-warning">{{ $booking->booking_date }}</h5>
                                <div class="card-body bg-warning-subtle">
                                    <div>
                                        <h4>{{ $booking->bookingType->space_name }}</h4>
                                        <h4>{{ $booking->bookingType->location }}</h4>
                                        <h4>{{ $booking->bookingType->description }}</h4>
                                    </div>
                                </div>
                                <!-- Cancel Booking -->
                                <form method="POST" action="/bookings/{{ $booking->id }}">
                                    @csrf
                                    @method('DELETE')
                                    <button type="button" class="btn btn-danger rounded-top-0 w-100" disabled>Past Booking</button>
                                </form>
                            </div>
                            @else
                            <div class="card mt-5">
                                <h5 class="card-header bg-warning">{{ $booking->booking_date }}</h5>
                                <div class="card-body bg-warning-subtle">
                                    <div>
                                        <h4>{{ $booking->bookingType->space_name }}</h4>
                                        <h4>{{ $booking->bookingType->location }}</h4>
                                        <h4>{{ $booking->bookingType->description }}</h4>
                                    </div>
                                </div>
                                <!-- Cancel Booking -->
                                <form method="POST" action="/bookings/{{ $booking->id }}">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger rounded-top-0 w-100">Cancel Booking</button>
                                </form>
                            </div>
                            @endif
                        @else
                            @if($booking->booking_date < now()->toDateString())
                            <div class="card mt-5">
                                <h5 class="card-header bg-warning">{{ $booking->booking_date }}</h5>
                                <div class="card-body bg-warning-subtle">
                                    <div>
                                        <h4>{{ $booking->bookingType->space_name }}</h4>

                                        @foreach($booking->timeSlots as $timeSlot)
                                        <h4>{{ \Carbon\Carbon::parse($timeSlot->start_time)->format('gA') }} - {{ \Carbon\Carbon::parse($timeSlot->end_time)->format('gA') }}</h4>
                                        @endforeach

                                        <h4>{{ $booking->bookingType->location }}</h4>
                                        <h4>{{ $booking->bookingType->description }}</h4>
                                    </div>
                                </div>

                                <!-- Cancel Booking -->
                                <form method="POST" action="/bookings/{{ $booking->id }}">
                                    @csrf
                                    @method('DELETE')
                                    <button type="button" class="btn btn-danger rounded-top-0 w-100" disabled>Past Booking</button>        
                                </form>
                            </div>
                            @else
                                <div class="card mt-5">
                                    <h5 class="card-header bg-warning">{{ $booking->booking_date }}</h5>
                                    <div class="card-body bg-warning-subtle">
                                        <div>
                                            <h4>{{ $booking->bookingType->space_name }}</h4>

                                            @foreach($booking->timeSlots as $timeSlot)
                                            <h4>{{ \Carbon\Carbon::parse($timeSlot->start_time)->format('gA') }} - {{ \Carbon\Carbon::parse($timeSlot->end_time)->format('gA') }}</h4>
                                            @endforeach

                                            <h4>{{ $booking->bookingType->location }}</h4>
                                            <h4>{{ $booking->bookingType->description }}</h4>
                                        </div>
                                    </div>

                                    <!-- Cancel Booking -->
                                    <form method="POST" action="/bookings/{{ $booking->id }}">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger rounded-top-0 w-100">Cancel Booking</button>        
                                    </form>
                                </div>
                            @endif
                        @endif
                    @endforeach
                @endif

                <!-- Display Cancelled Bookings -->
                @if($cancelledBookings->isNotEmpty())
                    <div class="mt-5">
                        <h3>Cancelled Bookings</h3>
                        <div>
                            @foreach($cancelledBookings as $cancelledBooking)
                            @if($cancelledBooking->bookingType->id == 1)
                            <div class="card mt-3 bg-light">
                                <h5 class="card-header text-white bg-dark">{{ $cancelledBooking->booking_date }} (Cancelled)</h5>
                                <div class="card-body">
                                    <h4>{{ $cancelledBooking->bookingType->space_name }}</h4>
                                    <h4>{{ $cancelledBooking->bookingType->location }}</h4>
                                    <h4>{{ $cancelledBooking->bookingType->description }}</h4>
                                    <p><strong>Cancelled On:</strong> {{ $cancelledBooking->deleted_at->format('d M Y') }}</p>
                                </div>
                            </div>
                            @else
                            <div class="card mt-3 bg-light">
                                <h5 class="card-header text-white bg-dark">{{ $cancelledBooking->booking_date }} (Cancelled)</h5>
                                <div class="card-body">
                                    <h4>{{ $cancelledBooking->bookingType->space_name }}</h4>

                                    @foreach($cancelledBooking->timeSlots as $timeSlot)
                                    <h4>{{ \Carbon\Carbon::parse($timeSlot->start_time)->format('gA') }} - {{ \Carbon\Carbon::parse($timeSlot->end_time)->format('gA') }}</h4>
                                    @endforeach
                                    
                                    <h4>{{ $cancelledBooking->bookingType->location }}</h4>
                                    <h4>{{ $cancelledBooking->bookingType->description }}</h4>
                                    <p><strong>Cancelled On:</strong> {{ $cancelledBooking->deleted_at->format('d M Y') }}</p>
                                </div>
                            </div>
                            @endif
                            @endforeach
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>

</x-app-layout>


