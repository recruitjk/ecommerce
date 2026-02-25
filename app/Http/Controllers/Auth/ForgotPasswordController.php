<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class ForgotPasswordController extends Controller
{
    public function viewForgot()
    {
        return view('forgot-password');
    }

    public function checkUser(Request $request)
    {
        $request->validate([
            'identity' => 'required'
        ]);

        $user = User::where('email', $request->identity)
                    ->orWhere('phone', $request->identity)
                    ->first();

        if (!$user) {
            return back()->with('error', 'Akun tidak ditemukan');
        }

        return redirect('/reset-password/' . $user->id);
    }

    public function viewReset($id)
    {
        return view('reset-password', compact('id'));
    }

    public function updatePassword(Request $request)
    {
        $request->validate([
            'password' => 'required|min:6|confirmed'
        ]);

        $user = User::find($request->user_id);
        $user->password = Hash::make($request->password);
        $user->save();

        return redirect('/login')->with('success', 'Password berhasil diubah');
    }
}