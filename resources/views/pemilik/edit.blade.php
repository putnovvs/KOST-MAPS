<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Kost - Portal Pemilik</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 flex min-h-screen font-sans text-gray-800">

    <!-- Sidebar Pemilik -->
    <div class="w-64 bg-[#0f172a] text-white flex flex-col justify-between p-6">
        <div>
            <h1 class="text-xl font-bold tracking-wider mb-2">KOST-MAPS</h1>
            <p class="text-xs text-gray-400 mb-8 uppercase tracking-widest">Portal Pemilik</p>

            <nav class="space-y-2">
                <a href="{{ route('pemilik.dashboard') }}" class="block px-4 py-3 rounded-xl text-sm text-gray-300 hover:bg-gray-800 transition">Dashboard</a>
                <a href="{{ route('pemilik.datakost') }}" class="block px-4 py-3 rounded-xl text-sm font-semibold bg-[#2563eb] text-white">Data kost</a>
                <a href="{{ route('pemilik.tambah') }}" class="block px-4 py-3 rounded-xl text-sm text-gray-300 hover:bg-gray-800 transition">Tambahkan kost</a>
                <a href="{{ route('pemilik.pengajuan') }}" class="block px-4 py-3 rounded-xl text-sm text-gray-300 hover:bg-gray-800 transition">Pengajuan</a>
                <a href="{{ route('pemilik.profil') }}" class="block px-4 py-3 rounded-xl text-sm text-gray-300 hover:bg-gray-800 transition">Profil</a>
            </nav>
        </div>

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="text-red-400 hover:text-red-300 text-sm font-semibold">Logout</button>
        </form>
    </div>

    <!-- Main Content -->
    <div class="flex-1 p-10">
        <div class="mb-6">
            <a href="{{ route('pemilik.datakost') }}" class="text-xs font-semibold text-blue-600 hover:underline mb-2 inline-block">← Kembali ke Data Kost</a>
            <h2 class="text-3xl font-bold text-gray-800">Edit Data Kost</h2>
        </div>

        <form method="POST" action="{{ route('pemilik.update', $kos->id) }}" enctype="multipart/form-data" class="max-w-3xl bg-white p-8 rounded-3xl shadow-sm space-y-4 border border-gray-100">
            @csrf
            @method('PUT')

            <div>
                <label class="block text-xs font-semibold text-gray-600 mb-1">Nama Kost</label>
                <input type="text" name="nama_kos" value="{{ old('nama_kos', $kos->nama_kos) }}" required class="w-full px-4 py-3 rounded-xl border border-gray-200 text-sm focus:outline-none focus:ring-2 focus:ring-blue-600">
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-semibold text-gray-600 mb-1">Tarif Sewa (Rp / Bulan)</label>
                    <input type="number" name="tarif_sewa" value="{{ old('tarif_sewa', $kos->tarif_sewa) }}" required class="w-full px-4 py-3 rounded-xl border border-gray-200 text-sm focus:outline-none focus:ring-2 focus:ring-blue-600">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-gray-600 mb-1">Tipe Kost</label>
                    <select name="tipe_kos" class="w-full px-4 py-3 rounded-xl border border-gray-200 text-sm focus:outline-none focus:ring-2 focus:ring-blue-600">
                        <option value="putra" {{ $kos->tipe_kos === 'putra' ? 'selected' : '' }}>Putra</option>
                        <option value="putri" {{ $kos->tipe_kos === 'putri' ? 'selected' : '' }}>Putri</option>
                        <option value="campur" {{ $kos->tipe_kos === 'campur' ? 'selected' : '' }}>Campur</option>
                    </select>
                </div>
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-semibold text-gray-600 mb-1">Latitude (Koordinat)</label>
                    <input type="text" name="latitude" value="{{ old('latitude', $kos->latitude) }}" required class="w-full px-4 py-3 rounded-xl border border-gray-200 text-sm focus:outline-none focus:ring-2 focus:ring-blue-600">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-gray-600 mb-1">Longitude (Koordinat)</label>
                    <input type="text" name="longitude" value="{{ old('longitude', $kos->longitude) }}" required class="w-full px-4 py-3 rounded-xl border border-gray-200 text-sm focus:outline-none focus:ring-2 focus:ring-blue-600">
                </div>
            </div>

            <div>
                <label class="block text-xs font-semibold text-gray-600 mb-1">Deskripsi & Fasilitas Kost</label>
                <textarea name="deskripsi" rows="3" required class="w-full px-4 py-3 rounded-xl border border-gray-200 text-sm focus:outline-none focus:ring-2 focus:ring-blue-600">{{ old('deskripsi', $kos->deskripsi) }}</textarea>
            </div>

            <div>
                <label class="block text-xs font-semibold text-gray-600 mb-1">Foto Sampul (Biarkan kosong jika tidak ingin mengubah)</label>
                <input type="file" name="foto_kos" class="w-full px-4 py-2.5 rounded-xl border border-gray-200 text-sm">
            </div>

            <button type="submit" class="bg-[#2563eb] text-white font-semibold px-6 py-3 rounded-xl text-sm hover:bg-blue-700 transition">
                Simpan Perubahan
            </button>
        </form>
    </div>

</body>
</html>