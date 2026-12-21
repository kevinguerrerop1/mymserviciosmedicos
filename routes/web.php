<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\ExamenController;
use App\Http\Controllers\LaboratorioController;
use App\Http\Controllers\TipoExamenController;
use App\Http\Controllers\ComentarioExamenController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\MedicoController;
use App\Http\Controllers\ReporteController;
use App\Http\Controllers\FirmaController;
use App\Http\Controllers\DashboardController;

/*
|--------------------------------------------------------------------------
| 1. SUBDOMINIO INTRANET (intranet.mymserviciosmedicos.cl)
|--------------------------------------------------------------------------
*/
Route::domain('intranet.mymserviciosmedicos.cl')->group(function () {

    Auth::routes(['register' => false]);

    Route::middleware(['auth'])->group(function () {
        Route::get('/', function () {
            return redirect()->route('examenes.index');
        });

        Route::get('/home', function () {
            return redirect()->route('examenes.index');
        })->name('home');

        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
        Route::get('/generador-firma', [FirmaController::class, 'index'])->name('herramientas.firma');

        // Exámenes
        Route::get('/examenes', [ExamenController::class, 'index'])->name('examenes.index');
        Route::post('/examenes', [ExamenController::class, 'store'])->name('examenes.store');
        Route::get('/examenes/{examen}', [ExamenController::class, 'show'])->name('examenes.show');
        Route::put('/examenes/{examen}', [ExamenController::class, 'update'])->name('examenes.update');
        Route::get('/examenes/{examen}/descargar', [ExamenController::class, 'descargarInforme'])->name('examenes.descargar');

        // Mantenedores (Admin)
        Route::middleware(['role:admin'])->group(function () {
            // Laboratorios
            Route::resource('laboratorios', LaboratorioController::class)->except(['create', 'show', 'edit']);

            // Tipos de Examen
            Route::get('/tipos-examen', [TipoExamenController::class, 'index'])->name('tipos.index');
            Route::post('/tipos-examen', [TipoExamenController::class, 'store'])->name('tipos.store');

            // Usuarios
            Route::resource('usuarios', UserController::class);
            Route::post('examenes/{examen}/reabrir', [ExamenController::class, 'reabrir'])->name('examenes.reabrir');
            Route::resource('medicos', MedicoController::class)->except(['create', 'edit', 'show']);

            // Reportes
            Route::get('reportes', [ReporteController::class, 'index'])->name('reportes.index');

            // Cambio de contraseña
            Route::put('/perfil/cambiar-password', [UserController::class, 'updatePassword'])->name('perfil.password.update');
        });

        // Comentarios
        Route::post('/comentarios', [ComentarioExamenController::class, 'store'])->name('comentarios.store');
    });
});

/*
|--------------------------------------------------------------------------
| 2. DOMINIO PRINCIPAL (mymserviciosmedicos.cl) -> LANDING PAGE
|--------------------------------------------------------------------------
*/
Route::get('/', function () {
    return view('welcome');
})->name('landing');

// Si alguien entra a /landing, lo redirige a la raíz limpia (mymserviciosmedicos.cl)
Route::redirect('/landing', '/', 301);

// Redirecciones 301 de URLs antiguas de WordPress
Route::redirect('/mym-curico', '/#nosotros', 301);
Route::redirect('/servicios', '/#servicios', 301);
Route::redirect('/contacto', '/#contacto', 301);
Route::redirect('/sucursales', '/#sucursales', 301);
Route::redirect('/nuestro-equipo', '/#equipo', 301);

// Si alguien entra a /login desde el dominio principal, lo envía a la intranet
Route::get('/login', function () {
    return redirect()->away('https://intranet.mymserviciosmedicos.cl/login');
});
