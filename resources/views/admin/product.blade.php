
@extends('admin.dashboard')
@section('pages')
<body class="bg-gray-50  p-6 md:p-12"><br><br><br>
    <div class=" w-11/12 mx-auto">
        <div class="flex justify-between items-center mb-8">
            <div>
                <h1 class="text-2xl font-bold text-gray-800">Products</h1>
                <p class="text-gray-500 text-sm">Manage your store products here.</p>
            </div>
        <div class="flex gap-2">
            <a href="{{ route('products.create') }}" class="bg-green-600 hover:bg-green-700 text-white px-5 py-2.5 rounded-lg font-medium transition flex items-center shadow-md">
                <i class="fa-solid fa-plus mr-2"></i> Add New Product
            </a>
            <a href="{{ route('admin.products') }}" class="bg-green-600 hover:bg-green-700 text-white px-5 py-2.5 rounded-lg font-medium transition flex items-center shadow-md">
                  View Product</a>
            </div>
        </div>


@yield('item')


</body>
@endsection
