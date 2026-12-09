<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Akun - KOST-MAPS</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-white min-h-screen flex font-sans text-gray-800">

    <!-- Panel Kiri -->
    <div class="hidden lg:flex lg:w-5/12 bg-[#0f172a] text-white flex-col justify-between p-12 min-h-screen">
        <div>
            <h1 class="text-2xl font-bold tracking-wider mb-24">KOST-MAPS</h1>
            <h2 class="text-4xl font-extrabold leading-tight mb-4">
                Bergabung sekarang dan temukan kemudahan.
            </h2>
            <p class="text-gray-400 text-sm leading-relaxed max-w-sm">
                Daftarkan dirimu sebagai Mahasiswa pencari kost atau Pemilik yang ingin mengelola hunian dengan lebih praktis.
            </p>
        </div>
        <div class="bg-[#2563eb] rounded-2xl p-8 shadow-lg">
            <p class="text-white font-bold text-sm tracking-widest uppercase">
                KOST • NYAMAN • TERPERCAYA
            </p>
        </div>
    </div>

    <!-- Panel Kanan -->
    <div class="w-full lg:w-7/12 flex items-center justify-center p-8 sm:p-12 lg:p-16">
        <div class="w-full max-w-md">
            
            <h2 class="text-3xl font-bold text-gray-900 mb-1">Buat Akun Baru</h2>
            <p class="text-gray-500 text-sm mb-6">Lengkapi data diri di bawah ini untuk mendaftar</p>

            <form method="POST" action="{{ route('register.post') }}" class="space-y-4">
                @csrf
                <input type="hidden" name="role" id="roleInputRegister" value="mahasiswa">

                <!-- Pilihan Role (Daftar sebagai) -->
                <div>
                    <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-2">Daftar sebagai</label>
                    <div class="grid grid-cols-2 gap-3">
                        <div id="btnRegMahasiswa" onclick="selectRoleRegister('mahasiswa')" 
                             class="cursor-pointer border-2 border-[#2563eb] bg-[#eff6ff] rounded-2xl p-3 transition-all duration-200 text-center">
                            <h4 class="font-bold text-[#2563eb] text-sm mb-0.5">Mahasiswa</h4>
                            <p class="text-[10px] text-gray-500 leading-tight">Cari hunian kost</p>
                        </div>

                        <div id="btnRegPemilik" onclick="selectRoleRegister('pemilik')" 
                             class="cursor-pointer border border-gray-200 bg-white rounded-2xl p-3 hover:border-gray-300 transition-all duration-200 text-center">
                            <h4 class="font-bold text-gray-800 text-sm mb-0.5">Pemilik Kost</h4>
                            <p class="text-[10px] text-gray-500 leading-tight">Sewakan hunian</p>
                        </div>
                    </div>
                </div>

                <!-- Input Nama Lengkap -->
                <div>
                    <label class="block text-xs font-semibold text-gray-600 mb-1">Nama Lengkap</label>
                    <input type="text" name="name" value="{{ old('name') }}" required placeholder="Nama Anda"
                           class="w-full px-4 py-3 rounded-xl border border-gray-200 text-sm focus:outline-none focus:ring-2 focus:ring-blue-600 bg-blue-50/30">
                    @error('name') <span class="text-xs text-red-500 font-semibold mt-1 block">{{ $message }}</span> @enderror
                </div>

                <!-- Input Email -->
                <div>
                    <label class="block text-xs font-semibold text-gray-600 mb-1">Alamat Email</label>
                    <input type="email" name="email" value="{{ old('email') }}" required placeholder="nama@email.com"
                           class="w-full px-4 py-3 rounded-xl border border-gray-200 text-sm focus:outline-none focus:ring-2 focus:ring-blue-600 bg-blue-50/30">
                    @error('email') <span class="text-xs text-red-500 font-semibold mt-1 block">{{ $message }}</span> @enderror
                </div>

                <!-- Input Nomor WhatsApp / HP -->
                <div>
                    <label class="block text-xs font-semibold text-gray-600 mb-1">Nomor WhatsApp / HP</label>
                    <input type="text" name="no_hp" value="{{ old('no_hp') }}" required placeholder="081234567890"
                           class="w-full px-4 py-3 rounded-xl border border-gray-200 text-sm focus:outline-none focus:ring-2 focus:ring-blue-600 bg-blue-50/30">
                    @error('no_hp') <span class="text-xs text-red-500 font-semibold mt-1 block">{{ $message }}</span> @enderror
                </div>

                <!-- Input Password -->
                <div>
                    <label class="block text-xs font-semibold text-gray-600 mb-1">Kata Sandi</label>
                    <input type="password" name="password" required placeholder="••••••••"
                           class="w-full px-4 py-3 rounded-xl border border-gray-200 text-sm focus:outline-none focus:ring-2 focus:ring-blue-600 bg-blue-50/30">
                    @error('password') <span class="text-xs text-red-500 font-semibold mt-1 block">{{ $message }}</span> @enderror
                </div>

                <!-- Konfirmasi Password -->
                <div>
                    <label class="block text-xs font-semibold text-gray-600 mb-1">Konfirmasi Kata Sandi</label>
                    <input type="password" name="password_confirmation" required placeholder="••••••••"
                           class="w-full px-4 py-3 rounded-xl border border-gray-200 text-sm focus:outline-none focus:ring-2 focus:ring-blue-600 bg-blue-50/30">
                </div>

                <button type="submit" class="w-full bg-[#2563eb] hover:bg-blue-700 text-white font-semibold py-3 px-4 rounded-xl shadow transition duration-200 text-sm mt-2">
                    Daftar Akun
                </button>

                <div class="text-center pt-2">
                    <a href="{{ route('login') }}" class="text-xs font-semibold text-[#2563eb] hover:underline">
                        Sudah punya akun? Masuk
                    </a>
                </div>
            </form>

        </div>
    </div>

    <script>
        function selectRoleRegister(role) {
            document.getElementById('roleInputRegister').value = role;
            const btnRegMahasiswa = document.getElementById('btnRegMahasiswa');
            const btnRegPemilik = document.getElementById('btnRegPemilik');

            [btnRegMahasiswa, btnRegPemilik].forEach(btn => {
                btn.className = "cursor-pointer border border-gray-200 bg-white rounded-2xl p-3 hover:border-gray-300 transition-all duration-200 text-center";
                btn.querySelector('h4').className = "font-bold text-gray-800 text-sm mb-0.5";
            });

            if (role === 'mahasiswa') {
                btnRegMahasiswa.className = "cursor-pointer border-2 border-[#2563eb] bg-[#eff6ff] rounded-2xl p-3 transition-all duration-200 text-center";
                btnRegMahasiswa.querySelector('h4').className = "font-bold text-[#2563eb] text-sm mb-0.5";
            } else if (role === 'pemilik') {
                btnRegPemilik.className = "cursor-pointer border-2 border-[#2563eb] bg-[#eff6ff] rounded-2xl p-3 transition-all duration-200 text-center";
                btnRegPemilik.querySelector('h4').className = "font-bold text-[#2563eb] text-sm mb-0.5";
            }
        }
    </script>

</body>
</html>