<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CategoriaController;
use App\Http\Controllers\PlatilloController;
use App\Http\Controllers\OrdenController;

Route::get('/menu', [PlatilloController::class, 'menu'])
    ->name('menu');
    
Route::get('/', function () {
    return view('welcome');
});

use App\Models\Orden;

Route::get('/dashboard', function () {
    $pendientes = Orden::where('estado', 'pendiente')->count();
    $preparacion = Orden::where('estado', 'en_preparacion')->count();
    $listas = Orden::where('estado', 'lista')->count();

    return view('dashboard', compact('pendientes', 'preparacion', 'listas'));
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

/* Solo cliente puede crear órdenes */
Route::middleware(['auth', 'role:cliente'])->group(function () {
    Route::get('/ordenes/create', [OrdenController::class, 'create'])->name('ordenes.create');
    Route::post('/ordenes', [OrdenController::class, 'store'])->name('ordenes.store');
});

/* Cliente y cocinero pueden ver órdenes */
Route::middleware('auth')->group(function () {
    Route::get('/ordenes', [OrdenController::class, 'index'])->name('ordenes.index');
    Route::get('/ordenes/{ordene}', [OrdenController::class, 'show'])->name('ordenes.show');
});

/* Solo cocinero administra categorías y platillos */
Route::middleware(['auth', 'role:cocinero'])->group(function () {
    Route::resource('categorias', CategoriaController::class);

    Route::resource('platillos', PlatilloController::class);

    Route::put('/platillos/{platillo}/disponibilidad', [PlatilloController::class, 'cambiarDisponibilidad'])
        ->name('platillos.disponibilidad');

    Route::put('/ordenes/{orden}/estado', [OrdenController::class, 'cambiarEstado'])
        ->name('ordenes.estado');
});

require __DIR__.'/auth.php';