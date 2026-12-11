<?php

namespace App\Http\Controllers;

use App\Models\Proveedores;
use App\Models\Stock;
use Illuminate\Http\Request;

class StockController extends Controller
{
    public function index()
    {
        $stocks = Stock::with('proveedores')
            ->orderBy('ID_STOCK', 'desc')
            ->get();

        return view('stock.index', compact('stocks'));
    }

    public function create()
    {
        $proveedores = Proveedores::orderBy('NOMBRE')->get();
        return view('stock.create', compact('proveedores'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'ID_PROVEEDORES' => ['nullable', 'integer', 'exists:proveedores,ID_PROVEEDORES'],
            'EQUIPO' => ['nullable', 'string', 'max:50'],
            'SERIAL_MODELO' => ['nullable', 'string', 'max:50'],
            'DESCRIPCION_DE_EQUIPO' => ['nullable', 'string', 'max:100'],
            'CANTIDAD' => ['nullable', 'string', 'max:50'],
        ]);

        Stock::create($data);
        return redirect()->route('stock.index')->with('success', 'Registro de stock creado.');
    }

    public function edit(Stock $stock)
    {
        $proveedores = Proveedores::orderBy('NOMBRE')->get();
        return view('stock.edit', compact('stock', 'proveedores'));
    }

    public function update(Request $request, Stock $stock)
    {
        $data = $request->validate([
            'ID_PROVEEDORES' => ['nullable', 'integer', 'exists:proveedores,ID_PROVEEDORES'],
            'EQUIPO' => ['nullable', 'string', 'max:50'],
            'SERIAL_MODELO' => ['nullable', 'string', 'max:50'],
            'DESCRIPCION_DE_EQUIPO' => ['nullable', 'string', 'max:100'],
            'CANTIDAD' => ['nullable', 'string', 'max:50'],
        ]);

        $stock->update($data);
        return redirect()->route('stock.index')->with('success', 'Registro de stock actualizado.');
    }

    public function destroy(Stock $stock)
    {
        $stock->delete();
        return redirect()->route('stock.index')->with('success', 'Registro de stock eliminado.');
    }
}