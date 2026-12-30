@extends('layouts.app')
@section('content')
<form method="POST" action="/login" class="card card-body mx-auto" style="max-width: 420px;">
    @csrf
    <h2 class="mb-3">Connexion</h2>
    <input type="email" name="email" class="form-control mb-2" placeholder="Email" required>
    <input type="password" name="password" class="form-control mb-3" placeholder="Mot de passe" required>
    <button class="btn btn-primary w-100 mb-2">Se connecter</button>
    <a href="{{ route('password.request') }}" class="text-center">Mot de passe oublié ?</a>
</form>
@endsection