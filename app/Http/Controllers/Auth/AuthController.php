<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\Klien;
use App\Models\Role;
use App\Models\Tenant;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class AuthController extends Controller
{
    public function showLogin()
    {
        if (Auth::check()) {
            return redirect()->route(Auth::user()->dashboardRouteName());
        }

        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        if (! Auth::attempt($credentials, $request->boolean('remember'))) {
            return back()->withErrors([
                'email' => 'Email atau kata sandi tidak sesuai.',
            ])->onlyInput('email');
        }

        $request->session()->regenerate();
        $user = Auth::user();

        if (! $user->is_active) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return back()->withErrors([
                'email' => 'Akun Anda sedang dinonaktifkan.',
            ]);
        }

        AuditLog::record('LOGIN', 'users', $user->id, null, ['email' => $user->email], $user->tenant_id);

        return redirect()->intended(route($user->dashboardRouteName()))
            ->with('success', 'Selamat datang kembali, ' . $user->name . '!');
    }

    public function logout(Request $request)
    {
        $user = Auth::user();
        if ($user) {
            AuditLog::record('LOGOUT', 'users', $user->id, null, null, $user->tenant_id);
        }

        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('landing')->with('success', 'Anda telah keluar dari sistem.');
    }

    public function showRegisterKlien()
    {
        return view('auth.register-klien');
    }

    public function registerKlien(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'email' => ['required', 'email', 'max:150', 'unique:users,email'],
            'no_telepon' => ['required', 'string', 'max:30'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        $roleKlien = Role::where('kode', 'klien')->firstOrFail();

        $user = DB::transaction(function () use ($data, $roleKlien) {
            $user = User::create([
                'tenant_id' => null,
                'role_id' => $roleKlien->id,
                'name' => $data['name'],
                'email' => $data['email'],
                'no_telepon' => $data['no_telepon'],
                'password' => Hash::make($data['password']),
                'is_active' => true,
            ]);

            Klien::withoutGlobalScopes()
                ->where('email', $user->email)
                ->whereNull('user_id')
                ->update(['user_id' => $user->id]);

            AuditLog::record('REGISTER_KLIEN', 'users', $user->id, null, ['email' => $user->email], null);

            return $user;
        });

        Auth::login($user);

        return redirect()->route('klien.dashboard')
            ->with('success', 'Registrasi akun klien berhasil! Silakan jelajahi Wedding Organizer di Bandar Lampung.');
    }

    public function showRegisterWo()
    {
        return view('auth.register-wo');
    }

    public function registerWo(Request $request)
    {
        $data = $request->validate([
            'nama_perusahaan' => ['required', 'string', 'max:150'],
            'nama_pemilik' => ['required', 'string', 'max:120'],
            'email_perusahaan' => ['required', 'email', 'max:150', 'unique:tenants,email'],
            'no_telepon' => ['required', 'string', 'max:30'],
            'kota' => ['required', 'string', 'max:100', 'regex:/bandar\s*lampung/i'],
            'alamat' => ['required', 'string', 'max:500'],
            'deskripsi' => ['nullable', 'string', 'max:1000'],
            'email_admin' => ['required', 'email', 'max:150', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ], [
            'kota.regex' => 'Pendaftaran Wedding Organizer saat ini khusus untuk wilayah Kota Bandar Lampung.',
        ]);

        $roleAdminWo = Role::where('kode', 'admin_wo')->firstOrFail();

        $user = DB::transaction(function () use ($data, $roleAdminWo) {
            $baseSlug = Str::slug($data['nama_perusahaan']);
            $slug = $baseSlug;
            $counter = 1;
            while (Tenant::where('slug', $slug)->exists()) {
                $slug = $baseSlug . '-' . $counter++;
            }

            $tenant = Tenant::create([
                'nama_perusahaan' => $data['nama_perusahaan'],
                'slug' => $slug,
                'alamat' => $data['alamat'],
                'kota' => 'Kota Bandar Lampung',
                'no_telepon' => $data['no_telepon'],
                'email' => $data['email_perusahaan'],
                'deskripsi' => $data['deskripsi'] ?? null,
                'nama_pemilik' => $data['nama_pemilik'],
                'status_verifikasi' => 'pending',
                'is_active' => false,
            ]);

            $user = User::create([
                'tenant_id' => $tenant->id,
                'role_id' => $roleAdminWo->id,
                'name' => $data['nama_pemilik'],
                'email' => $data['email_admin'],
                'no_telepon' => $data['no_telepon'],
                'password' => Hash::make($data['password']),
                'is_active' => true,
            ]);

            AuditLog::record(
                'REGISTER_TENANT_WO',
                'tenants',
                $tenant->id,
                null,
                ['nama_perusahaan' => $tenant->nama_perusahaan, 'kota' => $tenant->kota],
                $tenant->id
            );

            return $user;
        });

        Auth::login($user);

        return redirect()->route('wo.dashboard')
            ->with('success', 'Pendaftaran Wedding Organizer berhasil dikirim dan sedang menunggu verifikasi Super Admin.');
    }

    public function showForgotPassword()
    {
        return view('auth.forgot-password');
    }

    public function sendResetLink(Request $request)
    {
        $request->validate(['email' => ['required', 'email', 'exists:users,email']], [
            'email.exists' => 'Email tidak terdaftar pada sistem WedPlan.',
        ]);

        $token = Str::random(64);
        DB::table('password_reset_tokens')->updateOrInsert(
            ['email' => $request->email],
            ['token' => Hash::make($token), 'created_at' => now()]
        );

        $resetUrl = route('password.reset', ['token' => $token, 'email' => $request->email]);

        return back()->with('status', 'Tautan reset kata sandi telah dibuat.')
            ->with('demo_reset_url', $resetUrl);
    }

    public function showResetPassword(Request $request, string $token)
    {
        return view('auth.reset-password', [
            'token' => $token,
            'email' => $request->query('email', ''),
        ]);
    }

    public function resetPassword(Request $request)
    {
        $data = $request->validate([
            'token' => ['required', 'string'],
            'email' => ['required', 'email', 'exists:users,email'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        $record = DB::table('password_reset_tokens')->where('email', $data['email'])->first();

        if (! $record || ! Hash::check($data['token'], $record->token)) {
            return back()->withErrors(['email' => 'Token reset kata sandi tidak valid atau telah kedaluwarsa.']);
        }

        $user = User::where('email', $data['email'])->firstOrFail();
        $user->update(['password' => Hash::make($data['password'])]);

        DB::table('password_reset_tokens')->where('email', $data['email'])->delete();

        AuditLog::record('RESET_PASSWORD', 'users', $user->id, null, ['email' => $user->email], $user->tenant_id);

        return redirect()->route('login')->with('success', 'Kata sandi berhasil diperbarui. Silakan masuk.');
    }
}
