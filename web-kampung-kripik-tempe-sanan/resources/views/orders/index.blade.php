<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pesanan Saya</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        .font-playfair { font-family: 'Playfair Display', serif; }
        .font-poppins { font-family: 'Poppins', sans-serif; }
        
        @keyframes popUp {
            0% { transform: scale(0.8); opacity: 0; }
            100% { transform: scale(1); opacity: 1; }
        }
        .animate-popup {
            animation: popUp 0.3s ease-out forwards;
        }
    </style>
</head>

<body class="bg-[#FFF8E7] font-poppins text-[#4A3B32] min-h-screen flex flex-col relative">

    <header class="w-full bg-[#8B5E3C] py-6 shadow-xl rounded-b-[30px] mb-6 relative z-10">
        <div class="max-w-6xl mx-auto px-6 flex items-center justify-center">
            <h1 class="font-playfair text-3xl font-bold text-[#F3DDAE] tracking-widest">
                Pesanan Saya
            </h1>
        </div>
    </header>

    <main class="flex-1 w-full max-w-7xl mx-auto px-6 py-8">
        
        <div class="flex flex-col md:flex-row gap-6 items-start">
            
            <div class="shrink-0 mt-2"> <a href="{{ route('home') }}" 
                   class="bg-[#8B5E3C] w-12 h-12 flex items-center justify-center rounded-full shadow-lg border-2 border-[#D9A520] hover:scale-110 transition group">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-[#FFF8E7] transform group-hover:-translate-x-1 transition" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="3">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7" />
                    </svg>
                </a>
            </div>

            <div class="flex-1 w-full flex flex-col gap-8">
                
                <div class="w-full bg-[#FFD166] rounded-3xl p-6 shadow-lg border border-[#E5C15C]">
                    <div class="flex flex-row justify-around items-center gap-4">
                        
                        <a href="{{ route('orders.index', ['status' => 'pending']) }}" class="flex flex-col items-center gap-2 group cursor-pointer">
                            <div class="w-16 h-16 md:w-20 md:h-20 rounded-full flex items-center justify-center shadow-xl border-4 transition transform group-hover:scale-105 {{ $status == 'pending' ? 'bg-[#603E26] border-[#D9A520]' : 'bg-[#8B5E3C] border-transparent opacity-80' }}">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 md:h-10 md:w-10 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                                </svg>
                            </div>
                            <span class="px-4 py-1 rounded-full text-white text-xs md:text-sm font-bold shadow-md transition {{ $status == 'pending' ? 'bg-[#6A994E]' : 'bg-[#8B5E3C]' }}">
                                Dikemas
                            </span>
                        </a>

                        <a href="{{ route('orders.index', ['status' => 'shipped']) }}" class="flex flex-col items-center gap-2 group cursor-pointer">
                            <div class="w-16 h-16 md:w-20 md:h-20 rounded-full flex items-center justify-center shadow-xl border-4 transition transform group-hover:scale-105 {{ $status == 'shipped' ? 'bg-[#603E26] border-[#D9A520]' : 'bg-[#8B5E3C] border-transparent opacity-80' }}">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 md:h-10 md:w-10 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path d="M9 17a2 2 0 11-4 0 2 2 0 014 0zM19 17a2 2 0 11-4 0 2 2 0 014 0z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M13 16V6a1 1 0 00-1-1H4a1 1 0 00-1 1v10a1 1 0 001 1h1m8-1a1 1 0 01-1 1H9m4-1V8a1 1 0 011-1h2.586a1 1 0 01.707.293l3.414 3.414a1 1 0 01.293.707V16a1 1 0 01-1 1h-1m-6-1a1 1 0 001 1h1M5 17a2 2 0 104 0m-4 0a2 2 0 114 0m6 0a2 2 0 104 0m-4 0a2 2 0 114 0" />
                                </svg>
                            </div>
                            <span class="px-4 py-1 rounded-full text-white text-xs md:text-sm font-bold shadow-md transition {{ $status == 'shipped' ? 'bg-[#6A994E]' : 'bg-[#8B5E3C]' }}">
                                Dikirim
                            </span>
                        </a>

                        <a href="{{ route('orders.index', ['status' => 'completed']) }}" class="flex flex-col items-center gap-2 group cursor-pointer">
                            <div class="w-16 h-16 md:w-20 md:h-20 rounded-full flex items-center justify-center shadow-xl border-4 transition transform group-hover:scale-105 {{ $status == 'completed' ? 'bg-[#603E26] border-[#D9A520]' : 'bg-[#8B5E3C] border-transparent opacity-80' }}">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 md:h-10 md:w-10 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="3">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                                </svg>
                            </div>
                            <span class="px-4 py-1 rounded-full text-white text-xs md:text-sm font-bold shadow-md transition {{ $status == 'completed' ? 'bg-[#6A994E]' : 'bg-[#8B5E3C]' }}">
                                Selesai
                            </span>
                        </a>

                    </div>
                </div>

                <div class="w-full space-y-6">
                    @if($orders->isEmpty())
                        <div class="text-center py-10 bg-white/50 rounded-2xl border-2 border-dashed border-[#D9C6A3]">
                            <p class="text-[#8B5E3C] font-semibold text-lg">Belum ada pesanan di status ini.</p>
                        </div>
                    @else
                        @foreach($orders as $order)
                        <div class="bg-white rounded-2xl shadow-md border border-[#F3DDAE] overflow-hidden p-5 relative hover:shadow-xl transition duration-300">
                            <div class="flex justify-between items-center border-b border-gray-200 pb-3 mb-3">
                                <div>
                                    <p class="text-xs text-gray-500">No. Pesanan</p>
                                    <p class="font-bold text-[#4A3B32]">#{{ $order->id }}</p>
                                </div>
                                <div class="text-right">
                                    <p class="text-xs text-gray-500">Tanggal</p>
                                    <p class="text-sm font-medium">{{ $order->created_at->format('d M Y') }}</p>
                                </div>
                            </div>
                            <div class="space-y-4">
                                @foreach($order->items as $item)
                                <div class="flex gap-4">
                                    <img src="{{ asset('assets/images/' . $item->product->image_url) }}" class="w-16 h-16 object-cover rounded-lg border border-gray-200 shadow-sm">
                                    <div class="flex-1">
                                        <h4 class="font-bold text-[#4A3B32]">{{ $item->product->name }}</h4>
                                        <p class="text-xs text-[#8B5E3C]">Varian: {{ $item->product->variant }}</p>
                                        <div class="flex justify-between items-center mt-1">
                                            <span class="text-xs bg-[#FFF0C9] px-2 py-0.5 rounded text-[#8B5E3C] font-medium">x{{ $item->quantity }}</span>
                                            <span class="font-bold text-[#6A994E]">Rp {{ number_format($item->price, 0, ',', '.') }}</span>
                                        </div>
                                    </div>
                                </div>
                                @endforeach
                            </div>
                            <div class="mt-4 pt-3 border-t border-gray-200 flex justify-between items-center bg-[#FFF8E7] -mx-5 -mb-5 px-5 py-3">
                                <span class="text-sm font-semibold text-[#4A3B32]">Total Pesanan:</span>
                                <span class="text-xl font-bold text-[#8B5E3C]">Rp {{ number_format($order->total_price, 0, ',', '.') }}</span>
                            </div>
                        </div>
                        @endforeach
                    @endif
                </div>

            </div> </div> </main>

    @if($status == 'shipped')
    <div id="shipping-modal" class="fixed inset-0 z-50 flex items-center justify-center bg-black/60 backdrop-blur-sm p-4">
        <div class="bg-[#FFF8E7] w-full max-w-sm rounded-[30px] p-8 shadow-2xl border-4 border-[#8B5E3C] relative animate-popup flex flex-col items-center text-center">
            
            <div class="bg-[#FFD166] w-24 h-24 rounded-full flex items-center justify-center shadow-inner mb-6 border-2 border-[#E5C15C]">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-12 w-12 text-[#603E26]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path d="M9 17a2 2 0 11-4 0 2 2 0 014 0zM19 17a2 2 0 11-4 0 2 2 0 014 0z" />
                    <path stroke-linecap="round" stroke-linejoin="round" d="M13 16V6a1 1 0 00-1-1H4a1 1 0 00-1 1v10a1 1 0 001 1h1m8-1a1 1 0 01-1 1H9m4-1V8a1 1 0 011-1h2.586a1 1 0 01.707.293l3.414 3.414a1 1 0 01.293.707V16a1 1 0 01-1 1h-1m-6-1a1 1 0 001 1h1M5 17a2 2 0 104 0m-4 0a2 2 0 114 0m6 0a2 2 0 104 0m-4 0a2 2 0 114 0" />
                </svg>
            </div>

            <h2 class="font-playfair text-2xl font-bold text-[#4A3B32] mb-2">
                Pesanan Dikirim!
            </h2>

            <p class="text-sm text-[#8B5E3C] mb-8 leading-relaxed">
                Paket Anda sedang dalam perjalanan menuju alamat tujuan. Mohon tunggu kurir kami menghubungi Anda.
            </p>

            <button onclick="closeModal()" class="bg-[#6A994E] hover:bg-[#597F42] text-white font-bold text-lg px-10 py-2.5 rounded-full shadow-lg transition transform active:scale-95 border-2 border-white/20">
                Lihat Detail
            </button>

        </div>
    </div>
    @endif

    <script>
        function closeModal() {
            const modal = document.getElementById('shipping-modal');
            if (modal) {
                modal.style.display = 'none';
            }
        }
    </script>

</body>
</html>