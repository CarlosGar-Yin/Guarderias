<?php

namespace App\Http\Controllers;

use App\Models\Ingrediente;
use Illuminate\Http\Request;

class IngredienteController extends Controller
{
    public function index()
    {
        $ingredientes = Ingrediente::all();
        return view("ingredientes.index", compact("ingredientes"));
    }

    public function create()
    {
        return view("ingredientes.create");
    }

    public function store(Request $request)
    {
        $request->validate([
            'nombre' => 'required|max:100'
        ]);

        Ingrediente::create($request->all());

        return redirect()->route("ingredientes.index");
    }

    public function destroy(Ingrediente $ingrediente)
    {
        $ingrediente->delete();
        return redirect()->route("ingredientes.index");
    }
}