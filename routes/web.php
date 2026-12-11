<?php

use App\Http\Controllers\ColaboradorController;
use App\Http\Controllers\EquiposController;
use App\Http\Controllers\IncidenciaController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ProveedoresController;
use App\Http\Controllers\SistemasDeEstadoController;
use App\Http\Controllers\StockController;
use App\Http\Controllers\MantenimientoController;
use App\Http\Controllers\LicenciasSoftwareController;
use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

Route::get('/', function () {
    return redirect()->route('products.index');
});

Route::resource('products', ProductController::class)->except(['show']);
Route::resource('colaboradores', ColaboradorController::class)
    ->parameters(['colaboradores' => 'colaboradore'])
    ->except(['show']);
Route::resource('proveedores', ProveedoresController::class)
    ->parameters(['proveedores' => 'proveedore'])
    ->except(['show']);
Route::resource('stock', StockController::class)->except(['show']);
Route::resource('incidencias', IncidenciaController::class)->except(['show']);
Route::resource('sistemasEstado', SistemasDeEstadoController::class)
    ->parameters(['sistemasEstado' => 'sistemasEstado'])
    ->except(['show']);
Route::resource('equipos', EquiposController::class)->except(['show']);
Route::resource('mantenimiento', MantenimientoController::class);
Route::resource('licencias', LicenciasSoftwareController::class);
Route::post('/logout', function (Request $request) {
    Auth::logout();
    $request->session()->invalidate();
    $request->session()->regenerateToken();

    return redirect('/products'); 
})->name('logout');