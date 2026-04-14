@extends('layouts.admin_custom')

@section('content')
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-3xl font-bold text-[#4A3B32]">Kelola Produk</h1>
        <a href="{{ route('admin.products.create') }}" class="bg-[#6A994E] hover:bg-[#597F42] text-white px-6 py-2 rounded-full font-bold shadow-lg transition">
            + Tambah Produk
        </a>
    </div>

    <div class="bg-white rounded-2xl shadow-lg overflow-hidden">
        <table class="w-full text-left">
            <thead class="bg-[#4A3B32] text-[#F3DDAE]">
                <tr>
                    <th class="p-4">Foto</th>
                    <th class="p-4">Nama Produk</th>
                    <th class="p-4">Brand</th>
                    <th class="p-4">Harga</th>
                    <th class="p-4 text-center">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                @foreach($products as $product)
                <tr class="hover:bg-gray-50 transition">
                    <td class="p-4">
                        <img src="{{ asset('assets/images/' . $product->image_url) }}" class="w-16 h-16 object-cover rounded-lg border border-gray-300">
                    </td>
                    <td class="p-4">
                        <div class="font-bold text-[#4A3B32]">{{ $product->name }}</div>
                        <div class="text-xs text-gray-500">{{ $product->variant }}</div>
                    </td>
                    <td class="p-4 text-sm">{{ $product->brand->name ?? '-' }}</td>
                    <td class="p-4 font-mono text-[#6A994E] font-bold">Rp {{ number_format($product->price) }}</td>
                    <td class="p-4 text-center">
                        <div class="flex justify-center gap-2">
                            <a href="{{ route('admin.products.edit', $product->id) }}" class="bg-[#FFD166] text-[#4A3B32] px-3 py-1 rounded-lg text-sm font-bold shadow hover:bg-[#E5C15C]">Edit</a>
                            <form action="{{ route('admin.products.destroy', $product->id) }}" method="POST" onsubmit="return confirm('Hapus produk ini?');">
                                @csrf @method('DELETE')
                                <button class="bg-[#BC4749] text-white px-3 py-1 rounded-lg text-sm font-bold shadow hover:bg-[#A33638]">Hapus</button>
                            </form>
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    <div class="mt-4">{{ $products->links() }}</div>
@endsection