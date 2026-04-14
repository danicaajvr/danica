<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pembayaran Berhasil</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        .font-playfair { font-family: 'Playfair Display', serif; }
        .font-poppins { font-family: 'Poppins', sans-serif; }
    </style>
</head>

<body class="bg-[#FFF8E7] font-poppins text-[#4A3B32] h-screen w-full flex flex-col relative">

    <header class="w-full bg-[#8B5E3C] py-6 shadow-xl rounded-b-[30px] mb-6 relative z-10">
        <div class="max-w-6xl mx-auto px-6 flex items-center justify-center">
            <h1 class="font-playfair text-3xl font-bold text-[#F3DDAE] tracking-widest">
                Status Pembayaran
            </h1>
        </div>
    </header>

    <main class="flex-1 w-full max-w-6xl mx-auto px-6 py-8 flex flex-col">
        
        <div class="w-full flex justify-start">
            <a href="{{ route('home') }}" class="flex items-center gap-3 font-bold text-[#4A3B32] hover:text-[#8B5E3C] transition group">
                <div class="bg-[#8B5E3C] w-10 h-10 flex items-center justify-center rounded-full text-white shadow-lg border-2 border-[#D9A520] group-hover:scale-110 transition">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 transform group-hover:-translate-x-1 transition" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="3">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7" />
                    </svg>
                </div>
                <span>Kembali ke Beranda</span>
            </a>
        </div>

        <div class="flex-1 flex flex-col items-center justify-center -mt-10">
            
            <div class="bg-[#6A994E] w-48 h-48 rounded-full flex items-center justify-center shadow-2xl mb-8 animate-bounce border-4 border-white/50">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-32 w-32 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="3">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                </svg>
            </div>

            <h2 class="text-3xl font-bold text-[#4A3B32] tracking-wide text-center">
                Pemesanan Anda Telah Berhasil!
            </h2>
            <p class="text-gray-600 mt-2 text-center">
                Terima kasih telah berbelanja. Pesanan Anda akan segera kami proses.
            </p>

        </div>

    </main>

</body>
</html>