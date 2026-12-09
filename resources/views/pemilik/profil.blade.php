<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil Pemilik - KOST-MAPS</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen font-sans text-gray-800 md:flex">

    <!-- Sidebar Pemilik Desktop -->
    <aside class="hidden md:flex md:w-64 md:shrink-0 bg-[#0f172a] text-white flex-col justify-between p-6">
        <div>
            <h1 class="text-xl font-bold tracking-wider mb-2">KOST-MAPS</h1>
            <p class="text-xs text-gray-400 mb-8 uppercase tracking-widest">Portal Pemilik</p>

            <nav class="space-y-2">
                <a href="{{ route('pemilik.dashboard') }}" class="block px-4 py-3 rounded-xl text-sm text-gray-300 hover:bg-gray-800 transition">Dashboard</a>
                <a href="{{ route('pemilik.datakost') }}" class="block px-4 py-3 rounded-xl text-sm text-gray-300 hover:bg-gray-800 transition">Data kost</a>
                <a href="{{ route('pemilik.tambah') }}" class="block px-4 py-3 rounded-xl text-sm text-gray-300 hover:bg-gray-800 transition">Tambahkan kost</a>
                <a href="{{ route('pemilik.pengajuan') }}" class="block px-4 py-3 rounded-xl text-sm text-gray-300 hover:bg-gray-800 transition">Pengajuan</a>
                <a href="{{ route('pemilik.profil') }}" class="block px-4 py-3 rounded-xl text-sm font-semibold bg-[#2563eb] text-white">Profil</a>
            </nav>
        </div>

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="text-red-400 hover:text-red-300 text-sm font-semibold">Logout</button>
        </form>
    </aside>

    <!-- Main Content -->
    <div class="flex-1 min-w-0 p-4 sm:p-6 md:p-10 overflow-x-hidden">

        <!-- Navigasi Cepat Khusus HP / Tablet Kecil -->
        <div class="md:hidden bg-[#0f172a] text-white rounded-2xl p-4 mb-5">
            <div class="flex items-center justify-between mb-3">
                <div>
                    <h1 class="text-base font-bold tracking-wider">KOST-MAPS</h1>
                    <p class="text-[10px] text-gray-400 uppercase tracking-widest">Portal Pemilik</p>
                </div>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="text-red-400 hover:text-red-300 text-xs font-semibold">Logout</button>
                </form>
            </div>
            <nav class="flex gap-2 overflow-x-auto pb-1">
                <a href="{{ route('pemilik.dashboard') }}" class="px-3 py-2 rounded-xl text-xs text-gray-300 hover:bg-gray-800 whitespace-nowrap">Dashboard</a>
                <a href="{{ route('pemilik.datakost') }}" class="px-3 py-2 rounded-xl text-xs text-gray-300 hover:bg-gray-800 whitespace-nowrap">Data kost</a>
                <a href="{{ route('pemilik.tambah') }}" class="px-3 py-2 rounded-xl text-xs text-gray-300 hover:bg-gray-800 whitespace-nowrap">Tambahkan kost</a>
                <a href="{{ route('pemilik.pengajuan') }}" class="px-3 py-2 rounded-xl text-xs text-gray-300 hover:bg-gray-800 whitespace-nowrap">Pengajuan</a>
                <a href="{{ route('pemilik.profil') }}" class="px-3 py-2 rounded-xl text-xs font-semibold bg-[#2563eb] text-white whitespace-nowrap">Profil</a>
            </nav>
        </div>

        <h2 class="text-2xl sm:text-3xl font-bold text-gray-800 mb-1">Profil Pemilik Kost</h2>
        <p class="text-gray-500 text-xs sm:text-sm mb-6 sm:mb-8">Kelola informasi data diri dan akun pemilik hunian.</p>

        <div class="max-w-2xl bg-white rounded-2xl sm:rounded-3xl p-4 sm:p-6 md:p-8 shadow-sm border border-gray-100 space-y-6 sm:space-y-8">

            <!-- Form Edit Profil & Foto Profil (Menyatu) -->
            <form method="POST" action="{{ route('profil.update') }}" enctype="multipart/form-data" class="space-y-5 sm:space-y-6">
                @csrf
                @method('PUT')

                @if(session('success_profil'))
                    <div class="p-3 bg-green-100 text-green-700 text-xs rounded-xl font-medium">
                        {{ session('success_profil') }}
                    </div>
                @endif

                <!-- Area Foto Profil & Header User -->
                <div class="flex flex-col sm:flex-row items-center sm:items-center text-center sm:text-left gap-4 sm:gap-5 pb-5 sm:pb-6 border-b border-gray-100">
                    <div class="relative group shrink-0">
                        @if(auth()->user()->foto_profil)
                            <img id="previewFoto" src="{{ asset('storage/' . auth()->user()->foto_profil) }}"
                                 class="w-20 h-20 rounded-full object-cover border-2 border-blue-500 shadow-sm">
                        @else
                            <div id="previewFallback" class="w-20 h-20 rounded-full bg-blue-100 text-blue-600 flex items-center justify-center font-bold text-3xl">
                                {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                            </div>
                            <img id="previewFoto" class="w-20 h-20 rounded-full object-cover border-2 border-blue-500 shadow-sm hidden">
                        @endif

                        <!-- Tombol Pilih Foto (Badge Kamera) -->
                        <label for="foto_profil" class="absolute bottom-0 right-0 bg-[#2563eb] text-white p-2 rounded-full cursor-pointer shadow-md hover:bg-blue-700 transition">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"></path>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z"></path>
                            </svg>
                        </label>
                        <input type="file" id="foto_profil" name="foto_profil" accept="image/*" class="hidden" onchange="previewImage(event)">
                    </div>

                    <div class="min-w-0">
                        <h3 class="text-lg sm:text-xl font-bold text-gray-800 break-words">{{ auth()->user()->name }}</h3>
                        <p class="text-xs sm:text-sm text-gray-500 break-all">{{ auth()->user()->email }}</p>
                        <span class="inline-block mt-1.5 px-3 py-1 bg-green-50 text-green-600 font-bold text-[10px] rounded-full uppercase">
                            ROLE: {{ auth()->user()->role }}
                        </span>
                    </div>
                </div>

                <!-- Input Nama Lengkap -->
                <div>
                    <label class="block text-xs font-semibold text-gray-600 mb-1">Nama Lengkap</label>
                    <input type="text" name="name" value="{{ old('name', auth()->user()->name) }}" required
                           class="w-full px-3.5 sm:px-4 py-2.5 sm:py-3 rounded-xl border border-gray-200 text-xs sm:text-sm focus:outline-none focus:ring-2 focus:ring-blue-600">
                    @error('name') <span class="text-xs text-red-500">{{ $message }}</span> @enderror
                </div>

                <!-- Input Email -->
                <div>
                    <label class="block text-xs font-semibold text-gray-600 mb-1">Alamat Email</label>
                    <input type="email" name="email" value="{{ old('email', auth()->user()->email) }}" required
                           class="w-full px-3.5 sm:px-4 py-2.5 sm:py-3 rounded-xl border border-gray-200 text-xs sm:text-sm focus:outline-none focus:ring-2 focus:ring-blue-600">
                    @error('email') <span class="text-xs text-red-500">{{ $message }}</span> @enderror
                </div>

                <button type="submit" class="w-full sm:w-auto bg-[#2563eb] hover:bg-blue-700 text-white font-semibold px-6 py-2.5 rounded-xl text-xs sm:text-sm transition">
                    Simpan Perubahan
                </button>
            </form>

            <hr class="border-gray-100">

            <!-- Form Ubah Password -->
            <form method="POST" action="{{ route('password.update') }}" class="space-y-4">
                @csrf
                @method('PUT')

                <h4 class="font-bold text-gray-800 text-sm sm:text-base">Ubah Kata Sandi</h4>

                @if(session('success_password'))
                    <div class="p-3 bg-green-100 text-green-700 text-xs rounded-xl font-medium">
                        {{ session('success_password') }}
                    </div>
                @endif

                <div>
                    <label class="block text-xs font-semibold text-gray-600 mb-1">Kata Sandi Saat Ini</label>
                    <input type="password" name="current_password" required placeholder="••••••••"
                           class="w-full px-3.5 sm:px-4 py-2.5 sm:py-3 rounded-xl border border-gray-200 text-xs sm:text-sm focus:outline-none focus:ring-2 focus:ring-blue-600">
                    @error('current_password') <span class="text-xs text-red-500">{{ $message }}</span> @enderror
                </div>

                <div>
                    <label class="block text-xs font-semibold text-gray-600 mb-1">Kata Sandi Baru</label>
                    <input type="password" name="password" required placeholder="••••••••"
                           class="w-full px-3.5 sm:px-4 py-2.5 sm:py-3 rounded-xl border border-gray-200 text-xs sm:text-sm focus:outline-none focus:ring-2 focus:ring-blue-600">
                    @error('password') <span class="text-xs text-red-500">{{ $message }}</span> @enderror
                </div>

                <div>
                    <label class="block text-xs font-semibold text-gray-600 mb-1">Konfirmasi Kata Sandi Baru</label>
                    <input type="password" name="password_confirmation" required placeholder="••••••••"
                           class="w-full px-3.5 sm:px-4 py-2.5 sm:py-3 rounded-xl border border-gray-200 text-xs sm:text-sm focus:outline-none focus:ring-2 focus:ring-blue-600">
                </div>

                <button type="submit" class="w-full sm:w-auto bg-gray-800 hover:bg-gray-900 text-white font-semibold px-6 py-2.5 rounded-xl text-xs sm:text-sm transition">
                    Perbarui Password
                </button>
            </form>

        </div>
    </div>

    <script>
        function previewImage(event) {
            if (!event.target.files || !event.target.files[0]) return;
            const reader = new FileReader();
            reader.onload = function() {
                const output = document.getElementById('previewFoto');
                const fallback = document.getElementById('previewFallback');
                output.src = reader.result;
                output.classList.remove('hidden');
                if(fallback) fallback.classList.add('hidden');
            }
            reader.readAsDataURL(event.target.files[0]);
        }
    </script>

</body>
</html>
