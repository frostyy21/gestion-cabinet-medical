@extends('layouts.app')
@section('content')
<form method="POST" action="/2fa" class="card card-body mx-auto" style="max-width: 420px;">
    @csrf
    <h2 class="mb-3">Code de vérification</h2>
    <input name="code" maxlength="6" class="form-control mb-3" placeholder="Code à 6 chiffres" required>
    <button class="btn btn-primary w-100">Valider</button>
</form>
@endsection