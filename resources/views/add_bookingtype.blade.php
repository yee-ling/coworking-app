<x-app-layout>

<div class="container mt-5 bg-dark-subtle p-5">
    <h4 class="mb-5">Add Booking Type</h4>
    <form method="POST" action="/bookingtypes">
        @csrf

        <div class="mb-3">
            <label class="form-label mb-3">Space Name</label>
            <input class="form-control border border-dark" type="text" name="space_name">
        </div>

        <div class="mb-3">
            <label class="form-label mb-3">Location</label>
            <input class="form-control border border-dark" type="text" name="location">
        </div>

        <div class="mb-3">
            <label class="form-label mb-3">Description</label>
            <input class="form-control border border-dark" type="text" name="description">
        </div>

        <div class="mb-3">
            <label class="form-label mb-3">Price</label>

            <div class="input-group mb-3">
                <span class="input-group-text border border-dark">$</span>
                <input class="form-control border border-dark" type="number" name="price">
            </div>
        </div>

        <div class="mb-3">
            <label class="form-label mb-3">Category</label>
            <select class="form-select" name="category_id">
                @foreach($categories as $category)
                <option value="{{ $category->id }}">{{ $category->name }}</option>
                @endforeach
            </select>
        </div>
        
        <button type="submit" class="btn btn-primary">Submit</button>
</form>
</div>

</x-app-layout>