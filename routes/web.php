<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\WelcomeController;
use App\Http\Controllers\UserController; 
use App\Http\Controllers\ClientController;
use App\Http\Controllers\MembershipController;
use App\Http\Controllers\MovementController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\AsistenciaController;

Route::get('/', function () {
    return redirect('/login');
});



Auth::routes();
// Rutas para el CRUD de usuarios

//Route::get('/home', 'HomeController@index')->name('home');
Route::get('/home', function () {
    return view('admin.home');
})->name('home')->middleware('auth');

Route::middleware(['auth'])->group(function () {
    Route::get('/admin', 'AdminController@index')->name('admin');
    // Otras rutas administrativas
});


Route::post('/logout', 'Auth\LoginController@logout')->name('logout');

Route::middleware(['auth'])->get('/admin', function () {
    return view('admin.dashboard');
});



Route::prefix('user')->name('user.')->group(function() {
    Route::get('/', [UserController::class, 'index'])->name('index')->middleware('auth');
    Route::get('create', [UserController::class, 'create'])->name('create')->middleware('auth');
    Route::get('show/{id}', [UserController::class, 'show'])->name('show')->middleware('auth'); // Ruta ajustada
    Route::post('store', [UserController::class, 'store'])->name('store')->middleware('auth');
    Route::get('edit/{id}', [UserController::class, 'edit'])->name('edit')->middleware('auth');
    Route::put('update/{id}', [UserController::class, 'update'])->name('update')->middleware('auth');
    Route::delete('destroy/{id}', [UserController::class, 'destroy'])->name('destroy')->middleware('auth');
});

Route::middleware('auth')->group(function() {
    // Clients
    Route::prefix('clients')->name('clients.')->group(function() {
        Route::get('/', [ClientController::class, 'index'])->name('index');
        Route::get('create', [ClientController::class, 'create'])->name('create');
        Route::post('store', [ClientController::class, 'store'])->name('store');
        Route::get('show/{client}', [ClientController::class, 'show'])->name('show');
        Route::get('edit/{client}', [ClientController::class, 'edit'])->name('edit');
        Route::put('update/{client}', [ClientController::class, 'update'])->name('update');
        Route::delete('destroy/{client}', [ClientController::class, 'destroy'])->name('destroy');
        
        // Ruta anidada correcta para membresías
        Route::post('{client}/memberships', [MembershipController::class, 'store'])
             ->name('memberships.store');
    });
    
    // Otras rutas de memberships (sin store)
    Route::prefix('memberships')->name('memberships.')->group(function() {
        Route::put('update/{membership}', [MembershipController::class, 'update'])->name('update');
        Route::delete('destroy/{membership}', [MembershipController::class, 'destroy'])->name('destroy');
    });
});
Route::middleware('auth')->group(function() {
    // Productos
    Route::resource('products', ProductController::class)->only([
        'index', 'store'
    ]);
    
    // Movimientos
    Route::post('movements', [MovementController::class, 'store'])
         ->name('movements.store');
    Route::get('movements/{movement}/edit', [MovementController::class, 'edit'])->name('movements.edit');
    Route::put('movements/{movement}', [MovementController::class, 'update'])->name('movements.update');

    Route::get('/reportes/financiero', [ReportController::class, 'financialReport'])
    ->name('reports.financial');



    Route::post('/asistencias/registrar', [AsistenciaController::class, 'registrar'])->name('asistencias.registrar');
    Route::get('/asistencias/{dni}', [AsistenciaController::class, 'mostrar'])
    ->name('asistencias.mostrar');
    Route::post('/asistencias/registrar-desde-index', [AsistenciaController::class, 'registrarDesdeIndex'])->name('asistencias.registrar-desde-index');
    Route::put('/memberships/{membership}', [MembershipController::class, 'update'])
    ->name('memberships.update');
});