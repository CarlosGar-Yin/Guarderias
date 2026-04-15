<?php

namespace App\Http\Controllers;

use App\Models\Centro;
use Illuminate\Http\Request;

class CentroController extends Controller
{
    public function index()
    {
        $centros = Centro::all();
        return view("centros.index", compact("centros"));
    }

    public function create()
    {
        return view("centros.create");
    }

    public function store(Request $request)
    {
        $request->validate([
            'nombre'    => 'required|max:100',
            'costo'     => 'required|numeric',
            'direccion' => 'required|max:255',
        ]);

        Centro::create($request->all());

        return redirect()->route("centros.index");
    }

    public function destroy(Centro $centro)
    {
        $centro->delete(); 
        return redirect()->route("centros.index");
    }
}