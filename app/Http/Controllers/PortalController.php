<?php

namespace App\Http\Controllers;

use App\Models\Kelas;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class PortalController extends Controller
{
    // Halaman depan: pilih "Saya Siswa" atau "Saya Guru" + isi nama
    public function index()
    {
        if (Auth::check()) {
            return $this->redirectByRole(Auth::user());
        }

        return view('portal');
    }

    // Dipanggil otomatis lewat JavaScript setiap nama/peran diketik,
    // buat cek: akun ini sudah pernah isi kode kelas belum?
    public function cekAkun(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'role' => 'required|in:siswa,guru',
        ]);

        $user = User::where('name', $validated['name'])
            ->where('role', $validated['role'])
            ->first();

        if (! $user) {
            return response()->json(['sudah_lengkap' => false]);
        }

        if ($validated['role'] === 'siswa') {
            $sudahLengkap = ! is_null($user->kelas_id);
        } else {
            $sudahLengkap = $user->kelasDiampu()->exists();
        }

        return response()->json(['sudah_lengkap' => $sudahLengkap]);
    }

    // Proses masuk: cari akun dengan nama+peran yang sama, atau buatkan baru kalau belum ada
    public function masuk(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'role' => 'required|in:siswa,guru',
            'kode_kelas' => 'nullable|string|max:20',
            'nama_kelas' => 'nullable|string|max:255',
            'kode_kelas_baru' => 'nullable|string|max:20',
        ]);

        $user = User::where('name', $validated['name'])
            ->where('role', $validated['role'])
            ->first();

        if (! $user) {
            $user = User::create([
                'name' => $validated['name'],
                // email & password cuma buat memenuhi struktur tabel users,
                // tidak pernah dipakai/ditampilkan karena tidak ada login pakai password
                'email' => Str::slug($validated['name']).'-'.$validated['role'].'-'.Str::random(6).'@tkj.local',
                'password' => Hash::make(Str::random(32)),
                'role' => $validated['role'],
            ]);
        }

        // --- GURU: kalau belum pernah punya kelas, dan isi nama+kode kelas baru, buatkan kelasnya ---
        if ($validated['role'] === 'guru'
            && ! $user->kelasDiampu()->exists()
            && ! empty($validated['nama_kelas'])
            && ! empty($validated['kode_kelas_baru'])
        ) {
            if (Kelas::where('kode_kelas', $validated['kode_kelas_baru'])->exists()) {
                return back()->withErrors(['kode_kelas_baru' => 'Kode kelas ini sudah dipakai, pilih kode lain.'])->withInput();
            }

            Kelas::create([
                'nama_kelas' => $validated['nama_kelas'],
                'kode_kelas' => $validated['kode_kelas_baru'],
                'guru_id' => $user->id,
            ]);
        }

        // --- SISWA: kalau belum tergabung kelas, dan isi kode kelas, gabungkan ---
        if ($validated['role'] === 'siswa' && is_null($user->kelas_id) && ! empty($validated['kode_kelas'])) {
            $kelas = Kelas::where('kode_kelas', $validated['kode_kelas'])->first();

            if (! $kelas) {
                return back()->withErrors(['kode_kelas' => 'Kode kelas tidak ditemukan.'])->withInput();
            }

            $user->update(['kelas_id' => $kelas->id]);
        }

        Auth::login($user);

        return $this->redirectByRole($user);
    }

    public function keluar(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('portal');
    }

    private function redirectByRole(User $user)
    {
        return $user->role === 'guru'
            ? redirect()->route('guru.dashboard')
            : redirect()->route('siswa.dashboard');
    }
}
