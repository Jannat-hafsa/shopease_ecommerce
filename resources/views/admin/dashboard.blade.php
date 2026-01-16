
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body class="bg-gray-100 font-sans">

    <div class="flex h-screen ">
        <aside class="w-64 bg-slate-900 text-white flex-shrink-0 hidden md:flex flex-col">
            <div class="p-6 text-2xl font-bold border-b border-slate-700">
                <span class="text-green-500">Multi</span>Shop
            </div>
            <nav class="flex-1 p-4 space-y-2">
                <a href="{{ route('dash') }}" class="block py-2.5 px-4 rounded transition duration-200 bg-green-600">
                    <i class="fa-solid fa-gauge mr-2"></i> Dashboard
                </a>
                <a href="{{ route('product') }}" class="block py-2.5 px-4 rounded transition duration-200 hover:bg-slate-700">
                    <i class="fa-solid fa-box mr-2"></i> Products
                </a>
                <a href="#" class="block py-2.5 px-4 rounded transition duration-200 hover:bg-slate-700">
                    <i class="fa-solid fa-users mr-2"></i> Vendors
                </a>
                <a href="{{ route('admin.orders.index') }}" class="block py-2.5 px-4 rounded transition duration-200 hover:bg-slate-700">
                    <i class="fa-solid fa-cart-shopping mr-2"></i> Orders
                </a>
                <a href="#" class="block py-2.5 px-4 rounded transition duration-200 hover:bg-slate-700">
                    <i class="fa-solid fa-chart-line mr-2"></i> Reports
                </a>
                <a href="#" class="block py-2.5 px-4 rounded transition duration-200 hover:bg-slate-700 mt-10">
                    <i class="fa-solid fa-gear mr-2"></i> Settings
                </a>
            </nav>
        </aside>
<main class="flex-1 flex flex-col  ">
  <header class="bg-white shadow-sm py-4 px-8 flex justify-between items-center">
                <h2 class="text-xl font-semibold text-gray-800">Overview</h2>
                <div class="flex items-center space-x-4">
                    <span class="text-gray-600">Welcome, <strong>Admin</strong></span>
                    <img src="https://ui-avatars.com/api/?name=Admin" class="w-10 h-10 rounded-full border">
                </div>
            </header>


@yield('pages')
        </main>



    </div>

</body>
</html>
