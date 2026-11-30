<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public const DUMMY_AUTHENTICATOR_CODE = '123456';

    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'username' => ['required'], // Menggunakan NBM atau NIS
            'password' => ['required'],
        ]);

        if (Auth::validate($credentials)) {
            $user = User::where('username', $credentials['username'])->firstOrFail();
            $request->session()->put('2fa_pending_user_id', $user->id);

            return redirect()->route('2fa.show');
        }

        return back()->withErrors([
            'username' => 'NBM/NIS atau Password salah!',
        ])->onlyInput('username');
    }

    public function showAuthenticator(Request $request)
    {
        $userId = $request->session()->get('2fa_pending_user_id');
        if (! $userId) {
            return redirect()->route('login');
        }

        $user = User::find($userId);
        if (! $user) {
            $request->session()->forget('2fa_pending_user_id');
            return redirect()->route('login');
        }

        return view('auth.authenticator', compact('user'));
    }

    public function verifyAuthenticator(Request $request)
    {
        $userId = $request->session()->get('2fa_pending_user_id');
        if (! $userId) {
            return redirect()->route('login');
        }

        $request->validate([
            'code' => ['required', 'digits:6'],
        ], [
            'code.required' => 'Masukkan 6 digit kode Microsoft Authenticator.',
            'code.digits' => 'Kode harus terdiri dari 6 digit angka.',
        ]);

        if ($request->input('code') !== self::DUMMY_AUTHENTICATOR_CODE) {
            return back()->withErrors([
                'code' => 'Kode verifikasi salah. Gunakan kode dummy: ' . self::DUMMY_AUTHENTICATOR_CODE,
            ]);
        }

        $request->session()->forget('2fa_pending_user_id');
        Auth::loginUsingId($userId);
        $request->session()->regenerate();

        $role = Auth::user()->role;

        if ($role === 'admin') {
            return redirect()->route('admin.dashboard');
        } elseif ($role === 'guru') {
            return redirect()->route('guru.dashboard');
        }

        return redirect()->route('student.dashboard');
    }
    
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        
        return redirect('/');
    }

    public function showAccountSettings()
    {
        return view('account-settings', [
            'user' => Auth::user(),
        ]);
    }

    public function updateProfile(Request $request)
    {
        $user = Auth::user();
        
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'password' => ['nullable', 'string', 'min:6', 'confirmed'],
        ]);

        if ($user->isDemoAccount() && $request->filled('password')) {
            return back()->withErrors([
                'password' => 'Password akun demo portfolio tidak dapat diubah.',
            ]);
        }

        $user->name = $request->name;

        if ($request->filled('password')) {
            $user->password = \Illuminate\Support\Facades\Hash::make($request->password);
        }

        $user->save();

        return back()->with('success', 'Profil dan password berhasil diperbarui!');
    }
}