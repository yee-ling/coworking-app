<x-app-layout>

    <div class="container mt-5">
        <h1>Book a Meeting Room</h1>

        <div class="row row-gap-5 justify-content-around my-5">
            <h3>Choose a meeting room type</h3>

            <!-- Choose a meeting room type (link to the specific category_id) -->
            @foreach($booking_types as $booking_type)
            <div class="col-md-6">
                <div class="card text-center border-dark rounded-5">
                    <!-- <img src="..." class="card-img-top" alt="..."> -->
                    <div class="card-body">
                        <h5 class="card-title">{{ $booking_type->space_name }}</h5>
                        <p class="card-text">{{ $booking_type->description }}</p>
                        <p class="card-text">MYR {{ $booking_type->price }}</p>
                        
                        <!-- Button to date and time_slot page -->
                         <a href="/bookings/{{ $booking_type->id }}/time_slots" class="btn btn-primary">Book this!</a>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>

</x-app-layout>