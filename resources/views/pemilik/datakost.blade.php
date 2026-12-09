<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Data Kost - Portal Pemilik</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 flex min-h-screen font-sans text-gray-800">

    <!-- Sidebar Pemilik -->
    <div class="w-64 bg-[#0f172a] text-white flex flex-col justify-between p-6">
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
    </div>

    <!-- Main Content -->
    <div class="flex-1 p-10">
        <div class="flex justify-between items-center mb-8">
            <div>
                <h2 class="text-3xl font-bold text-gray-800">Kelola Data Kost</h2>
                <p class="text-gray-500 text-sm">Daftar lengkap seluruh hunian yang anda kelola.</p>
            </div>
            <a href="{{ route('pemilik.tambah') }}" class="bg-[#2563eb] hover:bg-blue-700 text-white font-semibold px-5 py-2.5 rounded-xl text-sm shadow transition">
                + Tambah Kost Baru
            </a>
        </div>

        @if(session('success'))
            <div class="mb-6 p-4 bg-green-100 text-green-700 text-xs font-semibold rounded-2xl">
                {{ session('success') }}
            </div>
        @endif

        <div class="bg-white rounded-3xl p-6 shadow-sm border border-gray-100 overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="border-b border-gray-100 text-[11px] font-bold text-gray-400 uppercase tracking-wider">
                        <th class="pb-4">NAMA KOST</th>
                        <th class="pb-4">TIPE</th>
                        <th class="pb-4">TARIF SEWA</th>
                        <th class="pb-4">STATUS KAMAR (TOGGLE)</th>
                        <th class="pb-4">STATUS VERIFIKASI</th>
                        <th class="pb-4 text-center">AKSI</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50 text-sm font-medium text-gray-700">
                    @forelse($kosSaya as $kos)
                        <tr class="hover:bg-gray-50/50 transition">
                            <td class="py-4 font-bold text-gray-900">{{ $kos->nama_kos }}</td>
                            <td class="py-4 capitalize">{{ $kos->tipe_kos }}</td>
                            <td class="py-4 text-blue-600 font-semibold">Rp {{ number_format($kos->tarif_sewa, 0, ',', '.') }}</td>
                            
                            <!-- Widget Switch Status Kamar (1-Klik Toggle) -->
                            <td class="py-4">
                                <form method="POST" action="{{ route('pemilik.toggleStatus', $kos->id) }}">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="flex items-center gap-2 focus:outline-none" title="Klik untuk ubah status kamar">
                                        <div class="w-12 h-6 flex items-center {{ $kos->status_kamar === 'Tersedia' ? 'bg-green-500 justify-end' : 'bg-red-500 justify-start' }} rounded-full p-1 transition-all duration-300">
                                            <div class="bg-white w-4 h-4 rounded-full shadow-md"></div>
                                        </div>
                                        <span class="text-xs font-bold {{ $kos->status_kamar === 'Tersedia' ? 'text-green-600' : 'text-red-600' }}">
                                            {{ $kos->status_kamar }}
                                        </span>
                                    </button>
                                </form>
                            </td>

                            <td class="py-4">
                                @if($kos->status_verifikasi === 'Approved')
                                    <span class="px-3 py-1 bg-green-100 text-green-700 text-xs font-bold rounded-full">Approved</span>
                                @elseif($kos->status_verifikasi === 'Rejected')
                                    <span class="px-3 py-1 bg-red-100 text-red-700 text-xs font-bold rounded-full">Rejected</span>
                                @else
                                    <span class="px-3 py-1 bg-yellow-100 text-yellow-700 text-xs font-bold rounded-full">Pending</span>
                                @endif
                            </td>

                            <td class="py-4 text-center">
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
                            <td colspan="6" class="py-8 text-center text-gray-400 text-sm">Belum ada data kos yang didaftarkan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</body>
</html>