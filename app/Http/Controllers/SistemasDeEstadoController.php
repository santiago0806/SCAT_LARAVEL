<?php

namespace App\Http\Controllers;

use App\Models\SistemasDeEstado;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class SistemasDeEstadoController extends Controller
{
    private array $estadosPermitidos = [
        'ACTIVO',
        'EN_MANTENIMIENTO',
        'STOCK',
        'INACTIVO',
    ];

    public function index()
    {
        $sistemas_estado = SistemasDeEstado::orderBy('ID_SISTEMAS_DE_ESTADO', 'asc')->get();

        return view('sistemasEstado.index', compact('sistemas_estado'));
    }

    public function create()
    {
        return view('sistemasEstado.create', [
            'estadosPermitidos' => $this->estadosPermitidos,
        ]);
    }

    public function store(Request $request)
    {
    

    $validated = $request->validate([
        'ESTADO' => ['required', 'string'],
        'DESCRIPCION' => ['nullable', 'string', 'max:150'],
        'ID_EQUIPOS' => ['nullable', 'integer'],
    ]);

    SistemasDeEstado::create([
        'ESTADO' => $validated['ESTADO'],
        'DESCRIPCION' => $validated['DESCRIPCION'] ?? null,
        'ID_EQUIPOS' => $validated['ID_EQUIPOS'] ?? null,
    ]);

    return redirect()->route('sistemasEstado.index')
        ->with('success', 'Estado registrado correctamente.');

    }

    public function edit(SistemasDeEstado $sistemasEstado)
    {
        return view('sistemasEstado.edit', [
            'sistemasEstado' => $sistemasEstado,
            'estadosPermitidos' => $this->estadosPermitidos,
        ]);
    }

    public function update(Request $request, SistemasDeEstado $sistemasEstado)
    {
        $data =$request->validate([
            'ESTADO' => ['required', 'string', Rule::in($this->estadosPermitidos)],
            'DESCRIPCION' => ['nullable', 'string', 'max:255'],
            'ID_EQUIPOS' => ['required', 'string',],

        ]);

        $sistemasEstado->update($data);

        return redirect()
            ->route('sistemasEstado.index')
            ->with('success', 'Estado actualizado correctamente.');
    }

    public function destroy(SistemasDeEstado $sistemasEstado)
    {
        $sistemasEstado->delete();

        return redirect()
            ->route('sistemasEstado.index')
            ->with('success', 'Estado eliminado correctamente.');
    }
}