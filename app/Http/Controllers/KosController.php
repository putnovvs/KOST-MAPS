<?php

namespace App\Http\Controllers;

use App\Models\Kos;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;

class KosController extends Controller
{
    public function storeLogin(Request $request)
    {
        $credentials = $request->validate([
            'login'    => 'required|string',
            'password' => 'required|string',
            'role'     => 'nullable|in:mahasiswa,pemilik,admin',
        ]);

        $loginInput = trim($credentials['login']);
        $field = filter_var($loginInput, FILTER_VALIDATE_EMAIL) ? 'email' : 'no_hp';
        if (!Schema::hasColumn('users', $field)) {
            $field = 'email';
        }

        $remember = $request->boolean('remember');

        if (Auth::attempt([$field => $loginInput, 'password' => $credentials['password']], $remember)) {
            $request->session()->regenerate();
            $role = Auth::user()->role ?? 'mahasiswa';

            if ($role === 'admin') {
                return redirect()->route('admin.dashboard');
            }
            if ($role === 'pemilik') {
                return redirect()->route('pemilik.dashboard');
            }
            return redirect()->route('mahasiswa.dashboard');
        }

        return back()->withErrors([
            'login' => 'Email/Nomor HP atau kata sandi tidak sesuai.',
        ])->withInput($request->only('login', 'role'));
    }

    public function storeRegister(Request $request)
    {
        $validated = $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|email|max:255|unique:users,email',
            'no_hp'    => 'nullable|string|max:25',
            'role'     => 'required|in:mahasiswa,pemilik',
            'password' => 'required|string|min:6|confirmed',
        ]);

        $userData = [
            'name'     => $validated['name'],
            'email'    => $validated['email'],
            'role'     => $validated['role'],
            'password' => Hash::make($validated['password']),
        ];

        if (Schema::hasColumn('users', 'no_hp')) {
            $userData['no_hp'] = $validated['no_hp'] ?? null;
        }

        $user = User::create($userData);

        Auth::login($user);
        $request->session()->regenerate();

        if ($user->role === 'pemilik') {
            return redirect()->route('pemilik.dashboard');
        }
        return redirect()->route('mahasiswa.dashboard');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }

    public function updateProfil(Request $request)
    {
        $user = Auth::user();

        $validated = $request->validate([
            'name'  => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email,' . $user->id,
            'no_hp' => 'nullable|string|max:25',
        ]);

        $updateData = [
            'name'  => $validated['name'],
            'email' => $validated['email'],
        ];

        if (Schema::hasColumn('users', 'no_hp')) {
            $updateData['no_hp'] = $validated['no_hp'] ?? $user->no_hp;
        }

        $user->update($updateData);

        return back()->with('success', 'Profil berhasil diperbarui.');
    }

    public function updatePassword(Request $request)
    {
        $validated = $request->validate([
            'current_password' => 'required|string',
            'password'         => 'required|string|min:6|confirmed',
        ]);

        $user = Auth::user();

        if (!Hash::check($validated['current_password'], $user->password)) {
            return back()->withErrors([
                'current_password' => 'Kata sandi saat ini salah.',
            ]);
        }

        $user->update([
            'password' => Hash::make($validated['password']),
        ]);

        return back()->with('success', 'Kata sandi berhasil diubah.');
    }

    public function dashboardMahasiswa(Request $request)
    {
        $q = $request->input('q') ?? $request->input('search');
        $tipe = $request->input('tipe');

        $query = Kos::query();

        if ($q) {
            $query->where(function ($sub) use ($q) {
                $sub->where('nama_kos', 'like', "%{$q}%")
                    ->orWhere('deskripsi', 'like', "%{$q}%");
            });
        }

        if ($tipe && in_array(strtolower($tipe), ['putra', 'putri', 'campur'])) {
            $query->where('tipe_kos', strtolower($tipe));
        }

        $daftarKos = $query->latest()->get();
        $kosList = $daftarKos;
        $kosts = $daftarKos;
        $kos = $daftarKos;

        return view('mahasiswa.dashboard', compact('daftarKos', 'kosList', 'kosts', 'kos', 'q', 'tipe'));
    }

    public function cariMahasiswa(Request $request)
    {
        $q = $request->input('q') ?? $request->input('search');
        $tipe = $request->input('tipe');

        $query = Kos::query();

        if ($q) {
            $query->where(function ($sub) use ($q) {
                $sub->where('nama_kos', 'like', "%{$q}%")
                    ->orWhere('deskripsi', 'like', "%{$q}%");
            });
        }

        if ($tipe && in_array(strtolower($tipe), ['putra', 'putri', 'campur'])) {
            $query->where('tipe_kos', strtolower($tipe));
        }

        $daftarKos = $query->latest()->get();
        $kosList = $daftarKos;
        $kosts = $daftarKos;
        $kos = $daftarKos;

        return view('mahasiswa.cari', compact('daftarKos', 'kosList', 'kosts', 'kos', 'q', 'tipe'));
    }

    public function favoritMahasiswa()
    {
        $daftarKos = Kos::latest()->get();
        $kosList = $daftarKos;
        $kosts = $daftarKos;
        $kos = $daftarKos;

        return view('mahasiswa.favorit', compact('daftarKos', 'kosList', 'kosts', 'kos'));
    }

    public function profilMahasiswa()
    {
        $user = Auth::user();
        return view('mahasiswa.profil', compact('user'));
    }

    public function show($id)
    {
        $kos = Kos::findOrFail($id);
        return view('mahasiswa.detail', compact('kos'));
    }

    public function dashboardPemilik()
    {
        $user = Auth::user();
        $kosSaya = Kos::where('user_id', Auth::id())->latest()->get();
        $kosList = $kosSaya;
        $kosts = $kosSaya;

        return view('pemilik.dashboard', compact('user', 'kosSaya', 'kosList', 'kosts'));
    }

    public function dataKostPemilik()
    {
        $kosSaya = Kos::where('user_id', Auth::id())->latest()->get();
        $kosList = $kosSaya;
        $kosts = $kosSaya;

        return view('pemilik.datakost', compact('kosSaya', 'kosList', 'kosts'));
    }

    public function detailPemilik($id)
    {
        $kos = Kos::where('user_id', Auth::id())->findOrFail($id);
        return view('pemilik.detail', compact('kos'));
    }

    public function formTambahKos()
    {
        return view('pemilik.tambah');
    }

    public function storeKos(Request $request)
    {
        $validated = $request->validate([
            'nama_kos'     => 'required|string|max:255',
            'tarif_sewa'   => 'required|numeric|min:0',
            'tipe_kos'     => 'required|in:putra,putri,campur,Putra,Putri,Campur',
            'latitude'     => 'required|numeric|between:-90,90',
            'longitude'    => 'required|numeric|between:-180,180',
            'deskripsi'    => 'required|string',
            'aturan_kos'   => 'nullable|string',
            'status_kamar' => 'nullable|in:Tersedia,Penuh',
        ]);

        $data = [
            'user_id'           => Auth::id(),
            'nama_kos'          => $validated['nama_kos'],
            'tarif_sewa'        => $validated['tarif_sewa'],
            'tipe_kos'          => strtolower($validated['tipe_kos']),
            'latitude'          => $validated['latitude'],
            'longitude'         => $validated['longitude'],
            'deskripsi'         => $validated['deskripsi'],
            'aturan_kos'        => $validated['aturan_kos'] ?? null,
            'status_kamar'      => $validated['status_kamar'] ?? 'Tersedia',
            'status_verifikasi' => 'Pending',
        ];

        Kos::create($data);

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
            'nama_kos'     => 'required|string|max:255',
            'tarif_sewa'   => 'required|numeric|min:0',
            'tipe_kos'     => 'required|in:putra,putri,campur,Putra,Putri,Campur',
            'latitude'     => 'required|numeric|between:-90,90',
            'longitude'    => 'required|numeric|between:-180,180',
            'deskripsi'    => 'nullable|string',
            'aturan_kos'   => 'nullable|string',
            'status_kamar' => 'nullable|in:Tersedia,Penuh',
        ]);

        $kos->update([
            'nama_kos'     => $validated['nama_kos'],
            'tarif_sewa'   => $validated['tarif_sewa'],
            'tipe_kos'     => strtolower($validated['tipe_kos']),
            'latitude'     => $validated['latitude'],
            'longitude'    => $validated['longitude'],
            'deskripsi'    => $validated['deskripsi'] ?? '-',
            'aturan_kos'   => $validated['aturan_kos'] ?? null,
            'status_kamar' => $validated['status_kamar'] ?? $kos->status_kamar,
        ]);

        return redirect()->route('pemilik.datakost')
            ->with('success', 'Data kost berhasil diperbarui.');
    }

    public function destroyKos($id)
    {
        $kos = Kos::where('user_id', Auth::id())->findOrFail($id);
        $kos->delete();

        return redirect()->route('pemilik.datakost')
            ->with('success', 'Data kost berhasil dihapus.');
    }

    public function toggleStatusKamar($id)
    {
        $kos = Kos::where('user_id', Auth::id())->findOrFail($id);
        $kos->status_kamar = $kos->status_kamar === 'Tersedia' ? 'Penuh' : 'Tersedia';
        $kos->save();

        return back()->with('success', 'Status kamar berhasil diperbarui.');
    }

    public function pengajuanPemilik()
    {
        $kosSaya = Kos::where('user_id', Auth::id())->latest()->get();
        $kosList = $kosSaya;
        $kosts = $kosSaya;

        return view('pemilik.pengajuan', compact('kosSaya', 'kosList', 'kosts'));
    }

    public function profilPemilik()
    {
        $user = Auth::user();
        return view('pemilik.profil', compact('user'));
    }

    public function dashboardAdmin()
    {
        $semuaKos = Kos::latest()->get();
        $kosList = $semuaKos;
        $kosts = $semuaKos;
        $users = User::latest()->get();

        return view('admin.dashboard', compact('semuaKos', 'kosList', 'kosts', 'users'));
    }

    public function persetujuanAdmin()
    {
        $semuaKos = Kos::latest()->get();
        $kosList = $semuaKos;
        $kosts = $semuaKos;

        return view('admin.persetujuan', compact('semuaKos', 'kosList', 'kosts'));
    }

    public function verifikasiKos($id, $status)
    {
        $kos = Kos::findOrFail($id);
        $kos->status_verifikasi = $status;
        $kos->save();

        return back()->with('success', 'Status verifikasi kost diperbarui.');
    }

    public function dataPenggunaAdmin()
    {
        $users = User::latest()->get();
        return view('admin.datapengguna', compact('users'));
    }

    public function laporanAdmin()
    {
        $semuaKos = Kos::latest()->get();
        $kosList = $semuaKos;
        $kosts = $semuaKos;

        return view('admin.laporan', compact('semuaKos', 'kosList', 'kosts'));
    }

    public function pengaturanAdmin()
    {
        $user = Auth::user();
        return view('admin.pengaturan', compact('user'));
    }
}