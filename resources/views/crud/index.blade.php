@extends('layouts.app')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-3 gap-2 flex-wrap">
  <h1>{{ $titre }}</h1>
  <a class="btn btn-primary" href="{{ url("$r/create") }}">Ajouter</a>
</div>
<input type="search" id="recherche" class="form-control mb-3" placeholder="Rechercher dans cette page">
<div class="card card-body table-responsive">
<table class="table align-middle">
  <thead><tr>@foreach ($champs as $c)<th>{{ $c[0] }}</th>@endforeach<th>Actions</th></tr></thead>
  <tbody>
  @forelse ($items as $item)
    <tr>
      @foreach ($champs as $nom => $c)<td>{{ $options[$nom][$item->$nom] ?? $item->$nom }}</td>@endforeach
      <td class="text-nowrap">
        <a class="btn btn-sm btn-outline-primary" href="{{ url("$r/{$item->getKey()}/edit") }}">Modifier</a>
        <form class="d-inline" method="POST" action="{{ url("$r/{$item->getKey()}") }}" data-confirm="Supprimer cet élément ?">
          @csrf @method('DELETE') <button class="btn btn-sm btn-outline-danger">Supprimer</button>
        </form>
      </td>
    </tr>
  @empty
    <tr><td colspan="{{ count($champs) + 1 }}" class="text-center text-muted">Aucun élément. Cliquez sur « Ajouter ».</td></tr>
  @endforelse
  </tbody>
</table>
{{ $items->links('pagination::bootstrap-5') }}
</div>
@endsection
