@extends('admin.dashboard')
@section('pages')

<body class="bg-gray-100">

<div class="w-9/12 mx-auto mt-10 bg-white p-6 rounded shadow">

    <h2 class="text-2xl font-bold mb-4 text-center">Add New Product</h2>

    @if(session('success'))
        <p class="text-green-600 mb-4">{{ session('success') }}</p>
    @endif

    <form action="{{ route('products.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <!-- Title -->
        <div class="mb-4">
            <label class="block mb-1">Title</label>
            <input type="text" name="title" class="w-full border px-3 py-2 rounded" required>
        </div>

        <!-- Description -->
        <div class="mb-4">
            <label class="block mb-1">Description</label>
            <textarea name="description" class="w-full border px-3 py-2 rounded"></textarea>
        </div>

        <!-- Price -->
        <div class="mb-4">
            <label class="block mb-1">Price</label>
            <input type="number" name="price" class="w-full border px-3 py-2 rounded" required>
        </div>

        <!-- Discount Price -->
        <div class="mb-4">
            <label class="block mb-1">Discount Price</label>
            <input type="number" name="discount_price" class="w-full border px-3 py-2 rounded">
        </div>

        <!-- Image Upload -->
        <div class="mb-4">
            <label class="block mb-1">Product Image</label>
            <input type="file" name="image" class="w-full border px-3 py-2 rounded" accept="image/*">
        </div>

        <!-- Stock -->
        <div class="mb-4">
            <label class="block mb-1">Stock</label>
            <input type="number" name="stock" class="w-full border px-3 py-2 rounded">
        </div>

        <!-- Category (Static Dropdown) -->
        <div class="mb-4">
            <label class="block mb-1">Category</label>
            <select name="category_id" class="w-full border px-3 py-2 rounded" required>
                <option value="">-- Select Category --</option>
                <option value="Electronics">Electronics</option>
                <option value="Clothing">Clothing</option>
                <option value="Books">Books</option>
                <option value="Home & Kitchen">Home & Kitchen</option>
                <option value="Sports">Sports</option>
            </select>
        </div>

        <!-- Status -->
        <div class="mb-4">
            <label class="block mb-1">Status</label>
            <select name="status" class="w-full border px-3 py-2 rounded">
                <option value="1">Active</option>
                <option value="0">Inactive</option>
            </select>
        </div>

        <button class="w-full bg-green-600 text-white py-2 rounded hover:bg-green-700">
            Add Product
        </button>
    </form>
</div>


</body>

@endsection
