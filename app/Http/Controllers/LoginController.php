<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class LoginController extends Controller
{
    public function formLogin()
    {
        return view('login');
    }

    public function prosesLogin(Request $request)
    {
        $email = $request->email;
        $password = $request->password;

        if ($email == 'admin@gmail.com' && $password == 'admin123') {
            session(['admin_login' => true]);

            return redirect()->route('tempat-sampah.index');
        }

        return redirect()->route('login')->with('error', 'Email atau password salah.');
    }

    public function logout()
    {
        session()->forget('admin_login');

        return redirect()->route('login');
    }
}