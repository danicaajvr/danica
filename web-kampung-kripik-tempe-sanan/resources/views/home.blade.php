<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Beranda - Kampung Kripik Tempe Sanan</title>
    
    <script src="https://cdn.tailwindcss.com"></script>
    
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">
    
    <style>
        .font-playfair { font-family: 'Playfair Display', serif; }
        .font-poppins { font-family: 'Poppins', sans-serif; }
        html { scroll-behavior: smooth; }
    </style>
</head>

<body class="bg-[#FFF8E7] font-poppins text-[#4A3B32]">

    <nav class="fixed top-0 left-0 w-full bg-[#8B5E3C] shadow-md z-50">
        <div class="w-full px-6 md:px-12 py-2 flex flex-col md:flex-row justify-between items-center gap-2">
            
            <a href="{{ route('home') }}">
                <h1 class="font-playfair font-bold tracking-widest uppercase text-xl md:text-xl leading-none text-center text-[#FFF8E7]">
                KAMPUNG KRIPIK<br>
                TEMPE SANAN
                </h1>
            </a>

            <div class="flex flex-wrap justify-center items-center gap-3">
                <a href="{{ route('home') }}" class="px-5 py-1.5 rounded-full bg-[#EEA700] text-[#4A3B32] font-bold text-sm shadow-inner border-2 border-[#EEA700] transition transform scale-105">Beranda</a>
                <a href="{{ route('about') }}" class="px-5 py-1.5 rounded-full bg-[#FFD166] text-[#4A3B32] font-semibold text-sm shadow hover:bg-[#E5C15C]">Tentang Kami</a>
                <a href="{{ route('profile') }}" class="px-5 py-1.5 rounded-full bg-[#FFD166] text-[#4A3B32] font-semibold text-sm shadow hover:bg-[#E5C15C]">Profil</a>
                <a href="{{ route('orders.index') }}" class="px-5 py-1.5 rounded-full bg-[#FFD166] text-[#4A3B32] font-semibold text-sm shadow hover:bg-[#E5C15C]">Pesanan</a>
            </div>
            </div>
        </div>
    </nav>

    <header class="mt-[108px] md:mt-[60px] w-full shadow-xl">
        <img src="{{ asset('assets/images/header kripik tempe 1.png') }}" 
             alt="Header Kripik Sanan" 
             class="w-full h-auto object-contain block">
    </header>

    <section class="max-w-6xl mx-auto px-6 py-12 border-b-2 border-[#E5C15C]/20">
        <div class="text-center mb-10">
            <h2 class="font-playfair text-3xl md:text-4xl font-bold text-[#8B5E3C] mb-4">Produk Best Seller</h2>
            <div class="w-24 h-1 bg-[#FFD166] mx-auto rounded-full"></div>
            <p class="mt-4 text-gray-600">Paling diminati dan wajib dicoba oleh wisatawan.</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <div class="bg-[#D9CEB3] rounded-2xl shadow-lg overflow-hidden hover:shadow-2xl transition duration-300 transform hover:-translate-y-1 group">
                <div class="h-48 overflow-hidden bg-gray-100 relative">
                    <div class="absolute top-3 left-3 bg-red-500 text-white text-[10px] font-bold px-2 py-1 rounded-full z-10 shadow-md">Terlaris #1</div>
                    <img src="{{ asset('assets/images/gambar kripik tempe rohani ori.png') }}" class="w-full h-full object-cover group-hover:scale-110 transition duration-500">
                </div>
                <div class="p-5 text-center">
                    <h3 class="font-playfair text-lg font-bold text-[#4A3B32]">Kripik Tempe Rohani</h3>
                    <p class="text-xs text-[#8B5E3C] font-semibold mb-2">Rasa Original</p>
                    <div class="flex items-center justify-center gap-2 mb-4"><span class="text-base font-bold text-[#4A3B32]">Rp 15.000</span></div>
                    <a href="{{ route('brand.rohani') }}" class="block w-full py-2 bg-[#6A994E] text-[#FFF8E7] rounded-full font-bold text-sm text-center shadow hover:bg-[#597F42] hover:shadow-md transition">Lihat Produk</a>
                </div>
            </div>

            <div class="bg-[#D9CEB3] rounded-2xl shadow-lg overflow-hidden hover:shadow-2xl transition duration-300 transform hover:-translate-y-1 group">
                <div class="h-48 overflow-hidden bg-gray-100 relative">
                    <div class="absolute top-3 left-3 bg-[#FFD166] text-[#4A3B32] text-[10px] font-bold px-2 py-1 rounded-full z-10 shadow-md">Pedas Manis</div>
                    <img src="{{ asset('assets/images/gambar kripik tempe sanan choir balado.png') }}" class="w-full h-full object-cover group-hover:scale-110 transition duration-500">
                </div>
                <div class="p-5 text-center">
                    <h3 class="font-playfair text-lg font-bold text-[#4A3B32]">Kripik Tempe Sanan Choir</h3>
                    <p class="text-xs text-[#8B5E3C] font-semibold mb-2">Rasa Balado</p>
                    <div class="flex items-center justify-center gap-2 mb-4"><span class="text-base font-bold text-[#4A3B32]">Rp 15.000</span></div>
                    <a href="{{ route('brand.sananchoir') }}" class="block w-full py-2 bg-[#6A994E] text-[#FFF8E7] rounded-full font-bold text-sm text-center shadow hover:bg-[#597F42] hover:shadow-md transition">Lihat Produk</a>
                </div>
            </div>

            <div class="bg-[#D9CEB3] rounded-2xl shadow-lg overflow-hidden hover:shadow-2xl transition duration-300 transform hover:-translate-y-1 group">
                <div class="h-48 overflow-hidden bg-gray-100 relative">
                    <div class="absolute top-3 left-3 bg-green-500 text-white text-[10px] font-bold px-2 py-1 rounded-full z-10 shadow-md">Unik</div>
                    <img src="{{ asset('assets/images/gambar kripik tempe sari rasa pizza.png') }}" class="w-full h-full object-cover group-hover:scale-110 transition duration-500">
                </div>
                <div class="p-5 text-center">
                    <h3 class="font-playfair text-lg font-bold text-[#4A3B32]">Kripik Tempe Sari Rasa</h3>
                    <p class="text-xs text-[#8B5E3C] font-semibold mb-2">Rasa Pizza</p>
                    <div class="flex items-center justify-center gap-2 mb-4"><span class="text-base font-bold text-[#4A3B32]">Rp 17.000</span></div>
                    <a href="{{ route('brand.sarirasa') }}" class="block w-full py-2 bg-[#6A994E] text-[#FFF8E7] rounded-full font-bold text-sm text-center shadow hover:bg-[#597F42] hover:shadow-md transition">Lihat Produk</a>
                </div>
            </div>
        </div>
    </section>

    <section class="max-w-6xl mx-auto px-6 py-16">
        <div class="text-center mb-12">
            <h2 class="font-playfair text-3xl md:text-4xl font-bold text-[#8B5E3C] mb-4">Pilihan Brand Favorit</h2>
            <div class="w-24 h-1 bg-[#FFD166] mx-auto rounded-full"></div>
            <p class="mt-4 text-gray-600">Temukan berbagai merk legendaris langsung dari pengrajin.</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            
            @foreach($brands as $brand)
            <div class="bg-white rounded-2xl shadow-lg border border-[#F3DDAE] overflow-hidden hover:shadow-2xl hover:-translate-y-1 transition duration-300 flex flex-col items-center p-5 group">
                
                <div class="flex-1 w-full flex items-center justify-center mb-4 mt-2">
                    <div class="w-32 h-32 rounded-2xl bg-[#FFF8E7] border-4 border-[#8B5E3C] flex items-center justify-center text-[#8B5E3C] shadow-inner relative overflow-hidden group-hover:border-[#FFD166] transition duration-300">
                        @if($brand->logo_url)
                            <img src="{{ asset('assets/images/' . $brand->logo_url) }}" alt="{{ $brand->name }}" class="w-full h-full object-cover">
                        @else
                            <span class="font-playfair text-5xl font-bold">{{ substr($brand->name, 0, 1) }}</span>
                        @endif
                    </div>
                </div>

                <h3 class="font-playfair text-lg font-bold text-[#4A3B32] mb-4 text-center">
                    {{ $brand->name }}
                </h3>

                <div class="w-full mt-auto">
    @php
        $route = '#';
        // Ubah nama brand jadi huruf kecil semua biar pencocokannya gampang
        $name = strtolower($brand->name);

        // LOGIKA PENENTUAN ROUTE
        if (str_contains($name, 'rohani')) {
            $route = route('brand.rohani');
        } elseif (str_contains($name, 'sari') || str_contains($name, 'rasa')) {
            // INI YANG PENTING: Mengarah ke route 'brand.sarirasa'
            $route = route('brand.sarirasa');
        } elseif (str_contains($name, 'rudi')) {
            $route = route('brand.rudi');
        } elseif (str_contains($name, 'sinar')) {
            $route = route('brand.sinarmakmur');
        } elseif (str_contains($name, 'choir') || str_contains($name, 'sanan')) {
            $route = route('brand.sananchoir');
        } elseif (str_contains($name, 'den')) {
            $route = route('brand.deny');
        }
    @endphp

    <a href="{{ $route }}" 
       class="block w-full py-2 bg-[#6A994E] text-[#FFF8E7] rounded-full font-bold text-sm text-center shadow hover:bg-[#597F42] hover:shadow-md transition tracking-wide transform active:scale-95">
        Lihat Produk
    </a>
</div>
            </div>
            @endforeach

        </div>
    </section>

    <footer class="bg-[#4A3B32] text-[#F3DDAE] py-6 border-t-8 border-[#D9A520] mt-12">
        <div class="max-w-7xl mx-auto px-6">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-4">
                <div class="flex items-center justify-center">
                    <h2 class="font-playfair text-3xl md:text-2xl font-bold tracking-widest leading-tight text-[#FFD166] text-center">
                        KAMPUNG KRIPIK<br>TEMPE SANAN
                    </h2>
                </div>
                <div class="flex flex-col space-y-2 text-left md:pl-10 md:border-l border-[#F3DDAE]/30 justify-center">
                    <a href="https://share.google/bigQiDOfsRD36lFYd" target="_blank" class="flex items-start gap-3 hover:text-[#FFD166] transition group">
                        <svg class="w-5 h-5 flex-shrink-0 mt-1 text-[#FFD166]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                        <span class="text-sm leading-relaxed group-hover:underline">
                            Jl. Sanan Gg. III No.168, Purwantoro, Kec. Blimbing, Kota Malang
                        </span>
                    </a>

                    <a href="https://www.instagram.com/paguyubansanan" target="_blank" class="flex items-center gap-3 hover:text-[#FFD166] transition group">
                        <svg class="w-5 h-5 flex-shrink-0 text-[#FFD166]" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.163 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/></svg>
                        <span class="text-sm font-semibold">@paguyuban sanan</span>
                    </a>

                    <a href="https://youtube.com/@industrikripiktempesanan8269" target="_blank" class="flex items-center gap-3 hover:text-[#FFD166] transition group">
                        <svg class="w-5 h-5 flex-shrink-0 text-[#FFD166]" fill="currentColor" viewBox="0 0 24 24"><path d="M19.615 3.184c-3.604-.246-11.631-.245-15.23 0-3.897.266-4.356 2.62-4.385 8.816.029 6.185.484 8.549 4.385 8.816 3.6.245 11.626.246 15.23 0 3.897-.266 4.356-2.62 4.385-8.816-.029-6.185-.484-8.549-4.385-8.816zm-10.615 12.816v-8l8 3.993-8 4.007z"/></svg>
                        <span class="text-sm font-semibold">@industrikripiktempesanan8269</span>
                    </a>

                    <a href="https://wa.me/6281559632090" target="_blank" class="flex items-center gap-3 hover:text-[#FFD166] transition group">
                        <svg class="w-5 h-5 flex-shrink-0 text-[#FFD166]" fill="currentColor" viewBox="0 0 24 24"><path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.245 2.248 3.481 5.236 3.48 8.414-.003 6.557-5.338 11.892-11.893 11.892-1.99-.001-3.951-.5-5.688-1.448l-6.305 1.654zm6.597-3.807c1.676.995 3.276 1.591 5.392 1.592 5.448 0 9.886-4.434 9.889-9.885.002-5.462-4.415-9.89-9.881-9.892-5.452 0-9.887 4.434-9.889 9.884-.001 2.225.651 3.891 1.746 5.634l-.999 3.648 3.742-.981zm11.387-5.464c-.074-.124-.272-.198-.57-.347-.297-.149-1.758-.868-2.031-.967-.272-.099-.47-.149-.669.149-.198.297-.768.967-.941 1.165-.173.198-.347.223-.644.074-.297-.149-1.255-.462-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.297-.347.446-.521.151-.172.2-.296.3-.495.099-.198.05-.372-.025-.521-.075-.148-.669-1.611-.916-2.206-.242-.579-.487-.501-.669-.51l-.57-.01c-.198 0-.52.074-.792.372s-1.04 1.016-1.04 2.479 1.065 2.876 1.213 3.074c.149.198 2.095 3.2 5.076 4.487.709.306 1.263.489 1.694.626.712.226 1.36.194 1.872.118.571-.085 1.758-.719 2.006-1.413.248-.695.248-1.29.173-1.414z"/></svg>
                        <span class="text-sm font-semibold">0815-5963-2090</span>
                    </a>
                </div>
            </div>
            <div class="border-t border-[#F3DDAE]/30 pt-4 text-center text-sm opacity-80">
                <p>&copy; 2025 Kampung Kripik Tempe Sanan. All rights reserved.</p>
            </div>
        </div>
    </footer>

</body>
</html>