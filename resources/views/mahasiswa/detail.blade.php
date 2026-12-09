<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Kost - {{ $kos->nama_kos }}</title>
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- Leaflet CSS -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin="" />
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

        <div class="mb-5 sm:mb-6">
            <a href="{{ route('mahasiswa.cari') }}" class="text-xs font-semibold text-blue-600 hover:underline mb-2 inline-block">← Kembali ke Pencarian</a>
            <h2 class="text-2xl sm:text-3xl font-bold text-gray-800 break-words">{{ $kos->nama_kos }}</h2>
        </div>

        <div class="max-w-4xl bg-white rounded-2xl sm:rounded-3xl p-4 sm:p-6 md:p-8 shadow-sm border border-gray-100 space-y-5 sm:space-y-6">
            <!-- Foto Sampul Kost -->
            <div class="w-full h-52 sm:h-72 md:h-80 bg-gray-200 rounded-2xl overflow-hidden">
                @if($kos->foto_kos)
                    <img src="{{ asset('storage/' . $kos->foto_kos) }}" alt="{{ $kos->nama_kos }}" class="w-full h-full object-cover">
                @else
                    <img src="https://images.unsplash.com/photo-1522708323590-d24dbb6b0267?auto=format&fit=crop&w=800&q=80" alt="Default Kost" class="w-full h-full object-cover">
                @endif
            </div>

            <!-- Ringkasan Info Utama -->
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 sm:gap-6 pt-2 border-b border-gray-100 pb-5 sm:pb-6">
                <div>
                    <p class="text-xs text-gray-400 font-medium">Tarif Sewa</p>
                    <p class="text-lg sm:text-xl font-bold text-blue-600">Rp {{ number_format($kos->tarif_sewa, 0, ',', '.') }} <span class="text-xs font-normal text-gray-500">/ bulan</span></p>
                </div>
                <div>
                    <p class="text-xs text-gray-400 font-medium">Tipe Kost</p>
                    <p class="text-sm sm:text-base font-bold text-gray-800 capitalize">{{ $kos->tipe_kos }}</p>
                </div>
                <div>
                    <p class="text-xs text-gray-400 font-medium">Status Ketersediaan</p>
                    <span class="inline-block mt-1 px-3 py-1 {{ $kos->status_kamar === 'Tersedia' ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700' }} text-xs font-bold rounded-full">
                        {{ $kos->status_kamar }}
                    </span>
                </div>
            </div>

            <!-- Deskripsi & Fasilitas -->
            <div class="space-y-4">
                <div>
                    <h4 class="font-bold text-gray-800 text-sm mb-1">Deskripsi & Fasilitas Kost</h4>
                    <p class="text-gray-600 text-xs sm:text-sm leading-relaxed whitespace-pre-line break-words">{{ $kos->deskripsi }}</p>
                </div>
                <div>
                    <h4 class="font-bold text-gray-800 text-sm mb-1">Aturan Kost</h4>
                    <p class="text-gray-600 text-xs sm:text-sm leading-relaxed break-words">{{ $kos->aturan_kos }}</p>
                </div>
            </div>

            <!-- Section Peta Lokasi Interaktif -->
            <div class="pt-4 border-t border-gray-100">
                <h4 class="font-bold text-gray-800 text-sm mb-3">Lokasi Kost (Peta)</h4>

                <!-- Div Kontainer Peta dengan Height Wajib 350px -->
                <div id="map" class="w-full h-[280px] sm:h-[350px] rounded-2xl border border-gray-200 z-10"></div>

                <p class="text-xs text-gray-400 mt-2 break-all">
                    Koordinat: <span class="font-medium text-gray-600">{{ $kos->latitude ?? '-' }}, {{ $kos->longitude ?? '-' }}</span>
                </p>
            </div>

            <!-- Tombol Hubungi Pemilik (WhatsApp Direct) -->
            <div class="pt-4 border-t border-gray-100 flex flex-col sm:flex-row sm:justify-end">
                @if($kos->pemilik && $kos->pemilik->no_hp)
                    <a href="https://wa.me/62{{ ltrim($kos->pemilik->no_hp, '0') }}?text=Halo%20{{ urlencode($kos->pemilik->name) }},%20saya%20tertarik%20dengan%20{{ urlencode($kos->nama_kos) }}%20di%20KOST-MAPS."
                       target="_blank"
                       class="w-full sm:w-auto justify-center bg-emerald-600 hover:bg-emerald-700 text-white font-semibold px-6 py-3 rounded-xl text-xs sm:text-sm shadow transition flex items-center gap-2">
                        💬 Hubungi Pemilik via WhatsApp
                    </a>
                @else
                    <button disabled class="w-full sm:w-auto bg-gray-300 text-gray-500 font-semibold px-6 py-3 rounded-xl text-xs sm:text-sm cursor-not-allowed">
                        Nomor Pemilik Tidak Tersedia
                    </button>
                @endif
            </div>
        </div>
    </div>

    <!-- Leaflet JS -->
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin=""></script>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            var lat = {{ $kos->latitude ?? -3.5404 }};
            var lng = {{ $kos->longitude ?? 118.9734 }};

            var map = L.map('map').setView([lat, lng], 16);

            L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
                maxZoom: 19,
                attribution: '© OpenStreetMap'
            }).addTo(map);

            var marker = L.marker([lat, lng]).addTo(map);
            marker.bindPopup("<b>{{ $kos->nama_kos }}</b><br>Lokasi Kost").openPopup();

            setTimeout(function () {
                map.invalidateSize();
            }, 200);
        });
    </script>
</body>
</html>
