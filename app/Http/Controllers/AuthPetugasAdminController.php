<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AuthPetugasAdminController extends Controller
{
    // tampilkan halaman login
    public function index()
    {
        return view('auth.login-petugas-admin');
    }

    // proses login
    public function login(Request $request)
    {
        $request->validate([
            'nikk' => 'required',
            'password' => 'required'
        ]);

        $akun = DB::table('petugas_admin')
            ->where('nikk', $request->nikk)
            ->where('password', md5($request->password))
            ->where('status', 'aktif')
            ->first();

        if (!$akun) {
            return back()->with('error', 'NIK atau Password salah');
        }

        // simpan session
        session([
            'pa_login' => true,
            'pa_id' => $akun->id,
            'pa_nama' => $akun->nama,
            'pa_role' => $akun->role
        ]);

        // redirect otomatis sesuai role
        if ($akun->role === 'admin') {
            return redirect('/dashboard-admin');
        }

        return redirect('/petugas/dashboard');
    }

    // logout
    public function logout()
    {
        session()->forget(['pa_login', 'pa_id', 'pa_nama', 'pa_role']);
        return redirect('/login-petugas-admin');
    }
}