@extends('layouts.pemilik')

@section('title', 'Tambah Data Kost - KOST-MAPS')

@section('content')
<div class="max-w-6xl mx-auto">
    <h2 class="text-3xl font-bold text-gray-900 mb-1">Tambah Data Kost</h2>
    <p class="text-gray-500 text-sm mb-6">Lengkapi informasi kost untuk diajukan kepada admin.</p>

    <!-- Stepper Indicator -->
    <div class="flex items-center gap-6 text-xs font-semibold text-blue-600 mb-8">
        <span class="flex items-center gap-2">Langkah 1 Data utama</span>
        <span class="text-gray-300">→</span>
        <span class="text-gray-400">Langkah 2 Fasilitas & aturan</span>
        <span class="text-gray-300">→</span>
        <span class="text-gray-400">Langkah 3 Foto & tinjau</span>
    </div>

    <form action="{{ route('pemilik.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <!-- Form Informasi Properti Kiri -->
            <div class="lg:col-span-2 bg-white border border-gray-100 rounded-2xl p-8 shadow-sm space-y-5">
                <h3 class="font-bold text-gray-900 text-lg mb-4">Informasi properti</h3>

                <div>
                    <label class="block text-xs font-semibold text-gray-600 mb-1">Nama kost</label>
                    <input type="text" name="nama_kos" value="{{ old('nama_kos') }}" required placeholder="Contoh: Kost Melati Residence" class="w-full border border-gray-200 rounded-xl p-3 text-sm focus:outline-none focus:border-blue-600">
                </div>

                <div>
                    <label class="block text-xs font-semibold text-gray-600 mb-1">Alamat lengkap</label>
                    <input type="text" name="alamat" value="{{ old('alamat') }}" placeholder="Jalan, nomor, kelurahan, kota" class="w-full border border-gray-200 rounded-xl p-3 text-sm focus:outline-none focus:border-blue-600">
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-semibold text-gray-600 mb-1">Harga per bulan (Rp)</label>
                        <input type="number" name="tarif_sewa" value="{{ old('tarif_sewa') }}" required placeholder="850000" class="w-full border border-gray-200 rounded-xl p-3 text-sm focus:outline-none focus:border-blue-600">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-gray-600 mb-1">Jumlah kamar tersedia</label>
                        <input type="number" name="jumlah_kamar" value="{{ old('jumlah_kamar', 12) }}" class="w-full border border-gray-200 rounded-xl p-3 text-sm focus:outline-none focus:border-blue-600">
                    </div>
                </div>

                <!-- Tipe Kost -->
                <div>
                    <label class="block text-xs font-semibold text-gray-600 mb-2">Tipe kost</label>
                    <div class="flex gap-2">
                        <label class="cursor-pointer">
                            <input type="radio" name="tipe_kos" value="putra" {{ old('tipe_kos') === 'putra' ? 'checked' : '' }} class="peer hidden">
                            <span class="px-4 py-2 bg-gray-100 peer-checked:bg-blue-50 peer-checked:text-blue-600 font-medium rounded-xl text-xs block">Putra</span>
                        </label>
                        <label class="cursor-pointer">
                            <input type="radio" name="tipe_kos" value="putri" {{ old('tipe_kos', 'putri') === 'putri' ? 'checked' : '' }} class="peer hidden">
                            <span class="px-4 py-2 bg-gray-100 peer-checked:bg-blue-50 peer-checked:text-blue-600 font-medium rounded-xl text-xs block">Putri</span>
                        </label>
                        <label class="cursor-pointer">
                            <input type="radio" name="tipe_kos" value="campur" {{ old('tipe_kos') === 'campur' ? 'checked' : '' }} class="peer hidden">
                            <span class="px-4 py-2 bg-gray-100 peer-checked:bg-blue-50 peer-checked:text-blue-600 font-medium rounded-xl text-xs block">Campur</span>
                        </label>
                    </div>
                </div>

                <!-- Koordinat Peta Presisi -->
                <div class="grid grid-cols-2 gap-4 pt-2">
                    <div>
                        <label class="block text-xs font-semibold text-gray-600 mb-1">Latitude</label>
                        <input type="text" name="latitude" required value="{{ old('latitude', '-3.5450') }}" class="w-full border border-gray-200 rounded-xl p-3 text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-gray-600 mb-1">Longitude</label>
                        <input type="text" name="longitude" required value="{{ old('longitude', '118.9750') }}" class="w-full border border-gray-200 rounded-xl p-3 text-sm">
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-gray-600 mb-1">Deskripsi kost</label>
                    <textarea name="deskripsi" rows="3" required placeholder="Jelaskan kondisi kamar, lokasi, dan keunggulan kost..." class="w-full border border-gray-200 rounded-xl p-3 text-sm focus:outline-none focus:border-blue-600">{{ old('deskripsi') }}</textarea>
                </div>
            </div>

            <!-- Upload Foto Kanan & Action Buttons -->
            <div class="space-y-6">
                <div class="bg-white border border-gray-100 rounded-2xl p-6 shadow-sm">
                    <h4 class="font-bold text-gray-900 text-base mb-4">Foto kost</h4>
                    <label class="border-2 border-dashed border-blue-200 bg-blue-50/40 rounded-xl p-8 text-center cursor-pointer mb-4 block hover:bg-blue-50/70 transition">
                        <input type="file" name="foto_kos" id="foto_kos_input" accept="image/jpeg,image/png,image/jpg,image/webp" class="hidden" onchange="previewFotoKos(event)">
                        <p id="foto_kos_label" class="text-blue-600 font-bold text-sm mb-1">+ Unggah foto kost</p>
                        <p class="text-[10px] text-gray-400">JPG/PNG/WEBP · Maks. 2MB</p>
                        <img id="foto_kos_preview" src="#" alt="Preview Foto Kost" class="hidden mt-3 mx-auto max-h-36 rounded-xl object-cover">
                    </label>
                    <p class="text-xs text-gray-400">Foto yang diunggah akan otomatis ditampilkan di galeri detail.</p>
                </div>

                <div class="space-y-3">
                    <p class="text-xs text-gray-400 mb-2">Data diperiksa admin sebelum ditampilkan.</p>
                    <button type="button" class="w-full text-center text-xs text-blue-600 font-semibold hover:underline block py-2">
                        Simpan sebagai Draft
                    </button>
                    <button type="submit" class="w-full bg-[#2563eb] hover:bg-blue-700 text-white font-semibold py-3.5 rounded-xl shadow transition text-xs">
                        Kirim untuk Persetujuan
                    </button>
                </div>
            </div>
        </div>
    </form>
</div>

<script>
function previewFotoKos(event) {
    const input = event.target;
    const preview = document.getElementById('foto_kos_preview');
    const label = document.getElementById('foto_kos_label');

    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = function(e) {
            preview.src = e.target.result;
            preview.classList.remove('hidden');
            label.textContent = input.files[0].name;
        };
        reader.readAsDataURL(input.files[0]);
    }
}
</script>
@endsection