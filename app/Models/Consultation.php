<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Consultation extends Model
{
    protected $table = 'consultation';
    protected $primaryKey = 'id_consultation';
    public $timestamps = false;
    protected $guarded = [];

    public function rendezVous()
    {
        return $this->belongsTo(RendezVous::class, 'id_rdv', 'id_rdv');
    }
}
