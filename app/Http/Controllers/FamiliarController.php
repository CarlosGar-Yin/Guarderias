<?php

namespace App\Http\Controllers;

use App\Models\Familiar;
use App\Models\Persona;
use App\Models\Parentesco;
use App\Models\Ninio;
use Illuminate\Http\Request;

class FamiliarController extends Controller
{
    public function index()
    {
        $familiares = Familiar::with(['persona','parentesco','ninio'])->get();
        return view("familiares.index", compact("familiares"));
    }

    public function create()
    {
        $personas = Persona::all();
        $parentescos = Parentesco::all();
        $ninios = Ninio::all();

        return view("familiares.create", compact("personas","parentescos","ninios"));
    }

    public function store(Request $request)
    {
        $request->validate([
            'id_persona' => 'required',
            'telefono' => 'required',
            'dni' => 'required|unique:familiares',
            'id_parentesco' => 'required',
            'id_ninio' => 'required',
        ]);

        Familiar::create($request->all());
        return redirect()->route("familiares.index");
    }

    public function destroy(Familiar $familiar)
    {
        $familiar->delete();
        return redirect()->route("familiares.index");
    }
}
