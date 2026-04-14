<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel - Kampung Sanan</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>body { font-family: 'Poppins', sans-serif; }</style>
</head>
<body class="bg-[#FFF8E7] flex min-h-screen">

    <aside class="w-64 bg-[#4A3B32] text-[#FFF8E7] flex flex-col fixed h-full shadow-2xl z-20">
        <div class="p-6 text-center border-b border-[#603E26]">
            <h2 class="text-2xl font-bold text-[#FFD166] tracking-wider">ADMIN</h2>
            <p class="text-xs opacity-70">Kampung Kripik Sanan</p>
        </div>
        
        <nav class="flex-1 p-4 space-y-2 mt-4">
            <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl transition {{ request()->routeIs('admin.dashboard') ? 'bg-[#FFD166] text-[#4A3B32] font-bold' : 'hover:bg-[#603E26]' }}">
                <span>📊</span> Dashboard
            </a>
            
            <a href="{{ route('admin.products') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl transition {{ request()->routeIs('admin.products*') ? 'bg-[#FFD166] text-[#4A3B32] font-bold' : 'hover:bg-[#603E26]' }}">
                <span>🧈</span> Kelola Produk
            </a>

            <a href="{{ route('admin.orders') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl transition {{ request()->routeIs('admin.orders*') ? 'bg-[#FFD166] text-[#4A3B32] font-bold' : 'hover:bg-[#603E26]' }}">
                <span>📦</span> Pesanan Masuk
            </a>
        </nav>

        <div class="p-4 border-t border-[#603E26]">
            <a href="{{ route('home') }}" class="block text-center text-sm text-[#F3DDAE] hover:text-white mb-4">← Lihat Website</a>
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button class="w-full bg-red-600 hover:bg-red-700 text-white py-2 rounded-lg font-bold transition">Logout</button>
            </form>
        </div>
    </aside>

    <div class="flex-1 ml-64 p-8">
        @if(session('success'))
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-xl mb-6 shadow-sm">
                ✅ {{ session('success') }}
            </div>
        @endif

        @yield('content')
    </div>

</body>
</html>