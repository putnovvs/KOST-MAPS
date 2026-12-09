@extends('layouts.pemilik')

@section('title', 'Dashboard Pemilik - KOST-MAPS')

@section('content')
<div class="max-w-6xl mx-auto px-1 sm:px-0">
    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:justify-between sm:items-start gap-3 mb-6 sm:mb-8">
        <div>
            <h2 class="text-2xl sm:text-3xl font-bold text-gray-900 break-words">Selamat datang, {{ Auth::user()->name ?? 'Pemilik' }}</h2>
            <p class="text-gray-500 text-xs sm:text-sm mt-1">Pantau dan kelola kost anda!</p>
        </div>
        <a href="{{ route('pemilik.profil') }}" class="self-start bg-white border border-gray-200 px-4 py-2 rounded-lg text-xs sm:text-sm font-medium text-gray-700 shadow-sm hover:bg-gray-50 whitespace-nowrap">
            Profil pemilik
        </a>
    </div>

    <!-- Banner Aksi Tambah Kost -->
    <div class="bg-[#0f172a] text-white p-5 sm:p-7 md:p-10 rounded-2xl mb-6 sm:mb-10 flex flex-col sm:flex-row sm:justify-between sm:items-center gap-4 relative overflow-hidden shadow-md">
        <div>
            <h3 class="text-lg sm:text-2xl font-bold mb-1.5 sm:mb-2">Ingin menambahkan properti baru?</h3>
            <p class="text-gray-300 text-xs sm:text-sm">Isi formulir data kost untuk mengajukan verifikasi ke admin</p>
        </div>
        <a href="{{ route('pemilik.tambah') }}" class="self-start sm:self-auto bg-[#2563eb] hover:bg-blue-700 text-white font-medium px-5 sm:px-6 py-2.5 sm:py-3 rounded-xl transition text-xs sm:text-sm shadow whitespace-nowrap">
            + Tambahkan kost baru
        </a>
    </div>

    <!-- Daftar Kost Saya -->
    <div>
        <h4 class="text-lg sm:text-xl font-bold text-gray-900 mb-4 sm:mb-6">Daftar kost saya</h4>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4 sm:gap-6">
            @forelse($kosSaya as $item)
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
                        <p class="text-xs text-gray-400 mb-3">5 menit dari kampus</p>
                        <p class="text-blue-600 font-bold text-xs sm:text-sm mb-4">Rp {{ number_format($item->tarif_sewa, 0, ',', '.') }} / bulan</p>
                    </div>
                    <a href="{{ route('kos.detail', $item->id) }}" class="text-blue-600 hover:text-blue-700 font-semibold text-xs flex items-center justify-end gap-1">
                        Lihat detail →
                    </a>
                </div>
            @empty
                <div class="col-span-full bg-white p-6 sm:p-8 text-center rounded-2xl border border-gray-100">
                    <p class="text-gray-400 text-xs sm:text-sm">Belum ada properti kost yang anda daftarkan.</p>
                </div>
            @endforelse
        </div>
    </div>
</div>
@endsection
