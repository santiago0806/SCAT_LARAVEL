<?php

namespace App\Http\Controllers;

use App\Models\Colaborador;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ColaboradorController extends Controller
{
    public function index()
    {
        $colaboradores = Colaborador::orderBy('ID_COLABORADOR', 'asc')
            ->get();

        return view('colaboradores.index', compact('colaboradores'));
    }

    public function create()
    {
        return view('colaboradores.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'NOMBRE' => ['required', 'string', 'max:50'],
            'APELLIDO' => ['required', 'string', 'max:50'],
            'TELEFONO' => ['nullable', 'string', 'max:50'],
            'CORREO' => ['required', 'email', 'max:100', 'unique:colaborador,CORREO'],
            'CARGO' => ['nullable', 'string', 'max:30'],
            'AREA' => ['nullable', 'string', 'max:80'],
            'ESTADO' => ['required', Rule::in(['ACTIVO', 'INACTIVO'])],
            'FECHA_INGRESO' => ['nullable', 'date'],
        ]);

        Colaborador::create($data);

        return redirect()->route('colaboradores.index')->with('success', 'Colaborador registrado.');
    }

    public function edit(Colaborador $colaboradore)
    {
        return view('colaboradores.edit', ['colaborador' => $colaboradore]);
    }

    public function update(Request $request, Colaborador $colaboradore)
    {
        $data = $request->validate([
            'NOMBRE' => ['required', 'string', 'max:50'],
            'APELLIDO' => ['required', 'string', 'max:50'],
            'TELEFONO' => ['nullable', 'string', 'max:50'],
            'CORREO' => [
                'required',
                'email',
                'max:100',
                Rule::unique('colaborador', 'CORREO')->ignore($colaboradore->ID_COLABORADOR, 'ID_COLABORADOR'),
            ],
            'CARGO' => ['nullable', 'string', 'max:30'],
            'AREA' => ['nullable', 'string', 'max:80'],
            'ESTADO' => ['required', Rule::in(['ACTIVO', 'INACTIVO'])],
            'FECHA_INGRESO' => ['nullable', 'date'],
        ]);

        $colaboradore->update($data);

        return redirect()->route('colaboradores.index')->with('success', 'Colaborador actualizado.');
    }

    public function destroy(Colaborador $colaboradore)
    {
        $colaboradore->delete();

        return redirect()->route('colaboradores.index')->with('success', 'Colaborador eliminado.');
    }
}
