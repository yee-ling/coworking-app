<x-app-layout>

    <div class="container mt-5">

        <h2>All Booking Types</h2>

        <!-- Back to Dashboard -->
        <a class="btn btn-info" href="/dashboard">Go back to Dashboard</a>

        <!-- Add new Booking Type -->
        <div class="my-5">
        <a href="/bookingtypes/create" class="btn btn-warning">Add a new Booking Type</a>
        </div>

        <ul>
            <div class="row gap-5">
                @foreach($booking_types as $booking_type)

                <div class="card" style="width: 18rem;">
                    <div class="card-body">
                    <h5 class="card-title">{{ $booking_type->space_name }}</h5>
                    <p class="card-text">{{ $booking_type->description }}</p>
                    </div>

                    <ul class="list-group list-group-flush">
                        <li class="list-group-item">Location: {{ $booking_type->location }}</li>
                        <li class="list-group-item">Price: MYR {{ $booking_type->price }}</li>
                        <li class="list-group-item">Category: {{ $booking_type->category->name }}</li>
                    </ul>

                    <div class="card-body d-flex column-gap-2">
                        <!-- Button trigger modal -->
                        <button type="button" class="btn btn-warning" data-bs-toggle="modal" data-bs-target="#{{ $booking_type->id }}">
                        Edit
                        </button>

                        <!-- Modal -->
                        <div class="modal fade" id="{{ $booking_type->id }}" tabindex="-1">
                            <div class="modal-dialog">
                                <div class="modal-content">

                                    <div class="modal-header">
                                        <h1 class="modal-title fs-5" id="exampleModalLabel">Edit {{ $booking_type->space_name }}</h1>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                    </div>

                                    <div class="modal-body">
                                        <form method="POST" action="/bookingtypes/{{ $booking_type->id }}">
                                            @csrf
                                            @method('PUT')
                                            <div class="mb-3">
                                                <label class="form-label mb-3">Space Name</label>
                                                <input class="form-control border border-dark" type="text" name="space_name" value="{{ $booking_type->space_name }}">
                                            </div>

                                            <div class="mb-3">
                                                <label class="form-label mb-3">Location</label>
                                                <input class="form-control border border-dark" type="text" name="location" value="{{ $booking_type->location }}">
                                            </div>

                                            <div class="mb-3">
                                                <label class="form-label mb-3">Description</label>
                                                <input class="form-control border border-dark" type="text" name="description" value="{{ $booking_type->description }}">
                                            </div>

                                            <div class="mb-3">
                                                <label class="form-label mb-3">Price</label>

                                                <div class="input-group mb-3">
                                                    <span class="input-group-text border border-dark">$</span>
                                                    <input class="form-control border border-dark" type="number" name="price" value="{{ $booking_type->price }}">
                                                </div>
                                            </div>

                                            <div class="mb-3">
                                                <label class="form-label mb-3">Category</label>
                                                
                                                <select class="form-select" name="category_id">
                                                    @foreach($categories as $category)
                                                    <option value="{{ $category->id }}" 
                                                    {{$booking_type->category_id == $category->id ? "selected" : null}}
                                                    >{{ $category->name }}</option>
                                                    @endforeach
                                                </select>
                                            </div>
                                            
                                            <button type="submit" class="btn btn-primary">Save changes</button>
                                        </form>
                                    </div>

                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Delete $booking_type->id -->
                        <form method="POST" action="/bookingtypes/{{ $booking_type->id }}">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-danger">Delete</button>
                        </form>
                    </div>
                </div>

                @endforeach
            </div>
        </ul>

    </div>

</x-app-layout>