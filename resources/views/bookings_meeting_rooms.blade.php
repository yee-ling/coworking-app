<x-app-layout>

<div class="container mt-5">
    <h2>Booking Page</h2>

    <div class="row row-gap-5 justify-content-around my-5">
            <h3>Select one</h3>

            @foreach($booking_types as $booking_type)
            
            <div class="col-md-6">
                <div class="card text-center border-dark rounded-5">
                    <!-- <img src="..." class="card-img-top" alt="..."> -->
                    <div class="card-body">
                        <h5 class="card-title">{{ $booking_type->space_name }}</h5>
                        <p class="card-text">{{ $booking_type->description }}</p>
                        <p class="card-text">MYR {{ $booking_type->price }} per hour</p>
                        
                        <!-- Button to date and time_slot page -->
                         <a href="/bookings_meeting_rooms/create/{{ $booking_type->id }}" class="btn btn-primary">Book this!</a>
                    </div>
                </div>
            </div>
            
            @endforeach
        </div>
</div>

</x-app-layout>