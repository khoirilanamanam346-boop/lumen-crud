<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AuthController extends Controller
{
    public function form()
    {
        return view('login', ['error' => null]);
    }

    public function login(Request $request)
    {
        if ($request->input('username') === env('APP_USER', 'admin')
            && $request->input('password') === env('APP_PASSWORD', 'admin123')) {
            session_regenerate_id(true);
            $_SESSION['user'] = $request->input('username');
            return redirect('/');
        }
        return view('login', ['error' => 'Username atau password salah.']);
    }

    public function logout()
    {
        $_SESSION = [];
        session_destroy();
        return redirect('/login');
    }
}
