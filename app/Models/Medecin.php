<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Medecin extends Model {
    protected $table = 'medecin';
    protected $primaryKey = 'id_medecin';
    public $timestamps = false;
    protected $guarded = [];
}
