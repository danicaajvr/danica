@extends('layouts.admin_custom')

@section('content')
    <h1 class="text-2xl font-bold text-[#4A3B32] mb-6">Tambah Produk Baru</h1>

    <div class="bg-white p-8 rounded-2xl shadow-lg max-w-2xl border border-[#F3DDAE]">
        <form action="{{ route('admin.products.store') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
            @csrf
            
            <div>
                <label class="block text-sm font-bold text-[#4A3B32] mb-1">Nama Produk</label>
                <input type="text" name="name" class="w-full border-2 border-gray-200 p-2 rounded-xl focus:border-[#FFD166] outline-none" required>
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-bold text-[#4A3B32] mb-1">Brand</label>
                    <select name="brand_id" class="w-full border-2 border-gray-200 p-2 rounded-xl" required>
                        @foreach($brands as $brand)
                            <option value="{{ $brand->id }}">{{ $brand->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-bold text-[#4A3B32] mb-1">Varian Rasa</label>
                    <input type="text" name="variant" class="w-full border-2 border-gray-200 p-2 rounded-xl" required>
                </div>
            </div>

            <div>
                <label class="block text-sm font-bold text-[#4A3B32] mb-1">Harga (Rp)</label>
                <input type="number" name="price" class="w-full border-2 border-gray-200 p-2 rounded-xl" required>
            </div>

            <div>
                <label class="block text-sm font-bold text-[#4A3B32] mb-1">Foto Produk</label>
                <input type="file" name="image_url" class="w-full border-2 border-gray-200 p-2 rounded-xl" required>
            </div>

            <div class="pt-4 flex gap-3">
                <button class="bg-[#6A994E] text-white px-6 py-2 rounded-lg font-bold shadow">Simpan</button>
                <a href="{{ route('admin.products') }}" class="bg-gray-300 text-gray-700 px-6 py-2 rounded-lg font-bold">Batal</a>
            </div>
        </form>
    </div>
@endsection