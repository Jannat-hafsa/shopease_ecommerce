@extends('admin.dashboard')
@section('pages')
    <div class="p-8 overflow-y-auto">
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
                    <div class="bg-white p-6 rounded-xl shadow-sm border-l-4 border-green-500">
                        <p class="text-sm text-gray-500 uppercase font-bold">Total Sales</p>
                        <h3 class="text-2xl font-bold">$24,500</h3>
                    </div>
                    <div class="bg-white p-6 rounded-xl shadow-sm border-l-4 border-blue-500">
                        <p class="text-sm text-gray-500 uppercase font-bold">Active Vendors</p>
                        <h3 class="text-2xl font-bold">120</h3>
                    </div>
                    <div class="bg-white p-6 rounded-xl shadow-sm border-l-4 border-yellow-500">
                        <p class="text-sm text-gray-500 uppercase font-bold">New Orders</p>
                        <h3 class="text-2xl font-bold">45</h3>
                    </div>
                    <div class="bg-white p-6 rounded-xl shadow-sm border-l-4 border-red-500">
                        <p class="text-sm text-gray-500 uppercase font-bold">Total Products</p>
                        <h3 class="text-2xl font-bold">1,240</h3>
                    </div>
                </div>

                <div class="bg-white rounded-xl shadow-sm overflow-hidden">
                    <div class="p-6 border-b border-gray-100 flex justify-between items-center">
                        <h3 class="font-bold text-gray-700">Recent Orders</h3>
                        <button class="text-green-600 hover:underline text-sm font-semibold">View All</button>
                    </div>
                    <table class="w-full text-left">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-xs font-bold text-gray-500 uppercase">Order ID</th>
                                <th class="px-6 py-3 text-xs font-bold text-gray-500 uppercase">Customer</th>
                                <th class="px-6 py-3 text-xs font-bold text-gray-500 uppercase">Status</th>
                                <th class="px-6 py-3 text-xs font-bold text-gray-500 uppercase">Amount</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            <tr>
                                <td class="px-6 py-4">#8821</td>
                                <td class="px-6 py-4">Sabbir Ahmed</td>
                                <td class="px-6 py-4"><span class="bg-green-100 text-green-700 px-2 py-1 rounded-full text-xs">Delivered</span></td>
                                <td class="px-6 py-4">$120.00</td>
                            </tr>
                            <tr>
                                <td class="px-6 py-4">#8822</td>
                                <td class="px-6 py-4">Rahat Khan</td>
                                <td class="px-6 py-4"><span class="bg-yellow-100 text-yellow-700 px-2 py-1 rounded-full text-xs">Pending</span></td>
                                <td class="px-6 py-4">$85.50</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
@endsection
