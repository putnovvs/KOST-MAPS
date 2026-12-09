<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - KOST-MAPS</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-50 flex min-h-screen font-sans text-gray-800">

    <!-- Sidebar Admin (Navy Blue) -->
    <div class="w-64 bg-[#0f172a] text-white flex flex-col justify-between p-6">
        <div>
            <h1 class="text-xl font-bold tracking-wider mb-1">KOST-MAPS</h1>
            <p class="text-[10px] text-gray-400 mb-8 uppercase tracking-widest">PANEL ADMIN</p>

            <nav class="space-y-2">
                <a href="{{ route('admin.dashboard') }}" class="block px-4 py-3 rounded-xl text-sm font-semibold bg-[#2563eb] text-white shadow-sm">Dashboard</a>
                <a href="{{ route('admin.persetujuan') }}" class="block px-4 py-3 rounded-xl text-sm text-gray-400 hover:text-white hover:bg-gray-800/60 transition">Persetujuan kost</a>
                <a href="{{ route('admin.datapengguna') }}" class="block px-4 py-3 rounded-xl text-sm text-gray-400 hover:text-white hover:bg-gray-800/60 transition">Data pengguna</a>
                <a href="{{ route('admin.laporan') }}" class="block px-4 py-3 rounded-xl text-sm text-gray-400 hover:text-white hover:bg-gray-800/60 transition">Laporan</a>
                <a href="{{ route('admin.pengaturan') }}" class="block px-4 py-3 rounded-xl text-sm text-gray-400 hover:text-white hover:bg-gray-800/60 transition">Pengaturan</a>
            </nav>
        </div>

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="text-red-400 hover:text-red-300 text-sm font-semibold">Logout</button>
        </form>
    </div>

    <!-- Main Content -->
    <div class="flex-1 p-8 overflow-y-auto">
        
        <!-- Header & Dropdown Profil -->
        <div class="flex justify-between items-start mb-6">
            <div>
                <h2 class="text-2xl font-bold text-gray-900">Selamat datang, {{ auth()->user()->name }}!</h2>
                <p class="text-xs text-gray-500 mt-0.5">Ringkasan aktivitas dan kontrol sistem KOST-MAPS</p>
            </div>

            <div class="relative">
                <button class="bg-white border border-gray-200 px-4 py-2 rounded-xl text-xs font-semibold text-gray-700 flex items-center gap-2 shadow-sm">
                    <span>Profil admin</span>
                </button>
            </div>
        </div>

        <!-- Banner Pilihan 3: Pantau Laporan Masalah -->
        <div class="bg-[#0f172a] text-white rounded-2xl p-7 mb-8 flex justify-between items-center shadow-sm">
            <div>
                <h3 class="text-xl font-bold mb-1">Pantau Laporan Masalah</h3>
                <p class="text-xs text-gray-400">Tangani keluhan atau laporan kendala dari mahasiswa dan pemilik kost secara real-time.</p>
            </div>
            <a href="{{ route('admin.laporan') }}" class="bg-[#2563eb] hover:bg-blue-700 text-white text-xs font-semibold px-5 py-2.5 rounded-xl shadow transition whitespace-nowrap">
                Lihat Laporan →
            </a>
        </div>

        <!-- Kartu Statistik (4 Grid) -->
        <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-8">
            <div class="bg-white p-6 rounded-2xl border border-gray-100 shadow-sm text-center">
                <p class="text-[10px] font-bold text-gray-400 uppercase tracking-wider mb-2">PENGAJUAN BARU</p>
                <h3 class="text-3xl font-extrabold text-gray-900 mb-2">{{ $semuaKos->where('status_verifikasi', 'Pending')->count() }}</h3>
                <span class="text-[10px] font-bold text-blue-600 uppercase tracking-wider">PERLU DITINJAU</span>
            </div>

            <div class="bg-white p-6 rounded-2xl border border-gray-100 shadow-sm text-center">
                <p class="text-[10px] font-bold text-gray-400 uppercase tracking-wider mb-2">TOTAL KOST AKTIF</p>
                <h3 class="text-3xl font-extrabold text-gray-900 mb-2">{{ $semuaKos->where('status_verifikasi', 'Approved')->count() }}</h3>
                <span class="text-[10px] font-bold text-blue-600 uppercase tracking-wider">TAMPIL DI MAPS</span>
            </div>

            <div class="bg-white p-6 rounded-2xl border border-gray-100 shadow-sm text-center">
                <p class="text-[10px] font-bold text-gray-400 uppercase tracking-wider mb-2">TOTAL PENGGUNA</p>
                <h3 class="text-3xl font-extrabold text-gray-900 mb-2">142</h3>
                <span class="text-[10px] font-bold text-blue-600 uppercase tracking-wider">MAHASISWA & PEMILIK</span>
            </div>

            <div class="bg-white p-6 rounded-2xl border border-gray-100 shadow-sm text-center">
                <p class="text-[10px] font-bold text-gray-400 uppercase tracking-wider mb-2">LAPORAN KENDALA</p>
                <h3 class="text-3xl font-extrabold text-gray-900 mb-2">2</h3>
                <span class="text-[10px] font-bold text-blue-600 uppercase tracking-wider">PERLU DIATASI</span>
            </div>
        </div>

        <!-- Tabel Pengajuan Kost Baru -->
        <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100">
            <h4 class="font-bold text-gray-800 text-sm mb-4">Pengajuan kost baru</h4>

            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="border-b border-gray-100 text-[10px] font-bold text-gray-400 uppercase tracking-wider">
                            <th class="pb-3">NAMA KOST</th>
                            <th class="pb-3">PEMILIK</th>
                            <th class="pb-3">TANGGAL</th>
                            <th class="pb-3">STATUS</th>
                            <th class="pb-3 text-center">TINDAKAN</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-50 text-xs font-medium text-gray-700">
                        @forelse($semuaKos as $kos)
                            <tr>
                                <td class="py-3 font-bold text-gray-900">{{ $kos->nama_kos }}</td>
                                <td class="py-3">{{ $kos->pemilik ? $kos->pemilik->name : 'Pemilik' }}</td>
                                <td class="py-3 text-gray-400">{{ $kos->created_at ? $kos->created_at->format('d M Y') : '-' }}</td>
                                <td class="py-3">
                                    @if($kos->status_verifikasi === 'Approved')
                                        <span class="px-2.5 py-1 bg-green-100 text-green-700 font-bold rounded-full text-[10px]">Approved</span>
                                    @elseif($kos->status_verifikasi === 'Rejected')
                                        <span class="px-2.5 py-1 bg-red-100 text-red-700 font-bold rounded-full text-[10px]">Rejected</span>
                                    @else
                                        <span class="px-2.5 py-1 bg-yellow-100 text-yellow-700 font-bold rounded-full text-[10px]">Pending</span>
                                    @endif
                                </td>
                                <td class="py-3 text-center">
                                    <a href="{{ route('admin.persetujuan') }}" class="bg-blue-600 hover:bg-blue-700 text-white font-semibold px-3 py-1.5 rounded-lg text-[11px] inline-block transition">
                                        Tinjau
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="py-6 text-center text-gray-400">Belum ada pengajuan kost.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

    </div>

</body>
</html>