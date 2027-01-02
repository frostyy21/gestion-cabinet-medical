<?php

namespace App\Http\Controllers;

use App\Models\{Disponibilite, RendezVous, DetailOrdonnance};
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class CrudController extends Controller
{
    public function index(string $r)
    {
        [$model, $titre,, $champs] = config("cabinet.$r");
        $items = $model::orderByDesc((new $model)->getKeyName())->paginate(10);
        return view('crud.index', compact('r', 'titre', 'champs', 'items') + ['options' => $this->options($champs)]);
    }

    public function create(string $r)
    {
        return $this->form($r);
    }

    public function edit(int $id, string $r)
    {
        return $this->form($r, config("cabinet.$r")[0]::findOrFail($id));
    }

    private function form(string $r, $item = null)
    {
        [, $titre,, $champs] = config("cabinet.$r");
        return view('crud.form', compact('r', 'titre', 'champs', 'item') + ['options' => $this->options($champs)]);
    }

    private function options(array $champs): array
    {
        $options = [];
        foreach ($champs as $nom => $c) {
            if (!config("cabinet.{$c[1]}")) continue;
            [$model,, $cols] = config("cabinet.{$c[1]}");

            if ($c[1] === 'rendez-vous') {
                $options[$nom] = $model::with('patient')->get()->mapWithKeys(fn($m) => [
                    $m->getKey() => $m->date_rdv . ' ' . substr($m->heure_debut, 0, 5)
                        . ($m->patient ? ' — ' . $m->patient->nom . ' ' . $m->patient->prenom : ''),
                ])->all();
                continue;
            }
            if ($c[1] === 'consultations') {
                $options[$nom] = $model::with('rendezVous.patient')->get()->mapWithKeys(fn($m) => [
                    $m->getKey() => $m->date_consultation
                        . ($m->rendezVous?->patient ? ' — ' . $m->rendezVous->patient->nom . ' ' . $m->rendezVous->patient->prenom : '')
                        . ($m->diagnostic ? ' (' . $m->diagnostic . ')' : ''),
                ])->all();
                continue;
            }
            if ($c[1] === 'ordonnances') {
                $options[$nom] = $model::with('consultation.rendezVous.patient')->get()->mapWithKeys(fn($m) => [
                    $m->getKey() => '#' . $m->getKey() . ' — ' . $m->date_ordonnance
                        . ($m->consultation?->rendezVous?->patient
                            ? ' — ' . $m->consultation->rendezVous->patient->nom . ' ' . $m->consultation->rendezVous->patient->prenom
                            : ''),
                ])->all();
                continue;
            }

            $options[$nom] = $model::all()->mapWithKeys(fn($m) => [
                $m->getKey() => collect($cols)->map(fn($col) => $m->$col)->join(' '),
            ])->all();
        }
        return $options;
    }

    public function store(Request $request, string $r)
    {
        return $this->save($request, $r);
    }

    public function update(Request $request, int $id, string $r)
    {
        return $this->save($request, $r, $id);
    }

    private function save(Request $request, string $r, ?int $id = null)
    {
        [$model,,, $champs] = config("cabinet.$r");
        $item = $id ? $model::findOrFail($id) : new $model;
        $rules = [];
        foreach ($champs as $nom => $c) {
            $rule = $c[2];
            if ($id) $rule = preg_replace('/unique:[^|]+/', '$0,' . $id . ',' . $item->getKeyName(), $rule);
            if (config("cabinet.{$c[1]}")) {
                $cible = new (config("cabinet.{$c[1]}")[0]);
                $rule .= '|exists:' . $cible->getTable() . ',' . $cible->getKeyName();
            }
            $rules[$nom] = $rule;
        }
        $data = $request->validate($rules);
        if ($r === 'rendez-vous') $this->verifierCreneau($data, $id);
        if (
            $r === 'details' && DetailOrdonnance::where('id_ordonnance', $data['id_ordonnance'])
            ->where('id_medicament', $data['id_medicament'])
            ->when($id, fn($q) => $q->where('id_detail', '!=', $id))->exists()
        ) {
            throw ValidationException::withMessages(['id_medicament' => 'Ce médicament est déjà sur l’ordonnance.']);
        }
        $item->fill($data)->save();
        return redirect("/$r")->with('success', 'Enregistré.');
    }

    private function verifierCreneau(array $d, ?int $id): void
    {
        if ($d['statut'] === 'annulé') return;
        if (!$id && $d['date_rdv'] < now()->toDateString()) {
            throw ValidationException::withMessages(['date_rdv' => 'La date est passée.']);
        }

        $dispos = Disponibilite::where('id_medecin', $d['id_medecin'])
            ->whereDate('date_disponibilite', $d['date_rdv'])
            ->get();

        if ($dispos->isNotEmpty()) {
            $dispo = $dispos->contains(
                fn($slot) =>
                substr($slot->heure_debut, 0, 5) <= $d['heure_debut'] &&
                    substr($slot->heure_fin, 0, 5) >= $d['heure_fin']
            );
        } else {
            // Plage horaire par défaut : 08:00 à 18:00
            $dispo = $d['heure_debut'] >= '08:00' && $d['heure_fin'] <= '18:00';
        }

        $pris = RendezVous::where('id_medecin', $d['id_medecin'])
            ->whereDate('date_rdv', $d['date_rdv'])
            ->where('statut', '!=', 'annulé')
            ->where('heure_debut', '<', $d['heure_fin'])
            ->where('heure_fin', '>', $d['heure_debut'])
            ->when($id, fn($q) => $q->where('id_rdv', '!=', $id))
            ->exists();

        if (!$dispo || $pris) {
            throw ValidationException::withMessages([
                'heure_debut' => !$dispo
                    ? 'Le médecin n’est pas disponible sur ce créneau.'
                    : 'Ce créneau est déjà réservé.'
            ]);
        }
    }

    public function creneaux(Request $request)
    {
        $request->validate([
            'id_medecin' => 'required|integer',
            'date' => 'required|date',
            'exclude_id' => 'nullable|integer',
        ]);

        $medecinId = $request->id_medecin;
        $date = $request->date;
        $excludeId = $request->exclude_id;

        $dispos = Disponibilite::where('id_medecin', $medecinId)
            ->whereDate('date_disponibilite', $date)
            ->get();

        $plages = $dispos->isNotEmpty()
            ? $dispos->map(fn($d) => [substr($d->heure_debut, 0, 5), substr($d->heure_fin, 0, 5)])->all()
            : [['08:00', '18:00']];

        $rdvs = RendezVous::where('id_medecin', $medecinId)
            ->whereDate('date_rdv', $date)
            ->where('statut', '!=', 'annulé')
            ->when($excludeId, fn($q) => $q->where('id_rdv', '!=', $excludeId))
            ->get(['heure_debut', 'heure_fin']);

        $libres = [];
        foreach ($plages as [$debut, $fin]) {
            $t = strtotime("$date $debut");
            $end = strtotime("$date $fin");

            while ($t + 3600 <= $end) {
                $hDebut = date('H:i', $t);
                $hFin = date('H:i', $t + 3600);

                $occupe = $rdvs->contains(
                    fn($r) =>
                    substr($r->heure_debut, 0, 5) < $hFin &&
                        substr($r->heure_fin, 0, 5) > $hDebut
                );

                if (!$occupe) {
                    $libres[] = ['debut' => $hDebut, 'fin' => $hFin];
                }
                $t += 3600;
            }
        }

        return response()->json(array_values($libres));
    }

    public function destroy(int $id, string $r)
    {
        try {
            config("cabinet.$r")[0]::findOrFail($id)->delete();
        } catch (QueryException $e) {
            return back()->withErrors('Suppression impossible : cet élément est utilisé ailleurs.');
        }
        return back()->with('success', 'Supprimé.');
    }

    // API REST (lecture)
    public function apiIndex(string $r)
    {
        return config("cabinet.$r")[0]::paginate(20);
    }

    public function apiShow(string $r, int $id)
    {
        return config("cabinet.$r")[0]::findOrFail($id);
    }
}
