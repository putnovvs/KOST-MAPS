<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - KOST-MAPS</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-50 min-h-screen font-sans text-gray-800 md:flex">

    <!-- Sidebar Admin Desktop (Navy Blue) -->
    <aside class="hidden md:flex md:w-64 md:shrink-0 bg-[#0f172a] text-white flex-col justify-between p-6">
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
    </aside>

    <!-- Main Content -->
    <div class="flex-1 min-w-0 p-4 sm:p-6 md:p-8 overflow-x-hidden">

        <!-- Navigasi Cepat Khusus HP / Tablet Kecil -->
        <div class="md:hidden bg-[#0f172a] text-white rounded-2xl p-4 mb-5">
            <div class="flex items-center justify-between mb-3">
                <div>
                    <h1 class="text-base font-bold tracking-wider">KOST-MAPS</h1>
                    <p class="text-[10px] text-gray-400 uppercase tracking-widest">PANEL ADMIN</p>
                </div>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="text-red-400 hover:text-red-300 text-xs font-semibold">Logout</button>
                </form>
            </div>
            <nav class="flex gap-2 overflow-x-auto pb-1">
                <a href="{{ route('admin.dashboard') }}" class="px-3 py-2 rounded-xl text-xs font-semibold bg-[#2563eb] text-white whitespace-nowrap">Dashboard</a>
                <a href="{{ route('admin.persetujuan') }}" class="px-3 py-2 rounded-xl text-xs text-gray-300 hover:text-white hover:bg-gray-800/60 whitespace-nowrap">Persetujuan kost</a>
                <a href="{{ route('admin.datapengguna') }}" class="px-3 py-2 rounded-xl text-xs text-gray-300 hover:text-white hover:bg-gray-800/60 whitespace-nowrap">Data pengguna</a>
                <a href="{{ route('admin.laporan') }}" class="px-3 py-2 rounded-xl text-xs text-gray-300 hover:text-white hover:bg-gray-800/60 whitespace-nowrap">Laporan</a>
                <a href="{{ route('admin.pengaturan') }}" class="px-3 py-2 rounded-xl text-xs text-gray-300 hover:text-white hover:bg-gray-800/60 whitespace-nowrap">Pengaturan</a>
            </nav>
        </div>

        <!-- Header & Dropdown Profil -->
        <div class="flex flex-col sm:flex-row sm:justify-between sm:items-start gap-3 mb-6">
            <div>
                <h2 class="text-xl sm:text-2xl font-bold text-gray-900 break-words">Selamat datang, {{ auth()->user()->name }}!</h2>
                <p class="text-xs text-gray-500 mt-0.5">Ringkasan aktivitas dan kontrol sistem KOST-MAPS</p>
            </div>

            <div class="relative self-start">
                <button class="bg-white border border-gray-200 px-4 py-2 rounded-xl text-xs font-semibold text-gray-700 flex items-center gap-2 shadow-sm whitespace-nowrap">
                    <span>Profil admin</span>
                </button>
            </div>
        </div>

        <!-- Banner Pilihan 3: Pantau Laporan Masalah -->
        <div class="bg-[#0f172a] text-white rounded-2xl p-5 sm:p-7 mb-6 sm:mb-8 flex flex-col sm:flex-row sm:justify-between sm:items-center gap-4 shadow-sm">
            <div>
                <h3 class="text-lg sm:text-xl font-bold mb-1">Pantau Laporan Masalah</h3>
                <p class="text-xs text-gray-400">Tangani keluhan atau laporan kendala dari mahasiswa dan pemilik kost secara real-time.</p>
            </div>
            <a href="{{ route('admin.laporan') }}" class="bg-[#2563eb] hover:bg-blue-700 text-white text-xs font-semibold px-5 py-2.5 rounded-xl shadow transition whitespace-nowrap self-start sm:self-auto">
                Lihat Laporan →
            </a>
        </div>

        <!-- Kartu Statistik (1 Kolom di HP, 2 di Tablet, 4 di Desktop) -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-6 sm:mb-8">
            <div class="bg-white p-5 sm:p-6 rounded-2xl border border-gray-100 shadow-sm text-center">
                <p class="text-[10px] font-bold text-gray-400 uppercase tracking-wider mb-2">PENGAJUAN BARU</p>
                <h3 class="text-2xl sm:text-3xl font-extrabold text-gray-900 mb-2">{{ $semuaKos->where('status_verifikasi', 'Pending')->count() }}</h3>
                <span class="text-[10px] font-bold text-blue-600 uppercase tracking-wider">PERLU DITINJAU</span>
            </div>

            <div class="bg-white p-5 sm:p-6 rounded-2xl border border-gray-100 shadow-sm text-center">
                <p class="text-[10px] font-bold text-gray-400 uppercase tracking-wider mb-2">TOTAL KOST AKTIF</p>
                <h3 class="text-2xl sm:text-3xl font-extrabold text-gray-900 mb-2">{{ $semuaKos->where('status_verifikasi', 'Approved')->count() }}</h3>
                <span class="text-[10px] font-bold text-blue-600 uppercase tracking-wider">TAMPIL DI MAPS</span>
            </div>

            <div class="bg-white p-5 sm:p-6 rounded-2xl border border-gray-100 shadow-sm text-center">
                <p class="text-[10px] font-bold text-gray-400 uppercase tracking-wider mb-2">TOTAL PENGGUNA</p>
                <h3 class="text-2xl sm:text-3xl font-extrabold text-gray-900 mb-2">142</h3>
                <span class="text-[10px] font-bold text-blue-600 uppercase tracking-wider">MAHASISWA & PEMILIK</span>
            </div>

            <div class="bg-white p-5 sm:p-6 rounded-2xl border border-gray-100 shadow-sm text-center">
                <p class="text-[10px] font-bold text-gray-400 uppercase tracking-wider mb-2">LAPORAN KENDALA</p>
                <h3 class="text-2xl sm:text-3xl font-extrabold text-gray-900 mb-2">2</h3>
                <span class="text-[10px] font-bold text-blue-600 uppercase tracking-wider">PERLU DIATASI</span>
            </div>
        </div>

        <!-- Tabel Pengajuan Kost Baru -->
        <div class="bg-white rounded-2xl p-4 sm:p-6 shadow-sm border border-gray-100">
            <h4 class="font-bold text-gray-800 text-sm mb-4">Pengajuan kost baru</h4>

            <div class="overflow-x-auto">
                <table class="w-full min-w-[540px] text-left border-collapse">
                    <thead>
                        <tr class="border-b border-gray-100 text-[10px] font-bold text-gray-400 uppercase tracking-wider">
                            <th class="pb-3 pr-3">NAMA KOST</th>
                            <th class="pb-3 pr-3">PEMILIK</th>
                            <th class="pb-3 pr-3">TANGGAL</th>
                            <th class="pb-3 pr-3">STATUS</th>
                            <th class="pb-3 text-center">TINDAKAN</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-50 text-xs font-medium text-gray-700">
                        @forelse($semuaKos as $kos)
                            <tr>
                                <td class="py-3 pr-3 font-bold text-gray-900">{{ $kos->nama_kos }}</td>
                                <td class="py-3 pr-3">{{ $kos->pemilik ? $kos->pemilik->name : 'Pemilik' }}</td>
                                <td class="py-3 pr-3 text-gray-400 whitespace-nowrap">{{ $kos->created_at ? $kos->created_at->format('d M Y') : '-' }}</td>
                                <td class="py-3 pr-3 whitespace-nowrap">
                                    @if($kos->status_verifikasi === 'Approved')
                                        <span class="px-2.5 py-1 bg-green-100 text-green-700 font-bold rounded-full text-[10px]">Approved</span>
                                    @elseif($kos->status_verifikasi === 'Rejected')
                                        <span class="px-2.5 py-1 bg-red-100 text-red-700 font-bold rounded-full text-[10px]">Rejected</span>
                                    @else
                                        <span class="px-2.5 py-1 bg-yellow-100 text-yellow-700 font-bold rounded-full text-[10px]">Pending</span>
                                    @endif
                                </td>
                                <td class="py-3 text-center whitespace-nowrap">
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
