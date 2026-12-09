<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Kos;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

class KosController extends Controller
{
    public function formTambahKos()
    {
        return view('pemilik.tambah');
    }

    public function storeKos(Request $request)
    {
        $validated = $request->validate([
            'nama_kos'   => 'required|string|max:255',
            'no_wa'      => 'required|string|max:25',
            'tarif_sewa' => 'required|numeric|min:0',
            'tipe_kos'   => 'required|in:putra,putri,campur',
            'latitude'   => 'required|numeric',
            'longitude'  => 'required|numeric',
            'deskripsi'  => 'required|string',
            'aturan_kos' => 'nullable|string',
            'foto'       => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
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

        Kos::create([
            'user_id'           => Auth::id(),
            'nama_kos'          => $validated['nama_kos'],
            'no_wa'             => $validated['no_wa'],
            'tarif_sewa'        => $validated['tarif_sewa'],
            'tipe_kos'          => $validated['tipe_kos'],
            'latitude'          => $validated['latitude'],
            'longitude'         => $validated['longitude'],
            'deskripsi'         => $validated['deskripsi'],
            'aturan_kos'        => $validated['aturan_kos'] ?? null,
            'foto'              => $fotoPath,
            'status_kamar'      => 'Tersedia',
            'status_verifikasi' => 'Pending',
        ]);

        return redirect()->route('pemilik.datakost')
            ->with('success', 'Data kost berhasil disimpan.');
    }

    public function editKos($id)
    {
        $kos = Kos::where('user_id', Auth::id())->findOrFail($id);
        return view('pemilik.edit', compact('kos'));
    }

    public function updateKos(Request $request, $id)
    {
        $kos = Kos::where('user_id', Auth::id())->findOrFail($id);

        $validated = $request->validate([
            'nama_kos'   => 'required|string|max:255',
            'no_wa'      => 'required|string|max:25',
            'tarif_sewa' => 'required|numeric|min:0',
            'tipe_kos'   => 'required|in:putra,putri,campur',
            'latitude'   => 'required|numeric',
            'longitude'  => 'required|numeric',
            'deskripsi'  => 'required|string',
            'aturan_kos' => 'nullable|string',
            'foto'       => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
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
            'nama_kos'   => $validated['nama_kos'],
            'no_wa'      => $validated['no_wa'],
            'tarif_sewa' => $validated['tarif_sewa'],
            'tipe_kos'   => $validated['tipe_kos'],
            'latitude'   => $validated['latitude'],
            'longitude'  => $validated['longitude'],
            'deskripsi'  => $validated['deskripsi'],
            'aturan_kos' => $validated['aturan_kos'] ?? null,
            'foto'       => $fotoPath,
        ]);

        return redirect()->route('pemilik.datakost')
            ->with('success', 'Data kost berhasil diperbarui.');
    }
}