<?php

namespace App\Http\Controllers;

use App\Models\Ninio;
use App\Models\Persona;
use App\Models\Centro;
use Illuminate\Http\Request;

class NinioController extends Controller
{
    public function index()
    {
        $ninios = Ninio::with(['persona','centro'])->get();
        return view("ninios.index", compact("ninios"));
    }

    public function create()
    {
        $personas = Persona::all();
        $centros = Centro::all();

        return view("ninios.create", compact("personas","centros"));
    }

    public function store(Request $request)
    {
        $request->validate([
            'matricula' => 'required',
            'id_persona' => 'required',
            'id_centro' => 'required',
            'fecha_ingreso' => 'required'
        ]);

        Ninio::create($request->all());
        return redirect()->route("ninios.index");
    }

    public function destroy(Ninio $ninio)
    {
        $ninio->delete();
        return redirect()->route("ninios.index");
    }
}
