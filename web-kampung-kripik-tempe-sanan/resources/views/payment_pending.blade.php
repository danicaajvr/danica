<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Menunggu Pembayaran</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        .font-playfair { font-family: 'Playfair Display', serif; }
        .font-poppins { font-family: 'Poppins', sans-serif; }
    </style>
</head>
<body class="bg-[#FFF8E7] font-poppins text-[#4A3B32] h-screen w-full flex flex-col relative">

    <header class="w-full bg-[#8B5E3C] py-6 shadow-xl rounded-b-[40px] relative z-10">
        <div class="max-w-6xl mx-auto px-6 flex flex-col items-center justify-center relative gap-2">
            
            <h1 class="font-playfair text-3xl font-bold text-[#F3DDAE] tracking-widest">
                Menunggu Pembayaran
            </h1>

            <div class="bg-[#FFF8E7]/20 px-4 py-1 rounded-full border border-[#FFF8E7]/50">
                <p class="text-[#FFF8E7] text-sm font-semibold">
                    Selesaikan dalam: <span id="timer" class="font-mono text-lg font-bold text-[#FFD166]">24:00:00</span>
                </p>
            </div>

        </div>
    </header>

    <main class="flex-1 flex flex-col items-center justify-center px-6 w-full max-w-4xl mx-auto">
        <div class="w-full max-w-2xl bg-[#FFE69C] rounded-2xl shadow-lg border-2 border-[#D9A520]/30 p-8 md:p-12 relative flex flex-col items-center justify-center gap-6 text-center">
            
            <h2 class="text-xl md:text-2xl font-bold text-[#4A3B32] self-start w-full text-left ml-4">
                Kode Virtual Account ({{ $bankType }})
            </h2>

            <div class="flex items-center gap-4">
                <span id="va-number" class="font-poppins text-3xl md:text-5xl font-medium text-[#222] tracking-wider">
                    @if($bankType == 'BRI') 2599016834720661 @else 2465300148726839 @endif
                </span>
            </div>

            <button onclick="copyToClipboard()" class="absolute bottom-4 right-4 text-[#603E26] hover:text-[#8B5E3C] transition transform hover:scale-110 p-2" title="Salin">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M8 7v8a2 2 0 002 2h6M8 7V5a2 2 0 012-2h4.586a1 1 0 01.707.293l4.414 4.414a1 1 0 01.293.707V15a2 2 0 01-2 2h-2M8 7H6a2 2 0 00-2 2v10a2 2 0 002 2h8a2 2 0 002-2v-2" /></svg>
            </button>
        </div>
        
        <p class="mt-6 text-center text-sm text-gray-500 max-w-md">
            Silakan lakukan transfer ke nomor Virtual Account di atas sebelum waktu habis. Pesanan akan otomatis dibatalkan jika melewati batas waktu.
        </p>
    </main>

    <div class="fixed bottom-10 right-10">
        <a href="{{ route('payment.success') }}" class="bg-[#6A994E] hover:bg-[#597F42] text-white font-bold text-lg px-12 py-3 rounded-full shadow-xl transition transform hover:-translate-y-1 active:scale-95 border-2 border-white/30 tracking-wide">
            Selesai
        </a>
    </div>

    <script>
        function copyToClipboard() {
            const vaNumber = document.getElementById("va-number").innerText.trim();
            navigator.clipboard.writeText(vaNumber).then(() => alert("Kode Virtual Account berhasil disalin!"));
        }

        var countDownDate = {{ $deadline->timestamp }} * 1000;
        var x = setInterval(function() {

            var now = new Date().getTime();
            var distance = countDownDate - now;
            var hours = Math.floor((distance % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
            var minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
            var seconds = Math.floor((distance % (1000 * 60)) / 1000);

            hours = hours < 10 ? "0" + hours : hours;
            minutes = minutes < 10 ? "0" + minutes : minutes;
            seconds = seconds < 10 ? "0" + seconds : seconds;

            document.getElementById("timer").innerHTML = hours + ":" + minutes + ":" + seconds;
            if (distance < 0) {
                clearInterval(x);
                document.getElementById("timer").innerHTML = "WAKTU HABIS";
                document.getElementById("timer").classList.add('text-red-500');
            }
        }, 1000);
    </script>

</body>
</html>