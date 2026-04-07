<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email'    => 'required|email',
            'password' => 'required',
        ]);

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();

            /** @var \App\Models\User $user */
            $user = Auth::user();

            if ($user->hasRole('admin')) {
                return redirect()->route('admin.index');
            }

            if ($user->hasRole('karyawan')) {
                return redirect()->route('karyawan.barang.index');
            }

            if ($user->hasRole('kasir')) {
                return redirect()->route('kasir.penjualan.index');
            }

            Auth::logout();
            return back()->withErrors(['email' => 'Akun kamu tidak memiliki akses.']);
        }

        return back()->withErrors([
            'email' => 'Email atau password salah',
        ])->onlyInput('email');
    }
}
