@extends('layouts.admin_custom')

@section('content')
    <h1 class="text-3xl font-bold text-[#4A3B32] mb-8">Dashboard Overview</h1>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-10">
        <div class="bg-white p-6 rounded-2xl shadow-lg border-l-8 border-[#FFD166]">
            <p class="text-gray-500">Total Pesanan</p>
            <h3 class="text-4xl font-bold text-[#4A3B32]">{{ $totalOrders }}</h3>
        </div>
        <div class="bg-white p-6 rounded-2xl shadow-lg border-l-8 border-[#6A994E]">
            <p class="text-gray-500">Total Pendapatan</p>
            <h3 class="text-4xl font-bold text-[#4A3B32]">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</h3>
        </div>
        <div class="bg-white p-6 rounded-2xl shadow-lg border-l-8 border-[#BC4749]">
            <p class="text-gray-500">Total Produk</p>
            <h3 class="text-4xl font-bold text-[#4A3B32]">{{ $totalProducts }}</h3>
        </div>
    </div>

    <div class="bg-white rounded-2xl shadow-lg p-6">
        <h3 class="text-xl font-bold text-[#4A3B32] mb-4">Pesanan Terbaru</h3>
        <table class="w-full text-left">
            <thead class="bg-[#8B5E3C] text-[#FFF8E7]">
                <tr>
                    <th class="p-3 rounded-tl-lg">ID</th>
                    <th class="p-3">Pelanggan</th>
                    <th class="p-3">Total</th>
                    <th class="p-3 rounded-tr-lg">Status</th>
                </tr>
            </thead>
            <tbody>
                @foreach($recentOrders as $order)
                <tr class="border-b hover:bg-gray-50">
                    <td class="p-3">#{{ $order->id }}</td>
                    <td class="p-3">{{ $order->user->name ?? 'Guest' }}</td>
                    <td class="p-3 text-[#6A994E] font-bold">Rp {{ number_format($order->total_price) }}</td>
                    <td class="p-3">
                        <span class="px-3 py-1 rounded-full text-xs font-bold bg-gray-200 text-gray-700">
                            {{ ucfirst($order->status) }}
                        </span>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endsection