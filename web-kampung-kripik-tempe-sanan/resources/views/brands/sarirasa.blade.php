<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    
    <meta name="csrf-token" content="{{ csrf_token() }}">
    
    <title>Kripik Tempe Sari Rasa</title>
    
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    
    <style>
        .font-playfair { font-family: 'Playfair Display', serif; }
        .font-poppins { font-family: 'Poppins', sans-serif; }
        .scrollbar-hide::-webkit-scrollbar { display: none; }
        .scrollbar-hide { -ms-overflow-style: none; scrollbar-width: none; }
    </style>
</head>

<body class="bg-[#FFF8E7] font-poppins text-[#4A3B32] h-screen w-full flex flex-col overflow-hidden relative">

    <header class="w-full bg-[#8B5E3C] py-4 shadow-xl z-20 shrink-0">
        <div class="max-w-7xl mx-auto px-6 flex flex-col gap-4">
            
            <div class="flex items-center gap-3">
                <img src="{{ asset('assets/images/logo brand sari rasa.jpeg') }}" 
                     alt="Logo Sari Rasa" 
                     class="w-10 h-10 object-cover rounded-lg border border-[#D9A520] shadow-sm">
                <h1 class="font-playfair text-2xl md:text-2xl font-bold text-[#F3DDAE] tracking-widest uppercase leading-none">
                    SARI RASA
                </h1>
            </div>

            <nav>
                <ul class="flex flex-wrap justify-start gap-3">
                   <li><a href="#produk" class="px-4 py-1 rounded-full bg-[#EEA700] text-[#4A3B32] font-bold text-xs shadow-inner border border-[#EEA700] transition transform scale-105">Produk</a></li>
                    <li><a href="{{ route('brand.sarirasa.bestseller') }}" class="px-4 py-1 rounded-full bg-[#FFD166] text-[#4A3B32] font-semibold text-xs shadow hover:bg-[#E5C15C] transition">Best Seller</a></li>
                    <li><a href="{{ route('brand.sarirasa.promo') }}" class="px-4 py-1 rounded-full bg-[#FFD166] text-[#4A3B32] font-semibold text-xs shadow hover:bg-[#E5C15C] transition">Promo</a></li>
                </ul>
            </nav>
        </div>
    </header>

    <main class="flex-1 flex flex-col w-full max-w-7xl mx-auto px-6 relative">
        <div class="w-full flex justify-start my-6">
            <a href="{{ route('home') }}" 
               class="bg-[#8B5E3C] w-10 h-10 flex items-center justify-center rounded-full shadow-lg border-2 border-[#D9A520] hover:scale-110 transition group">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-[#FFF8E7] transform group-hover:-translate-x-1 transition" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="3">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7" />
                </svg>
            </a>
        </div>

        <div class="flex-1 flex flex-col justify-start pb-12">
            @if($products->isEmpty())
                <div class="text-center text-gray-500">Belum ada produk.</div>
            @else
                
                <div class="flex overflow-x-auto gap-6 px-2 pb-4 snap-x snap-mandatory scrollbar-hide items-center w-full h-auto">
                    @foreach($products as $product)
                    <div class="snap-center shrink-0 min-w-[80%] md:min-w-[calc(33.333%-16px)] bg-white rounded-2xl shadow-xl overflow-hidden hover:shadow-2xl transition duration-300 group relative">
                        
                        <div class="h-44 md:h-52 bg-gray-100 relative">
                            <img src="{{ asset('assets/images/' . $product->image_url) }}" 
                                 alt="{{ $product->name }}" 
                                 class="w-full h-full object-cover group-hover:scale-110 transition duration-500">

                            <button type="button" 
                                    onclick="addToCart({{ $product->id }})" 
                                    class="absolute bottom-2 right-2 w-8 h-8 bg-[#6A994E] hover:bg-[#597F42] text-white rounded-full flex items-center justify-center shadow-lg border-2 border-[#6A994E] transition transform hover:scale-110 active:scale-95 z-20" 
                                    title="Tambah ke Keranjang">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
                                </svg>
                            </button>
                        </div>

                        <div class="p-4 text-center flex flex-col justify-center h-full">
                            <h3 class="font-playfair text-lg font-bold text-[#4A3B32]">
                                Kripik Tempe Sari Rasa
                            </h3>
                            <p class="text-xs text-[#8B5E3C] font-semibold mb-2">
                                Rasa {{ $product->variant }}
                            </p>
                            <div class="flex items-center justify-center gap-2 mb-2">
                                <span class="text-base font-bold text-[#4A3B32]">
                                    Rp {{ number_format($product->price, 0, ',', '.') }}
                                </span>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
            @endif

            <div class="text-center mt-2 mb-2">
                <p class="text-sm font-semibold text-[#8B5E3C] animate-pulse tracking-wide flex justify-center items-center gap-2">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16l-4-4m0 0l4-4m-4 4h18" />
                    </svg>
                    Geser untuk melihat produk lainnya
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3" />
                    </svg>
                </p>
            </div>
        </div>
    </main>

    <div class="absolute bottom-6 right-6 z-50">
        <a href="{{ route('checkout') }}" class="bg-[#6A994E] hover:bg-[#597F42] text-white px-8 py-3 rounded-full shadow-2xl transition transform hover:-translate-y-1 active:scale-95 font-bold text-lg border-2 border-white/20 tracking-wide flex items-center">
            Checkout
        </a>
    </div>

    <script>
        function addToCart(productId) {
            let token = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

            fetch('/cart/add/' + productId, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': token
                },
                body: JSON.stringify({})
            })
            .then(response => response.json())
            .then(data => {

                console.log("Produk ID " + productId + " ditambahkan");
            })
            .catch(error => {
                console.error('Error:', error);
            });
        }
    </script>

</body>
</html>