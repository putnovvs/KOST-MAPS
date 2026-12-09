@extends('layouts.admin')

@section('title', 'Pengaturan - KOST-MAPS')

@section('content')
<div class="max-w-4xl mx-auto">
    <h2 class="text-3xl font-bold text-gray-900 mb-1">Pengaturan Sistem</h2>
    <p class="text-gray-500 text-sm mb-8">Konfigurasi parameter aplikasi KOST-MAPS.</p>

    <div class="bg-white border border-gray-100 rounded-2xl p-8 shadow-sm space-y-6">
        <div>
            <label class="block text-xs font-semibold text-gray-600 mb-1">Nama Aplikasi</label>
            <input type="text" value="KOST-MAPS Unsulbar" class="w-full border border-gray-200 rounded-xl px-4 py-3 text-sm focus:outline-none">
        </div>
        <div>
            <label class="block text-xs font-semibold text-gray-600 mb-1">Koordinat Pusat Kampus Unsulbar</label>
            <input type="text" value="-3.5415, 118.9723" class="w-full border border-gray-200 rounded-xl px-4 py-3 text-sm focus:outline-none" readonly>
        </div>
    </div>
</div>
@endsection