<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Disponibilite extends Model {
    protected $table = 'disponibilite';
    protected $primaryKey = 'id_disponibilite';
    public $timestamps = false;
    protected $guarded = [];
}
