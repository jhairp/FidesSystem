<?php
use App\Http\Controllers\Auth\NewPasswordController;
use App\Http\Controllers\Auth\PasswordResetLinkController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ParroquiaController;
use App\Http\Controllers\UsuarioFullController;
use App\Http\Controllers\PersonaController;
use App\Http\Controllers\BautizoController;


Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
Route::middleware(['auth'])->group(function () {

    Route::get('/', function () {
        return view('dashboard');
    })->name('/');

    // PARROQUIAS
    Route::resource('parroquias', ParroquiaController::class);
    Route::post('parroquias/{id}/cambiar-estado', [ParroquiaController::class, 'cambiarEstado'])->name('parroquias.cambiarEstado');
    Route::get('/parroquias/reporte/pdf', [ParroquiaController::class, 'reportePDF'])->name('parroquias.reporte.pdf');

    // USUARIOS
    Route::resource('usuarios', UsuarioFullController::class);
    Route::post('usuarios/{id}/cambiar-estado', [UsuarioFullController::class, 'cambiarEstado'])->name('usuarios.cambiarEstado');

    // PERSONAS
    Route::resource('personas', PersonaController::class);
    Route::post('personas/{id}/cambiar-estado', [PersonaController::class, 'cambiarEstado'])->name('personas.cambiarEstado');

    // BAUTIZOS (si ya estás trabajando este módulo)
    Route::resource('bautizos', BautizoController::class);
    Route::get('/bautizos/{id}/certificado', [BautizoController::class, 'generarCertificado'])->name('bautizos.certificado');
});
Route::get('/forgot-password', [PasswordResetLinkController::class, 'create'])->middleware('guest')->name('password.request');
Route::post('/forgot-password', [PasswordResetLinkController::class, 'store'])->middleware('guest')->name('password.email');

Route::get('/reset-password/{token}', [NewPasswordController::class, 'create'])->middleware('guest')->name('password.reset');
Route::post('/reset-password', [NewPasswordController::class, 'store'])->middleware('guest')->name('password.update');
