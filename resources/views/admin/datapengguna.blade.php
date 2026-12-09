@extends('layouts.admin')

@section('title', 'Data Pengguna - KOST-MAPS')

@section('content')
<div class="max-w-6xl mx-auto px-1 sm:px-0">
    <h2 class="text-2xl sm:text-3xl font-bold text-gray-900 mb-1">Data Pengguna</h2>
    <p class="text-gray-500 text-xs sm:text-sm mb-6 sm:mb-8">Kelola akun mahasiswa dan pemilik kost yang terdaftar.</p>

    <div class="bg-white border border-gray-100 rounded-2xl p-4 sm:p-6 shadow-sm">
        <div class="overflow-x-auto">
            <table class="w-full min-w-[520px] text-left text-xs sm:text-sm text-gray-700">
                <thead class="bg-gray-50 text-gray-500 font-semibold uppercase text-[11px] sm:text-xs">
                    <tr>
                        <th class="p-3 sm:p-4">Nama</th>
                        <th class="p-3 sm:p-4">Email</th>
                        <th class="p-3 sm:p-4">Role</th>
                        <th class="p-3 sm:p-4 text-center">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    <tr class="hover:bg-gray-50/50">
                        <td class="p-3 sm:p-4 font-bold text-gray-900 whitespace-nowrap">Putri Novia</td>
                        <td class="p-3 sm:p-4 text-gray-500 whitespace-nowrap">putri@gmail.com</td>
                        <td class="p-3 sm:p-4 whitespace-nowrap"><span class="px-3 py-1 bg-blue-50 text-blue-600 rounded-full text-xs font-semibold">Mahasiswa</span></td>
                        <td class="p-3 sm:p-4 text-center whitespace-nowrap"><span class="text-emerald-600 font-semibold text-xs">Aktif</span></td>
                    </tr>
                    <tr class="hover:bg-gray-50/50">
                        <td class="p-3 sm:p-4 font-bold text-gray-900 whitespace-nowrap">Pemilik Kos Mawar</td>
                        <td class="p-3 sm:p-4 text-gray-500 whitespace-nowrap">pemilik@gmail.com</td>
                        <td class="p-3 sm:p-4 whitespace-nowrap"><span class="px-3 py-1 bg-purple-50 text-purple-600 rounded-full text-xs font-semibold">Pemilik Kost</span></td>
                        <td class="p-3 sm:p-4 text-center whitespace-nowrap"><span class="text-emerald-600 font-semibold text-xs">Aktif</span></td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
