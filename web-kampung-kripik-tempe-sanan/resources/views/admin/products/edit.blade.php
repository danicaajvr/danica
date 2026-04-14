@extends('layouts.admin_custom')

@section('content')
    <h1 class="text-2xl font-bold text-[#4A3B32] mb-6">Edit Produk</h1>

    <div class="bg-white p-8 rounded-2xl shadow-lg max-w-2xl border border-[#F3DDAE]">
        
        <form action="{{ route('admin.products.update', $product->id) }}" method="POST" enctype="multipart/form-data" class="space-y-4">
            @csrf
            @method('PUT')
            
            <div>
                <label class="block text-sm font-bold text-[#4A3B32] mb-1">Nama Produk</label>
                <input type="text" name="name" value="{{ $product->name }}" class="w-full border-2 border-gray-200 p-2 rounded-xl focus:border-[#FFD166] outline-none" required>
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-bold text-[#4A3B32] mb-1">Brand</label>
                    <select name="brand_id" class="w-full border-2 border-gray-200 p-2 rounded-xl focus:border-[#FFD166] outline-none" required>
                        @foreach($brands as $brand)
                            <option value="{{ $brand->id }}" {{ $product->brand_id == $brand->id ? 'selected' : '' }}>
                                {{ $brand->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-bold text-[#4A3B32] mb-1">Varian Rasa</label>
                    <input type="text" name="variant" value="{{ $product->variant }}" class="w-full border-2 border-gray-200 p-2 rounded-xl focus:border-[#FFD166] outline-none" required>
                </div>
            </div>

            <div>
                <label class="block text-sm font-bold text-[#4A3B32] mb-1">Harga (Rp)</label>
                <input type="number" name="price" value="{{ $product->price }}" class="w-full border-2 border-gray-200 p-2 rounded-xl focus:border-[#FFD166] outline-none" required>
            </div>

            <div>
                <label class="block text-sm font-bold text-[#4A3B32] mb-1">Foto Produk (Opsional)</label>
                
                @if($product->image_url)
                    <div class="mb-2">
                        <p class="text-xs text-gray-500 mb-1">Foto saat ini:</p>
                        <img src="{{ asset('assets/images/' . $product->image_url) }}" alt="Foto Produk" class="w-24 h-24 object-cover rounded-lg border border-gray-300">
                    </div>
                @endif

                <input type="file" name="image_url" class="w-full border-2 border-gray-200 p-2 rounded-xl focus:border-[#FFD166] outline-none">
                <p class="text-xs text-gray-400 mt-1">*Biarkan kosong jika tidak ingin mengubah foto.</p>
            </div>

            <div class="pt-4 flex gap-3">
                <button type="submit" class="bg-[#6A994E] hover:bg-[#597F42] text-white px-6 py-2 rounded-lg font-bold shadow transition">
                    Update Produk
                </button>
                <a href="{{ route('admin.products') }}" class="bg-gray-300 hover:bg-gray-400 text-gray-700 px-6 py-2 rounded-lg font-bold transition">
                    Batal
                </a>
            </div>
        </form>
    </div>
@endsection