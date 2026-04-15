<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Familiar extends Model
{
    use SoftDeletes;

    protected $table = "familiares";
    protected $primaryKey = "id_familiar";

    protected $fillable = [
        "id_persona",
        "telefono",
        "dni",
        "direccion",
        "id_parentesco",
        "id_ninio"
    ];

    public function persona()
    {
        return $this->belongsTo(Persona::class, 'id_persona');
    }

    public function parentesco()
    {
        return $this->belongsTo(Parentesco::class, 'id_parentesco');
    }

    public function ninio()
    {
        return $this->belongsTo(Ninio::class, 'id_ninio');
    }
}