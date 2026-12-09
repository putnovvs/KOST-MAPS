<?php

namespace App\Http\Controllers\Pemilik;

use App\Http\Controllers\Controller;
use App\Models\Kos;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

class KosController extends Controller
{
    public function create()
    {
        return view('pemilik.kost.tambah');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_kos'          => 'required|string|max:255',
            'no_wa'             => 'required|string|max:25',
            'tarif_sewa'        => 'required|numeric|min:0',
            'tipe_kos'          => 'required|in:putra,putri,campur',
            'latitude'          => 'required|numeric',
            'longitude'         => 'required|numeric',
            'deskripsi'         => 'nullable|string',
            'aturan_kos'        => 'nullable|string',
            'status_kamar'      => 'nullable|in:Tersedia,Penuh',
            'foto'              => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $fotoPath = null;
        if ($request->hasFile('foto')) {
            $file = $request->file('foto');
            $namaFile = time() . '_' . Str::random(8) . '.' . $file->getClientOriginalExtension();
            $tujuan = public_path('uploads/kost');

            if (!File::exists($tujuan)) {
                File::makeDirectory($tujuan, 0755, true);
            }

            $file->move($tujuan, $namaFile);
            $fotoPath = 'uploads/kost/' . $namaFile;
        }

        $statusVerifikasi = $request->input('action') === 'draft' ? 'Pending' : 'Pending';

        Kos::create([
            'user_id'           => Auth::id(),
            'nama_kos'          => $validated['nama_kos'],
            'no_wa'             => $validated['no_wa'],
            'tarif_sewa'        => $validated['tarif_sewa'],
            'tipe_kos'          => strtolower($validated['tipe_kos']),
            'latitude'          => $validated['latitude'],
            'longitude'         => $validated['longitude'],
            'deskripsi'         => $validated['deskripsi'] ?? '-',
            'aturan_kos'        => $validated['aturan_kos'] ?? null,
            'foto'              => $fotoPath,
            'status_kamar'      => $validated['status_kamar'] ?? 'Tersedia',
            'status_verifikasi' => $statusVerifikasi,
        ]);

        return redirect()->route('pemilik.kost.index')
            ->with('success', 'Data kost berhasil disimpan.');
    }

    public function update(Request $request, Kos $kos)
    {
        $validated = $request->validate([
            'nama_kos'          => 'required|string|max:255',
            'no_wa'             => 'required|string|max:25',
            'tarif_sewa'        => 'required|numeric|min:0',
            'tipe_kos'          => 'required|in:putra,putri,campur',
            'latitude'          => 'required|numeric',
            'longitude'         => 'required|numeric',
            'deskripsi'         => 'nullable|string',
            'aturan_kos'        => 'nullable|string',
            'status_kamar'      => 'nullable|in:Tersedia,Penuh',
            'foto'              => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $fotoPath = $kos->foto;
        if ($request->hasFile('foto')) {
            if ($fotoPath && File::exists(public_path($fotoPath))) {
                File::delete(public_path($fotoPath));
            }

            $file = $request->file('foto');
            $namaFile = time() . '_' . Str::random(8) . '.' . $file->getClientOriginalExtension();
            $tujuan = public_path('uploads/kost');

            if (!File::exists($tujuan)) {
                File::makeDirectory($tujuan, 0755, true);
            }

            $file->move($tujuan, $namaFile);
            $fotoPath = 'uploads/kost/' . $namaFile;
        }

        $kos->update([
            'nama_kos'     => $validated['nama_kos'],
            'no_wa'        => $validated['no_wa'],
            'tarif_sewa'   => $validated['tarif_sewa'],
            'tipe_kos'     => strtolower($validated['tipe_kos']),
            'latitude'     => $validated['latitude'],
            'longitude'    => $validated['longitude'],
            'deskripsi'    => $validated['deskripsi'] ?? '-',
            'aturan_kos'   => $validated['aturan_kos'] ?? null,
            'foto'         => $fotoPath,
            'status_kamar' => $validated['status_kamar'] ?? $kos->status_kamar,
        ]);

        return redirect()->route('pemilik.kost.index')
            ->with('success', 'Data kost berhasil diperbarui.');
    }
}