@extends('layouts.admin')

@section('title', 'Pengaturan - KOST-MAPS')

@section('content')
<div class="max-w-4xl mx-auto px-1 sm:px-0">
    <h2 class="text-2xl sm:text-3xl font-bold text-gray-900 mb-1">Pengaturan Sistem</h2>
    <p class="text-gray-500 text-xs sm:text-sm mb-6 sm:mb-8">Konfigurasi parameter aplikasi KOST-MAPS.</p>

    <div class="bg-white border border-gray-100 rounded-2xl p-4 sm:p-6 md:p-8 shadow-sm space-y-5 sm:space-y-6">
        <div>
            <label class="block text-xs font-semibold text-gray-600 mb-1.5">Nama Aplikasi</label>
            <input type="text" value="KOST-MAPS Unsulbar" class="w-full border border-gray-200 rounded-xl px-3.5 sm:px-4 py-2.5 sm:py-3 text-xs sm:text-sm focus:outline-none focus:border-blue-500">
        </div>
        <div>
            <label class="block text-xs font-semibold text-gray-600 mb-1.5">Koordinat Pusat Kampus Unsulbar</label>
            <input type="text" value="-3.5415, 118.9723" class="w-full border border-gray-200 rounded-xl px-3.5 sm:px-4 py-2.5 sm:py-3 text-xs sm:text-sm bg-gray-50 text-gray-700 focus:outline-none" readonly>
        </div>
    </div>
</div>
@endsection
