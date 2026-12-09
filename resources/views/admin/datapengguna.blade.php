@extends('layouts.admin')

@section('title', 'Data Pengguna - KOST-MAPS')

@section('content')
<div class="max-w-6xl mx-auto">
    <h2 class="text-3xl font-bold text-gray-900 mb-1">Data Pengguna</h2>
    <p class="text-gray-500 text-sm mb-8">Kelola akun mahasiswa dan pemilik kost yang terdaftar.</p>

    <div class="bg-white border border-gray-100 rounded-2xl p-6 shadow-sm">
        <table class="w-full text-left text-sm text-gray-700">
            <thead class="bg-gray-50 text-gray-500 font-semibold uppercase text-xs">
                <tr>
                    <th class="p-4">Nama</th>
                    <th class="p-4">Email</th>
                    <th class="p-4">Role</th>
                    <th class="p-4 text-center">Status</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                <tr class="hover:bg-gray-50/50">
                    <td class="p-4 font-bold text-gray-900">Putri Novia</td>
                    <td class="p-4 text-gray-500">putri@gmail.com</td>
                    <td class="p-4"><span class="px-3 py-1 bg-blue-50 text-blue-600 rounded-full text-xs font-semibold">Mahasiswa</span></td>
                    <td class="p-4 text-center"><span class="text-emerald-600 font-semibold text-xs">Aktif</span></td>
                </tr>
                <tr class="hover:bg-gray-50/50">
                    <td class="p-4 font-bold text-gray-900">Pemilik Kos Mawar</td>
                    <td class="p-4 text-gray-500">pemilik@gmail.com</td>
                    <td class="p-4"><span class="px-3 py-1 bg-purple-50 text-purple-600 rounded-full text-xs font-semibold">Pemilik Kost</span></td>
                    <td class="p-4 text-center"><span class="text-emerald-600 font-semibold text-xs">Aktif</span></td>
                </tr>
            </tbody>
        </table>
    </div>
</div>
@endsection