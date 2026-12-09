@extends('layouts.mahasiswa')

@section('title', 'Favorit - KOST-MAPS')

@section('content')
<div class="max-w-6xl mx-auto px-1 sm:px-0">
    <h2 class="text-2xl sm:text-3xl font-bold text-gray-900 mb-1">Kos Favorit Saya</h2>
    <p class="text-gray-500 text-xs sm:text-sm mb-6 sm:mb-8">Daftar tempat tinggal yang telah kamu simpan.</p>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4 sm:gap-6">
        @forelse($daftarFavorit as $item)
            <div class="bg-white border border-gray-100 rounded-2xl p-4 shadow-sm hover:shadow-md transition flex flex-col justify-between">
                <div>
                    <div class="bg-blue-50/60 h-36 sm:h-44 rounded-xl flex items-center justify-center text-blue-300 font-medium text-xs mb-4 overflow-hidden">
                        @if($item->foto)
                            <img src="{{ asset('storage/'.$item->foto) }}" alt="{{ $item->nama_kos }}" class="w-full h-full object-cover">
                        @else
                            Foto kost
                        @endif
                    </div>
                    <h5 class="font-bold text-gray-900 text-sm sm:text-base mb-1">{{ $item->nama_kos }}</h5>
                    <p class="text-xs text-gray-400 mb-3">Parang-Parang, Majene</p>
                    <p class="text-blue-600 font-bold text-xs sm:text-sm mb-4">Rp {{ number_format($item->tarif_sewa, 0, ',', '.') }} / bulan</p>
                </div>
                <div class="flex items-center justify-between gap-2 pt-2.5 border-t border-gray-100">
                    <button type="button" class="text-xs text-red-500 font-medium hover:underline">Hapus Favorit</button>
                    <a href="{{ route('kos.detail', $item->id) }}" class="text-blue-600 hover:text-blue-700 font-semibold text-xs whitespace-nowrap">
                        Lihat Detail →
                    </a>
                </div>
            </div>
        @empty
            <div class="col-span-full bg-white p-6 sm:p-8 text-center rounded-2xl border border-gray-100">
                <p class="text-gray-400 text-xs sm:text-sm">Belum ada kos yang kamu simpan sebagai favorit.</p>
            </div>
        @endforelse
    </div>
</div>
@endsection
