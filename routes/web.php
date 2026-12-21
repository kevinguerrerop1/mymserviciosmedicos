<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\Auth\MfaController;
use App\Http\Controllers\ExamenController;
use App\Http\Controllers\LaboratorioController;
use App\Http\Controllers\TipoExamenController;
use App\Http\Controllers\ComentarioExamenController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\MedicoController;
use App\Http\Controllers\ReporteController;
use App\Http\Controllers\FirmaController;
use App\Http\Controllers\DashboardController;

$rutasIntranet = function () {

    Auth::routes(['register' => false]);

    // Rutas de Verificación 2FA / OTP
    Route::get('/verificacion-2fa', [MfaController::class, 'showForm'])->name('mfa.form');
    Route::post('/verificacion-2fa', [MfaController::class, 'verify'])->name('mfa.verify');
    Route::post('/verificacion-2fa/enviar-correo', [MfaController::class, 'sendEmailFallback'])->name('mfa.fallback');
    Route::post('/perfil/2fa/reset', [UserController::class, 'resetMfaApp'])->name('mfa.reset');
    

    Route::middleware(['auth'])->group(function () {
        if (app()->environment('production')) {
            Route::get('/', function () {
                return redirect()->route('examenes.index');
            });
        }

        Route::get('/home', function () {
            return redirect()->route('examenes.index');
        })->name('home');

        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
        Route::get('/generador-firma', [FirmaController::class, 'index'])->name('herramientas.firma');

        // Perfil del usuario autenticado
        Route::put('/perfil/mfa', [UserController::class, 'updateMfaMethod'])->name('perfil.mfa.update');
        Route::put('/perfil/cambiar-password', [UserController::class, 'updatePassword'])->name('perfil.password.update');

        // Exámenes
        Route::get('/examenes', [ExamenController::class, 'index'])->name('examenes.index');
        Route::post('/examenes', [ExamenController::class, 'store'])->name('examenes.store');
        Route::get('/examenes/{examen}', [ExamenController::class, 'show'])->name('examenes.show');
        Route::put('/examenes/{examen}', [ExamenController::class, 'update'])->name('examenes.update');
        Route::get('/examenes/{examen}/descargar', [ExamenController::class, 'descargarInforme'])->name('examenes.descargar');

        // Mantenedores (Admin)
        Route::middleware(['role:admin'])->group(function () {
            Route::resource('laboratorios', LaboratorioController::class)->except(['create', 'show', 'edit']);

            Route::get('/tipos-examen', [TipoExamenController::class, 'index'])->name('tipos.index');
            Route::post('/tipos-examen', [TipoExamenController::class, 'store'])->name('tipos.store');

            Route::resource('usuarios', UserController::class);
            Route::patch('/usuarios/{usuario}/toggle-otp', [UserController::class, 'toggleOtp'])->name('usuarios.toggleOtp');

            Route::post('examenes/{examen}/reabrir', [ExamenController::class, 'reabrir'])->name('examenes.reabrir');
            Route::resource('medicos', MedicoController::class)->except(['create', 'edit', 'show']);

            Route::get('reportes', [ReporteController::class, 'index'])->name('reportes.index');
        });

        // Comentarios
        Route::post('/comentarios', [ComentarioExamenController::class, 'store'])->name('comentarios.store');
    });
};

if (app()->environment('production')) {
    Route::domain('intranet.mymserviciosmedicos.cl')->group($rutasIntranet);

    Route::get('/login', function () {
        return redirect()->away('https://intranet.mymserviciosmedicos.cl/login');
    });
} else {
    $rutasIntranet();
}

// Landing Page
Route::get('/', function () {
    return view('welcome');
})->name('landing');

Route::redirect('/landing', '/', 301);
Route::redirect('/mym-curico', '/#nosotros', 301);
Route::redirect('/servicios', '/#servicios', 301);
Route::redirect('/contacto', '/#contacto', 301);
Route::redirect('/sucursales', '/#sucursales', 301);
Route::redirect('/nuestro-equipo', '/#equipo', 301);