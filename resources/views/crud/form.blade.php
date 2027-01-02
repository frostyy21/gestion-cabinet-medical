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
    <option value="{{ $val }}" @selected($v==$val)>{{ $texte }}</option>
    @endforeach
  </select>
  @elseif ($c[1] === 'textarea')
  <textarea class="form-control mb-3" id="{{ $nom }}" name="{{ $nom }}">{{ $v }}</textarea>
  @else
  <input class="form-control mb-3" type="{{ $c[1] }}" id="{{ $nom }}" name="{{ $nom }}" value="{{ $v }}">
  @endif

  @if ($r === 'rendez-vous' && $nom === 'id_medecin')
  <div class="mb-3 p-3 bg-light border rounded">
    <div class="small fw-semibold text-muted mb-2">Créneaux disponibles pour ce médecin :</div>
    <div id="creneaux-zone" class="d-flex flex-wrap gap-2 data-exclude-id=" {{ $item?->getKey() }}"">
      <span class="text-muted small">Choisis une date et un médecin pour voir les heures libres.</span>
    </div>
  </div>
  @endif
  @endforeach
  <div><button type="submit" class="btn btn-primary">Enregistrer</button> <a class="btn btn-link" href="{{ url($r) }}">Annuler</a></div>
</form>

@if ($r === 'rendez-vous')
<script>
  document.addEventListener('DOMContentLoaded', () => {
    const dateInput = document.getElementById('date_rdv');
    const medecinSelect = document.getElementById('id_medecin');
    const debutInput = document.getElementById('heure_debut');
    const finInput = document.getElementById('heure_fin');
    const zone = document.getElementById('creneaux-zone');
    const excludeId = zone.dataset.excludeId || null;


    async function chargerCreneaux() {
      const date = dateInput?.value;
      const medecin = medecinSelect?.value;
      if (!date || !medecin) {
        zone.innerHTML = '<span class="text-muted small">Choisis une date et un médecin pour voir les heures libres.</span>';
        return;
      }

      zone.innerHTML = '<span class="text-muted small">Chargement...</span>';
      const params = new URLSearchParams({
        id_medecin: medecin,
        date
      });
      if (excludeId) params.append('exclude_id', excludeId);

      try {
        const res = await fetch(`{{ route('creneaux') }}?${params.toString()}`);
        if (!res.ok) throw new Error();
        const slots = await res.json();

        if (!slots.length) {
          zone.innerHTML = '<span class="text-danger small">Aucun créneau disponible pour cette date.</span>';
          return;
        }

        zone.innerHTML = '';
        slots.forEach(({
          debut,
          fin
        }) => {
          const btn = document.createElement('button');
          btn.type = 'button';
          const actif = debutInput.value === debut && finInput.value === fin;
          btn.className = `btn btn-sm ${actif ? 'btn-primary' : 'btn-outline-primary'}`;
          btn.textContent = `${debut} - ${fin}`;
          btn.addEventListener('click', () => {
            debutInput.value = debut;
            finInput.value = fin;
            zone.querySelectorAll('button').forEach(b => {
              b.classList.remove('btn-primary');
              b.classList.add('btn-outline-primary');
            });
            btn.classList.remove('btn-outline-primary');
            btn.classList.add('btn-primary');
          });
          zone.appendChild(btn);
        });
      } catch {
        zone.innerHTML = '<span class="text-danger small">Impossible de charger les créneaux.</span>';
      }
    }

    dateInput?.addEventListener('change', chargerCreneaux);
    medecinSelect?.addEventListener('change', chargerCreneaux);
    if (dateInput?.value && medecinSelect?.value) chargerCreneaux();
  });
</script>
@endif
@if (in_array($r, ['consultations', 'ordonnances']))
<script>
  document.addEventListener('DOMContentLoaded', () => {
    const selectId = @json($r === 'consultations' ? 'id_rdv' : 'id_consultation');
    const dateId = @json($r === 'consultations' ? 'date_consultation' : 'date_ordonnance');

    const sourceSelect = document.getElementById(selectId);
    const dateInput = document.getElementById(dateId);

    function syncDate(force = false) {
      const texte = sourceSelect?.selectedOptions[0]?.textContent || '';
      const match = texte.match(/\d{4}-\d{2}-\d{2}/);
      if (match && dateInput && (force || !dateInput.value)) {
        dateInput.value = match[0];
      }
    }

    sourceSelect?.addEventListener('change', () => syncDate(true));
    syncDate(false);
  });
</script>
@endif


@endsection