<?php
namespace App\Http\Controllers;

use App\Models\{Disponibilite,RendezVous,DetailOrdonnance};
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class CrudController extends Controller
{
    public function index(string $r)
    {
        [$model, $titre, , $champs] = config("cabinet.$r");
        $items = $model::orderByDesc((new $model)->getKeyName())->paginate(10);
        return view('crud.index', compact('r','titre','champs','items') + ['options' => $this->options($champs)]);
    }

    public function create(string $r) { return $this->form($r); }
    public function edit(string $r, int $id) { return $this->form($r, config("cabinet.$r")[0]::findOrFail($id)); }

    private function form(string $r, $item = null)
    {
        [, $titre, , $champs] = config("cabinet.$r");
        return view('crud.form', compact('r','titre','champs','item') + ['options' => $this->options($champs)]);
    }

    private function options(array $champs): array
    {
        $options = [];
        foreach ($champs as $nom => $c) {
            if (!config("cabinet.{$c[1]}")) continue;
            [$model, , $cols] = config("cabinet.{$c[1]}");
            $options[$nom] = $model::all()->mapWithKeys(fn ($m) => [
                $m->getKey() => collect($cols)->map(fn ($col) => $m->$col)->join(' '),
            ])->all();
        }
        return $options;
    }

    public function store(Request $request, string $r) { return $this->save($request, $r); }
    public function update(Request $request, string $r, int $id) { return $this->save($request, $r, $id); }

    private function save(Request $request, string $r, ?int $id = null)
    {
        [$model, , , $champs] = config("cabinet.$r");
        $item = $id ? $model::findOrFail($id) : new $model;
        $rules = [];
        foreach ($champs as $nom => $c) {
            $rule = $c[2];
            if ($id) $rule = preg_replace('/unique:[^|]+/', '$0,'.$id.','.$item->getKeyName(), $rule);
            if (config("cabinet.{$c[1]}")) {
                $cible = new (config("cabinet.{$c[1]}")[0]);
                $rule .= '|exists:'.$cible->getTable().','.$cible->getKeyName();
            }
            $rules[$nom] = $rule;
        }
        $data = $request->validate($rules);
        if ($r === 'rendez-vous') $this->verifierCreneau($data, $id);
        if ($r === 'details' && DetailOrdonnance::where('id_ordonnance', $data['id_ordonnance'])
                ->where('id_medicament', $data['id_medicament'])
                ->when($id, fn ($q) => $q->where('id_detail', '!=', $id))->exists()) {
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
        $dispo = Disponibilite::where('id_medecin', $d['id_medecin'])
            ->whereDate('date_disponibilite', $d['date_rdv'])
            ->where('heure_debut', '<=', $d['heure_debut'])
            ->where('heure_fin', '>=', $d['heure_fin'])->exists();
        $pris = RendezVous::where('id_medecin', $d['id_medecin'])
            ->whereDate('date_rdv', $d['date_rdv'])->where('statut', '!=', 'annulé')
            ->where('heure_debut', '<', $d['heure_fin'])->where('heure_fin', '>', $d['heure_debut'])
            ->when($id, fn ($q) => $q->where('id_rdv', '!=', $id))->exists();
        if (!$dispo || $pris) {
            throw ValidationException::withMessages(['heure_debut' => !$dispo
                ? 'Le médecin n’est pas disponible sur ce créneau.' : 'Ce créneau est déjà réservé.']);
        }
    }

    public function destroy(string $r, int $id)
    {
        try {
            config("cabinet.$r")[0]::findOrFail($id)->delete();
        } catch (QueryException $e) {
            return back()->withErrors('Suppression impossible : cet élément est utilisé ailleurs.');
        }
        return back()->with('success', 'Supprimé.');
    }

    // API REST (lecture)
    public function apiIndex(string $r) { return config("cabinet.$r")[0]::paginate(20); }
    public function apiShow(string $r, int $id) { return config("cabinet.$r")[0]::findOrFail($id); }
}
