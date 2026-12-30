@extends('layouts.app')
@section('content')
<h1>{{ $item ? 'Modifier' : 'Ajouter' }} : {{ $titre }}</h1>
<form method="POST" action="{{ url($item ? "$r/{$item->getKey()}" : $r) }}" class="card card-body">
  @csrf
  @if ($item) @method('PUT') @endif
  @foreach ($champs as $nom => $c)
    @php $v = old($nom, $item?->$nom); if ($c[1] === 'time' && $v) $v = substr($v, 0, 5); @endphp
    <label class="form-label" for="{{ $nom }}">{{ $c[0] }}</label>
    @if (isset($options[$nom]) || $c[1] === 'select')
      <select class="form-select mb-3" id="{{ $nom }}" name="{{ $nom }}">
        @foreach ($options[$nom] ?? array_combine($c[3], $c[3]) as $val => $texte)
          <option value="{{ $val }}" @selected($v == $val)>{{ $texte }}</option>
        @endforeach
      </select>
    @elseif ($c[1] === 'textarea')
      <textarea class="form-control mb-3" id="{{ $nom }}" name="{{ $nom }}">{{ $v }}</textarea>
    @else
      <input class="form-control mb-3" type="{{ $c[1] }}" id="{{ $nom }}" name="{{ $nom }}" value="{{ $v }}">
    @endif
  @endforeach
  <div><button type="submit" class="btn btn-primary">Enregistrer</button> <a class="btn btn-link" href="{{ url($r) }}">Annuler</a></div>
</form>
@endsection
