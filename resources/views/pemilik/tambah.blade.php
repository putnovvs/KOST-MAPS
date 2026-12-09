<form action="{{ route('pemilik.kost.store') }}" method="POST" enctype="multipart/form-data">
    @csrf

    @if ($errors->any())
        <div class="mb-4 p-4 rounded-xl bg-red-50 border border-red-200 text-red-700 text-sm">
            <ul class="list-disc list-inside space-y-1">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        {{-- Kolom Kiri: Form Informasi Properti --}}
        <div class="lg:col-span-2 bg-white p-6 rounded-2xl border border-slate-200 shadow-sm space-y-4">
            <h2 class="text-lg font-bold text-slate-800">Informasi Properti</h2>
<form action="{{ route('pemilik.kost.store') }}" method="POST" enctype="multipart/form-data">
    @csrf

    @if ($errors->any())
        <div class="mb-4 p-4 rounded-xl bg-red-50 border border-red-200 text-red-700 text-sm">
            <ul class="list-disc list-inside space-y-1">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        {{-- Kolom Kiri: Form Informasi Properti --}}
        <div class="lg:col-span-2 bg-white p-6 rounded-2xl border border-slate-200 shadow-sm space-y-4">
            <h2 class="text-lg font-bold text-slate-800">Informasi Properti</h2>

            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Nama Kost</label>
                <input type="text" name="nama_kos" value="{{ old('nama_kos') }}" required
                    placeholder="Contoh: Kost Amanah Putri"
                    class="w-full rounded-xl border-slate-300 focus:border-blue-600 focus:ring-blue-600">
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Nama Kost</label>
                <input type="text" name="nama_kos" value="{{ old('nama_kos') }}" required
                    placeholder="Contoh: Kost Amanah Putri"
                    class="w-full rounded-xl border-slate-300 focus:border-blue-600 focus:ring-blue-600">
            </div>

            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Nomor WhatsApp Pemilik</label>
                <input type="text" name="no_wa" value="{{ old('no_wa', auth()->user()->no_hp ?? auth()->user()->no_wa ?? '') }}" required
                    placeholder="Contoh: 081234567890 atau 6281234567890"
                    class="w-full rounded-xl border-slate-300 focus:border-blue-600 focus:ring-blue-600">
                <p class="text-xs text-slate-500 mt-1">Nomor ini akan dihubungkan ke tombol WhatsApp pada halaman detail kost.</p>
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Nomor WhatsApp Pemilik</label>
                <input type="text" name="no_wa" value="{{ old('no_wa', auth()->user()->no_hp ?? auth()->user()->no_wa ?? '') }}" required
                    placeholder="Contoh: 081234567890 atau 6281234567890"
                    class="w-full rounded-xl border-slate-300 focus:border-blue-600 focus:ring-blue-600">
                <p class="text-xs text-slate-500 mt-1">Nomor ini akan dihubungkan ke tombol WhatsApp pada halaman detail kost.</p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Tarif Sewa per Bulan (Rp)</label>
                    <input type="number" name="tarif_sewa" min="0" value="{{ old('tarif_sewa') }}" required
                        placeholder="800000"
                        class="w-full rounded-xl border-slate-300 focus:border-blue-600 focus:ring-blue-600">
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Tarif Sewa per Bulan (Rp)</label>
                    <input type="number" name="tarif_sewa" min="0" value="{{ old('tarif_sewa') }}" required
                        placeholder="800000"
                        class="w-full rounded-xl border-slate-300 focus:border-blue-600 focus:ring-blue-600">
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Tipe Kost</label>
                    <select name="tipe_kos" required
                        class="w-full rounded-xl border-slate-300 focus:border-blue-600 focus:ring-blue-600">
                        <option value="putra" {{ old('tipe_kos') == 'putra' ? 'selected' : '' }}>Putra</option>
                        <option value="putri" {{ old('tipe_kos') == 'putri' ? 'selected' : '' }}>Putri</option>
                        <option value="campur" {{ old('tipe_kos') == 'campur' ? 'selected' : '' }}>Campur</option>
                    </select>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Tipe Kost</label>
                    <select name="tipe_kos" required
                        class="w-full rounded-xl border-slate-300 focus:border-blue-600 focus:ring-blue-600">
                        <option value="putra" {{ old('tipe_kos') == 'putra' ? 'selected' : '' }}>Putra</option>
                        <option value="putri" {{ old('tipe_kos') == 'putri' ? 'selected' : '' }}>Putri</option>
                        <option value="campur" {{ old('tipe_kos') == 'campur' ? 'selected' : '' }}>Campur</option>
                    </select>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Latitude</label>
                    <input type="text" name="latitude" value="{{ old('latitude') }}" required
                        placeholder="-3.5410000"
                        class="w-full rounded-xl border-slate-300 focus:border-blue-600 focus:ring-blue-600">
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Latitude</label>
                    <input type="text" name="latitude" value="{{ old('latitude') }}" required
                        placeholder="-3.5410000"
                        class="w-full rounded-xl border-slate-300 focus:border-blue-600 focus:ring-blue-600">
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Longitude</label>
                    <input type="text" name="longitude" value="{{ old('longitude') }}" required
                        placeholder="118.9710000"
                        class="w-full rounded-xl border-slate-300 focus:border-blue-600 focus:ring-blue-600">
                    <label class="block text-sm font-medium text-slate-700 mb-1">Longitude</label>
                    <input type="text" name="longitude" value="{{ old('longitude') }}" required
                        placeholder="118.9710000"
                        class="w-full rounded-xl border-slate-300 focus:border-blue-600 focus:ring-blue-600">
                </div>
            </div>

            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Deskripsi & Fasilitas Kost</label>
                <textarea name="deskripsi" rows="3" required
                    placeholder="Kamar mandi dalam, Wi-Fi 24 jam, parkir motor..."
                    class="w-full rounded-xl border-slate-300 focus:border-blue-600 focus:ring-blue-600">{{ old('deskripsi') }}</textarea>
            </div>

            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Aturan Kost</label>
                <textarea name="aturan_kos" rows="2"
                    placeholder="Dilarang membawa hewan peliharaan..."
                    class="w-full rounded-xl border-slate-300 focus:border-blue-600 focus:ring-blue-600">{{ old('aturan_kos') }}</textarea>
            </div>
        </div>

        {{-- Kolom Kanan: Upload Foto & Tombol Submit --}}
        <div class="space-y-4">
            <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm">
                <h3 class="text-base font-bold text-slate-800 mb-3">Foto Kost</h3>

                <label for="foto"
                    class="flex flex-col items-center justify-center w-full h-44 border-2 border-dashed border-blue-300 rounded-xl cursor-pointer bg-blue-50/40 hover:bg-blue-50 transition p-4 text-center">
                    <span class="text-blue-600 font-semibold text-sm">+ Unggah foto kost</span>
                    <span class="text-xs text-slate-500 mt-1">JPG/PNG/WEBP • Maks. 2 MB</span>
                    <input id="foto" name="foto" type="file" accept="image/*" class="hidden" onchange="previewGambar(event)">
                </label>

                <img id="preview-foto" src="#" alt="Preview Foto Kost"
                    class="hidden mt-3 w-full h-40 object-cover rounded-xl border border-slate-200">
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Deskripsi & Fasilitas Kost</label>
                <textarea name="deskripsi" rows="3" required
                    placeholder="Kamar mandi dalam, Wi-Fi 24 jam, parkir motor..."
                    class="w-full rounded-xl border-slate-300 focus:border-blue-600 focus:ring-blue-600">{{ old('deskripsi') }}</textarea>
            </div>

            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Aturan Kost</label>
                <textarea name="aturan_kos" rows="2"
                    placeholder="Dilarang membawa hewan peliharaan..."
                    class="w-full rounded-xl border-slate-300 focus:border-blue-600 focus:ring-blue-600">{{ old('aturan_kos') }}</textarea>
            </div>
        </div>

        {{-- Kolom Kanan: Upload Foto & Tombol Submit --}}
        <div class="space-y-4">
            <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm">
                <h3 class="text-base font-bold text-slate-800 mb-3">Foto Kost</h3>

                <label for="foto"
                    class="flex flex-col items-center justify-center w-full h-44 border-2 border-dashed border-blue-300 rounded-xl cursor-pointer bg-blue-50/40 hover:bg-blue-50 transition p-4 text-center">
                    <span class="text-blue-600 font-semibold text-sm">+ Unggah foto kost</span>
                    <span class="text-xs text-slate-500 mt-1">JPG/PNG/WEBP • Maks. 2 MB</span>
                    <input id="foto" name="foto" type="file" accept="image/*" class="hidden" onchange="previewGambar(event)">
                </label>

                <img id="preview-foto" src="#" alt="Preview Foto Kost"
                    class="hidden mt-3 w-full h-40 object-cover rounded-xl border border-slate-200">
            </div>

            <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm space-y-3">
                <p class="text-xs text-slate-500 text-center">Data diperiksa admin sebelum ditampilkan.</p>

                <button type="submit" name="action" value="draft"
                    class="w-full py-2.5 px-4 rounded-xl border border-slate-300 text-blue-600 font-semibold text-sm hover:bg-slate-50">
                    Simpan sebagai Draft
                </button>

                <button type="submit" name="action" value="submit"
                    class="w-full py-2.5 px-4 rounded-xl bg-blue-600 hover:bg-blue-700 text-white font-semibold text-sm shadow-sm">
                    Kirim untuk Persetujuan
                </button>
            </div>
        </div>
    </div>
</form>

<script>
function previewGambar(event) {
    const file = event.target.files[0];
    const preview = document.getElementById('preview-foto');
    if (file) {
        preview.src = URL.createObjectURL(file);
        preview.classList.remove('hidden');
    }
}
</script>
            <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm space-y-3">
                <p class="text-xs text-slate-500 text-center">Data diperiksa admin sebelum ditampilkan.</p>

                <button type="submit" name="action" value="draft"
                    class="w-full py-2.5 px-4 rounded-xl border border-slate-300 text-blue-600 font-semibold text-sm hover:bg-slate-50">
                    Simpan sebagai Draft
                </button>

                <button type="submit" name="action" value="submit"
                    class="w-full py-2.5 px-4 rounded-xl bg-blue-600 hover:bg-blue-700 text-white font-semibold text-sm shadow-sm">
                    Kirim untuk Persetujuan
                </button>
            </div>
        </div>
    </div>
</form>

<script>
function previewGambar(event) {
    const file = event.target.files[0];
    const preview = document.getElementById('preview-foto');
    if (file) {
        preview.src = URL.createObjectURL(file);
        preview.classList.remove('hidden');
    }
}
</script>
