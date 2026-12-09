<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cari Kost - KOST-MAPS</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen font-sans text-gray-800 md:flex">

    <!-- Sidebar Mahasiswa Desktop -->
    <aside class="hidden md:flex md:w-64 md:shrink-0 bg-[#0f172a] text-white flex-col justify-between p-6">
        <div>
            <h1 class="text-xl font-bold tracking-wider mb-2">KOST-MAPS</h1>
            <p class="text-xs text-gray-400 mb-8 uppercase tracking-widest">Portal Mahasiswa</p>

            <nav class="space-y-2">
                <a href="{{ route('mahasiswa.dashboard') }}" class="block px-4 py-3 rounded-xl text-sm text-gray-300 hover:bg-gray-800 transition">Dashboard</a>
                <a href="{{ route('mahasiswa.cari') }}" class="block px-4 py-3 rounded-xl text-sm font-semibold bg-[#2563eb] text-white">Cari Kost</a>
                <a href="{{ route('mahasiswa.favorit') }}" class="block px-4 py-3 rounded-xl text-sm text-gray-300 hover:bg-gray-800 transition">Favorit</a>
                <a href="{{ route('mahasiswa.profil') }}" class="block px-4 py-3 rounded-xl text-sm text-gray-300 hover:bg-gray-800 transition">Profil Saya</a>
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
                    <p class="text-[10px] text-gray-400 uppercase tracking-widest">Portal Mahasiswa</p>
                </div>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="text-red-400 hover:text-red-300 text-xs font-semibold">Logout</button>
                </form>
            </div>
            <nav class="flex gap-2 overflow-x-auto pb-1">
                <a href="{{ route('mahasiswa.dashboard') }}" class="px-3 py-2 rounded-xl text-xs text-gray-300 hover:bg-gray-800 whitespace-nowrap">Dashboard</a>
                <a href="{{ route('mahasiswa.cari') }}" class="px-3 py-2 rounded-xl text-xs font-semibold bg-[#2563eb] text-white whitespace-nowrap">Cari Kost</a>
                <a href="{{ route('mahasiswa.favorit') }}" class="px-3 py-2 rounded-xl text-xs text-gray-300 hover:bg-gray-800 whitespace-nowrap">Favorit</a>
                <a href="{{ route('mahasiswa.profil') }}" class="px-3 py-2 rounded-xl text-xs text-gray-300 hover:bg-gray-800 whitespace-nowrap">Profil Saya</a>
            </nav>
        </div>

        <div class="mb-6 sm:mb-8">
            <h2 class="text-2xl sm:text-3xl font-bold text-gray-800">Pencarian & Filter Kost</h2>
            <p class="text-gray-500 text-xs sm:text-sm mt-0.5">Gunakan filter di bawah untuk menemukan hunian impianmu.</p>
        </div>

        <!-- Form Filter Pencarian -->
        <form method="GET" action="{{ route('mahasiswa.cari') }}" class="bg-white p-4 sm:p-6 rounded-2xl sm:rounded-3xl shadow-sm border border-gray-100 mb-6 sm:mb-8 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
            <div>
                <label class="block text-xs font-semibold text-gray-600 mb-1">Cari Nama Kost</label>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Misal: Kost Melati..."
                       class="w-full px-3.5 sm:px-4 py-2.5 rounded-xl border border-gray-200 text-xs sm:text-sm focus:outline-none focus:ring-2 focus:ring-blue-600">
            </div>

            <div>
                <label class="block text-xs font-semibold text-gray-600 mb-1">Tipe Kost</label>
                <select name="tipe" class="w-full px-3.5 sm:px-4 py-2.5 rounded-xl border border-gray-200 text-xs sm:text-sm focus:outline-none focus:ring-2 focus:ring-blue-600">
                    <option value="">Semua Tipe</option>
                    <option value="putra" {{ request('tipe') === 'putra' ? 'selected' : '' }}>Putra</option>
                    <option value="putri" {{ request('tipe') === 'putri' ? 'selected' : '' }}>Putri</option>
                    <option value="campur" {{ request('tipe') === 'campur' ? 'selected' : '' }}>Campur</option>
                </select>
            </div>

            <div>
                <label class="block text-xs font-semibold text-gray-600 mb-1">Harga Maksimal (Rp)</label>
                <input type="number" name="max_harga" value="{{ request('max_harga') }}" placeholder="Misal: 1000000"
                       class="w-full px-3.5 sm:px-4 py-2.5 rounded-xl border border-gray-200 text-xs sm:text-sm focus:outline-none focus:ring-2 focus:ring-blue-600">
            </div>

            <div class="flex items-end">
                <button type="submit" class="w-full bg-[#2563eb] hover:bg-blue-700 text-white font-semibold py-2.5 rounded-xl text-xs sm:text-sm transition">
                    Terapkan Filter
                </button>
            </div>
        </form>

        <!-- Hasil Pencarian -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4 sm:gap-6">
            @forelse($daftarKos as $kos)
                <div class="bg-white rounded-2xl sm:rounded-3xl p-4 sm:p-5 shadow-sm border border-gray-100 flex flex-col justify-between hover:shadow-md transition">
                    <div>
                        <div class="w-full h-40 sm:h-44 bg-gray-200 rounded-2xl overflow-hidden mb-4 relative">
                            @if($kos->foto_kos)
                                <img src="{{ asset('storage/' . $kos->foto_kos) }}" alt="{{ $kos->nama_kos }}" class="w-full h-full object-cover">
                            @else
                                <img src="https://images.unsplash.com/photo-1522708323590-d24dbb6b0267?auto=format&fit=crop&w=600&q=80" alt="Default Kost" class="w-full h-full object-cover">
                            @endif

                            <div class="absolute top-3 left-3 flex flex-wrap gap-1.5 sm:gap-2">
                                <span class="px-3 py-1 bg-white/90 backdrop-blur-md text-gray-800 text-[10px] font-bold rounded-full capitalize">
                                    {{ $kos->tipe_kos }}
                                </span>
                                <span class="px-3 py-1 {{ $kos->status_kamar === 'Tersedia' ? 'bg-green-500' : 'bg-red-500' }} text-white text-[10px] font-bold rounded-full">
                                    {{ $kos->status_kamar }}
                                </span>
                            </div>
                        </div>

                        <h4 class="font-bold text-gray-900 text-sm sm:text-base mb-1">{{ $kos->nama_kos }}</h4>
                        <p class="text-xs text-gray-500 line-clamp-2 mb-3">{{ $kos->deskripsi }}</p>
                    </div>

                    <div class="pt-3 border-t border-gray-100 flex items-center justify-between gap-2">
                        <div>
                            <p class="text-[10px] text-gray-400">Harga Sewa</p>
                            <p class="text-xs sm:text-sm font-bold text-blue-600">Rp {{ number_format($kos->tarif_sewa, 0, ',', '.') }}<span class="text-[10px] text-gray-400 font-normal">/bln</span></p>
                        </div>
                        <a href="{{ route('kos.detail', $kos->id) }}" class="bg-blue-50 text-blue-600 hover:bg-blue-600 hover:text-white px-3.5 sm:px-4 py-2 rounded-xl text-xs font-semibold transition whitespace-nowrap">
                            Detail
                        </a>
                    </div>
                </div>
            @empty
                <div class="col-span-full bg-white p-8 sm:p-12 rounded-2xl sm:rounded-3xl text-center border border-gray-100">
                    <p class="text-gray-400 text-xs sm:text-sm">Tidak ada data kost yang sesuai dengan kriteria pencarianmu.</p>
                </div>
            @endforelse
        </div>
    </div>

</body>
</html>
