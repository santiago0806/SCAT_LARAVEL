<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Colaborador;
use App\Models\Proveedores;
use App\Models\Equipos;
use App\Models\Incidencia;
use App\Models\Product;
use App\Models\SistemasDeEstado;
use App\Models\Stock;
use App\Models\Mantenimiento;
use App\Models\LicenciasSoftware;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index()
    {
        $products = Product::with('category')->orderBy('product_id', 'desc')->get();
        $equipos = Equipos::with('colaborador')->orderBy('ID_EQUIPOS', 'desc')->get();
        $colaboradores = Colaborador::orderBy('ID_COLABORADOR', 'desc')->get();
        $incidencias = Incidencia::orderBy('ID_INCIDENCIAS', 'desc')->get();
        $sistemasEstado = SistemasDeEstado::orderBy('ID_SISTEMAS_DE_ESTADO', 'desc')->get();
        $stocks = Stock::with('proveedores')->orderBy('ID_STOCK', 'desc')->get();
        $proveedores = Proveedores::orderBy('ID_PROVEEDORES', 'desc')->get();
        $mantenimientos = Mantenimiento::with('equipo')->orderBy('ID_MANTENIMIENTO', 'desc')->get();
        $licencias = LicenciasSoftware::with(['equipo', 'colaborador'])->orderBy('ID_LICENCIA', 'desc')->get();

    


        return view('products.index', compact(
            'products',
            'equipos',
            'colaboradores',
            'incidencias',
            'sistemasEstado',
            'stocks',
            'proveedores',
            'licencias',
            'mantenimientos'
        ));
    }

    public function create()
    {
        $categories = Category::orderBy('name')->get();
        return view('products.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'category_id' => ['required', 'exists:categories,category_id'],
            'name' => ['required', 'string', 'max:120'],
            'description' => ['nullable', 'string', 'max:255'],
            'price' => ['required', 'numeric', 'min:0', 'max:99999999.99', 'decimal:0,2'],
            'stock' => ['required', 'integer', 'min:0'],
        ]);
        Product::create($data);
        return redirect()->route('products.index')->with('success', 'Producto registrado.');
    }

    public function edit(Product $product)
    {
        $categories = Category::orderBy('name')->get();
        return view('products.edit', compact('product', 'categories'));
    }

    public function update(Request $request, Product $product)
    {
        $data = $request->validate([
            'category_id' => ['required', 'exists:categories,category_id'],
            'name' => ['required', 'string', 'max:120'],
            'description' => ['nullable', 'string', 'max:255'],
            'price' => ['required', 'numeric', 'min:0', 'max:99999999.99', 'decimal:0,2'],
            'stock' => ['required', 'integer', 'min:0'],
        ]);
        $product->update($data);
        return redirect()->route('products.index')->with('success', 'Producto actualizado.');
    }

    public function destroy(Product $product)
    {
        $product->delete();
        return redirect()->route('products.index')->with('success', 'Producto eliminado.');
    }
}