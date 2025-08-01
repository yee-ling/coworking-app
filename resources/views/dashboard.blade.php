<x-app-layout>
    @if(Auth::check() && Auth::user()->isAdmin == 1)
    <div class="container mt-5">

        <!-- Today's Bookings -->
        <div class="text-center my-5">
        @if($todayBookings->isEmpty())
            <h4>No bookings for today.</h4>
        @else
            <h4>Today's bookings:</h4>

            <div class="row gap-5 mt-5">
                @foreach($todayBookings as $booking)
                    @if($booking->bookingtype_id == 1)
                    <div class="card" style="width: 18rem;">
                        <div class="card-header">
                            {{ $booking->user->name }}
                        </div>
                        <ul class="list-group list-group-flush">
                            <li class="list-group-item">{{ $booking->bookingType->space_name }}</li>
                            <li class="list-group-item">{{ $booking->bookingType->location }}</li>
                        </ul>
                    </div>
                    @else
                    <div class="card" style="width: 18rem;">
                        <div class="card-header">
                            {{ $booking->user->name }}
                        </div>
                        <ul class="list-group list-group-flush">
                            <li class="list-group-item">{{ $booking->bookingType->space_name }}</li>
                            @foreach($booking->timeSlots as $timeSlot)
                            <li class="list-group-item">{{ \Carbon\Carbon::parse($timeSlot->start_time)->format('gA') }} - {{ \Carbon\Carbon::parse($timeSlot->end_time)->format('gA') }}</li>
                            @endforeach
                            <li class="list-group-item">{{ $booking->bookingType->location }}</li>
                        </ul>
                    </div>
                    @endif
                @endforeach
            </div>
        @endif
        </div>


        <!-- Categories -->
        <div class="card mb-5">
                <h5 class="card-header bg-warning">Categories</h5>
            <div class="card-body bg-warning-subtle">
                <h5 class="card-title pb-2">Manage and organize different types of coworking services (e.g., Day Pass, Meeting Room).</h5>
                <a href="/categories" class="btn btn-primary">Show all</a>
            </div>
        </div>

        <!-- Booking Types -->
        <div class="card mb-5">
                <h5 class="card-header bg-warning">Booking Types</h5>
            <div class="card-body bg-warning-subtle">
                <h5 class="card-title pb-2">Control the various workspace options available for members (e.g., Hot Desk, Discussion Room, Board Room).</h5>
                <a href="/bookingtypes" class="btn btn-primary">Show all</a>
            </div>
        </div>

        <!-- Users -->
        <div class="card mb-5">
                <h5 class="card-header bg-warning">All Members</h5>
            <div class="card-body bg-warning-subtle">
                <h5 class="card-title pb-2">Oversee the user base of the coworking space. View members and their booking details, or remove members who no longer require access to the space.</h5>
                <a href="/users" class="btn btn-primary">Show all</a>
            </div>
        </div>

    </div>
    @endif
</x-app-layout>

