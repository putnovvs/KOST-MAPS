<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Mahasiswa - KOST-MAPS</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-50 min-h-screen font-sans text-gray-800 md:flex">

    <!-- Sidebar Mahasiswa Desktop (Navy Blue) -->
    <aside class="hidden md:flex md:w-64 md:shrink-0 bg-[#0f172a] text-white flex-col justify-between p-6">
        <div>
            <h1 class="text-xl font-bold tracking-wider mb-1">KOST-MAPS</h1>
            <p class="text-[10px] text-gray-400 mb-8 uppercase tracking-widest">PORTAL MAHASISWA</p>

            <nav class="space-y-2">
                <a href="{{ route('mahasiswa.dashboard') }}" class="block px-4 py-3 rounded-xl text-sm font-semibold bg-[#2563eb] text-white shadow-sm">Dashboard</a>
                <a href="{{ route('mahasiswa.cari') }}" class="block px-4 py-3 rounded-xl text-sm text-gray-400 hover:text-white hover:bg-gray-800/60 transition">Cari Kost</a>
                <a href="{{ route('mahasiswa.favorit') }}" class="block px-4 py-3 rounded-xl text-sm text-gray-400 hover:text-white hover:bg-gray-800/60 transition">Favorit</a>
                <a href="{{ route('mahasiswa.profil') }}" class="block px-4 py-3 rounded-xl text-sm text-gray-400 hover:text-white hover:bg-gray-800/60 transition">Profil</a>
            </nav>
        </div>

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="text-red-400 hover:text-red-300 text-sm font-semibold">Logout</button>
        </form>
    </aside>

    <!-- Main Content -->
    <div class="flex-1 min-w-0 p-4 sm:p-6 md:p-8 overflow-x-hidden">

        <!-- Navigasi Cepat Khusus HP / Tablet Kecil -->
        <div class="md:hidden bg-[#0f172a] text-white rounded-2xl p-4 mb-5">
            <div class="flex items-center justify-between mb-3">
                <div>
                    <h1 class="text-base font-bold tracking-wider">KOST-MAPS</h1>
                    <p class="text-[10px] text-gray-400 uppercase tracking-widest">PORTAL MAHASISWA</p>
                </div>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="text-red-400 hover:text-red-300 text-xs font-semibold">Logout</button>
                </form>
            </div>
            <nav class="flex gap-2 overflow-x-auto pb-1">
                <a href="{{ route('mahasiswa.dashboard') }}" class="px-3 py-2 rounded-xl text-xs font-semibold bg-[#2563eb] text-white whitespace-nowrap">Dashboard</a>
                <a href="{{ route('mahasiswa.cari') }}" class="px-3 py-2 rounded-xl text-xs text-gray-300 hover:text-white hover:bg-gray-800/60 whitespace-nowrap">Cari Kost</a>
                <a href="{{ route('mahasiswa.favorit') }}" class="px-3 py-2 rounded-xl text-xs text-gray-300 hover:text-white hover:bg-gray-800/60 whitespace-nowrap">Favorit</a>
                <a href="{{ route('mahasiswa.profil') }}" class="px-3 py-2 rounded-xl text-xs text-gray-300 hover:text-white hover:bg-gray-800/60 whitespace-nowrap">Profil</a>
            </nav>
        </div>

        <!-- Header & Dropdown Profil -->
        <div class="flex flex-col sm:flex-row sm:justify-between sm:items-start gap-3 mb-6">
            <div>
                <h2 class="text-xl sm:text-2xl font-bold text-gray-900 break-words">Selamat datang, {{ auth()->user()->name }}</h2>
                <p class="text-xs text-gray-500 mt-0.5">Temukan kost yang nyaman dan sesuai kebutuhanmu.</p>
            </div>

            <!-- Dropdown Profil Mahasiswa -->
            <div class="relative self-start">
                <button class="bg-white border border-gray-200 px-4 py-2 rounded-xl text-xs font-semibold text-gray-700 flex items-center gap-2 shadow-sm hover:bg-gray-50 whitespace-nowrap">
                    <span>Profil mahasiswa</span>
                    <svg class="w-3.5 h-3.5 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                </button>
            </div>
        </div>

        <!-- Bar Pencarian Cepat -->
        <form method="GET" action="{{ route('mahasiswa.cari') }}" class="flex flex-col sm:flex-row gap-2.5 sm:gap-3 mb-6">
            <input type="text" name="search" placeholder="Cari lokasi, kampus, atau nama kost"
                   class="w-full sm:flex-1 min-w-0 bg-white border border-gray-200 rounded-xl px-4 py-3 text-xs sm:text-sm focus:outline-none focus:ring-2 focus:ring-blue-600 shadow-sm placeholder-gray-400">
            <button type="submit" class="w-full sm:w-auto bg-[#2563eb] hover:bg-blue-700 text-white text-xs font-semibold px-6 py-3 rounded-xl shadow transition whitespace-nowrap">
                Cari Kost
            </button>
        </form>

        <!-- Banner Promo Biru Tua -->
        <div class="bg-[#0f172a] text-white rounded-2xl p-5 sm:p-7 mb-6 sm:mb-8 flex flex-col sm:flex-row sm:justify-between sm:items-center gap-4 shadow-sm">
            <div>
                <h3 class="text-lg sm:text-xl font-bold mb-1">Temukan kost terbaik dekat kampusmu</h3>
                <p class="text-xs text-gray-400">Bandingkan fasilitas dan temukan tempat tinggal yang pas.</p>
            </div>
            <a href="{{ route('mahasiswa.cari') }}" class="bg-[#2563eb] hover:bg-blue-700 text-white text-xs font-semibold px-5 py-2.5 rounded-xl shadow transition whitespace-nowrap self-start sm:self-auto">
                Mulai Cari
            </a>
        </div>

        <!-- Section Jelajahi Kategori -->
        <div class="mb-6 sm:mb-8">
            <h4 class="text-sm font-bold text-gray-800 mb-3">Jelajahi kategori</h4>
            <div class="flex flex-wrap gap-2 sm:gap-2.5">
                <a href="{{ route('mahasiswa.cari', ['tipe' => 'putra']) }}" class="bg-blue-50/80 border border-blue-100 text-[#2563eb] text-xs font-medium px-3.5 sm:px-4 py-1.5 rounded-full hover:bg-blue-100 transition">Kost Putra</a>
                <a href="{{ route('mahasiswa.cari', ['tipe' => 'putri']) }}" class="bg-blue-50/80 border border-blue-100 text-[#2563eb] text-xs font-medium px-3.5 sm:px-4 py-1.5 rounded-full hover:bg-blue-100 transition">Kost Putri</a>
                <a href="{{ route('mahasiswa.cari', ['tipe' => 'campur']) }}" class="bg-blue-50/80 border border-blue-100 text-[#2563eb] text-xs font-medium px-3.5 sm:px-4 py-1.5 rounded-full hover:bg-blue-100 transition">Kost Campur</a>
                <a href="{{ route('mahasiswa.cari', ['search' => 'AC']) }}" class="bg-blue-50/80 border border-blue-100 text-[#2563eb] text-xs font-medium px-3.5 sm:px-4 py-1.5 rounded-full hover:bg-blue-100 transition">AC</a>
                <a href="{{ route('mahasiswa.cari', ['search' => 'WiFi']) }}" class="bg-blue-50/80 border border-blue-100 text-[#2563eb] text-xs font-medium px-3.5 sm:px-4 py-1.5 rounded-full hover:bg-blue-100 transition">Wi-Fi</a>
            </div>
        </div>

        <!-- Section Rekomendasi Kost -->
        <div>
            <h4 class="text-sm font-bold text-gray-800 mb-4">Rekomendasi kost</h4>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4 sm:gap-6">
                @forelse($daftarKos as $kos)
                    <div class="bg-white border border-gray-100 rounded-2xl p-4 shadow-sm flex flex-col justify-between hover:shadow-md transition">
                        <div>
                            <!-- Placeholder / Foto Kost Box Soft Blue -->
                            <div class="w-full h-36 sm:h-40 bg-[#eff6ff] rounded-xl mb-4 overflow-hidden flex items-center justify-center text-blue-300 font-medium text-xs">
                                @if($kos->foto_kos)
                                    <img src="{{ asset('storage/' . $kos->foto_kos) }}" alt="{{ $kos->nama_kos }}" class="w-full h-full object-cover">
                                @else
                                    <span>Foto kost</span>
                                @endif
                            </div>

                            <h5 class="font-bold text-gray-900 text-sm mb-1">{{ $kos->nama_kos }}</h5>
                            <p class="text-[11px] text-gray-400 line-clamp-1 mb-3">{{ $kos->deskripsi }}</p>
                        </div>

                        <div>
                            <p class="text-xs font-bold text-blue-600 mb-2">Rp {{ number_format($kos->tarif_sewa, 0, ',', '.') }} <span class="text-[10px] text-gray-400 font-normal">/ bulan</span></p>

                            <div class="text-right">
                                <a href="{{ route('kos.detail', $kos->id) }}" class="text-xs font-semibold text-blue-600 hover:underline inline-flex items-center gap-1">
                                    Lihat detail →
                                </a>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-span-full bg-white p-8 rounded-2xl text-center border border-gray-100">
                        <p class="text-gray-400 text-xs">Belum ada rekomendasi kost yang disetujui untuk ditampilkan.</p>
                    </div>
                @endforelse
            </div>
        </div>

    </div>

</body>
</html>
