<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil Saya</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        .font-playfair { font-family: 'Playfair Display', serif; }
        .font-poppins { font-family: 'Poppins', sans-serif; }
    </style>
</head>

<body class="bg-[#FFF8E7] font-poppins text-[#4A3B32] min-h-screen flex flex-col relative">

    <header class="w-full bg-[#8B5E3C] py-6 shadow-xl rounded-b-[30px] mb-6 relative z-10">
        <div class="max-w-6xl mx-auto px-6 flex items-center justify-center">
            <h1 class="font-playfair text-3xl font-bold text-[#F3DDAE] tracking-widest">
                Profil Saya
            </h1>
        </div>
    </header>


    <main class="flex-1 w-full max-w-6xl mx-auto px-6 pt-4 pb-8 flex flex-col items-center">
        
        <div class="w-full flex justify-start mb-6">
            <a href="{{ route('home') }}" 
               class="bg-[#8B5E3C] w-12 h-12 flex items-center justify-center rounded-full shadow-lg border-2 border-[#D9A520] hover:scale-110 transition group">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-[#FFF8E7] transform group-hover:-translate-x-1 transition" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="3">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7" />
                </svg>
            </a>
        </div>

        <form id="profile-form" action="{{ route('profile.update') }}" method="POST" enctype="multipart/form-data" class="w-full max-w-4xl">
            @csrf
            @method('PUT')

            <div class="bg-[#FFD166] rounded-[40px] shadow-2xl border-4 border-[#E5C15C] p-8 md:p-12 flex flex-col md:flex-row gap-10 items-center">
                
                <div class="flex flex-col items-center gap-4 shrink-0">
                    <div class="w-40 h-40 bg-[#FFF8E7] rounded-full border-[6px] border-white shadow-xl flex items-center justify-center overflow-hidden relative">
                        @if($user->avatar)
                            <img id="avatar-preview" src="{{ asset('storage/' . $user->avatar) }}" class="w-full h-full object-cover">
                            <div id="avatar-initial" class="hidden text-[#8B5E3C] text-6xl font-playfair font-bold">
                                {{ substr($user->name, 0, 1) }}
                            </div>
                        @else
                            <div id="avatar-initial" class="text-[#8B5E3C] text-6xl font-playfair font-bold">
                                {{ substr($user->name, 0, 1) }}
                            </div>
                            <img id="avatar-preview" class="hidden w-full h-full object-cover">
                        @endif
                    </div>

                    <input type="file" name="avatar" id="avatar-input" class="hidden" accept="image/*" disabled onchange="previewImage(event)">
                    
                    <label for="avatar-input" id="btn-change-photo" class="hidden cursor-pointer bg-[#8B5E3C] hover:bg-[#6b452b] text-[#F3DDAE] text-xs font-bold py-2 px-4 rounded-full shadow transition">
                        📷 Ubah Foto
                    </label>
                </div>

                <div class="flex-1 w-full space-y-5">
                    
                    <div>
                        <label class="block text-sm font-bold text-[#8B5E3C] mb-1 ml-2">Username / Nama</label>
                        <input type="text" name="name" id="name-input" value="{{ $user->name }}" 
                               class="w-full bg-[#FFF8E7] border-2 border-transparent rounded-2xl px-5 py-3 text-[#4A3B32] font-semibold focus:bg-white focus:border-[#8B5E3C] focus:outline-none transition disabled:opacity-80"
                               readonly>
                    </div>

                    <div>
                        <label class="block text-sm font-bold text-[#8B5E3C] mb-1 ml-2">Email</label>
                        <input type="email" name="email" id="email-input" value="{{ $user->email }}" 
                               class="w-full bg-[#FFF8E7] border-2 border-transparent rounded-2xl px-5 py-3 text-[#4A3B32] font-semibold focus:bg-white focus:border-[#8B5E3C] focus:outline-none transition disabled:opacity-80"
                               readonly>
                    </div>

                    <div>
                        <label class="block text-sm font-bold text-[#8B5E3C] mb-1 ml-2">Nomor Telepon</label>
                        <input type="text" name="phone" id="phone-input" value="{{ $user->phone ?? '-' }}" 
                               class="w-full bg-[#FFF8E7] border-2 border-transparent rounded-2xl px-5 py-3 text-[#4A3B32] font-semibold focus:bg-white focus:border-[#8B5E3C] focus:outline-none transition disabled:opacity-80"
                               readonly>
                    </div>

                </div>
            </div>

            <div class="mt-8 flex flex-col md:flex-row justify-center items-center gap-4">
                
                <button type="button" id="btn-edit" onclick="enableEditMode()" 
                        class="w-full md:w-auto px-10 py-3 bg-[#6C994E] hover:bg-[#66C994E] text-[#FFF8E7] font-bold rounded-xl shadow-lg transition transform active:scale-95 flex items-center justify-center gap-2">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                        <path d="M13.586 3.586a2 2 0 112.828 2.828l-.793.793-2.828-2.828.793-.793zM11.379 5.793L3 14.172V17h2.828l8.38-8.379-2.83-2.828z" />
                    </svg>
                    Ubah Biodata
                </button>

                <button type="submit" id="btn-save" class="hidden w-full md:w-auto px-10 py-3 bg-[#6A994E] hover:bg-[#597F42] text-[#FFF8E7] font-bold rounded-xl shadow-lg transition transform active:scale-95 flex items-center justify-center gap-2">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                        <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd" />
                    </svg>
                    Simpan
                </button>

        </form> <form action="{{ route('logout') }}" method="POST" class="w-full md:w-auto">
                    @csrf
                    <button type="submit" class="w-full md:w-auto px-10 py-3 bg-[#6C994E] hover-[#6A994E] text-[#FFF8E7] font-bold rounded-xl border-4 border-red-200 transition transform active:scale-95 flex items-center justify-center gap-2 shadow-sm">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                            <path fill-rule="evenodd" d="M3 3a1 1 0 00-1 1v12a1 1 0 102 0V4a1 1 0 00-1-1zm10.293 9.293a1 1 0 001.414 1.414l3-3a1 1 0 000-1.414l-3-3a1 1 0 10-1.414 1.414L14.586 9H7a1 1 0 100 2h7.586l-1.293 1.293z" clip-rule="evenodd" />
                        </svg>
                        Logout
                    </button>
                </form>

            </div>

    </main>

    <script>
        function enableEditMode() {
            const nameInput = document.getElementById('name-input');
            const emailInput = document.getElementById('email-input');
            const phoneInput = document.getElementById('phone-input');
            const avatarInput = document.getElementById('avatar-input');
            const btnChangePhoto = document.getElementById('btn-change-photo');
            
            const btnEdit = document.getElementById('btn-edit');
            const btnSave = document.getElementById('btn-save');

            nameInput.removeAttribute('readonly');
            emailInput.removeAttribute('readonly');
            phoneInput.removeAttribute('readonly');
            avatarInput.removeAttribute('disabled');

            [nameInput, emailInput, phoneInput].forEach(input => {
                input.classList.remove('bg-[#FFF8E7]', 'border-transparent');
                input.classList.add('bg-white', 'border-[#8B5E3C]');
            });
            btnChangePhoto.classList.remove('hidden');
            btnEdit.classList.add('hidden');
            btnSave.classList.remove('hidden');
            nameInput.focus();
        }

        function previewImage(event) {
            const input = event.target;
            const preview = document.getElementById('avatar-preview');
            const initial = document.getElementById('avatar-initial');

            if (input.files && input.files[0]) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    preview.src = e.target.result;
                    preview.classList.remove('hidden');
                    if(initial) initial.classList.add('hidden');
                }
                reader.readAsDataURL(input.files[0]);
            }
        }
    </script>

</body>
</html>