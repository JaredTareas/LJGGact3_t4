<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Moto;
use App\Models\Marca;

class MotoController extends Controller
{
    public function index()
    {
        $motos = Moto::with('marca', 'accesorios')->paginate(5);

        return view('motos.index', compact('motos'));
    }


    public function create()
    {
        $marcas = Marca::all();

        return view('motos.create', compact('marcas'));
    }


    public function store(Request $request)
    {
        $request->validate([
            'modelo' => 'required',
            'precio' => 'required',
            'cilindraje' => 'required',
            'marca_id' => 'required',
        ]);


        Moto::create([
            'modelo' => $request->modelo,
            'precio' => $request->precio,
            'cilindraje' => $request->cilindraje,
            'marca_id' => $request->marca_id,
        ]);


        return redirect('/motos');
    }


    public function edit(Moto $moto)
    {
        $marcas = Marca::all();

        return view('motos.edit', compact('moto', 'marcas'));
    }


    public function update(Request $request, Moto $moto)
    {
        $request->validate([
            'modelo' => 'required',
            'precio' => 'required',
            'cilindraje' => 'required',
            'marca_id' => 'required',
        ]);


        $moto->update([
            'modelo' => $request->modelo,
            'precio' => $request->precio,
            'cilindraje' => $request->cilindraje,
            'marca_id' => $request->marca_id,
        ]);


        return redirect('/motos');
    }


    public function destroy(Moto $moto)
    {
        $moto->delete();

        return redirect('/motos');
    }
}