<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Masyarakat;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

class MasyarakatAuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.masyarakat.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->only('email', 'password');

        if (Auth::guard('masyarakat')->attempt($credentials)) {
            return redirect()->route('masyarakat.dashboard');
        }

        return back()->with('error', 'Email atau Password salah');
    }

    public function showRegister()
    {
        return view('auth.masyarakat.register');
    }

public function register(Request $request)
{
    $validated = $request->validate([
        'nik' => 'required|digits:16|unique:masyarakats,nik',
        'nama' => 'required|string|max:100',
        'email' => 'required|email|unique:masyarakats,email',
        'telp' => 'required|max:13',
        'password' => [
            'required',
            'confirmed',
            Password::min(8)
                ->mixedCase()
                ->numbers()
                ->symbols(),
        ],
    ]);

    Masyarakat::create([
        'nik' => $validated['nik'],
        'nama' => $validated['nama'],
        'email' => $validated['email'],
        'telp' => $validated['telp'],
        'password' => Hash::make($validated['password']),
    ]);

    return redirect()->route('masyarakat.login');
}

    public function logout()
    {
        Auth::guard('masyarakat')->logout();
        return redirect('/');
    }
}
