<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AuthController extends Controller
{
    public function loginView()
    {
        return view('login');
    }

    public function loginProcess(Request $request)
    {
        // sementara TANPA database
        $email = $request->email;
        $password = $request->password;

        // LOGIN DUMMY (nanti bisa diganti DB)
        if ($email && $password) {
            session(['user_login' => true]);
            return redirect()->route('dashboard');
        }

        return back()->with('error', 'Login gagal');
    }
}