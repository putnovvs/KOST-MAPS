@extends('layouts.pemilik')

@section('title', 'Dashboard Pemilik - KOST-MAPS')

@section('content')
<div class="max-w-6xl mx-auto">
    <!-- Header -->
    <div class="flex justify-between items-start mb-8">
        <div>
            <h2 class="text-3xl font-bold text-gray-900">Selamat datang, {{ Auth::user()->name ?? 'Pemilik' }}</h2>
            <p class="text-gray-500 text-sm mt-1">Pantau dan kelola kost anda!</p>
        </div>
        <a href="{{ route('pemilik.profil') }}" class="bg-white border border-gray-200 px-4 py-2 rounded-lg text-sm font-medium text-gray-700 shadow-sm">
            Profil pemilik
        </a>
    </div>

    <!-- Banner Aksi Tambah Kost -->
    <div class="bg-[#0f172a] text-white p-10 rounded-2xl mb-10 flex justify-between items-center relative overflow-hidden shadow-md">
        <div>
            <h3 class="text-2xl font-bold mb-2">Ingin menambahkan properti baru?</h3>
            <p class="text-gray-300 text-sm">Isi formulir data kost untuk mengajukan verifikasi ke admin</p>
        </div>
        <a href="{{ route('pemilik.tambah') }}" class="bg-[#2563eb] hover:bg-blue-700 text-white font-medium px-6 py-3 rounded-xl transition text-sm shadow">
            + Tambahkan kost baru
        </a>
    </div>

    <!-- Daftar Kost Saya -->
    <div>
        <h4 class="text-xl font-bold text-gray-900 mb-6">Daftar kost saya</h4>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            @forelse($kosSaya as $item)
                @php
                    $fotoItem = $item->foto ?? $item->foto_kos;
                @endphp
                <div class="bg-white border border-gray-100 rounded-2xl p-4 shadow-sm hover:shadow-md transition flex flex-col justify-between">
                    <div>
                        <div class="bg-blue-50/60 h-44 rounded-xl flex items-center justify-center text-blue-300 font-medium mb-4 overflow-hidden">
                            @if($fotoItem)
                                <img src="{{ (str_starts_with($fotoItem, 'data:image') || str_starts_with($fotoItem, 'http')) ? $fotoItem : asset('storage/' . $fotoItem) }}" alt="{{ $item->nama_kos }}" class="w-full h-full object-cover">
                            @else
                                Foto kost
                            @endif
                        </div>
                        <h5 class="font-bold text-gray-900 text-base mb-1">{{ $item->nama_kos }}</h5>
                        <p class="text-xs text-gray-400 mb-3">5 menit dari kampus</p>
                        <p class="text-blue-600 font-bold text-sm mb-4">Rp {{ number_format($item->tarif_sewa, 0, ',', '.') }} / bulan</p>
                    </div>
                    <a href="{{ route('kos.detail', $item->id) }}" class="text-blue-600 hover:text-blue-700 font-semibold text-xs flex items-center justify-end gap-1">
                        Lihat detail →
                    </a>
                </div>
            @empty
                <div class="col-span-3 bg-white p-8 text-center rounded-2xl border border-gray-100">
                    <p class="text-gray-400 text-sm">Belum ada properti kost yang anda daftarkan.</p>
                </div>
            @endforelse
        </div>
    </div>
</div>
@endsection