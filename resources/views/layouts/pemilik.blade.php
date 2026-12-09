<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'KOST-MAPS - Pemilik Kost')</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50 flex min-h-screen font-sans text-gray-800">

    <!-- Sidebar Kiri Portal Pemilik -->
    <aside class="w-64 bg-[#0f172a] text-white flex flex-col shrink-0 min-h-screen p-6">
        <div class="mb-10">
            <h1 class="text-2xl font-bold tracking-wider">KOST-MAPS</h1>
            <p class="text-xs text-gray-400 tracking-widest mt-1">PORTAL PEMILIK</p>
        </div>

        <nav class="flex flex-col gap-2 flex-grow">
            <a href="{{ route('pemilik.dashboard') }}" 
               class="flex items-center px-4 py-3 rounded-xl font-medium transition {{ request()->routeIs('pemilik.dashboard') ? 'bg-[#2563eb] text-white' : 'text-gray-300 hover:bg-slate-800' }}">
                Dashboard
            </a>
            <a href="{{ route('pemilik.datakost') }}" 
               class="flex items-center px-4 py-3 rounded-xl font-medium transition {{ request()->routeIs('pemilik.datakost') ? 'bg-[#2563eb] text-white' : 'text-gray-300 hover:bg-slate-800' }}">
                Data kost
            </a>
            <a href="{{ route('pemilik.tambah') }}" 
               class="flex items-center px-4 py-3 rounded-xl font-medium transition {{ request()->routeIs('pemilik.tambah') ? 'bg-[#2563eb] text-white' : 'text-gray-300 hover:bg-slate-800' }}">
                Tambahkan kost
            </a>
            <a href="{{ route('pemilik.pengajuan') }}" 
               class="flex items-center px-4 py-3 rounded-xl font-medium transition {{ request()->routeIs('pemilik.pengajuan') ? 'bg-[#2563eb] text-white' : 'text-gray-300 hover:bg-slate-800' }}">
                Pengajuan
            </a>
            <a href="{{ route('pemilik.profil') }}" 
               class="flex items-center px-4 py-3 rounded-xl font-medium transition {{ request()->routeIs('pemilik.profil') ? 'bg-[#2563eb] text-white' : 'text-gray-300 hover:bg-slate-800' }}">
                Profil
            </a>
        </nav>

        <form method="POST" action="{{ route('logout') }}" class="pt-4 border-t border-slate-800">
            @csrf
            <button type="submit" class="w-full text-left px-4 py-2 text-sm text-red-400 hover:bg-slate-800 rounded-lg transition">
                Logout
            </button>
        </form>
    </aside>

    <!-- Area Konten Utama -->
    <main class="flex-grow p-8 lg:p-10 overflow-y-auto">
        @yield('content')
    </main>

</body>
</html>