<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use App\Models\Plato;
use App\Models\Ingrediente;
use Illuminate\Http\Request;

class MenuController extends Controller
{
    public function index()
    {
        $menus = Menu::with(['plato', 'ingrediente'])->get();
        return view("menus.index", compact("menus"));
    }

    public function create()
    {
        $platos = Plato::all();
        $ingredientes = Ingrediente::all();
        return view("menus.create", compact("platos", "ingredientes"));
    }

    public function store(Request $request)
    {
        $request->validate([
            'id_plato' => 'required|exists:platos,id_plato',
            'id_ingrediente' => 'required|exists:ingredientes,id_ingrediente'
        ]);

        Menu::create($request->all());

        return redirect()->route("menus.index");
    }

    public function destroy(Menu $menu)
    {
        $menu->delete();
        return redirect()->route("menus.index");
    }
}