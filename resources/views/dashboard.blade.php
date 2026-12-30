@extends('layouts.app')
@section('content')
<h1 class="mb-4">Bonjour {{ auth()->user()->name }}</h1>

@php
$stats = [
['label' => 'Patients', 'count' => \Illuminate\Support\Facades\DB::table('patient')->count()],
['label' => 'Médecins', 'count' => \Illuminate\Support\Facades\DB::table('medecin')->count()],
['label' => 'Rendez-vous', 'count' => \Illuminate\Support\Facades\DB::table('rendez_vous')->count()],
['label' => 'Ordonnances', 'count' => \Illuminate\Support\Facades\DB::table('ordonnance')->count()],
];


$taches = [
['patients','Patients','Ajouter et modifier les dossiers', ['admin','secretaire','medecin']],
['medecins','Médecins','Gérer les médecins', ['admin','secretaire']],
['disponibilites','Disponibilités','Définir les créneaux', ['admin','secretaire']],
['rendez-vous','Rendez-vous','Planifier et confirmer', ['admin','secretaire','medecin']],
['consultations','Consultations','Saisir le diagnostic', ['admin','medecin']],
['ordonnances','Ordonnances','Rédiger une ordonnance', ['admin','medecin']],
['medicaments','Médicaments','Gérer la liste', ['admin','medecin']],
['details','Lignes d’ordonnance','Posologie et durée', ['admin','medecin']],
];
@endphp

<div class="row g-3 mb-4">
    @foreach($stats as $stat)
    <div class="col-6 col-md-3">
        <div class="card h-100 border-0 shadow-sm text-center py-3">
            <div class="text-muted small text-uppercase fw-semibold">{{ $stat['label'] }}</div>
            <div class="fs-2 fw-bold mt-1" style="color: #0f172a;">{{ $stat['count'] }}</div>
        </div>
    </div>
    @endforeach
</div>

<div class="row g-3">
    @foreach($taches as [$r, $titre, $texte, $roles])
    @if(in_array(auth()->user()->role, $roles))
    <div class="col-md-4">
        <div class="card card-body tache h-100">
            <h5>{{ $titre }}</h5>
            <p class="text-muted">{{ $texte }}</p>
            <a class="btn btn-primary btn-sm mb-2" href="{{ route($r.'.index') }}">Voir la liste</a>
            <a class="btn btn-outline-primary btn-sm" href="{{ route($r.'.create') }}">Ajouter</a>
        </div>
    </div>
    @endif
    @endforeach
</div>
@endsection