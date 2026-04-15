<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Centro extends Model
{
    use SoftDeletes;

    protected $table = 'centros';
    protected $primaryKey = 'id_centro';

    protected $fillable = [
        'nombre',
        'costo',
        'direccion'
    ];
}