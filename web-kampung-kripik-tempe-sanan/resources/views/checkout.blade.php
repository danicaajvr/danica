<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    
    <meta name="csrf-token" content="{{ csrf_token() }}">
    
    <title>Checkout - Kripik Tempe Sanan</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        .font-playfair { font-family: 'Playfair Display', serif; }
        .font-poppins { font-family: 'Poppins', sans-serif; }
    </style>
</head>

<body class="bg-[#FFF8E7] font-poppins text-[#4A3B32] min-h-screen pb-10">

    <header class="w-full bg-[#8B5E3C] py-6 shadow-xl rounded-b-[30px] mb-6 relative z-10">
        <div class="max-w-6xl mx-auto px-6 flex items-center justify-center">
            <h1 class="font-playfair text-3xl font-bold text-[#F3DDAE] tracking-widest">
                Checkout
            </h1>
        </div>
    </header>

    <div class="max-w-6xl mx-auto px-6">
        
        <div class="w-full flex justify-start mb-8">
            <a href="{{ session('last_brand_url', route('home')) }}" 
               class="bg-[#8B5E3C] w-10 h-10 flex items-center justify-center rounded-full shadow-lg border-2 border-[#D9A520] hover:scale-110 transition group">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-[#FFF8E7] transform group-hover:-translate-x-1 transition" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="3">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7" />
                </svg>
            </a>
        </div>

        @if ($errors->any())
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-6">
                <strong class="font-bold">Periksa kembali isian Anda!</strong>
                <ul class="mt-1 list-disc list-inside text-sm">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @if (session('error'))
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-6">
                {{ session('error') }}
            </div>
        @endif
        <form action="{{ route('checkout.process') }}" method="POST" class="flex flex-col lg:flex-row gap-12">
            @csrf

            <div class="w-full lg:w-1/2 space-y-3">
                <input type="text" name="name" placeholder="Nama" class="w-full bg-[#FFF0C9] border-2 border-[#8B5E3C] rounded-full px-5 py-2 text-[#4A3B32] font-semibold text-sm focus:ring-2 focus:ring-yellow-500 outline-none shadow-md" required value="{{ old('name') }}">
                <input type="text" name="phone" placeholder="Nomor Telephone" class="w-full bg-[#FFF0C9] border-2 border-[#8B5E3C] rounded-full px-5 py-2 text-[#4A3B32] font-semibold text-sm focus:ring-2 focus:ring-yellow-500 outline-none shadow-md" required value="{{ old('phone') }}">
                <textarea name="address" rows="3" placeholder="Alamat" class="w-full bg-[#FFF0C9] border-2 border-[#8B5E3C] rounded-3xl px-5 py-3 text-[#4A3B32] font-semibold text-sm focus:ring-2 focus:ring-yellow-500 outline-none shadow-md" required>{{ old('address') }}</textarea>
                <input type="text" name="city" placeholder="Kota" class="w-full bg-[#FFF0C9] border-2 border-[#8B5E3C] rounded-full px-5 py-2 text-[#4A3B32] font-semibold text-sm focus:ring-2 focus:ring-yellow-500 outline-none shadow-md" required value="{{ old('city') }}">
                <input type="text" name="province" placeholder="Provinsi" class="w-full bg-[#FFF0C9] border-2 border-[#8B5E3C] rounded-full px-5 py-2 text-[#4A3B32] font-semibold text-sm focus:ring-2 focus:ring-yellow-500 outline-none shadow-md" required value="{{ old('province') }}">
                <input type="text" name="zip_code" placeholder="Kode Pos" class="w-full bg-[#FFF0C9] border-2 border-[#8B5E3C] rounded-full px-5 py-2 text-[#4A3B32] font-semibold text-sm focus:ring-2 focus:ring-yellow-500 outline-none shadow-md" required value="{{ old('zip_code') }}">
                <input type="email" name="email" placeholder="Email" class="w-full bg-[#FFF0C9] border-2 border-[#8B5E3C] rounded-full px-5 py-2 text-[#4A3B32] font-semibold text-sm focus:ring-2 focus:ring-yellow-500 outline-none shadow-md" required value="{{ old('email') }}">
            </div>

            <div class="w-full lg:w-1/2">
                
                <div class="flex justify-between items-end mb-6 border-b-2 border-[#8B5E3C] pb-2">
                    <h2 class="text-l font-bold text-[#4A3B32]">Produk</h2>
                    <h2 class="text-l font-bold text-[#4A3B32]">Subtotal</h2>
                </div>

                <div class="space-y-8 mb-10" id="cart-items-container">
                    @if(session('cart') && count(session('cart')) > 0)
                        @foreach(session('cart') as $id => $details)
                        <div id="row-product-{{ $id }}" class="flex items-start justify-between group/item relative">
                            <div class="flex gap-5 flex-1">
                                <img src="{{ asset('assets/images/' . $details['image']) }}" class="w-20 h-20 object-cover rounded-xl shadow-md border-2 border-[#F3DDAE] bg-white">
                                <div class="flex flex-col justify-between flex-1 h-20">
                                    <div>
                                        <h4 class="font-playfair font-bold text-l text-[#4A3B32] leading-tight pr-8">{{ $details['name'] }}</h4>
                                        <p class="text-xs font-semibold text-[#EEA700]">Rasa {{ $details['variant'] }}</p>
                                    </div>
                                    <div class="flex items-center gap-4">
                                        <button type="button" onclick="updateQuantity({{ $id }}, -1)" class="w-6 h-6 bg-[#6C994E] rounded-full flex items-center justify-center text-[#FFF8E7] font-bold text-lg hover:bg-[#6C994E] transition pb-1">-</button>
                                        <span id="qty-val-{{ $id }}" class="font-bold text-lg w-4 text-center text-[#4A3B32]">{{ $details['quantity'] }}</span>
                                        <button type="button" onclick="updateQuantity({{ $id }}, 1)" class="w-6 h-6 bg-[#6C994E] rounded-full flex items-center justify-center text-[#FFF8E7] font-bold text-lg hover:bg-[#6C994E] transition pb-1">+</button>
                                    </div>
                                </div>
                            </div>
                            <div class="flex flex-col items-end h-20">
                                <button type="button" onclick="removeCartItem({{ $id }})" class="text-gray-400 hover:text-red-500 transition p-1 mb-auto">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" /></svg>
                                </button>
                                <div id="subtotal-val-{{ $id }}" class="font-bold text-l text-[#8B5E3C] mt-4">
                                    Rp. {{ number_format($details['price'] * $details['quantity'], 0, ',', '.') }}
                                </div>
                            </div>
                        </div>
                        @endforeach
                    @else
                        <div class="text-center py-10 bg-[#F3E5C2] rounded-2xl border-2 border-dashed border-[#D9C6A3]">
                            <p class="text-[#8B5E3C] font-semibold">Keranjang belanja Anda kosong.</p>
                        </div>
                    @endif
                </div>

                <div class="border-t-2 border-[#8B5E3C] pt-4 flex justify-between items-center mb-8">
                    <span class="text-xl font-bold text-[#4A3B32]">Total</span>
                    <span id="grand-total" class="text-xl font-bold text-[#6A994E]">Rp. {{ number_format($total, 0, ',', '.') }}</span>
                </div>

                <div class="bg-[#FFD166] rounded-3xl p-6 shadow-lg mb-8 border-2 border-[#E5C15C] relative overflow-hidden">
                    <div class="absolute -right-4 -top-4 w-24 h-24 bg-white opacity-20 rounded-full"></div>
                    <h3 class="text-lg font-bold mb-4 text-[#4A3B32]">Pilih Metode Pembayaran</h3>
                    
                    <div class="space-y-4">
                        <div>
                            <label class="flex items-center gap-3 cursor-pointer group" onclick="toggleBankOptions(true)">
                                <input type="radio" name="payment_method" value="Transfer Bank" class="w-5 h-5 accent-[#8B5E3C]" id="radio-transfer">
                                <span class="text-[#4A3B32] font-semibold group-hover:text-[#8B5E3C] transition">Transfer Bank</span>
                            </label>

                            <div id="bank-options" class="hidden ml-8 mt-2 space-y-2 transition-all duration-300">
                                <label class="flex flex-col cursor-pointer group/item">
                                    <div class="flex items-center gap-2">
                                        <input type="radio" name="bank_type" value="BCA" class="w-4 h-4 accent-[#8B5E3C]" checked>
                                        <span class="font-bold text-[#4A3B32] text-sm">Bank BCA</span>
                                    </div>
                                    <span class="text-xs text-[#8B5E3C] ml-6 font-mono font-bold tracking-wide">2465300148726839</span>
                                </label>

                                <label class="flex flex-col cursor-pointer group/item">
                                    <div class="flex items-center gap-2">
                                        <input type="radio" name="bank_type" value="BRI" class="w-4 h-4 accent-[#8B5E3C]">
                                        <span class="font-bold text-[#4A3B32] text-sm">Bank BRI</span>
                                    </div>
                                    <span class="text-xs text-[#8B5E3C] ml-6 font-mono font-bold tracking-wide">2599016834720661</span>
                                </label>
                            </div>
                        </div>

                        <div>
                            <label class="flex items-center gap-3 cursor-pointer group" onclick="toggleBankOptions(false)">
                                <input type="radio" name="payment_method" value="COD" class="w-5 h-5 accent-[#8B5E3C]" id="radio-cod">
                                <span class="text-[#4A3B32] font-semibold group-hover:text-[#8B5E3C] transition">Cash On Delivery (COD)</span>
                            </label>
                        </div>
                    </div>
                </div>

                <div class="flex justify-end">
                    @if(session('cart'))
                        <button type="submit" class="bg-[#6A994E] text-white font-bold text-lg px-12 py-3.5 rounded-full shadow-xl hover:bg-[#597F42] transition transform active:scale-95 border-2 border-[#ffffff30]">
                            Order Pesanan
                        </button>
                    @endif
                </div>

            </div>
        </form>
    </div>

    <script>
        function toggleBankOptions(show) {
            const bankOptions = document.getElementById('bank-options');
            const radioTransfer = document.getElementById('radio-transfer');
            const radioCod = document.getElementById('radio-cod');

            if (show) {
                bankOptions.classList.remove('hidden'); 
                radioTransfer.checked = true;
            } else {
                bankOptions.classList.add('hidden'); 
                radioCod.checked = true;
            }
        }

        function updateQuantity(productId, change) {
            let token = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
            fetch('{{ route("cart.update") }}', {
                method: 'PATCH',
                headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': token },
                body: JSON.stringify({ id: productId, change: change })
            })
            .then(response => response.json())
            .then(data => {
                if (data.status === 'success') {
                    document.getElementById('qty-val-' + productId).innerText = data.new_quantity;
                    document.getElementById('subtotal-val-' + productId).innerText = data.item_subtotal;
                    document.getElementById('grand-total').innerText = data.grand_total;
                } else if (data.status === 'removed') {
                    document.getElementById('row-product-' + productId).remove();
                    document.getElementById('grand-total').innerText = data.grand_total;
                    if (document.querySelectorAll('[id^="row-product-"]').length === 0) location.reload();
                }
            });
        }

        function removeCartItem(productId) {
            let token = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
            fetch('{{ route("cart.remove") }}', {
                method: 'DELETE',
                headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': token },
                body: JSON.stringify({ id: productId })
            })
            .then(() => location.reload());
        }
    </script>

</body>
</html>