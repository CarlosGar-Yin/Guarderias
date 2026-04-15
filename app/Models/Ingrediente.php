<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Ingrediente extends Model
{
    use SoftDeletes; // Para manejar el campo deleted_at que vi en tu tabla

    protected $table = "ingredientes";
    protected $primaryKey = "id_ingrediente";

    protected $fillable = [
        "nombre"
    ];
}