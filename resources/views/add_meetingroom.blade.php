<x-app-layout>

    <div class="container mt-5">
        <h1>Book a Meeting Room</h1>

        <form method="POST" action="/bookings_meeting_rooms">
            @csrf
            <div class="mt-5">
                <label for="">Select Date: </label>
                <input type="date" 
                    name="booking_date" 
                    id="booking_date" 
                    onchange="updateDisabledTimeslots()"
                    min="{{ \Carbon\Carbon::now()->toDateString() }}">
            </div>
            <div class="mt-5">
                <label for="">Start Time: </label>
                 <select name="start_time" id="start_time" onchange="updateEndTimes()">
                    
                @for ($hour = 9; $hour <= 17; $hour++)
                    @php
                        $formattedTime = \Carbon\Carbon::createFromTime($hour, 0);
                        $value = $formattedTime->format('H:i');
                        $display = $formattedTime->format('gA');
                    @endphp
                    <option value="{{ $value }}" class="start-time-option" data-date="{{ $value }}">
                        {{ $display }}
                    </option>
                @endfor
                    
                 </select>
            </div>
            <div class="mt-5">
                <label for="">End Time: </label>
                <select name="end_time" id="end_time">
                @foreach (['10:00', '11:00', '12:00', '13:00', '14:00', '15:00', '16:00', '17:00', '18:00'] as $endTime)
                <option value="{{ $endTime }}" class="end-time-option" data-date="{{ $endTime }}">
                    {{ \Carbon\Carbon::parse($endTime)->format('gA') }}
                </option>
                @endforeach
                 </select>
            </div>
            <div class="mt-5">
                <label for="">Price: {{ $booking_type->price }}</label>

                <input type="hidden" value="{{ $booking_type->id }}" name="bookingtype_id">
                <input type="hidden" value="{{ $booking_type->price }}" name="total">
            </div>
            <button type="submit" class="btn btn-success mt-2">Confirm</button>
        </form>   
    </div>

</x-app-layout>

<script>
    const disabledTimeslots = @json($disabledTimeslot);

    function updateDisabledTimeslots() {
        const selectedDate = document.getElementById('booking_date').value;

        // Enable all options before disabling specific times
        const allStartTimeOptions = document.querySelectorAll('.start-time-option');
        const allEndTimeOptions = document.querySelectorAll('.end-time-option');
        
        allStartTimeOptions.forEach(option => option.disabled = false);
        allEndTimeOptions.forEach(option => option.disabled = false);

        let nextAvailableStartTime = null;

        // Loop through disabled times and disable the matching options for the selected date
        disabledTimeslots.forEach(slot => {
            if (slot.booking_date === selectedDate) {
                const startHour = parseInt(slot.start.split(':')[0]);
                const endHour = parseInt(slot.end.split(':')[0]);

                // Disable all start times that fall within the blocked range
                for (let hour = startHour; hour < endHour; hour++) {
                    const startTimeOptions = document.querySelectorAll('.start-time-option[data-date="' + (hour < 10 ? '0' + hour : hour) + ':00' + '"]');
                    startTimeOptions.forEach(option => option.disabled = true);
                }

                // Disable all end times that fall within the blocked range
                for (let hour = startHour + 1; hour <= endHour; hour++) {
                    const endTimeOptions = document.querySelectorAll('.end-time-option[data-date="' + (hour < 10 ? '0' + hour : hour) + ':00' + '"]');
                    endTimeOptions.forEach(option => option.disabled = true);
                }
            }
        });

        // Automatically select the next available start time if the selected time is disabled
        const startTimeOptions = document.querySelectorAll('.start-time-option');
        startTimeOptions.forEach(option => {
            if (!option.disabled) {
                if (!nextAvailableStartTime) {
                    nextAvailableStartTime = option.value;  // Set the first available start time
                }
            }
        });

        // If there's a next available time, update the start time dropdown
        if (nextAvailableStartTime) {
            document.getElementById('start_time').value = nextAvailableStartTime;
            updateEndTimes(); // Call updateEndTimes when start time is updated
        }
    }

    function updateEndTimes() {
        const startTime = document.getElementById('start_time').value;
        const endTimeOptions = document.querySelectorAll('.end-time-option');

        // Enable all end time options before applying filtering
        endTimeOptions.forEach(option => option.disabled = false);

        // Disable end times that are earlier than or equal to the selected start time
        endTimeOptions.forEach(option => {
            if (parseTime(option.value) <= parseTime(startTime)) {
                option.disabled = true;
            }
        });

        // Automatically select the next valid end time after the selected start time
        const availableEndTimes = Array.from(endTimeOptions).filter(option => !option.disabled);
        if (availableEndTimes.length > 0) {
            document.getElementById('end_time').value = availableEndTimes[0].value;  // Select first available end time
        }
    }

    function parseTime(time) {
        const [hour, minute] = time.split(':').map(Number);
        return hour * 60 + minute;  // Convert time to minutes for comparison
    }

    // Initialize by calling updateDisabledTimeslots to set the correct state
    updateDisabledTimeslots();
</script>