<?php

namespace App\Http\Controllers;

use App\Models\Colaborador;
use App\Models\Equipos;
use App\Models\Proveedores;
use App\Models\SistemasDeEstado;
use Illuminate\Http\Request;

class EquiposController extends Controller
{
    public function index()
    { 
        $equipos = Equipos::with(['colaborador', 'proveedore', 'sistemas_de_estado'])
            ->orderBy('ID_EQUIPOS', 'asc')
            ->get();

        return view('equipos.index', compact('equipos'));
    }

    public function create()
    {
        $colaboradores = Colaborador::orderBy('NOMBRE')->get();
        $proveedores = Proveedores::orderBy('NOMBRE')->get();
        $estados = SistemasDeEstado::orderBy('ID_SISTEMAS_DE_ESTADO')->get();

        return view('equipos.create', compact('colaboradores', 'proveedores', 'estados'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'COMPUTADOR' => ['nullable', 'string', 'max:50'],
            'SERIAL' => ['nullable', 'string', 'max:80'],
            'MONITORES_ADICIONALES' => ['nullable', 'string', 'max:50'],
            'TECLADOS' => ['nullable', 'string', 'max:50'],
            'MOUSE' => ['nullable', 'string', 'max:50'],
            'CAMARA_WEB' => ['nullable', 'string', 'max:50'],
            'TELEFONO_CORPORATIVO' => ['nullable', 'string', 'max:50'],
            'CELULAR_CORPORATIVO' => ['nullable', 'string', 'max:20'],
            'ID_COLABORADOR' => ['nullable', 'integer', 'exists:colaborador,ID_COLABORADOR'],
            'ID_PROVEEDOR' => ['nullable', 'integer', 'exists:proveedores,ID_PROVEEDORES'],
            'ID_ESTADO' => ['nullable', 'integer', 'exists:sistemas_de_estado,ID_SISTEMAS_DE_ESTADO'],
        ]);

        Equipos::create($data);

        return redirect()->route('equipos.index')->with('success', 'Equipo registrado.');
    }

    public function edit(Equipos $equipo)
    {
        $colaboradores = Colaborador::orderBy('NOMBRE')->get();
        $proveedores = Proveedores::orderBy('NOMBRE')->get();
        $estados = SistemasDeEstado::orderBy('ID_SISTEMAS_DE_ESTADO')->get();

        return view('equipos.edit', compact('equipo', 'colaboradores', 'proveedores', 'estados'));
    }

    public function update(Request $request, Equipos $equipo)
    {
        $data = $request->validate([
            'COMPUTADOR' => ['nullable', 'string', 'max:50'],
            'SERIAL' => ['nullable', 'string', 'max:80'],
            'MONITORES_ADICIONALES' => ['nullable', 'string', 'max:50'],
            'TECLADOS' => ['nullable', 'string', 'max:50'],
            'MOUSE' => ['nullable', 'string', 'max:50'],
            'CAMARA_WEB' => ['nullable', 'string', 'max:50'],
            'TELEFONO_CORPORATIVO' => ['nullable', 'string', 'max:50'],
            'CELULAR_CORPORATIVO' => ['nullable', 'string', 'max:20'],
            'ID_COLABORADOR' => ['nullable', 'integer', 'exists:colaborador,ID_COLABORADOR'],
            'ID_PROVEEDOR' => ['nullable', 'integer', 'exists:proveedores,ID_PROVEEDORES'],
            'ID_ESTADO' => ['nullable', 'integer', 'exists:sistemas_de_estado,ID_SISTEMAS_DE_ESTADO'],
        ]);

        $equipo->update($data);

        return redirect()->route('equipos.index')->with('success', 'Equipo actualizado.');
    }

    public function destroy(Equipos $equipo)
    {
        $equipo->delete();

        return redirect()->route('equipos.index')->with('success', 'Equipo eliminado.');
    }
}
