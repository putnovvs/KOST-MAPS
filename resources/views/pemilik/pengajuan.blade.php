@extends('layouts.pemilik')

@section('title', 'Status Pengajuan - KOST-MAPS')

@section('content')
<div class="max-w-6xl mx-auto px-1 sm:px-0">
    <h2 class="text-2xl sm:text-3xl font-bold text-gray-900 mb-1">Status Pengajuan Kost</h2>
    <p class="text-gray-500 text-xs sm:text-sm mb-6 sm:mb-8">Pantau proses verifikasi listing kost yang baru anda ajukan.</p>

    <div class="bg-white border border-gray-100 rounded-2xl p-4 sm:p-6 shadow-sm">
        <div class="overflow-x-auto">
            <table class="w-full min-w-[560px] text-left text-xs sm:text-sm text-gray-600">
                <thead class="bg-gray-50 text-gray-800 font-semibold uppercase text-[11px] sm:text-xs">
                    <tr>
                        <th class="p-3 sm:p-4 rounded-l-xl">Nama Kost</th>
                        <th class="p-3 sm:p-4">Tanggal Pengajuan</th>
                        <th class="p-3 sm:p-4">Tarif</th>
                        <th class="p-3 sm:p-4 rounded-r-xl">Status Moderasi Admin</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($kosSaya as $k)
                        <tr class="hover:bg-gray-50/50">
                            <td class="p-3 sm:p-4 font-bold text-gray-900 whitespace-nowrap">{{ $k->nama_kos }}</td>
                            <td class="p-3 sm:p-4 text-xs text-gray-400 whitespace-nowrap">{{ $k->created_at ? $k->created_at->format('d M Y') : 'Hari ini' }}</td>
                            <td class="p-3 sm:p-4 font-semibold whitespace-nowrap">Rp {{ number_format($k->tarif_sewa, 0, ',', '.') }}</td>
                            <td class="p-3 sm:p-4 whitespace-nowrap">
                                @if($k->status_verifikasi == 'Approved')
                                    <span class="px-3 py-1 bg-emerald-50 text-emerald-600 rounded-full text-xs font-semibold">Disetujui (Tayang di peta)</span>
                                @elseif($k->status_verifikasi == 'Pending')
                                    <span class="px-3 py-1 bg-amber-50 text-amber-600 rounded-full text-xs font-semibold">Menunggu Verifikasi Admin</span>
                                @else
                                    <span class="px-3 py-1 bg-red-50 text-red-600 rounded-full text-xs font-semibold">Ditolak</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="p-6 text-center text-gray-400 text-xs sm:text-sm">Belum ada pengajuan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
