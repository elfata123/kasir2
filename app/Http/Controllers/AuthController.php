<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;

class AuthController extends Controller
{
    public function roleSelect()
    {
        return view('auth.select-role');
    }

    public function showLogin($role)
    {
        if (!in_array($role, ['admin', 'kasir'])) {
            abort(404);
        }
        return view('auth.login', compact('role'));
    }

    public function login(Request $request, $role)
    {
        $credentials = $request->validate([
            'username' => 'required',
            'password' => 'required',
        ]);

        $user = User::where('username', $request->username)->first();

        if ($user && $user->role->name === $role && Auth::attempt($credentials)) {
            $request->session()->regenerate();
            return $role === 'admin'
                ? redirect()->route('admin.dashboard')
                : redirect()->route('kasir.dashboard');
        }

        return back()->withErrors(['username' => 'Login gagal! Username atau password salah.']);
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('select.role');
    }
}
