<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    public function __construct()
    {
        $this->middleware('guest')->except('logout');
    }

    public function showLoginForm()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if (Auth::attempt($credentials)) {
            $user = Auth::user();
            if ($user->email === 'kheavanna@gmail.com') {
                $request->session()->regenerate();
                // return redirect()->intended('');
                return redirect()->intended('')->with('success', 'Login successfully.');
            } else {
                Auth::logout();
                return back()->withErrors([
                    'email' => __('only_admins'),
                ])->onlyInput('email');
            }
        }

        return back()->withErrors([
            'email' => __('invalid_credentials'),
        ])->onlyInput('email');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/login');
    }
}
