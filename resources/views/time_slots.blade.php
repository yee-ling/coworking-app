<x-app-layout>

<div class="container mt-5">
    <h1>Select Date and Time </h1>
    <h5>Choose a date and time slot</h5>

    <form method="POST" action="">
        @csrf
        <!-- Select Date -->
        <div class="mt-5">
            <label for="">Select Date: </label>
            <input type="date" name="booking_date">
        </div>

        <!-- Select Time Slot -->
         <div class="mt-5">
            <label for="">Select Time: </label>

            <div class="row">

                <div class="col-md-6">
                    <div class="dropdown">
                        <label for="">Start Time</label>
                        <select class="form-select">
                            <option selected>Choose a start time</option>
                            <option value="1">9am</option>
                            <option value="2">10am</option>
                            <option value="3">11am</option>
                        </select>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="dropdown">
                        <label for="">End Time</label>
                        <select class="form-select">
                            <option selected>Choose a start time</option>
                            <option value="1">9am</option>
                            <option value="2">10am</option>
                            <option value="3">11am</option>
                        </select>
                    </div>
                </div>

            </div>
        </div>
        <button type="button" class="btn btn-success mt-2">Confirm</button>
    </form>
</div>

</x-app-layout>