<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function show(Request $request)
    {
        if ($url = $request->user()?->homeUrl()) {
            return redirect($url);
        }

        return view('pages.authentication.login');
    }

    public function login(Request $request)
    {
        $data = $request->validate(['username' => 'required|string', 'password' => 'required|string']);
        $identifier = strtolower($data['username']);
        $loginField = filter_var($identifier, FILTER_VALIDATE_EMAIL) ? 'email' : 'username';
        $credentials = [
            $loginField => $identifier,
            'password' => $data['password'],
            'is_active' => true,
        ];

        if (! Auth::attempt($credentials)) {
            return back()->withErrors(['username' => 'Username/email ba password thik nei, ba account inactive.'])->onlyInput('username');
        }

        if (! $url = Auth::user()->homeUrl()) {
            Auth::logout();

            return back()->withErrors(['username' => 'Apnar role-e kono page-er access nei.']);
        }

        $request->session()->regenerate();

        return redirect($url);
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}
