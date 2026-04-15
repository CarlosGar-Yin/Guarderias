<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Parentesco extends Model
{
    use SoftDeletes;

    protected $table = "parentescos";
    protected $primaryKey = "id_parentesco";

    protected $fillable = [
        "nombre"
    ];

    public function familiares()
    {
        return $this->hasMany(Familiar::class, 'id_parentesco');
    }
}