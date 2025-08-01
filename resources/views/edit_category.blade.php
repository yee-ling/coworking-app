<x-app-layout>

<div class="container mx-auto px-4">
    <h2 class="text-2xl font-bold text-center my-6">Edit Category Page</h2>
    <div class="flex justify-center mt-10">
        <form method="POST" action="/categories/{{ $category->id }}">
            @csrf
            @method('PUT')
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700">Category Name</label>
                <input class="mt-1 block w-full text-gray-700" type="text" name="name" value="{{ $category->name }}">
            </div>
            <button class="btn btn-primary">Update</button>
        </form>
    </div>
</div>

</x-app-layout>