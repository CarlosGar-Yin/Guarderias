<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Ninio extends Model
{
    use SoftDeletes;

    protected $table = "ninios";
    protected $primaryKey = "id_ninio";

    protected $fillable = [
        "matricula",
        "id_persona",
        "id_centro",
        "fecha_ingreso"
    ];

    public function persona()
    {
        return $this->belongsTo(Persona::class, 'id_persona');
    }

    public function centro()
    {
        return $this->belongsTo(Centro::class, 'id_centro');
    }
}