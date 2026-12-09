<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Kost - Portal Pemilik</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen font-sans text-gray-800 md:flex">

    <!-- Sidebar Pemilik Desktop -->
    <aside class="hidden md:flex md:w-64 md:shrink-0 bg-[#0f172a] text-white flex-col justify-between p-6">
        <div>
            <h1 class="text-xl font-bold tracking-wider mb-2">KOST-MAPS</h1>
            <p class="text-xs text-gray-400 mb-8 uppercase tracking-widest">Portal Pemilik</p>

            <nav class="space-y-2">
                <a href="{{ route('pemilik.dashboard') }}" class="block px-4 py-3 rounded-xl text-sm text-gray-300 hover:bg-gray-800 transition">Dashboard</a>
                <a href="{{ route('pemilik.datakost') }}" class="block px-4 py-3 rounded-xl text-sm text-gray-300 hover:bg-gray-800 transition">Data kost</a>
                <a href="{{ route('pemilik.tambah') }}" class="block px-4 py-3 rounded-xl text-sm font-semibold bg-[#2563eb] text-white">Tambahkan kost</a>
                <a href="{{ route('pemilik.pengajuan') }}" class="block px-4 py-3 rounded-xl text-sm text-gray-300 hover:bg-gray-800 transition">Pengajuan</a>
                <a href="{{ route('pemilik.profil') }}" class="block px-4 py-3 rounded-xl text-sm text-gray-300 hover:bg-gray-800 transition">Profil</a>
            </nav>
        </div>

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="text-red-400 hover:text-red-300 text-sm font-semibold">Logout</button>
        </form>
    </aside>

    <!-- Main Content -->
    <div class="flex-1 min-w-0 p-4 sm:p-6 md:p-10 overflow-x-hidden">

        <!-- Navigasi Cepat Khusus HP / Tablet Kecil -->
        <div class="md:hidden bg-[#0f172a] text-white rounded-2xl p-4 mb-5">
            <div class="flex items-center justify-between mb-3">
                <div>
                    <h1 class="text-base font-bold tracking-wider">KOST-MAPS</h1>
                    <p class="text-[10px] text-gray-400 uppercase tracking-widest">Portal Pemilik</p>
                </div>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="text-red-400 hover:text-red-300 text-xs font-semibold">Logout</button>
                </form>
            </div>
            <nav class="flex gap-2 overflow-x-auto pb-1">
                <a href="{{ route('pemilik.dashboard') }}" class="px-3 py-2 rounded-xl text-xs text-gray-300 hover:bg-gray-800 whitespace-nowrap">Dashboard</a>
                <a href="{{ route('pemilik.datakost') }}" class="px-3 py-2 rounded-xl text-xs text-gray-300 hover:bg-gray-800 whitespace-nowrap">Data kost</a>
                <a href="{{ route('pemilik.tambah') }}" class="px-3 py-2 rounded-xl text-xs font-semibold bg-[#2563eb] text-white whitespace-nowrap">Tambahkan kost</a>
                <a href="{{ route('pemilik.pengajuan') }}" class="px-3 py-2 rounded-xl text-xs text-gray-300 hover:bg-gray-800 whitespace-nowrap">Pengajuan</a>
                <a href="{{ route('pemilik.profil') }}" class="px-3 py-2 rounded-xl text-xs text-gray-300 hover:bg-gray-800 whitespace-nowrap">Profil</a>
            </nav>
        </div>

        <div class="mb-5 sm:mb-6">
            <a href="{{ route('pemilik.datakost') }}" class="text-xs font-semibold text-blue-600 hover:underline mb-2 inline-block">← Kembali ke Data Kost</a>
            <h2 class="text-2xl sm:text-3xl font-bold text-gray-800">Tambahkan Data Kost</h2>
        </div>

        <form action="{{ route('pemilik.store') }}" method="POST" enctype="multipart/form-data">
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
                    <h3 class="text-lg font-bold text-slate-800">Informasi Properti</h3>

                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1">Nama Kost</label>
                        <input type="text" name="nama_kos" value="{{ old('nama_kos') }}" required
                            placeholder="Contoh: Kost Amanah Putri"
                            class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm focus:border-blue-600 focus:ring-blue-600">
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1">Nomor WhatsApp Pemilik</label>
                        <input type="text" name="no_wa" value="{{ old('no_wa', auth()->user()->no_hp ?? auth()->user()->no_wa ?? '') }}" required
                            placeholder="Contoh: 081234567890 atau 6281234567890"
                            class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm focus:border-blue-600 focus:ring-blue-600">
                        <p class="text-xs text-slate-500 mt-1">Nomor ini akan dihubungkan ke tombol WhatsApp pada halaman detail kost.</p>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-slate-700 mb-1">Tarif Sewa per Bulan (Rp)</label>
                            <input type="number" name="tarif_sewa" min="0" value="{{ old('tarif_sewa') }}" required
                                placeholder="800000"
                                class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm focus:border-blue-600 focus:ring-blue-600">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-slate-700 mb-1">Tipe Kost</label>
                            <select name="tipe_kos" required
                                class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm focus:border-blue-600 focus:ring-blue-600">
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
                                class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm focus:border-blue-600 focus:ring-blue-600">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-slate-700 mb-1">Longitude</label>
                            <input type="text" name="longitude" value="{{ old('longitude') }}" required
                                placeholder="118.9710000"
                                class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm focus:border-blue-600 focus:ring-blue-600">
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1">Deskripsi & Fasilitas Kost</label>
                        <textarea name="deskripsi" rows="3" required
                            placeholder="Kamar mandi dalam, Wi-Fi 24 jam, parkir motor..."
                            class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm focus:border-blue-600 focus:ring-blue-600">{{ old('deskripsi') }}</textarea>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1">Aturan Kost</label>
                        <textarea name="aturan_kos" rows="2"
                            placeholder="Dilarang membawa hewan peliharaan..."
                            class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm focus:border-blue-600 focus:ring-blue-600">{{ old('aturan_kos') }}</textarea>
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
    </div>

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
</body>
</html>