<?php

namespace App\Http\Controllers;

use App\Models\Kos;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rules;
use Illuminate\Validation\ValidationException;

class KosController extends Controller
{
    // ==========================================
    // 1. AUTHENTICATION (LOGIN & REGISTER)
    // ==========================================

    // Proses Register
    public function storeRegister(Request $request)
    {
        $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|string|email|max:255|unique:users,email',
            'no_hp'    => 'required|numeric|digits_between:10,13|unique:users,no_hp',
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
            'role'     => 'required|in:mahasiswa,pemilik',
        ], [
            'email.unique'  => 'Alamat email ini sudah terdaftar!',
            'no_hp.unique'  => 'Nomor HP ini sudah terdaftar!',
            'no_hp.numeric' => 'Nomor HP harus berupa angka!',
        ]);

        $user = User::create([
            'name'     => $request->name,
            'email'    => $request->email,
            'no_hp'    => $request->no_hp,
            'password' => Hash::make($request->password),
            'role'     => $request->role,
        ]);

        Auth::login($user);

        if ($user->role === 'pemilik') {
            return redirect()->route('pemilik.dashboard');
        }
        return redirect()->route('mahasiswa.dashboard');
    }

    // Proses Login (Support Login via Email / No. HP dengan Error Spesifik Per Input)
    public function storeLogin(Request $request)
    {
        $request->validate([
            'login'    => 'required|string',
            'password' => 'required|string',
            'role'     => 'required|in:mahasiswa,pemilik,admin',
        ]);

        // 1. Cek apakah input berupa email atau no_hp
        $fieldType = filter_var($request->login, FILTER_VALIDATE_EMAIL) ? 'email' : 'no_hp';

        // 2. Cari pengguna di database berdasarkan Email/No. HP DAN Role yang dipilih
        $user = User::where($fieldType, $request->login)
                    ->where('role', $request->role)
                    ->first();

        // Jika akun tidak ditemukan untuk role ini -> Pesan error di bawah input Email/No. HP
        if (!$user) {
            throw ValidationException::withMessages([
                'login' => 'Email atau Nomor HP ini belum terdaftar untuk akun ' . ucfirst($request->role) . '.',
            ]);
        }

        // 3. Cek apakah Password cocok -> Pesan error di bawah input Password
        if (!Hash::check($request->password, $user->password)) {
            throw ValidationException::withMessages([
                'password' => 'Kata sandi yang kamu masukkan salah!',
            ]);
        }

        // 4. Jika Email dan Password cocok, lakukan Login
        Auth::login($user, $request->boolean('remember'));
        $request->session()->regenerate();

        if ($request->role === 'admin') {
            return redirect()->route('admin.dashboard');
        } elseif ($request->role === 'pemilik') {
            return redirect()->route('pemilik.dashboard');
        }
        return redirect()->route('mahasiswa.dashboard');
    }

    // Logout
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('login');
    }

    // ==========================================
    // 2. KELOLA PROFIL & PASSWORD
    // ==========================================

    public function updateProfil(Request $request)
    {
        $user = auth()->user();

        $request->validate([
            'name'        => 'required|string|max:255',
            'email'       => 'required|email|max:255|unique:users,email,' . $user->id,
            'no_hp'       => 'nullable|numeric|digits_between:10,13|unique:users,no_hp,' . $user->id,
            'foto_profil' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
        ], [
            'email.unique'  => 'Email ini sudah digunakan oleh akun lain.',
            'no_hp.unique'  => 'Nomor HP ini sudah digunakan oleh akun lain.',
            'no_hp.numeric' => 'Nomor HP harus berupa angka.',
        ]);

        $data = [
            'name'  => $request->name,
            'email' => $request->email,
        ];

        if ($request->filled('no_hp')) {
            $data['no_hp'] = $request->no_hp;
        }

        // Konversi foto profil ke Base64 agar tampil di server deploy tanpa masalah symlink storage
        if ($request->hasFile('foto_profil')) {
            $file = $request->file('foto_profil');
            $mime = $file->getMimeType();
            $base64 = base64_encode(file_get_contents($file->getRealPath()));
            $data['foto_profil'] = 'data:' . $mime . ';base64,' . $base64;
        }

        $user->update($data);

        return redirect()->back()->with('success_profil', 'Profil berhasil diperbarui!');
    }

    public function updatePassword(Request $request)
    {
        $request->validate([
            'current_password' => 'required|current_password',
            'password'         => ['required', 'confirmed', Rules\Password::defaults()],
        ]);

        auth()->user()->update([
            'password' => Hash::make($request->password),
        ]);

        return redirect()->back()->with('success_password', 'Password berhasil diubah!');
    }

    // ==========================================
    // 3. PORTAL MAHASISWA
    // ==========================================

    public function dashboardMahasiswa()
    {
        $daftarKos = Kos::where('status_verifikasi', 'Approved')->latest()->take(6)->get();
        return view('mahasiswa.dashboard', compact('daftarKos'));
    }

    public function cariMahasiswa(Request $request)
    {
        $query = Kos::where('status_verifikasi', 'Approved');

        if ($request->filled('search')) {
            $query->where('nama_kos', 'like', '%' . $request->search . '%');
        }
        if ($request->filled('tipe')) {
            $query->where('tipe_kos', $request->tipe);
        }
        if ($request->filled('min_harga')) {
            $query->where('tarif_sewa', '>=', $request->min_harga);
        }
        if ($request->filled('max_harga')) {
            $query->where('tarif_sewa', '<=', $request->max_harga);
        }

        $daftarKos = $query->get();
        return view('mahasiswa.cari', compact('daftarKos'));
    }

    public function show($id)
    {
        $kos = Kos::findOrFail($id);
        return view('mahasiswa.detail', compact('kos'));
    }

    public function favoritMahasiswa()
    {
        $daftarFavorit = Kos::where('status_verifikasi', 'Approved')->latest()->take(3)->get();
        return view('mahasiswa.favorit', compact('daftarFavorit'));
    }

    public function profilMahasiswa()
    {
        $user = auth()->user();
        return view('mahasiswa.profil', compact('user'));
    }

    // ==========================================
    // 4. PORTAL PEMILIK KOST
    // ==========================================

    public function dashboardPemilik()
    {
        $kosSaya = Kos::where('user_id', auth()->id())->get();
        return view('pemilik.dashboard', compact('kosSaya'));
    }

    public function dataKostPemilik()
    {
        $kosSaya = Kos::where('user_id', auth()->id())->get();
        return view('pemilik.datakost', compact('kosSaya'));
    }

    public function detailPemilik($id)
    {
        $kos = Kos::where('user_id', auth()->id())->findOrFail($id);
        return view('pemilik.detail', compact('kos'));
    }

    public function formTambahKos()
    {
        return view('pemilik.tambah');
    }

    public function storeKos(Request $request)
    {
        $request->validate([
            'nama_kos'   => 'required|string|max:255',
            'tarif_sewa' => 'required|numeric',
            'tipe_kos'   => 'required|in:putra,putri,campur',
            'latitude'   => 'required',
            'longitude'  => 'required',
            'deskripsi'  => 'required|string',
            'foto_kos'   => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
        ]);

        // Konversi foto kost ke Base64
        $fotoBase64 = null;
        if ($request->hasFile('foto_kos')) {
            $file = $request->file('foto_kos');
            $mime = $file->getMimeType();
            $base64 = base64_encode(file_get_contents($file->getRealPath()));
            $fotoBase64 = 'data:' . $mime . ';base64,' . $base64;
        }

        Kos::create([
            'user_id'           => auth()->id(),
            'nama_kos'          => $request->nama_kos,
            'no_wa'             => auth()->user()->no_hp ?? null,
            'tarif_sewa'        => $request->tarif_sewa,
            'tipe_kos'          => $request->tipe_kos,
            'latitude'          => $request->latitude,
            'longitude'         => $request->longitude,
            'deskripsi'         => $request->deskripsi,
            'foto'              => $fotoBase64,
            'aturan_kos'        => $request->aturan_kos ?? 'Jam tenang pukul 22.00 · tamu wajib lapor',
            'status_kamar'      => 'Tersedia',
            'status_verifikasi' => 'Pending',
        ]);

        return redirect()->route('pemilik.pengajuan')->with('success', 'Data kos berhasil diajukan!');
    }

    public function editKos($id)
    {
        $kos = Kos::where('user_id', auth()->id())->findOrFail($id);
        return view('pemilik.edit', compact('kos'));
    }

    public function updateKos(Request $request, $id)
    {
        $kos = Kos::where('user_id', auth()->id())->findOrFail($id);

        $request->validate([
            'nama_kos'   => 'required|string|max:255',
            'tarif_sewa' => 'required|numeric',
            'tipe_kos'   => 'required|in:putra,putri,campur',
            'latitude'   => 'required',
            'longitude'  => 'required',
            'deskripsi'  => 'required|string',
            'foto_kos'   => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
        ]);

        $data = [
            'nama_kos'   => $request->nama_kos,
            'tarif_sewa' => $request->tarif_sewa,
            'tipe_kos'   => $request->tipe_kos,
            'latitude'   => $request->latitude,
            'longitude'  => $request->longitude,
            'deskripsi'  => $request->deskripsi,
            'aturan_kos' => $request->aturan_kos ?? $kos->aturan_kos,
        ];

        // Konversi foto kost baru ke Base64 jika diunggah
        if ($request->hasFile('foto_kos')) {
            $file = $request->file('foto_kos');
            $mime = $file->getMimeType();
            $base64 = base64_encode(file_get_contents($file->getRealPath()));
            $data['foto'] = 'data:' . $mime . ';base64,' . $base64;
        }

        $kos->update($data);

        return redirect()->route('pemilik.datakost')->with('success', 'Data kos berhasil diperbarui!');
    }

    public function destroyKos($id)
    {
        $kos = Kos::where('user_id', auth()->id())->findOrFail($id);

        if ($kos->foto && !str_starts_with($kos->foto, 'data:image') && Storage::disk('public')->exists($kos->foto)) {
            Storage::disk('public')->delete($kos->foto);
        }

        $kos->delete();

        return redirect()->route('pemilik.datakost')->with('success', 'Data kos berhasil dihapus!');
    }

    public function toggleStatusKamar($id)
    {
        $kos = Kos::where('user_id', auth()->id())->findOrFail($id);
        $statusBaru = ($kos->status_kamar === 'Tersedia') ? 'Penuh' : 'Tersedia';

        $kos->update(['status_kamar' => $statusBaru]);

        return redirect()->back()->with('success', "Status kamar berhasil diubah menjadi {$statusBaru}!");
    }

    public function pengajuanPemilik()
    {
        $kosSaya = Kos::where('user_id', auth()->id())->get();
        return view('pemilik.pengajuan', compact('kosSaya'));
    }

    public function profilPemilik()
    {
        return view('pemilik.profil');
    }

    // ==========================================
    // 5. PORTAL ADMIN
    // ==========================================

    public function dashboardAdmin()
    {
        $semuaKos = Kos::with('pemilik')->get();
        return view('admin.dashboard', compact('semuaKos'));
    }

    public function persetujuanAdmin()
    {
        $semuaKos = Kos::with('pemilik')->get();
        return view('admin.persetujuan', compact('semuaKos'));
    }

    public function verifikasiKos($id, $status)
    {
        $kos = Kos::findOrFail($id);
        $kos->update(['status_verifikasi' => $status]);

        return redirect()->back()->with('success', 'Status verifikasi berhasil diperbarui!');
    }

    public function dataPenggunaAdmin()
    {
        return view('admin.datapengguna');
    }

    public function laporanAdmin()
    {
        return view('admin.laporan');
    }

    public function pengaturanAdmin()
    {
        return view('admin.pengaturan');
    }
}