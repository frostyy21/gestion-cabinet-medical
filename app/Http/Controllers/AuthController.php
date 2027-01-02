<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\{Auth, Hash, Password};

class AuthController extends Controller
{
    public function login(Request $r)
    {
        $c = $r->validate(['email' => 'required|email', 'password' => 'required']);

        if (!Auth::attempt($c)) {
            return back()->withErrors('Identifiants incorrects.');
        }

        $r->session()->regenerate();

        return redirect()->route('dashboard');
    }

    public function logout(Request $r)
    {
        Auth::logout();
        $r->session()->invalidate();
        $r->session()->regenerateToken();

        return redirect('/');
    }

    public function sendLink(Request $r)
    {
        Password::sendResetLink($r->validate(['email' => 'required|email']));
        return back()->with('ok', 'Si le compte existe, un lien a été envoyé.');
    }

    public function reset(Request $r)
    {
        $d = $r->validate(['token' => 'required', 'email' => 'required|email', 'password' => 'required|min:8|confirmed']);
        $status = Password::reset($d, fn($u, $p) => $u->forceFill(['password' => Hash::make($p)])->save());

        return $status === Password::PASSWORD_RESET
            ? redirect()->route('login')->with('ok', 'Mot de passe modifié.')
            : back()->withErrors('Lien invalide ou expiré.');
    }
}
