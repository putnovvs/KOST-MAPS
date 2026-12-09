@php
    $rawWa = $kos->no_wa ?? optional($kos->user)->no_hp ?? optional($kos->user)->no_wa ?? null;
    $cleanWa = $rawWa ? preg_replace('/[^0-9]/', '', $rawWa) : null;
    if ($cleanWa && str_starts_with($cleanWa, '0')) {
        $cleanWa = '62' . substr($cleanWa, 1);
    }
    $pesanWa = urlencode("Halo, saya tertarik dengan {$kos->nama_kos} di KOST-MAPS. Apakah kamar masih tersedia?");
@endphp

@if($kos->foto)
    <img src="{{ asset($kos->foto) }}" alt="{{ $kos->nama_kos }}" class="w-full h-72 object-cover rounded-2xl mb-4">
@endif

@if($cleanWa)
    <a href="https://wa.me/{{ $cleanWa }}?text={{ $pesanWa }}"
       target="_blank"
       rel="noopener noreferrer"
       class="inline-flex items-center justify-center px-5 py-3 bg-green-600 hover:bg-green-700 text-white font-semibold rounded-xl transition">
        Hubungi Pemilik via WhatsApp
    </a>
@else
    <button type="button" disabled
        class="inline-flex items-center justify-center px-5 py-3 bg-gray-300 text-gray-600 font-semibold rounded-xl cursor-not-allowed">
        Nomor Pemilik Tidak Tersedia
    </button>
@endif