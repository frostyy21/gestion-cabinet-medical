<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class DetailOrdonnance extends Model {
    protected $table = 'detail_ordonnance';
    protected $primaryKey = 'id_detail';
    public $timestamps = false;
    protected $guarded = [];
}
