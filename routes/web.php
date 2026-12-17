<?php

use App\Http\Controllers\Admin\AreaController;
use App\Http\Controllers\Admin\ExpedienteController;
use App\Http\Controllers\Admin\PrestamoSalidaController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProductoController;
use App\Http\Controllers\Admin\UserController;

// Página inicial
Route::get('/', function () {
    return redirect()->route(
        auth()->check() ? 'dashboard' : 'login'
    );
});

// Autenticación para visitantes
Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'create'])->name('login');
    Route::post('/login', [LoginController::class, 'store'])->middleware('throttle:10,1')->name('login.store');
    Route::get('/registro', [RegisterController::class, 'create'])->name('register');
    Route::post('/registro', [RegisterController::class, 'store'])->middleware('throttle:5,1')->name('register.store');
});

// Todas las rutas siguientes requieren sesión iniciada
Route::middleware('auth')->group(function () {
    Route::post('/logout', [LoginController::class, 'destroy'])->name('logout');
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    // Todos los usuarios autenticados pueden consultar productos
    Route::get('/productos', [ProductoController::class, 'index'])->name('productos.index');
    Route::get('/productos/{producto}', [ProductoController::class, 'show'])->name('productos.show');

    // Solo los administradores pueden modificar
    // Route::middleware('admin')->group(function () {
        Route::get('/producto/create', [ProductoController::class, 'create'])->name('productos.create');           
        Route::post('/productos', [ProductoController::class, 'store'])->name('productos.store');
        Route::get('/productos/{producto}/edit', [ProductoController::class, 'edit'])->name('productos.edit');
        Route::put('/productos/{producto}', [ProductoController::class, 'update'])->name('productos.update');
        Route::delete('/productos/{producto}', [ProductoController::class, 'destroy'])->name('productos.destroy');

        Route::get('/usuarios', [ UserController::class,'index'])->name('usuarios.index');
        Route::patch('/usuarios/{user}/rol', [ UserController::class,'updateRole'])->name('usuarios.role');

        Route::controller(AreaController::class)->group(function() {
            Route::get('/areas', 'index')->name('areas.index');
            Route::get('/areas/create', 'create')->name('areas.crear');
            Route::post('/areas', 'store')->name('areas.guardar');
            Route::get('/areas/{area}', 'show')->name('areas.mostrar');
            Route::get('/areas/{area}/edit', 'edit')->name('areas.editar');
            Route::put('/areas/{area}', 'update')->name('areas.actualizar');
            Route::delete('/areas/{id}/eliminar', 'eliminar')->name('areas.eliminar');
        });

        Route::controller(UserController::class)->group(function() {
            //Route::get('/usuarios', 'index')->name('usuarios.index');
            Route::get('/usuarios/create', 'create')->name('usuarios.crear');
            Route::post('/usuarios', 'store')->name('usuarios.guardar');
            // Route::get('/usuarios/{user}', 'show')->name('usuarios.mostrar');
            Route::get('/usuarios/{user}/edit', 'edit')->name('usuarios.editar');
            Route::put('/usuarios/{user}', 'update')->name('usuarios.actualizar');
            Route::delete('/usuarios/{id}/eliminar', 'eliminar')->name('usuarios.eliminar');
        });

        Route::controller(ExpedienteController::class)->group(function() {
            Route::get('/expedientes', 'index')->name('expedientes.index');
            Route::get('/expedientes/create', 'create')->name('expedientes.crear');
            Route::post('/expedientes', 'store')->name('expedientes.guardar');
            Route::get('/expedientes/{expediente}', 'show')->name('expedientes.mostrar');
            Route::get('/expedientes/{expediente}/edit', 'edit')->name('expedientes.editar');
            Route::put('/expedientes/{expediente}', 'update')->name('expedientes.actualizar');
            Route::delete('/expedientes/{id}/eliminar', 'eliminar')->name('expedientes.eliminar');
        });

        Route::view('/control-expedientes', 'admin.control-expedientes.index')->name('control-expedientes.index');     
        Route::view('/control-expedientes/entrada', 'admin.control-expedientes.entrada')->name('control-expedientes.entrada');
        Route::get('/control-expedientes/salida', [PrestamoSalidaController::class, 'index'])->name('control-expedientes.salida');
        Route::get('/control-expedientes/areas/{area}/solicitantes', [PrestamoSalidaController::class, 'solicitantes'])->name('control-expedientes.salida.solicitantes');

    // });

});
