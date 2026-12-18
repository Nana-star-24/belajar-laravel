<?php

namespace App\Http\Controllers;

use App\Models\Kelas;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    // =========================================================
    // HALAMAN UTAMA
    // =========================================================
    // Kalau sudah login, lempar ke dashboard sesuai role.
    // Kalau belum login, ke halaman login umum.
    // =========================================================

    public function beranda()
    {
        if (Auth::check()) {
            return $this->redirectByRole(Auth::user());
        }

        return redirect()->route('siswa.login');
    }


    // =========================================================
    // HALAMAN DAFTAR UMUM
    // =========================================================
    // Halaman daftar umum tetap diarahkan ke halaman daftar siswa.
    // =========================================================

    public function showRegister()
    {
        if (Auth::check()) {
            return $this->redirectByRole(Auth::user());
        }

        return redirect()->route('siswa.register');
    }

    public function register(Request $request)
    {
        return $this->doRegister($request);
    }


    // =========================================================
    // HALAMAN DAFTAR SISWA
    // =========================================================
    // Role siswa dikunci dari server.
    // =========================================================

    public function showRegisterSiswa()
    {
        if (Auth::check()) {
            return $this->redirectByRole(Auth::user());
        }

        return view('auth.register', [
            'lockedRole' => 'siswa'
        ]);
    }

    public function registerSiswa(Request $request)
    {
        return $this->doRegister($request, 'siswa');
    }


    // =========================================================
    // HALAMAN DAFTAR GURU
    // =========================================================
    // MENGGUNAKAN VIEW KHUSUS GURU
    //
    // File:
    // resources/views/guru/register.blade.php
    //
    // URL:
    // /guru/daftar
    // =========================================================

    public function showRegisterGuru()
    {
        if (Auth::check()) {
            return $this->redirectByRole(Auth::user());
        }

        return view('guru.register');
    }

    public function registerGuru(Request $request)
    {
        return $this->doRegister($request, 'guru');
    }


    // =========================================================
    // HALAMAN MASUK UMUM
    // =========================================================
    // Halaman login umum tetap diarahkan ke login siswa.
    // =========================================================

    public function showLogin()
    {
        if (Auth::check()) {
            return $this->redirectByRole(Auth::user());
        }

        return redirect()->route('siswa.login');
    }

    public function login(Request $request)
    {
        return $this->doLogin($request);
    }


    // =========================================================
    // HALAMAN MASUK SISWA
    // =========================================================
    // Menggunakan view:
    // resources/views/auth/login.blade.php
    // =========================================================

    public function showLoginSiswa()
    {
        if (Auth::check()) {
            return $this->redirectByRole(Auth::user());
        }

        return view('auth.login', [
            'lockedRole' => 'siswa'
        ]);
    }

    public function loginSiswa(Request $request)
    {
        return $this->doLogin($request, 'siswa');
    }


    // =========================================================
    // HALAMAN MASUK GURU
    // =========================================================
    // MENGGUNAKAN VIEW KHUSUS GURU
    //
    // File:
    // resources/views/guru/login.blade.php
    //
    // URL:
    // /guru/masuk
    // =========================================================

    public function showLoginGuru()
    {
        if (Auth::check()) {
            return $this->redirectByRole(Auth::user());
        }

        return view('guru.login');
    }

    public function loginGuru(Request $request)
    {
        return $this->doLogin($request, 'guru');
    }


    // =========================================================
    // LOGOUT
    // =========================================================

    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect()->route('login');
    }


    // =========================================================
    // LOGIKA REGISTER
    // =========================================================
    /**
     * Logika daftar akun bersama.
     *
     * Dipakai oleh:
     * - Halaman daftar umum
     * - Halaman daftar siswa
     * - Halaman daftar guru
     *
     * @param string|null $forcedRole
     * Role dikunci dari server jika diisi:
     * - siswa
     * - guru
     */
    private function doRegister(
        Request $request,
        ?string $forcedRole = null
    ) {
        // =====================================================
        // VALIDASI
        // =====================================================

        $rules = [
            'name' => 'required|string|max:255',

            'email' => 'required|string|email|max:255|unique:users,email',

            'password' => [
                'required',
                'confirmed',
                Rules\Password::defaults()
            ],

            // Diisi siswa kalau sudah punya kode dari guru (boleh dikosongkan,
            // nanti bisa gabung lewat menu Gabung Kelas).
            'kode_kelas' => 'nullable|string|max:20',
        ];


        // =====================================================
        // ROLE
        // =====================================================
        // Kalau halaman khusus siswa/guru, role dikunci.
        // Kalau halaman umum, role wajib dipilih.
        // =====================================================

        $rules['role'] = $forcedRole
            ? 'nullable|in:siswa,guru'
            : 'required|in:siswa,guru';


        $validated = $request->validate($rules);


        // =====================================================
        // MENENTUKAN ROLE
        // =====================================================
        // Role dari route lebih dipercaya daripada input form.
        // =====================================================

        $role = $forcedRole ?? $validated['role'];


        // =====================================================
        // KODE KELAS (KHUSUS SISWA)
        // =====================================================
        // Kalau siswa mengisi kode kelas saat daftar, cari kelasnya
        // dulu. Kode salah = daftar dibatalkan, supaya siswa tidak
        // merasa sudah masuk kelas padahal belum.
        // =====================================================

        $kelasId = null;
        $kode = trim($validated['kode_kelas'] ?? '');

        if ($role === 'siswa' && $kode !== '') {
            $kelas = Kelas::whereRaw('LOWER(kode_kelas) = ?', [mb_strtolower($kode)])->first();

            if (! $kelas) {
                throw ValidationException::withMessages([
                    'kode_kelas' => 'Kode kelas tidak ditemukan. Cek lagi ke gurumu, atau kosongkan dulu dan gabung nanti lewat menu Gabung Kelas.',
                ]);
            }

            $kelasId = $kelas->id;
        }


        // =====================================================
        // MEMBUAT USER
        // =====================================================

        $user = User::create([
            'name' => $validated['name'],

            'email' => $validated['email'],

            'password' => Hash::make($validated['password']),

            'role' => $role,

            'kelas_id' => $kelasId,
        ]);


        // =====================================================
        // KELAS
        // =====================================================
        // Siswa yang mengisi kode kelas saat daftar langsung masuk
        // kelasnya (lihat blok KODE KELAS di atas). Yang belum punya
        // kode bisa gabung nanti lewat menu Gabung Kelas.
        // Guru bikin/gabung kelas lewat menu Kelola Kelas.
        // =====================================================


        // =====================================================
        // MENENTUKAN HALAMAN LOGIN
        // =====================================================

        $loginRoute =
            $role === 'guru'
                ? 'guru.login'
                : (
                    $role === 'siswa'
                        ? 'siswa.login'
                        : 'login'
                );


        // =====================================================
        // SELESAI REGISTER
        // =====================================================
        // Guru → /guru/masuk
        // Siswa → /siswa/masuk
        // =====================================================

        return redirect()
            ->route($loginRoute)
            ->with(
                'success',
                'Akun berhasil dibuat, silakan login.'
            );
    }


    // =========================================================
    // LOGIKA LOGIN
    // =========================================================
    /**
     * Logika masuk bersama.
     *
     * Dipakai oleh:
     * - Login umum
     * - Login siswa
     * - Login guru
     *
     * @param string|null $requiredRole
     * Jika diisi, akun harus memiliki role tersebut.
     */
    private function doLogin(
        Request $request,
        ?string $requiredRole = null
    ) {

        // =====================================================
        // VALIDASI
        // =====================================================

        $credentials = $request->validate([
            'email' => 'required|string|email',

            'password' => 'required|string',
        ]);


        // =====================================================
        // PROSES LOGIN
        // =====================================================

        if (
            !Auth::attempt(
                $credentials,
                $request->boolean('remember')
            )
        ) {

            return back()
                ->withErrors([
                    'email' =>
                        'Email atau password salah.'
                ])
                ->onlyInput('email');
        }


        // =====================================================
        // CEK ROLE
        // =====================================================
        // Login guru tidak boleh menggunakan akun siswa.
        // Login siswa tidak boleh menggunakan akun guru.
        // =====================================================

        if (
            $requiredRole
            && Auth::user()->role !== $requiredRole
        ) {

            $akunSebenarnya =
                Auth::user()->role === 'guru'
                    ? 'guru'
                    : 'siswa';


            // Logout karena role tidak sesuai

            Auth::logout();

            $request->session()->invalidate();

            $request->session()->regenerateToken();


            // Pesan error

            return back()
                ->withErrors([
                    'email' =>
                        "Akun ini terdaftar sebagai akun {$akunSebenarnya}, bukan "
                        . (
                            $requiredRole === 'guru'
                                ? 'guru'
                                : 'siswa'
                        )
                        . '. Silakan masuk lewat halaman '
                        . $akunSebenarnya
                        . '.',
                ])
                ->onlyInput('email');
        }


        // =====================================================
        // REGENERATE SESSION
        // =====================================================

        $request->session()->regenerate();


        // =====================================================
        // REDIRECT SESUAI ROLE
        // =====================================================

        return $this->redirectByRole(
            Auth::user()
        );
    }


    // =========================================================
    // REDIRECT SESUAI ROLE
    // =========================================================

    private function redirectByRole(User $user)
    {
        if ($user->role === 'guru') {
    
            return redirect()
                ->route('guru.dashboard')
                ->cookie(
                    'guru_name',
                    $user->name,
                    60 * 24 * 365 // 1 tahun, dalam menit
                );
        }
    
        return redirect()->route('siswa.dashboard');
    }
}