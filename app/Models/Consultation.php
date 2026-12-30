<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Consultation extends Model {
    protected $table = 'consultation';
    protected $primaryKey = 'id_consultation';
    public $timestamps = false;
    protected $guarded = [];
}
