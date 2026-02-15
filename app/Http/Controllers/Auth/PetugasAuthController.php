<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PetugasAuthController extends Controller
{
    /**
     * Tampilkan halaman login petugas/admin
     */
    public function showLogin(Request $request)
    {
        $role = $request->role; // optional (untuk ubah judul login)
        return view('petugas.login', compact('role'));
    }

    /**
     * Proses login
     */
   public function login(Request $request)
{
    $request->validate([
        'email' => 'required|email',
        'password' => 'required',
    ]);

    $credentials = $request->only('email', 'password');

    if (Auth::guard('petugas')->attempt($credentials)) {
        $request->session()->regenerate();

        $user = Auth::guard('petugas')->user();

        if ($user->level === 'admin') {
            return redirect()->route('admin.dashboard');
        }

        return redirect()->route('petugas.dashboard');
    }

    // Tambahkan withInput() agar email tidak hilang saat gagal
    return back()->with('error', 'Email atau Password salah')->withInput();
}


    /**
     * Logout
     */
    public function logout()
    {
        Auth::guard('petugas')->logout();
        return redirect()->route('petugas.login');
    }
}
