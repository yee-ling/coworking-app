<x-app-layout>

    <div class="container mt-5">
        <h1>Book a Day Pass</h1>

        <form method="POST" action="/bookings_day_pass">
            @csrf
            <div class="mt-5">
                <label for="">Select Date: </label>
                <input type="date" name="booking_date" min="{{ \Carbon\Carbon::now()->toDateString() }}">
            </div>
            <div class="mt-5">
                <label for="">Total: </label>
                <select name="total">
                @foreach($booking_types as $booking_type)
                    <option value="{{ $booking_type->price }}">
                        {{ $booking_type->price }}
                    </option>
                @endforeach
                </select>
                <input type="hidden" value="{{ $booking_type->id }}" name="bookingtype_id">
            </div>
            <button type="submit" class="btn btn-success mt-5">Confirm</button>
        </form>
            
    </div>

</x-app-layout>