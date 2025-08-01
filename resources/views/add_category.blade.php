<x-app-layout>
    <div class="container">
        <div class="w-8/12 bg-gray-600 p-6 rounded shadow-md">
            <h4>Categories</h4>
            <p class="mb-4">Add a new category to the booking_type</p>

        <form method="POST" action="/categories">
            @csrf
            <input type="text" name="name">
            <button class="btn btn-success">Add</button>
        </form>

        </div>
    </div>
</x-app-layout>