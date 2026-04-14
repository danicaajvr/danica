<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kampung Kripik Tempe Sanan</title>

    <script src="https://cdn.tailwindcss.com"></script>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=Poppins:wght@400;600;800&display=swap" rel="stylesheet">

    <style>
        .font-playfair { font-family: 'Playfair Display', serif; }
        .font-poppins { font-family: 'Poppins', sans-serif; }
        
        body {
            background-color: #FFF8E7;
            overflow-x: hidden; 
        }
    </style>
</head>
<body class="text-[#4A3B32]">

    <header class="fixed top-0 left-0 w-full bg-[#8B5E3C] text-white shadow-md z-50">
    <div class="w-full px-5 md:px-12 py-4 flex justify-between items-center">
        
        <a href="/" class="hover:opacity-80 transition">
            <h1 class="font-playfair font-bold tracking-widest uppercase text-xl md:text-0.3 leading-none text-center">
                KAMPUNG KRIPIK<br>
                TEMPE SANAN
            </h1>
        </a>

        <a href="{{ route('login') }}"
           class="font-playfair px-5 py-1 bg-[#FFD166] text-black font-bold rounded-full shadow-xl hover:shadow-2xl hover:opacity-90 transition transform hover:scale-105">
            Login
        </a>
    </div>
</header>
    <main class="min-h-screen flex items-center justify-center pt-24 pb-10 px-8 md:px-12">
        
        <div class="w-full grid grid-cols-1 md:grid-cols-2 gap-12 items-center">

            <div class="font-poppins pr-0 md:pr-10">
                <h2 class="font-playfair text-3xl md:text-5xl font-extrabold mb-6 leading-tight text-[#4A3B32]">
                    Nikmati Cita Rasa Asli Keripik Tempe Sanan!
                </h2>

                <p class="text-lg md:text-x0.5 leading-relaxed text-gray-700 text-justify">
                    Nikmati kelezatan keripik tempe asli Malang yang renyah, gurih, dan dibuat
                    dengan resep turun-temurun dari pengrajin lokal Sanan. Kami menghadirkan
                    cita rasa autentik khas tradisi Malang, dibuat dari bahan pilihan dan proses
                    yang tetap alami. Yuk, rasakan sensasi gurihnya tempe terbaik langsung dari
                    sentra oleh-oleh legendaris Kota Malang!
                </p>
            </div>

            <div class="flex justify-center md:justify-end">
                <img src="{{ asset('assets/images/gapura_kripik_tempe.png') }}" 
                     alt="Gapura Sanan" 
                     class="w-full max-w-lg h-auto object-cover rounded-3xl shadow-2xl border-4 border-white/50 hover:shadow-xl transition duration-300">
            </div>

        </div>
    </main>

</body>
</html>