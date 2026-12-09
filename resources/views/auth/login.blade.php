<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - KOST-MAPS</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-white min-h-screen flex font-sans text-gray-800">

    <!-- Panel Kiri -->
    <div class="hidden lg:flex lg:w-5/12 bg-[#0f172a] text-white flex-col justify-between p-12 min-h-screen">
        <div>
            <h1 class="text-2xl font-bold tracking-wider mb-24">KOST-MAPS</h1>
            <h2 class="text-4xl font-extrabold leading-tight mb-4">
                Temukan tempat tinggal yang cocok untukmu.
            </h2>
            <p class="text-gray-400 text-sm leading-relaxed max-w-sm">
                Jangan cuma mencari bahu untuk bersandar, cari juga hunian yang bikin betah seharian. Ayo temukan hunian impianmu disini!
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
            
            <h2 class="text-3xl font-bold text-gray-900 mb-1">Selamat datang kembali!</h2>
            <p class="text-gray-500 text-sm mb-6">Masuk ke akun KOST-MAPS untuk melanjutkan</p>

            <form method="POST" action="{{ route('login.post') }}" class="space-y-4">
                @csrf
                <input type="hidden" name="role" id="roleInput" value="{{ old('role', 'mahasiswa') }}">

                <!-- Pilihan Role -->
                <div>
                    <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-2">Masuk sebagai</label>
                    <div class="grid grid-cols-3 gap-3">
                        <div id="btnMahasiswa" onclick="selectRole('mahasiswa')" 
                             class="cursor-pointer border border-gray-200 bg-white rounded-2xl p-3 transition-all duration-200 text-center">
                            <h4 class="font-bold text-gray-800 text-sm mb-0.5">Mahasiswa</h4>
                            <p class="text-[10px] text-gray-500 leading-tight">Cari dan simpan kost</p>
                        </div>

                        <div id="btnPemilik" onclick="selectRole('pemilik')" 
                             class="cursor-pointer border border-gray-200 bg-white rounded-2xl p-3 transition-all duration-200 text-center">
                            <h4 class="font-bold text-gray-800 text-sm mb-0.5">Pemilik Kost</h4>
                            <p class="text-[10px] text-gray-500 leading-tight">Kelola data kost</p>
                        </div>

                        <div id="btnAdmin" onclick="selectRole('admin')" 
                             class="cursor-pointer border border-gray-200 bg-white rounded-2xl p-3 transition-all duration-200 text-center">
                            <h4 class="font-bold text-gray-800 text-sm mb-0.5">Admin</h4>
                            <p class="text-[10px] text-gray-500 leading-tight">Verifikasi kost</p>
                        </div>
                    </div>
                </div>

                <!-- Input Email atau No. HP -->
                <div>
                    <label for="login" class="block text-xs font-semibold text-gray-600 mb-1">Email atau Nomor HP</label>
                    <input id="login" type="text" name="login" value="{{ old('login') }}" required autofocus 
                           placeholder="nama@email.com / 081234567890"
                           class="w-full px-4 py-3 rounded-xl border {{ $errors->has('login') ? 'border-red-500 focus:ring-red-500' : 'border-gray-200 focus:ring-blue-600' }} text-sm focus:outline-none focus:ring-2 bg-blue-50/30 transition">
                    
                    <!-- Pesan Error di bawah Email/No HP -->
                    @error('login')
                        <span class="text-xs text-red-500 font-semibold mt-1.5 flex items-center gap-1">
                            ⚠️ {{ $message }}
                        </span>
                    @enderror
                </div>

                <!-- Input Password -->
                <div>
                    <label for="password" class="block text-xs font-semibold text-gray-600 mb-1">Kata sandi</label>
                    <input id="password" type="password" name="password" required 
                           placeholder="••••••••"
                           class="w-full px-4 py-3 rounded-xl border {{ $errors->has('password') ? 'border-red-500 focus:ring-red-500' : 'border-gray-200 focus:ring-blue-600' }} text-sm focus:outline-none focus:ring-2 bg-blue-50/30 transition">
                    
                    <!-- Pesan Error di bawah Password -->
                    @error('password')
                        <span class="text-xs text-red-500 font-semibold mt-1.5 flex items-center gap-1">
                            ⚠️ {{ $message }}
                        </span>
                    @enderror
                </div>

                <button type="submit" class="w-full bg-[#2563eb] hover:bg-blue-700 text-white font-semibold py-3 px-4 rounded-xl shadow transition duration-200 text-sm mt-2">
                    Masuk
                </button>

                <div class="text-center pt-2">
                    <a href="{{ route('register') }}" class="text-xs font-semibold text-[#2563eb] hover:underline">
                        Belum memiliki akun? Daftar
                    </a>
                </div>
            </form>

        </div>
    </div>

    <script>
        function selectRole(role) {
            document.getElementById('roleInput').value = role;
            const btnMahasiswa = document.getElementById('btnMahasiswa');
            const btnPemilik = document.getElementById('btnPemilik');
            const btnAdmin = document.getElementById('btnAdmin');

            [btnMahasiswa, btnPemilik, btnAdmin].forEach(btn => {
                btn.className = "cursor-pointer border border-gray-200 bg-white rounded-2xl p-3 hover:border-gray-300 transition-all duration-200 text-center";
                btn.querySelector('h4').className = "font-bold text-gray-800 text-sm mb-0.5";
            });

            const activeBtn = role === 'mahasiswa' ? btnMahasiswa : (role === 'pemilik' ? btnPemilik : btnAdmin);
            activeBtn.className = "cursor-pointer border-2 border-[#2563eb] bg-[#eff6ff] rounded-2xl p-3 transition-all duration-200 text-center";
            activeBtn.querySelector('h4').className = "font-bold text-[#2563eb] text-sm mb-0.5";
        }

        // Set role terpilih sesuai value awal
        document.addEventListener('DOMContentLoaded', () => {
            selectRole(document.getElementById('roleInput').value);
        });
    </script>

</body>
</html>