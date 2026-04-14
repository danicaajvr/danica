@extends('layouts.admin_custom')

@section('content')
    <h1 class="text-3xl font-bold text-[#4A3B32] mb-6">Manajemen Pesanan</h1>

    <div class="space-y-6">
        @foreach($orders as $order)
        <div class="bg-white p-6 rounded-2xl shadow-md border border-[#F3DDAE] hover:shadow-xl transition">
            <div class="flex justify-between items-start border-b pb-4 mb-4">
                <div>
                    <h3 class="text-lg font-bold text-[#4A3B32]">Order #{{ $order->id }}</h3>
                    <p class="text-sm text-gray-500">{{ $order->user->name ?? 'Guest' }} - {{ $order->created_at->format('d M Y') }}</p>
                </div>
                
                <form action="{{ route('admin.orders.status', $order->id) }}" method="POST">
                    @csrf @method('PATCH')
                    <select name="status" onchange="this.form.submit()" class="border-2 border-[#FFD166] rounded-lg px-3 py-1 font-bold cursor-pointer bg-[#FFF8E7] text-[#4A3B32]">
                        <option value="pending" {{ $order->status == 'pending' ? 'selected' : '' }}>🕒 Pending</option>
                        <option value="shipped" {{ $order->status == 'shipped' ? 'selected' : '' }}>🚚 Dikirim</option>
                        <option value="completed" {{ $order->status == 'completed' ? 'selected' : '' }}>✅ Selesai</option>
                        <option value="cancelled" {{ $order->status == 'cancelled' ? 'selected' : '' }}>❌ Batal</option>
                    </select>
                </form>
            </div>

            <ul class="bg-[#FFF8E7]/50 p-4 rounded-xl space-y-2">
                @foreach($order->items as $item)
                <li class="flex justify-between text-sm">
                    <span class="text-[#4A3B32] font-medium">{{ $item->product->name }} ({{ $item->product->variant }}) x {{ $item->quantity }}</span>
                    <span class="font-mono font-bold">Rp {{ number_format($item->price * $item->quantity) }}</span>
                </li>
                @endforeach
            </ul>
            
            <div class="mt-4 text-right">
                <span class="text-gray-500">Total:</span>
                <span class="text-xl font-bold text-[#6A994E] ml-2">Rp {{ number_format($order->total_price) }}</span>
            </div>
        </div>
        @endforeach
    </div>
    <div class="mt-6">{{ $orders->links() }}</div>
@endsection