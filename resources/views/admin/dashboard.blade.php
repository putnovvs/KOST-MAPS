<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - KOST-MAPS</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 flex min-h-screen font-sans text-gray-800">

    <!-- Sidebar Admin -->
    <aside class="w-64 bg-[#0f172a] text-white flex flex-col justify-between p-6 shrink-0">
        <div>
            <h1 class="text-xl font-bold tracking-wider mb-1">KOST-MAPS</h1>
            <p class="text-xs text-gray-400 mb-8 uppercase tracking-widest">Portal Admin</p>

            <nav class="space-y-2">
                <a href="{{ route('admin.dashboard') }}" class="block px-4 py-3 rounded-xl text-sm font-semibold bg-[#2563eb] text-white">
                    Dashboard
                </a>
                <a href="{{ route('admin.persetujuan') }}" class="block px-4 py-3 rounded-xl text-sm text-gray-300 hover:bg-gray-800 transition">
                    Persetujuan Kos
                </a>
                <a href="{{ route('admin.datapengguna') }}" class="block px-4 py-3 rounded-xl text-sm text-gray-300 hover:bg-gray-800 transition">
                    Data Pengguna
                </a>
                <a href="{{ route('admin.laporan') }}" class="block px-4 py-3 rounded-xl text-sm text-gray-300 hover:bg-gray-800 transition">
                    Laporan
                </a>
                <a href="{{ route('admin.pengaturan') }}" class="block px-4 py-3 rounded-xl text-sm text-gray-300 hover:bg-gray-800 transition">
                    Pengaturan
                </a>
            </nav>
        </div>

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="text-red-400 hover:text-red-300 text-sm font-semibold">
                Logout
            </button>
        </form>
    </aside>

    <!-- Main Content -->
    <main class="flex-1 p-8 lg:p-10 overflow-y-auto">
        <div class="flex flex-wrap items-center justify-between gap-4 mb-8">
            <div>
                <h2 class="text-3xl font-bold text-gray-900 mb-1">Dashboard Admin</h2>
                <p class="text-gray-500 text-sm">Ringkasan data kos dan status verifikasi di KOST-MAPS.</p>
            </div>
            <a href="{{ route('admin.persetujuan') }}" class="bg-[#2563eb] hover:bg-blue-700 text-white text-sm font-semibold px-5 py-2.5 rounded-xl transition">
                Kelola Persetujuan
            </a>
        </div>

        @php
            $totalKos = $semuaKos->count();
            $pendingCount = $semuaKos->where('status_verifikasi', 'Pending')->count();
            $approvedCount = $semuaKos->where('status_verifikasi', 'Approved')->count();
            $rejectedCount = $semuaKos->where('status_verifikasi', 'Rejected')->count();
        @endphp

        <!-- Kartu Ringkasan -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5 mb-8">
            <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100">
                <p class="text-xs font-semibold uppercase tracking-wider text-gray-400 mb-2">Total Kos</p>
                <p class="text-3xl font-bold text-gray-900">{{ $totalKos }}</p>
            </div>
            <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100">
                <p class="text-xs font-semibold uppercase tracking-wider text-gray-400 mb-2">Menunggu (Pending)</p>
                <p class="text-3xl font-bold text-yellow-600">{{ $pendingCount }}</p>
            </div>
            <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100">
                <p class="text-xs font-semibold uppercase tracking-wider text-gray-400 mb-2">Disetujui</p>
                <p class="text-3xl font-bold text-green-600">{{ $approvedCount }}</p>
            </div>
            <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100">
                <p class="text-xs font-semibold uppercase tracking-wider text-gray-400 mb-2">Ditolak</p>
                <p class="text-3xl font-bold text-red-600">{{ $rejectedCount }}</p>
            </div>
        </div>

        <!-- Tabel Daftar Kos Terbaru -->
        <div class="bg-white rounded-3xl p-6 shadow-sm border border-gray-100 overflow-x-auto">
            <h3 class="text-lg font-bold text-gray-800 mb-4">Daftar Kos Terdaftar</h3>
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="border-b border-gray-100 text-xs uppercase text-gray-400">
                        <th class="py-3 px-4">Nama Kos</th>
                        <th class="py-3 px-4">Pemilik</th>
                        <th class="py-3 px-4">Tipe</th>
                        <th class="py-3 px-4">Tarif / Bulan</th>
                        <th class="py-3 px-4">Status Verifikasi</th>
                        <th class="py-3 px-4">Aksi Cepat</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 text-sm text-gray-700">
                    @forelse($semuaKos as $kos)
                        @php $status = $kos->status_verifikasi ?? 'Pending'; @endphp
                        <tr>
                            <td class="py-3.5 px-4 font-semibold text-gray-900">{{ $kos->nama_kos }}</td>
                            <td class="py-3.5 px-4">{{ $kos->pemilik?->name ?? 'Pemilik Tidak Ditemukan' }}</td>
                            <td class="py-3.5 px-4 capitalize">{{ $kos->tipe_kos }}</td>
                            <td class="py-3.5 px-4">Rp {{ number_format((float) $kos->tarif_sewa, 0, ',', '.') }}</td>
                            <td class="py-3.5 px-4">
                                <span class="px-3 py-1 rounded-full text-xs font-bold
                                    @if($status === 'Approved') bg-green-50 text-green-600
                                    @elseif($status === 'Rejected') bg-red-50 text-red-600
                                    @else bg-yellow-50 text-yellow-600 @endif">
                                    {{ $status }}
                                </span>
                            </td>
                            <td class="py-3.5 px-4 space-x-2 whitespace-nowrap">
                                <a href="{{ route('admin.verifikasi', [$kos->id, 'Approved']) }}" class="text-xs font-semibold text-green-600 hover:underline">
                                    Setujui
                                </a>
                                <a href="{{ route('admin.verifikasi', [$kos->id, 'Rejected']) }}" class="text-xs font-semibold text-red-600 hover:underline">
                                    Tolak
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-8 text-center text-gray-400">
                                Belum ada data kos di database.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </main>

</body>
</html>