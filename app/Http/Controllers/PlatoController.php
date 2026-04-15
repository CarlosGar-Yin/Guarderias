<?php

namespace App\Http\Controllers;

use App\Models\Plato;
use Illuminate\Http\Request;

class PlatoController extends Controller
{
    public function index()
    {
        $platos = Plato::all();
        return view("platos.index", compact("platos"));
    }

    public function create()
    {
        return view("platos.create");
    }

    public function store(Request $request)
    {
        $request->validate([
            'nombre' => 'required|max:100',
            'precio' => 'required|numeric|min:0'
        ]);

        Plato::create($request->all());

        return redirect()->route("platos.index");
    }

    public function destroy(Plato $plato)
    {
        $plato->delete();
        return redirect()->route("platos.index");
    }
}