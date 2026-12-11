<?php

namespace App\Http\Controllers;

use App\Models\Colaborador;
use App\Models\Equipos;
use App\Models\LicenciasSoftware;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class LicenciasSoftwareController extends Controller
{
    public function index()
    {
        $licencias = LicenciasSoftware::with(['equipo', 'colaborador'])
            ->orderBy('ID_LICENCIA', 'desc')
            ->get();

        return view('licencias.index', compact('licencias'));
    }

    public function create()
    {
        $equipos = Equipos::orderBy('ID_EQUIPOS', 'desc')->get();
        $colaboradores = Colaborador::orderBy('NOMBRE')->get();

        return view('licencias.create', compact('equipos', 'colaboradores'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'NOMBRE_SOFTWARE' => ['required', 'string', 'max:100'],
            'TIPO_LICENCIA' => ['nullable', 'string', 'max:50'],
            'FECHA_ADQUISICION' => ['nullable', 'date'],
            'FECHA_VENCIMIENTO' => ['nullable', 'date', 'after_or_equal:FECHA_ADQUISICION'],
            'ESTADO' => ['required', Rule::in(['ACTIVA', 'POR_VENCER', 'VENCIDA', 'INACTIVA'])],
            'ID_EQUIPO' => ['nullable', 'integer', 'exists:equipos,ID_EQUIPOS'],
            'ID_COLABORADOR' => ['nullable', 'integer', 'exists:colaborador,ID_COLABORADOR'],
            'OBSERVACIONES' => ['nullable', 'string', 'max:255'],
        ]);

        LicenciasSoftware::create($data);

        return redirect()->route('licencias.index')->with('success', 'Licencia de software registrada.');
    }

    public function edit(LicenciasSoftware $licencia)
    {
        $equipos = Equipos::orderBy('ID_EQUIPOS', 'desc')->get();
        $colaboradores = Colaborador::orderBy('NOMBRE')->get();

        return view('licencias.edit', compact('licencia', 'equipos', 'colaboradores'));
    }

    public function update(Request $request, LicenciasSoftware $licencia)
    {
        $data = $request->validate([
            'NOMBRE_SOFTWARE' => ['required', 'string', 'max:100'],
            'TIPO_LICENCIA' => ['nullable', 'string', 'max:50'],
            'FECHA_ADQUISICION' => ['nullable', 'date'],
            'FECHA_VENCIMIENTO' => ['nullable', 'date', 'after_or_equal:FECHA_ADQUISICION'],
            'ESTADO' => ['required', Rule::in(['ACTIVA', 'POR_VENCER', 'VENCIDA', 'INACTIVA'])],
            'ID_EQUIPO' => ['nullable', 'integer', 'exists:equipos,ID_EQUIPOS'],
            'ID_COLABORADOR' => ['nullable', 'integer', 'exists:colaborador,ID_COLABORADOR'],
            'OBSERVACIONES' => ['nullable', 'string', 'max:255'],
        ]);

        $licencia->update($data);

        return redirect()->route('licencias.index')->with('success', 'Licencia de software actualizada.');
    }

    public function destroy(LicenciasSoftware $licencia)
    {
        $licencia->delete();

        return redirect()->route('licencias.index')->with('success', 'Licencia de software eliminada.');
    }
}