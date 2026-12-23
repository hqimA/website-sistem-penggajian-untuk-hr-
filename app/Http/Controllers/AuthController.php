<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class AuthController extends Controller
{
    /**
     * Menampilkan halaman form login ke pengguna.
     */
    public function showLogin()
    {
        return view('auth.login');
    }

    /**
     * Memproses login pengguna, memvalidasi email, password, dan role.
     */
    public function login(Request $request)
    {
        $validated = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
            'role' => 'required|in:hr,finansial',
        ]);

        $credentials = $request->only('email', 'password');

        if (Auth::attempt($credentials)) {
            $user = Auth::user();
            $userRole = $user->role ?? 'hr';

            if ($userRole !== $validated['role']) {
                Auth::logout();
                return back()->withErrors(['email' => 'Role tidak sesuai.']);
            }

            $request->session()->regenerate();
            return redirect()->intended('/dashboard');
        }

        $fallbackUser = User::where('email', $validated['email'])->first();

        if ($fallbackUser) {
            $fallbackRole = $fallbackUser->role ?? 'hr';

            if ($fallbackRole === $validated['role'] && Hash::check($validated['password'], $fallbackUser->password)) {
                Auth::login($fallbackUser);
                $request->session()->regenerate();
                return redirect()->intended('/dashboard');
            }
        }

        return back()->withErrors(['email' => 'Kredensial tidak valid.']);
    }

    /**
     * Mengakhiri sesi pengguna dan mengeluarkan akun dari sistem.
     */
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/login');
    }

    /**
     * Membuat akun pengguna baru dan langsung mengautentikasi user tersebut.
     */
    public function register(Request $request)
    {
        $user = User::create([
            'name' => $request->name ?? Str::headline($request->email),
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => $request->role ?? 'hr',
        ]);

        Auth::login($user);

        return redirect('/dashboard');
    }
}
