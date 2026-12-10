<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Role;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    private function adminRoles(): array
    {
        return ['super_admin', 'admin', 'staff'];
    }

    // ==================================================
    // LOGIN CUSTOMER
    // ==================================================

    public function showLogin()
    {
        if (Auth::check()) {
            $user = Auth::user();

            if ($user->role && in_array($user->role->name, $this->adminRoles())) {
                return redirect()->route('admin.dashboard');
            }

            return redirect()->route('home');
        }

        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        // Jika sudah login sebagai Admin, jangan logout.
        if (Auth::check()) {
            $currentUser = Auth::user();

            if ($currentUser->role && in_array($currentUser->role->name, $this->adminRoles())) {
                return redirect()->route('admin.dashboard');
            }

            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();
        }

        if (!Auth::attempt($credentials, $request->boolean('remember'))) {
            throw ValidationException::withMessages([
                'email' => 'Email atau password yang kamu masukkan salah.',
            ]);
        }

        $user = Auth::user();

        if (!$user->is_active) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            throw ValidationException::withMessages([
                'email' => 'Akun kamu sedang dinonaktifkan.',
            ]);
        }

        if (!$user->role || $user->role->name !== 'customer') {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            throw ValidationException::withMessages([
                'email' => 'Akun ini bukan akun Customer. Silakan gunakan halaman login Admin.',
            ]);
        }

        $request->session()->regenerate();

        $hasAddress = DB::table('user_addresses')
            ->where('user_id', $user->id)
            ->exists();

        if (!$hasAddress) {
            return redirect()
                ->route('home')
                ->with('warning', 'Silakan lengkapi alamat pengiriman terlebih dahulu.');
        }

        return redirect()->intended(route('home'));
    }

    // ==================================================
    // LOGIN ADMIN
    // ==================================================

    public function showAdminLogin()
    {
        // Jangan redirect berdasarkan session Customer.
        // Halaman login Admin tetap boleh dibuka.

        if (Auth::check()) {
            $user = Auth::user();

            if ($user->role && in_array($user->role->name, $this->adminRoles())) {
                return redirect()->route('admin.dashboard');
            }
        }

        return view('auth.admin-login');
    }

    public function adminLogin(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        // Jika sudah login sebagai Admin.
        if (Auth::check()) {
            $currentUser = Auth::user();

            if ($currentUser->role && in_array($currentUser->role->name, $this->adminRoles())) {
                return redirect()->route('admin.dashboard');
            }

            // Ganti session Customer sebelum login Admin.
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();
        }

        if (!Auth::attempt($credentials, $request->boolean('remember'))) {
            throw ValidationException::withMessages([
                'email' => 'Email atau password yang kamu masukkan salah.',
            ]);
        }

        $user = Auth::user();

        if (!$user->is_active) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            throw ValidationException::withMessages([
                'email' => 'Akun Admin sedang dinonaktifkan.',
            ]);
        }

        if (
            !$user->role ||
            !in_array($user->role->name, $this->adminRoles())
        ) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            throw ValidationException::withMessages([
                'email' => 'Akun ini bukan akun Admin. Silakan login melalui website Customer.',
            ]);
        }

        $request->session()->regenerate();

        return redirect()->route('admin.dashboard');
    }

    // ==================================================
    // REGISTRASI CUSTOMER
    // ==================================================

    public function showRegister()
    {
        if (Auth::check()) {
            $user = Auth::user();

            if ($user->role && in_array($user->role->name, $this->adminRoles())) {
                return redirect()->route('admin.dashboard');
            }

            return redirect()->route('home');
        }

        return view('auth.register');
    }

    public function register(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'phone' => ['required', 'string', 'max:20'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],

            'recipient_name' => ['required', 'string', 'max:150'],
            'address_phone' => ['required', 'string', 'max:30'],
            'province' => ['required', 'string', 'max:100'],
            'city' => ['required', 'string', 'max:100'],
            'district' => ['required', 'string', 'max:100'],
            'postal_code' => ['required', 'string', 'max:20'],
            'full_address' => ['required', 'string', 'max:1000'],
        ], [
            'name.required' => 'Nama lengkap wajib diisi.',
            'email.required' => 'Email wajib diisi.',
            'email.unique' => 'Email sudah terdaftar.',
            'phone.required' => 'Nomor WhatsApp wajib diisi.',
            'password.required' => 'Password wajib diisi.',
            'password.min' => 'Password minimal 8 karakter.',
            'password.confirmed' => 'Konfirmasi password tidak cocok.',
            'recipient_name.required' => 'Nama penerima wajib diisi.',
            'address_phone.required' => 'Nomor telepon penerima wajib diisi.',
            'province.required' => 'Provinsi wajib diisi.',
            'city.required' => 'Kota atau kabupaten wajib diisi.',
            'district.required' => 'Kecamatan wajib diisi.',
            'postal_code.required' => 'Kode pos wajib diisi.',
            'full_address.required' => 'Alamat lengkap wajib diisi.',
        ]);

        $customerRole = Role::where('name', 'customer')->first();

        if (!$customerRole) {
            throw ValidationException::withMessages([
                'email' => 'Role customer belum tersedia di database.',
            ]);
        }

        $user = DB::transaction(function () use ($validated, $customerRole) {
            $user = User::create([
                'role_id' => $customerRole->id,
                'name' => $validated['name'],
                'email' => $validated['email'],
                'phone' => $validated['phone'],
                'password' => Hash::make($validated['password']),
                'is_active' => true,
            ]);

            DB::table('user_addresses')->insert([
                'user_id' => $user->id,
                'recipient_name' => $validated['recipient_name'],
                'phone' => $validated['address_phone'],
                'province' => $validated['province'],
                'city' => $validated['city'],
                'district' => $validated['district'],
                'postal_code' => $validated['postal_code'],
                'full_address' => $validated['full_address'],
                'is_default' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            return $user;
        });

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()
            ->route('home')
            ->with('success', 'Selamat datang di VELORA! Akun dan alamat pengiriman kamu berhasil dibuat.');
    }

    // ==================================================
    // LOGOUT
    // ==================================================

    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home');
    }
}
