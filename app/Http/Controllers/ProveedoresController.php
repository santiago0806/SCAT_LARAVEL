<?php

namespace App\Http\Controllers;

use App\Models\Proveedores;
use Illuminate\Http\Request;

class ProveedoresController extends Controller
{
    public function index()
    {
        $proveedores = Proveedores::orderBy('ID_PROVEEDORES', 'desc')->get();

        return view('proveedores.index', compact('proveedores'));
    }

    public function create()
    {
        return view('proveedores.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'NOMBRE'             => ['nullable', 'string', 'max:50'],
            'DIRECCION'          => ['nullable', 'string', 'max:50'],
            'TELEFONO'           => ['nullable', 'string', 'max:50'],
            'EQUIPOS'            => ['nullable', 'string', 'max:255'],
            'Correo_Electronico' => ['nullable', 'email', 'max:50'],
        ]);

        Proveedores::create($data);

        return redirect()->route('proveedores.index')->with('success', 'Proveedor registrado.');
    }

    public function edit(Proveedores $proveedore)
    {
        return view('proveedores.edit', compact('proveedore'));
    }

    public function update(Request $request, Proveedores $proveedore)
    {
        $data = $request->validate([
            'NOMBRE'             => ['nullable', 'string', 'max:50'],
            'DIRECCION'          => ['nullable', 'string', 'max:50'],
            'TELEFONO'           => ['nullable', 'string', 'max:50'],
            'EQUIPOS'            => ['nullable', 'string', 'max:255'],
            'Correo_Electronico' => ['nullable', 'email', 'max:50'],
        ]);

        $proveedore->update($data);

        return redirect()->route('proveedores.index')->with('success', 'Proveedor actualizado.');
    }

    public function destroy(Proveedores $proveedore)
    {
        $proveedore->delete();

        return redirect()->route('proveedores.index')->with('success', 'Proveedor eliminado.');
    }
}
