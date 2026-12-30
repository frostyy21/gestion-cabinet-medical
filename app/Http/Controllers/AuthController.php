<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\{Auth, Hash, Mail, Password};

class AuthController extends Controller
{
    public function login(Request $r)
    {
        $c = $r->validate(['email' => 'required|email', 'password' => 'required']);
        if (!Auth::validate($c)) {
            return back()->withErrors('Identifiants incorrects.');
        }

        $user = Auth::getProvider()->retrieveByCredentials($c);
        $code = random_int(100000, 999999);
        session(['2fa' => ['id' => $user->id, 'code' => Hash::make($code), 'exp' => now()->addMinutes(10)->timestamp]]);
        Mail::raw("Votre code : $code", fn($m) => $m->to($user->email)->subject('Code de connexion'));

        return redirect()->route('2fa');
    }

    public function verify(Request $r)
    {
        $r->validate(['code' => 'required|digits:6']);
        $d = session('2fa');

        if (!$d || now()->timestamp > $d['exp'] || !Hash::check($r->code, $d['code'])) {
            return back()->withErrors('Code invalide ou expiré.');
        }

        Auth::loginUsingId($d['id']);
        session()->forget('2fa');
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
