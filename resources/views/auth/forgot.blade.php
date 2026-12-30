@extends('layouts.app')
@section('content')
<form method="POST" action="/mot-de-passe-oublie" class="card card-body mx-auto" style="max-width: 420px;">
    @csrf
    <h2 class="mb-3">Mot de passe oublié</h2>
    <input type="email" name="email" class="form-control mb-3" placeholder="Email" required>
    <button class="btn btn-primary w-100">Envoyer le lien</button>
</form>
@endsection