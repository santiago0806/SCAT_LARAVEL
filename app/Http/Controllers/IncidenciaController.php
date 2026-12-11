<?php

namespace App\Http\Controllers;

use App\Models\Colaborador;
use App\Models\Equipos;
use App\Models\Incidencia;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class IncidenciaController extends Controller
{
    private array $prioridades = ['ALTA', 'MEDIA', 'BAJA'];
    private array $estados = ['ABIERTA', 'EN_PROCESO', 'RESUELTA', 'CERRADA'];

    public function index()
    {
        $incidencias = Incidencia::orderBy('ID_INCIDENCIAS', 'asc')->get();

        return view('incidencias.index', compact('incidencias'));
    }

    public function create()
    {
        $colaboradores = Colaborador::all();
        $equipos = Equipos::all();

        return view('incidencias.create', compact('colaboradores', 'equipos'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'ID_COLABORADOR' => ['nullable', 'integer'],
            'ID_EQUIPO' => ['nullable', 'integer'],
            'DESCRIPCION' => ['nullable', 'string', 'max:100'],
            'FALLA' => ['nullable', 'string', 'max:100'],
            'FECHA' => ['required', 'string', 'max:100'],
            'FECHA_SOLUCION' => ['nullable', 'string', 'max:100'],
            'SOLUCION' => ['nullable', 'string', 'max:100'],
            'PRIORIDAD' => ['nullable', Rule::in($this->prioridades)],
            'ESTADO' => ['nullable', Rule::in($this->estados)],
        ]);

        Incidencia::create($data);

        return redirect()->route('incidencias.index')->with('success', 'Incidencia registrada.');
    }

    public function edit(Incidencia $incidencia)
    {
        $colaboradores = Colaborador::all();
        $equipos = Equipos::all();

        return view('incidencias.edit', compact('incidencia', 'colaboradores', 'equipos'));
    }

    public function update(Request $request, Incidencia $incidencia)
    {
        $data = $request->validate([
            'ID_COLABORADOR' => ['nullable', 'integer'],
            'ID_EQUIPO' => ['nullable', 'integer'],
            'DESCRIPCION' => ['nullable', 'string', 'max:100'],
            'FALLA' => ['nullable', 'string', 'max:100'],
            'FECHA' => ['required', 'string', 'max:100'],
            'FECHA_SOLUCION' => ['nullable', 'string', 'max:100'],
            'SOLUCION' => ['nullable', 'string', 'max:100'],
            'PRIORIDAD' => ['nullable', Rule::in($this->prioridades)],
            'ESTADO' => ['nullable', Rule::in($this->estados)],
        ]);

        $incidencia->update($data);

        return redirect()->route('incidencias.index')->with('success', 'Incidencia actualizada.');
    }

    public function destroy(Incidencia $incidencia)
    {
        $incidencia->delete();

        return redirect()->route('incidencias.index')->with('success', 'Incidencia eliminada.');
    }
}