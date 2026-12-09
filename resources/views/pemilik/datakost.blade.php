<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Data Kost - Portal Pemilik</title>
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
                <a href="{{ route('pemilik.datakost') }}" class="block px-4 py-3 rounded-xl text-sm font-semibold bg-[#2563eb] text-white">Data kost</a>
                <a href="{{ route('pemilik.tambah') }}" class="block px-4 py-3 rounded-xl text-sm text-gray-300 hover:bg-gray-800 transition">Tambahkan kost</a>
                <a href="{{ route('pemilik.pengajuan') }}" class="block px-4 py-3 rounded-xl text-sm text-gray-300 hover:bg-gray-800 transition">Pengajuan</a>
                <a href="{{ route('pemilik.profil') }}" class="block px-4 py-3 rounded-xl text-sm text-gray-300 hover:bg-gray-800 transition">Profil</a>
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
                <a href="{{ route('pemilik.datakost') }}" class="px-3 py-2 rounded-xl text-xs font-semibold bg-[#2563eb] text-white whitespace-nowrap">Data kost</a>
                <a href="{{ route('pemilik.tambah') }}" class="px-3 py-2 rounded-xl text-xs text-gray-300 hover:bg-gray-800 whitespace-nowrap">Tambahkan kost</a>
                <a href="{{ route('pemilik.pengajuan') }}" class="px-3 py-2 rounded-xl text-xs text-gray-300 hover:bg-gray-800 whitespace-nowrap">Pengajuan</a>
                <a href="{{ route('pemilik.profil') }}" class="px-3 py-2 rounded-xl text-xs text-gray-300 hover:bg-gray-800 whitespace-nowrap">Profil</a>
            </nav>
        </div>

        <div class="flex flex-col sm:flex-row sm:justify-between sm:items-center gap-3 mb-6 sm:mb-8">
            <div>
                <h2 class="text-2xl sm:text-3xl font-bold text-gray-800">Kelola Data Kost</h2>
                <p class="text-gray-500 text-xs sm:text-sm mt-0.5">Daftar lengkap seluruh hunian yang anda kelola.</p>
            </div>
            <a href="{{ route('pemilik.tambah') }}" class="self-start sm:self-auto bg-[#2563eb] hover:bg-blue-700 text-white font-semibold px-4 sm:px-5 py-2.5 rounded-xl text-xs sm:text-sm shadow transition whitespace-nowrap">
                + Tambah Kost Baru
            </a>
        </div>

        @if(session('success'))
            <div class="mb-5 sm:mb-6 p-3.5 sm:p-4 bg-green-100 text-green-700 text-xs font-semibold rounded-2xl">
                {{ session('success') }}
            </div>
        @endif

        <div class="bg-white rounded-2xl sm:rounded-3xl p-4 sm:p-6 shadow-sm border border-gray-100">
            <div class="overflow-x-auto">
                <table class="w-full min-w-[720px] text-left border-collapse">
                    <thead>
                        <tr class="border-b border-gray-100 text-[10px] sm:text-[11px] font-bold text-gray-400 uppercase tracking-wider">
                            <th class="pb-3 sm:pb-4 pr-3">NAMA KOST</th>
                            <th class="pb-3 sm:pb-4 pr-3">TIPE</th>
                            <th class="pb-3 sm:pb-4 pr-3">TARIF SEWA</th>
                            <th class="pb-3 sm:pb-4 pr-3">STATUS KAMAR (TOGGLE)</th>
                            <th class="pb-3 sm:pb-4 pr-3">STATUS VERIFIKASI</th>
                            <th class="pb-3 sm:pb-4 text-center">AKSI</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-50 text-xs sm:text-sm font-medium text-gray-700">
                        @forelse($kosSaya as $kos)
                            <tr class="hover:bg-gray-50/50 transition">
                                <td class="py-3.5 sm:py-4 pr-3 font-bold text-gray-900 whitespace-nowrap">{{ $kos->nama_kos }}</td>
                                <td class="py-3.5 sm:py-4 pr-3 capitalize whitespace-nowrap">{{ $kos->tipe_kos }}</td>
                                <td class="py-3.5 sm:py-4 pr-3 text-blue-600 font-semibold whitespace-nowrap">Rp {{ number_format($kos->tarif_sewa, 0, ',', '.') }}</td>

                                <!-- Widget Switch Status Kamar (1-Klik Toggle) -->
                                <td class="py-3.5 sm:py-4 pr-3 whitespace-nowrap">
                                    <form method="POST" action="{{ route('pemilik.toggleStatus', $kos->id) }}">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="flex items-center gap-2 focus:outline-none" title="Klik untuk ubah status kamar">
                                            <div class="w-11 sm:w-12 h-6 flex items-center {{ $kos->status_kamar === 'Tersedia' ? 'bg-green-500 justify-end' : 'bg-red-500 justify-start' }} rounded-full p-1 transition-all duration-300">
                                                <div class="bg-white w-4 h-4 rounded-full shadow-md"></div>
                                            </div>
                                            <span class="text-xs font-bold {{ $kos->status_kamar === 'Tersedia' ? 'text-green-600' : 'text-red-600' }}">
                                                {{ $kos->status_kamar }}
                                            </span>
                                        </button>
                                    </form>
                                </td>

                                <td class="py-3.5 sm:py-4 pr-3 whitespace-nowrap">
                                    @if($kos->status_verifikasi === 'Approved')
                                        <span class="px-3 py-1 bg-green-100 text-green-700 text-xs font-bold rounded-full">Approved</span>
                                    @elseif($kos->status_verifikasi === 'Rejected')
                                        <span class="px-3 py-1 bg-red-100 text-red-700 text-xs font-bold rounded-full">Rejected</span>
                                    @else
                                        <span class="px-3 py-1 bg-yellow-100 text-yellow-700 text-xs font-bold rounded-full">Pending</span>
                                    @endif
                                </td>

                                <td class="py-3.5 sm:py-4 text-center whitespace-nowrap">
                                    <div class="flex items-center justify-center gap-3">
                                        <a href="{{ route('pemilik.detail', $kos->id) }}" class="text-blue-600 font-semibold hover:underline text-xs">Lihat</a>
                                        <a href="{{ route('pemilik.edit', $kos->id) }}" class="text-amber-600 font-semibold hover:underline text-xs">Edit</a>

                                        <form method="POST" action="{{ route('pemilik.destroy', $kos->id) }}" onsubmit="return confirm('Apakah Anda yakin ingin menghapus kos ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-red-600 font-semibold hover:underline text-xs">Hapus</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="py-8 text-center text-gray-400 text-xs sm:text-sm">Belum ada data kos yang didaftarkan.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</body>
</html>
