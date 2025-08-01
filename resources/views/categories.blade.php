<x-app-layout>

    <div class="container mt-5">
        <h2>All Categories</h2>

        <!-- Back to Dashboard -->
        <a class="btn btn-info" href="/dashboard">Go back to Dashboard</a>

        <!-- Add new Category -->
        <div class="my-5">
        <a href="/categories/create" class="btn btn-warning">Add a new category</a>
        </div>

        <!-- Display Category -->
         <table class="table mt-5">
            <thead>
                <tr>
                    <th scope="col">ID</th>
                    <th scope="col">Name</th>
                    <th scope="col">Action</th>
                </tr>
            </thead>
            <tbody>
                @foreach($categories as $category)
                <tr>
                    <th scope="row">{{ $category->id }}</th>
                    <td>{{ $category->name }}</td>
                    <td class="d-flex column-gap-2">
                        <!-- Go to Edit Category Page -->
                        <a class="btn btn-warning" href="/categories/{{ $category->id }}/edit">Edit</a>
                        <!-- Delete $category->id -->
                        <form method="POST" action="/categories/{{ $category->id }}">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-danger">Delete</button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
         </table>
    </div>

</x-app-layout>