<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tentang Kami - Kampung Kripik Tempe Sanan</title>
    
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    
    <style>
        .font-playfair { font-family: 'Playfair Display', serif; }
        .font-poppins { font-family: 'Poppins', sans-serif; }
    </style>
</head>

<body class="bg-[#FFF8E7] font-poppins text-[#4A3B32] min-h-screen">

    <nav class="fixed top-0 left-0 w-full bg-[#8B5E3C] shadow-md z-50">
        <div class="w-full px-6 md:px-12 py-2 flex flex-col md:flex-row justify-between items-center gap-2">
            <a href="{{ route('home') }}">
                <h1 class="font-playfair font-bold tracking-widest uppercase text-xl md:text-xl leading-none text-center text-[#FFF8E7]">
                KAMPUNG KRIPIK<br>TEMPE SANAN
                </h1>
            </a>
            <div class="flex flex-wrap justify-center items-center gap-3">
                <a href="{{ route('home') }}" class="px-5 py-1.5 rounded-full bg-[#FFD166] text-[#4A3B32] font-semibold text-sm shadow hover:bg-[#E5C15C]">Beranda</a>
                <a href="{{ route('about') }}" class="px-5 py-1.5 rounded-full bg-[#EEA700] text-[#4A3B32] font-bold text-sm shadow-inner border-2 border-[#EEA700] transition transform scale-105">Tentang Kami</a>
                <a href="{{ route('profile') }}" class="px-5 py-1.5 rounded-full bg-[#FFD166] text-[#4A3B32] font-semibold text-sm shadow hover:bg-[#E5C15C]">Profil</a>
                <a href="{{ route('orders.index') }}" class="px-5 py-1.5 rounded-full bg-[#FFD166] text-[#4A3B32] font-semibold text-sm shadow hover:bg-[#E5C15C]">Pesanan</a>
            </div>
        </div>
    </nav>

    <main class="max-w-7xl mx-auto px-6 pt-36 pb-20">
        
        <div class="text-gray-800 leading-relaxed text-base md:text-lg text-justify block">
            
            <img src="{{ asset('assets/images/gapura_kripik_tempe.png') }}" 
                 alt="Gapura Kampung Sanan" 
                 class="float-none md:float-right w-full md:w-80 h-auto rounded-2xl shadow-[0_15px_30px_-5px_rgba(0,0,0,0.4)] mb-6 md:ml-8 md:mb-2 hover:scale-105 transition duration-500 ease-in-out">

            <p class="indent-12 mb-4">
                Kampung Sanan di Kota Malang telah dikenal sejak tahun 1970-an sebagai kawasan penghasil tempe tradisional yang menjadi sumber mata pencaharian utama masyarakat setempat. Seiring meningkatnya permintaan dan berkembangnya sektor pariwisata di Kota Malang, warga mulai melihat peluang untuk mengolah tempe menjadi produk yang lebih tahan lama dan praktis sebagai buah tangan. Dari sinilah lahir inovasi keripik tempe yang berhasil menarik perhatian wisatawan, sekaligus memperluas jangkauan pemasaran hingga ke berbagai kota di Indonesia. Transisi dari usaha rumahan sederhana menjadi industri kreatif ini tidak hanya meningkatkan kualitas produk, tetapi juga membawa perubahan signifikan bagi kesejahteraan ekonomi masyarakat setempat.
            </p>

            <p class="indent-12">
                Kini, Kampung Sanan berkembang menjadi ikon industri tempe di Indonesia dengan ratusan UMKM yang terus berinovasi dalam menghadirkan beragam varian rasa dan kemasan yang modern. Masyarakat bekerja sama dalam koperasi dan kelompok usaha untuk menjaga mutu bahan baku, mengembangkan teknik produksi, serta melakukan pemasaran yang lebih luas. Kampung ini juga telah menjadi destinasi wisata edukasi, di mana pengunjung dapat melihat langsung proses pembuatan tempe dan keripik tempe. Dengan mempertahankan cita rasa khas dan semangat pemberdayaan masyarakat, Kampung Sanan terus melestarikan warisan kuliner lokal dan membawa nama Kota Malang semakin dikenal melalui produk tempe sebagai kebanggaan bersama.
            </p>

        </div>

    </main>

</body>
</html>