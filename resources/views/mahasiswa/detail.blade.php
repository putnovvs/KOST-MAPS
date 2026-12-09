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
<body class="bg-gray-100 flex min-h-screen font-sans text-gray-800">

    <!-- Sidebar Mahasiswa -->
    <div class="w-64 bg-[#0f172a] text-white flex flex-col justify-between p-6">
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
    </div>

    <!-- Main Content -->
    <div class="flex-1 p-10">
        <div class="mb-6">
            <a href="{{ route('mahasiswa.cari') }}" class="text-xs font-semibold text-blue-600 hover:underline mb-2 inline-block">← Kembali ke Pencarian</a>
            <h2 class="text-3xl font-bold text-gray-800">{{ $kos->nama_kos }}</h2>
        </div>

        <div class="max-w-4xl bg-white rounded-3xl p-8 shadow-sm border border-gray-100 space-y-6">
            <!-- Foto Sampul Kost -->
            <div class="w-full h-80 bg-gray-200 rounded-2xl overflow-hidden">
                @if($kos->foto_kos)
                    <img src="{{ asset('storage/' . $kos->foto_kos) }}" alt="{{ $kos->nama_kos }}" class="w-full h-full object-cover">
                @else
                    <img src="https://images.unsplash.com/photo-1522708323590-d24dbb6b0267?auto=format&fit=crop&w=800&q=80" alt="Default Kost" class="w-full h-full object-cover">
                @endif
            </div>

            <!-- Ringkasan Info Utama -->
            <div class="grid grid-cols-3 gap-6 pt-2 border-b border-gray-100 pb-6">
                <div>
                    <p class="text-xs text-gray-400 font-medium">Tarif Sewa</p>
                    <p class="text-xl font-bold text-blue-600">Rp {{ number_format($kos->tarif_sewa, 0, ',', '.') }} <span class="text-xs font-normal text-gray-500">/ bulan</span></p>
                </div>
                <div>
                    <p class="text-xs text-gray-400 font-medium">Tipe Kost</p>
                    <p class="text-base font-bold text-gray-800 capitalize">{{ $kos->tipe_kos }}</p>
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
                    <p class="text-gray-600 text-sm leading-relaxed whitespace-pre-line">{{ $kos->deskripsi }}</p>
                </div>
                <div>
                    <h4 class="font-bold text-gray-800 text-sm mb-1">Aturan Kost</h4>
                    <p class="text-gray-600 text-sm leading-relaxed">{{ $kos->aturan_kos }}</p>
                </div>
            </div>

            <!-- Section Peta Lokasi Interaktif -->
            <div class="pt-4 border-t border-gray-100">
                <h4 class="font-bold text-gray-800 text-sm mb-3">Lokasi Kost (Peta)</h4>
                
                <!-- Div Kontainer Peta dengan Height Wajib 350px -->
                <div id="map" class="w-full h-[350px] rounded-2xl border border-gray-200 z-10"></div>
                
                <p class="text-xs text-gray-400 mt-2">
                    Koordinat: <span class="font-medium text-gray-600">{{ $kos->latitude ?? '-' }}, {{ $kos->longitude ?? '-' }}</span>
                </p>
            </div>

            <!-- Tombol Hubungi Pemilik (WhatsApp Direct) -->
            <div class="pt-4 border-t border-gray-100 flex justify-end">
                @if($kos->pemilik && $kos->pemilik->no_hp)
                    <a href="https://wa.me/62{{ ltrim($kos->pemilik->no_hp, '0') }}?text=Halo%20{{ urlencode($kos->pemilik->name) }},%20saya%20tertarik%20dengan%20{{ urlencode($kos->nama_kos) }}%20di%20KOST-MAPS." 
                       target="_blank" 
                       class="bg-emerald-600 hover:bg-emerald-700 text-white font-semibold px-6 py-3 rounded-xl text-sm shadow transition flex items-center gap-2">
                        💬 Hubungi Pemilik via WhatsApp
                    </a>
                @else
                    <button disabled class="bg-gray-300 text-gray-500 font-semibold px-6 py-3 rounded-xl text-sm cursor-not-allowed">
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
            // Mengambil koordinat dari database (Fallback ke Majene jika data kosong)
            var lat = {{ $kos->latitude ?? -3.5404 }};
            var lng = {{ $kos->longitude ?? 118.9734 }};

            // Inisialisasi Peta Leaflet
            var map = L.map('map').setView([lat, lng], 16);

            // Set Tile Layer OpenStreetMap
            L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
                maxZoom: 19,
                attribution: '© OpenStreetMap'
            }).addTo(map);

            // Tambahkan Marker dan Popup Nama Kost
            var marker = L.marker([lat, lng]).addTo(map);
            marker.bindPopup("<b>{{ $kos->nama_kos }}</b><br>Lokasi Kost").openPopup();

            // Mencegah rendering terpotong pada tampilan awal
            setTimeout(function () {
                map.invalidateSize();
            }, 200);
        });
    </script>
</body>
</html>