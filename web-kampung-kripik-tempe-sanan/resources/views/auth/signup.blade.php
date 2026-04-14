<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign Up - Kampung Kripik Tempe Sanan</title>
    
    <script src="https://cdn.tailwindcss.com"></script>
    
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=Poppins:wght@400;600&display=swap" rel="stylesheet">
    
    <style>
        .font-playfair { font-family: 'Playfair Display', serif; }
        .font-poppins { font-family: 'Poppins', sans-serif; }
    </style>
</head>

<body class="h-screen w-full overflow-hidden flex bg-[#FFF8E7]">

    <div class="flex-1 flex flex-col justify-center px-10 md:px-20 lg:px-32 bg-[#FFF8E7] z-10">
        
        <h2 class="font-playfair text-4xl font-bold text-[#4A3B32] mb-8">Sign Up</h2>

        @if ($errors->any())
            <div class="mb-6 p-4 bg-red-100 border-l-4 border-red-500 text-red-700 rounded shadow-md font-poppins text-sm">
                <ul class="list-disc pl-5">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('signup') }}" method="POST" class="space-y-6 font-poppins w-full max-w-xl">
            @csrf
            
            <div>
                <label class="block text-sm font-semibold text-[#4A3B32] mb-2">Username</label>
                <input type="text"
                       name="name"
                       required
                       value="{{ old('name') }}" 
                       class="w-full py-1 px-3 rounded-full bg-[#FDECC6] border-2 border-[#8B5E3C] focus:ring-2 focus:ring-yellow-500 outline-none shadow-md text-[#4A3B32]" 
                       autocomplete="off"/>
            </div>

            <div>
                <label class="block text-sm font-semibold text-[#4A3B32] mb-2">Email</label>
                <input type="email"
                       name="email"
                       required
                       value="{{ old('email') }}"
                       class="w-full py-1 px-3 rounded-full bg-[#FDECC6] border-2 border-[#8B5E3C] focus:ring-2 focus:ring-yellow-500 outline-none shadow-md text-[#4A3B32]" 
                       autocomplete="off"/>
            </div>

            <div>
                <label class="block text-sm font-semibold text-[#4A3B32] mb-2">Password</label>
                <input type="password"
                       name="password"
                       required
                       class="w-full py-1 px-3 rounded-full bg-[#FDECC6] border-2 border-[#8B5E3C] focus:ring-2 focus:ring-yellow-500 outline-none shadow-md text-[#4A3B32]" />
            </div>

            <button type="submit"
                    class="w-1/2 block mx-auto py-3 bg-[#FFD166] rounded-full text-[#4A3B32] font-bold text-lg shadow-md hover:shadow-lg hover:opacity-90 transition transform hover:scale-[1.02]">
                Sign Up
            </button>

            <p class="text-center text-sm text-[#4A3B32] mt-4">
                Sudah punya akun? <a href="{{ route('login') }}" class="font-bold underline hover:text-yellow-600">Login</a>
            </p>
        </form>
    </div>

    <div class="relative hidden md:block h-full flex-none shadow-2xl">
        <img src="{{ asset('assets/images/gambar login kripik tempe.png') }}" 
             alt="Kampung Kripik Tempe Sanan" 
             class="h-full w-auto object-cover object-left">
    </div>

</body>
</html>