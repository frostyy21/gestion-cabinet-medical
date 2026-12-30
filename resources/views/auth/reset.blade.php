@extends('layouts.app')
@section('content')
<form method="POST" action="{{ route('password.update') }}" class="card card-body mx-auto" style="max-width: 420px;">
    @csrf
    <h2 class="mb-3">Nouveau mot de passe</h2>
    <input type="hidden" name="token" value="{{ $token }}">
    <input type="email" name="email" value="{{ request('email') }}" class="form-control mb-2" required>
    <input type="password" name="password" class="form-control mb-2" placeholder="Nouveau mot de passe" required>
    <input type="password" name="password_confirmation" class="form-control mb-3" placeholder="Confirmer" required>
    <button class="btn btn-primary w-100">Modifier</button>
</form>
@endsection