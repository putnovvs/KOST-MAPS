@extends('layouts.admin')

@section('title', 'Persetujuan Kost - KOST-MAPS')

@section('content')
<div class="max-w-6xl mx-auto px-1 sm:px-0">
    <h2 class="text-2xl sm:text-3xl font-bold text-gray-900 mb-1">Persetujuan Kost</h2>
    <p class="text-gray-500 text-xs sm:text-sm mb-5 sm:mb-6">Periksa data dan foto kost sebelum ditampilkan kepada mahasiswa.</p>

    <!-- 4 Box Statistik Pengajuan -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-4 mb-6 sm:mb-8">
        <div class="bg-white border border-gray-100 rounded-2xl p-4 sm:p-5 shadow-sm">
            <p class="text-xs text-gray-400 mb-1">Pengajuan baru</p>
            <h3 class="text-xl sm:text-2xl font-bold text-gray-900">{{ count($semuaKos->where('status_verifikasi', 'Pending')) }}</h3>
        </div>
        <div class="bg-white border border-gray-100 rounded-2xl p-4 sm:p-5 shadow-sm">
            <p class="text-xs text-gray-400 mb-1">Menunggu review</p>
            <h3 class="text-xl sm:text-2xl font-bold text-gray-900">12</h3>
        </div>
        <div class="bg-white border border-gray-100 rounded-2xl p-4 sm:p-5 shadow-sm">
            <p class="text-xs text-gray-400 mb-1">Disetujui</p>
            <h3 class="text-xl sm:text-2xl font-bold text-gray-900">{{ count($semuaKos->where('status_verifikasi', 'Approved')) }}</h3>
        </div>
        <div class="bg-white border border-gray-100 rounded-2xl p-4 sm:p-5 shadow-sm">
            <p class="text-xs text-gray-400 mb-1">Ditolak</p>
            <h3 class="text-xl sm:text-2xl font-bold text-gray-900">{{ count($semuaKos->where('status_verifikasi', 'Rejected')) }}</h3>
        </div>
    </div>

    <!-- Tabel Daftar Pengajuan -->
    <div class="bg-white border border-gray-100 rounded-2xl p-4 sm:p-6 shadow-sm mb-5 sm:mb-6">
        <h4 class="text-base sm:text-lg font-bold text-gray-900 mb-4">Daftar pengajuan</h4>
        <div class="overflow-x-auto">
            <table class="w-full min-w-[640px] text-left text-xs sm:text-sm text-gray-700">
                <thead class="bg-gray-50 text-gray-400 font-semibold uppercase text-[11px] sm:text-xs">
                    <tr>
                        <th class="p-3 sm:p-4">Nama Kost</th>
                        <th class="p-3 sm:p-4">Pemilik</th>
                        <th class="p-3 sm:p-4">Tanggal</th>
                        <th class="p-3 sm:p-4">Status</th>
                        <th class="p-3 sm:p-4 text-center">Tindakan</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($semuaKos as $k)
                        <tr>
                            <td class="p-3 sm:p-4 font-bold text-gray-900 whitespace-nowrap">{{ $k->nama_kos }}</td>
                            <td class="p-3 sm:p-4 text-gray-500 whitespace-nowrap">{{ $k->pemilik->name ?? 'Pemilik' }}</td>
                            <td class="p-3 sm:p-4 text-xs text-gray-400 whitespace-nowrap">{{ $k->created_at ? $k->created_at->format('d M Y') : '14 Okt 2026' }}</td>
                            <td class="p-3 sm:p-4 whitespace-nowrap">
                                <span class="px-3 py-1 bg-blue-50 text-blue-600 rounded-full text-xs font-medium">
                                    {{ $k->status_verifikasi }}
                                </span>
                            </td>
                            <td class="p-3 sm:p-4 text-center whitespace-nowrap">
                                <div class="inline-flex flex-wrap justify-center gap-2">
                                    <a href="{{ route('admin.verifikasi', [$k->id, 'Approved']) }}" class="bg-[#2563eb] hover:bg-blue-700 text-white font-semibold text-xs px-4 sm:px-5 py-2 rounded-xl transition inline-block">
                                        Periksa / Approve
                                    </a>
                                    <a href="{{ route('admin.verifikasi', [$k->id, 'Rejected']) }}" class="bg-red-50 hover:bg-red-100 text-red-600 font-semibold text-xs px-3.5 sm:px-4 py-2 rounded-xl transition inline-block">
                                        Tolak
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="p-6 text-center text-gray-400">Tidak ada pengajuan kost.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    
    <p class="text-xs text-gray-400">Kost hanya tampil di pencarian mahasiswa setelah disetujui admin.</p>
</div>
@endsection
