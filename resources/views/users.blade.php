<x-app-layout>
<div class="container mt-5">
    <h2>All Members</h2>

    <!-- Back to Dashboard -->
    <a class="btn btn-info" href="/dashboard">Go back to Dashboard</a>

    <table class="table mt-5">
        <thead>
            <tr>
                <th scope="col">ID</th>
                <th scope="col">Name</th>
                <th scope="col">Bookings</th>
                <th scope="col">Action</th>
            </tr>
        </thead>
        <tbody>
            @foreach($users as $user)
            <tr>
                <th scope="row">{{ $user->id }}</th>
                <td>{{ $user->name }}</td>
                
                <td> 
                    <button type="button" class="btn btn-warning" data-bs-toggle="modal" data-bs-target="#{{ $user->id }}">
                        View
                    </button>
                </td>

                <td class="d-flex column-gap-2">
                    <form method="POST" action="/users/{{ $user->id }}">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-danger">Delete</button>
                    </form>
                </td>
            </tr>

            <!-- Modal -->
            <div class="modal fade" id="{{ $user->id }}" tabindex="-1">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h1 class="modal-title fs-5" id="exampleModalLabel">{{ $user->name }}'s Bookings</h1>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            @if(!count($user->bookings))
                                <h3>{{ $user->name }} has no bookings</h3>
                            @else
                                @foreach($user->bookings as $booking)
                                    @if($booking->bookingtype_id == 1)
                                    <div class="card mt-3">
                                        <h5 class="card-header bg-warning">{{ $booking->booking_date }}</h5>
                                        <div class="card-body bg-warning-subtle">
                                            <div>
                                                <h4>{{ $booking->bookingType->space_name }}</h4>
                                                <h4>{{ $booking->bookingType->location }}</h4>
                                                <h4>{{ $booking->bookingType->description }}</h4>
                                            </div>
                                        </div>
                                    </div>
                                    @else
                                    <div class="card mt-3">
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
                                    </div>
                                    @endif
                                @endforeach
                            @endif
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
        </tbody>
    </table>
</div>
</x-app-layout>