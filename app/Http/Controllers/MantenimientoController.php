<?php

namespace App\Http\Controllers;

use App\Models\Equipos;
use App\Models\Mantenimiento;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class MantenimientoController extends Controller
{
    public function index()
    {
        $mantenimientos = Mantenimiento::with('equipo')
            ->orderBy('ID_MANTENIMIENTO', 'desc')
            ->get();

        return view('mantenimiento.index', compact('mantenimientos'));
    }

    public function create()
    {
        $equipos = Equipos::orderBy('ID_EQUIPOS', 'desc')->get();

        return view('mantenimiento.create', compact('equipos'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'ID_EQUIPOS' => ['required', 'integer', 'exists:equipos,ID_EQUIPOS'],
            'TIPO' => ['required', Rule::in(['PREVENTIVO', 'CORRECTIVO'])],
            'ESTADO' => ['required', Rule::in(['PROGRAMADO', 'EN_PROCESO', 'COMPLETADO', 'CANCELADO'])],
            'FECHA_MANTENIMIENTO' => ['required', 'date'],
            'PROXIMO_MANTENIMIENTO' => ['nullable', 'date', 'after_or_equal:PROXIMO_MANTENIMIENTO'],
            'OBSERVACIONES' => ['nullable', 'string', 'max:255'],
        ]);

        Mantenimiento::create($data);

        return redirect()->route('mantenimiento.index')->with('success', 'Mantenimiento registrado.');
    }

    public function edit(Mantenimiento $mantenimiento)
    {
        $equipos = Equipos::orderBy('ID_EQUIPOS', 'desc')->get();

        return view('mantenimiento.edit', compact('mantenimiento', 'equipos'));
    }

    public function update(Request $request, Mantenimiento $mantenimiento)
    {
        $data = $request->validate([
            'ID_EQUIPOS' => ['required', 'integer', 'exists:equipos,ID_EQUIPOS'],
            'TIPO' => ['required', Rule::in(['PREVENTIVO', 'CORRECTIVO'])],
            'ESTADO' => ['required', Rule::in(['PROGRAMADO', 'EN_PROCESO', 'COMPLETADO', 'CANCELADO'])],
            'FECHA_MANTENIMIENTO' => ['required', 'date'],
            'PROXIMO_MANTENIMIENTO' => ['nullable', 'date', 'after_or_equal:PROXIMO_MANTENIMIENTO'],
            'OBSERVACIONES' => ['nullable', 'string', 'max:255'],
        ]);

        $mantenimiento->update($data);

        return redirect()->route('mantenimiento.index')->with('success', 'Mantenimiento actualizado.');
    }

    public function destroy(Mantenimiento $mantenimiento)
    {
        $mantenimiento->delete();

        return redirect()->route('mantenimiento.index')->with('success', 'Mantenimiento eliminado.');
    }
}