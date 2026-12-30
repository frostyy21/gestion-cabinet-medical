<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Ordonnance extends Model {
    protected $table = 'ordonnance';
    protected $primaryKey = 'id_ordonnance';
    public $timestamps = false;
    protected $guarded = [];
}
