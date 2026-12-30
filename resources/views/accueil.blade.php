@extends('layouts.app')
@section('content')
<div class="text-center py-5">
    <h1>Bienvenue au Cabinet Médical</h1>
    <p class="text-muted">Connectez-vous pour accéder à votre espace de gestion.</p>
    <a class="btn btn-primary btn-lg" href="{{ route('login') }}">Se connecter</a>
</div>
@endsection