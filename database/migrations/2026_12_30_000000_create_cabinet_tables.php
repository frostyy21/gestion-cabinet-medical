<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    private function fk(Blueprint $t, string $col, string $table, ?string $key = null): void
    {
        $t->unsignedBigInteger($col);
        $t->foreign($col)->references($key ?? $col)->on($table);
    }
    public function up(): void
    {
        Schema::create('patient', function (Blueprint $t) {
            $t->id('id_patient'); $t->string('nom'); $t->string('prenom'); $t->string('CIN', 20)->unique();
            $t->date('date_naissance'); $t->string('telephone', 20); $t->string('email')->nullable(); $t->string('adresse')->nullable();
        });
        Schema::create('medecin', function (Blueprint $t) {
            $t->id('id_medecin'); $t->string('nom'); $t->string('prenom'); $t->string('specialite');
            $t->string('telephone', 20); $t->string('email')->unique();
        });
        Schema::create('medicament', function (Blueprint $t) {
            $t->id('id_medicament'); $t->string('nom_medicament'); $t->string('forme', 50); $t->string('dosage', 50);
        });
        Schema::create('disponibilite', function (Blueprint $t) {
            $t->id('id_disponibilite'); $t->date('date_disponibilite'); $t->time('heure_debut'); $t->time('heure_fin');
            $this->fk($t, 'id_medecin', 'medecin');
        });
        Schema::create('rendez_vous', function (Blueprint $t) {
            $t->id('id_rdv'); $t->date('date_rdv'); $t->time('heure_debut'); $t->time('heure_fin');
            $t->string('motif'); $t->string('statut', 20)->default('prévu');
            $this->fk($t, 'id_patient', 'patient'); $this->fk($t, 'id_medecin', 'medecin');
        });
        Schema::create('consultation', function (Blueprint $t) {
            $t->id('id_consultation'); $t->date('date_consultation'); $t->text('diagnostic'); $t->text('observations')->nullable();
            $this->fk($t, 'id_rdv', 'rendez_vous'); $t->unique('id_rdv');
        });
        Schema::create('ordonnance', function (Blueprint $t) {
            $t->id('id_ordonnance'); $t->date('date_ordonnance'); $t->text('recommandations')->nullable();
            $this->fk($t, 'id_consultation', 'consultation');
        });
        Schema::create('detail_ordonnance', function (Blueprint $t) {
            $t->id('id_detail'); $t->string('posologie'); $t->string('duree_traitement', 100);
            $this->fk($t, 'id_ordonnance', 'ordonnance'); $this->fk($t, 'id_medicament', 'medicament');
            $t->unique(['id_ordonnance', 'id_medicament']);
        });
    }
    public function down(): void
    {
        foreach (['detail_ordonnance','ordonnance','consultation','rendez_vous','disponibilite','medicament','medecin','patient'] as $table) {
            Schema::dropIfExists($table);
        }
    }
};
