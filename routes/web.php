<?php
use App\Http\Controllers\Auth\NewPasswordController;
use App\Http\Controllers\Auth\PasswordResetLinkController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CapillaController;
use App\Http\Controllers\ParroquiaController;
use App\Http\Controllers\UsuarioFullController;
use App\Http\Controllers\PersonaController;
use App\Http\Controllers\BautizoController;
use App\Http\Controllers\PrimeraComunionController;
use App\Http\Controllers\ConfirmacionController;    
use App\Http\Controllers\BautizoPendienteController;
use App\Http\Controllers\EventoController;
use App\Http\Controllers\NotaController;
use App\Http\Controllers\DocumentoController;
use App\Http\Controllers\MatrimonioController;
use App\Http\Controllers\DocumentosFielController;
use App\Http\Controllers\DashboardController;



Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
Route::middleware(['auth'])->group(function () {

    Route::get('/', function () {
        return redirect()->route('dashboard');
    })->name('/');

    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard')->middleware('auth');


    Route::resource('capillas', CapillaController::class);
    Route::post('/capillas/{capilla}/cambiar-estado', [CapillaController::class, 'cambiarEstado']);

    // PARROQUIAS
    Route::resource('parroquias', ParroquiaController::class);
    Route::post('parroquias/{id}/cambiar-estado', [ParroquiaController::class, 'cambiarEstado'])->name('parroquias.cambiarEstado');
    Route::get('/parroquias/reporte/pdf', [ParroquiaController::class, 'reportePDF'])->name('parroquias.reporte.pdf');
    Route::get('/parroquias/{id}/miembros', [ParroquiaController::class, 'asignarMiembros'])->name('parroquias.asignar.miembros');
    Route::post('/parroquias/{id_par}/miembros/{id_mie}/toggle', [ParroquiaController::class, 'toggleMiembro'])->name('parroquias.toggle.miembro'); 
    Route::post('/parroquias/reporte-pdf', [ParroquiaController::class, 'reportePDF'])->name('parroquias.reportePDF');




    // USUARIOS
    Route::resource('usuarios', UsuarioFullController::class);
    Route::post('usuarios/{id}/cambiar-estado', [UsuarioFullController::class, 'cambiarEstado'])->name('usuarios.cambiarEstado');
    Route::post('/usuarios/reporte-pdf', [UsuarioFullController::class, 'reportePDF'])->name('usuarios.reportePDF');


    // PERSONAS
    Route::resource('personas', PersonaController::class);
    Route::post('personas/{id}/cambiar-estado', [PersonaController::class, 'cambiarEstado'])->name('personas.cambiarEstado');
    Route::post('/personas/reporte-pdf', [PersonaController::class, 'reportePDF'])->name('personas.reportePDF');


    // BAUTIZOS (si ya estás trabajando este módulo)
    Route::resource('bautizos', BautizoController::class)->except(['show']);
    Route::get('/bautizos/{id}/certificado', [BautizoController::class, 'generarCertificado'])->name('bautizos.certificado');
    Route::post('/bautizos/reportePDF', [BautizoController::class, 'reportePDF'])->name('bautizos.reportePDF');
    
    Route::get('/sacerdotes-por-parroquia/{id}', [\App\Http\Controllers\BautizoController::class, 'sacerdotesPorParroquia']);

    // BAUTIZOS PENDIENTES
    Route::resource('bautizo_pendiente', BautizoPendienteController::class)->except(['show']);
    Route::post('/bautizo_pendiente/reportePDF', [BautizoPendienteController::class, 'reportePDF'])->name('bautizos_pendiente.reportePDF');
    Route::get('/sacerdotes-por-parroquia/{id}', [\App\Http\Controllers\BautizoPendienteController::class, 'sacerdotesPorParroquia']);

    //PRIMERA COMUNION
    Route::resource('comuniones', PrimeraComunionController::class);
    Route::get('/comuniones/certificado/{id}', [PrimeraComunionController::class, 'generarCertificado'])->name('comuniones.certificado');
    Route::post('/comuniones/reporte-pdf', [PrimeraComunionController::class, 'reportePDF'])->name('comuniones.reportePDF');

    //CONFIRMACION
    Route::resource('confirmaciones', ConfirmacionController::class);
    Route::get('/confirmaciones/certificado/{id}', [ConfirmacionController::class, 'generarCertificado'])->name('confirmaciones.certificado');
    Route::post('/confirmaciones/reporte-pdf', [ConfirmacionController::class, 'reportePDF'])->name('confirmaciones.reportePDF');



    Route::get('/notas/sacramento/{id}', [NotaController::class, 'porSacramento'])->name('notas.porSacramento');
    Route::get('/notas/create/{id_sacramento}', [NotaController::class, 'create'])->name('notas.create');
    Route::post('/notas', [NotaController::class, 'store'])->name('notas.store');
    Route::get('/notas/{id}/edit', [NotaController::class, 'edit'])->name('notas.edit');
    Route::put('/notas/{id}', [NotaController::class, 'update'])->name('notas.update');
    Route::delete('/notas/{id}', [NotaController::class, 'destroy'])->name('notas.destroy');
    Route::get('/notas/{id}', [NotaController::class, 'verModal'])->name('notas.porSacramento');


    Route::resource('eventos', EventoController::class);
    Route::get('eventos-reporte', [EventoController::class, 'reporte'])->name('eventos.reporte');
    Route::post('eventos-reporte_pdf', [EventoController::class, 'reportePDF'])->name('eventos.reporte_pdf');
    Route::get('/eventos/comprobante/{id}', [EventoController::class, 'verComprobante'])->name('eventos.comprobante');
    Route::get('/comprobante_evento/pdf/{id}', [\App\Http\Controllers\ComprobanteEventoController::class, 'descargarPDF'])->name('comprobantes_evento.descargarPDF');
    Route::get('intenciones', fn() => view('intenciones.index'))->name('intenciones.index'); // ejemplo


    Route::get('documentos', [DocumentoController::class, 'index'])->name('documentos.index');
    Route::get('documentos/sacramento/{id}', [DocumentoController::class, 'porSacramento'])->name('documentos.porSacramento');
    Route::get('documentos/{documento}/edit', [DocumentoController::class, 'edit'])->name('documentos.edit');
    Route::put('documentos/{documento}', [DocumentoController::class, 'update'])->name('documentos.update');
    Route::post('documentos/{id}/cambiar-estado', [DocumentoController::class, 'cambiarEstado'])->name('documentos.cambiarEstado');
    Route::delete('/documentos/{id}/eliminar-archivo', [DocumentoController::class, 'eliminarArchivo'])
    ->name('documentos.eliminarArchivo');

    Route::resource('matrimonios', MatrimonioController::class);
    Route::put('matrimonios/{id}', [MatrimonioController::class, 'update'])->name('matrimonios.update');
    Route::get('/matrimonios/{id}/certificado', [MatrimonioController::class, 'generarCertificado'])->name('matrimonios.certificado');
    Route::post('/matrimonios/reporte-pdf', [MatrimonioController::class, 'reportePDF'])
    ->name('matrimonios.reportePDF');
    Route::get('/matrimonios/{id}/certificado', [MatrimonioController::class, 'generarCertificado'])->name('matrimonios.certificado');

    

    Route::prefix('fiel')->name('fiel.')->middleware(['auth'])->group(function () {
        Route::get('/documentos', [DocumentosFielController::class, 'index'])->name('documentos.index');
        Route::get('/documentos/{tipo}', [DocumentosFielController::class, 'tipo'])->name('documentos.tipo');
        Route::post('/documentos/vincular', [DocumentosFielController::class, 'vincular'])->name('documentos.vincular');
        Route::post('/documentos/{id}/subir', [DocumentosFielController::class, 'subir'])->name('documentos.subir');
        Route::post('/documentos/{id}/actualizar', [DocumentosFielController::class, 'actualizarDocumento'])->name('documentos.actualizar');
        Route::delete('/documentos/{id}/eliminar', [DocumentosFielController::class, 'eliminarArchivo'])->name('documentos.eliminar'); // ✅ esta
    });
    
    Route::get('/backup', [App\Http\Controllers\BackupController::class, 'descargar'])->name('backup.descargar');

    Route::get('/comprobantes', function () {
        return view('comprobantes.index');
    })->name('comprobantes.index');
    Route::get('/parroquia/{id}/encargado', [App\Http\Controllers\ParroquiaController::class, 'obtenerEncargado']);


});
Route::get('/forgot-password', [PasswordResetLinkController::class, 'create'])->middleware('guest')->name('password.request');
Route::post('/forgot-password', [PasswordResetLinkController::class, 'store'])->middleware('guest')->name('password.email');

Route::get('/reset-password/{token}', [NewPasswordController::class, 'create'])->middleware('guest')->name('password.reset');
Route::post('/reset-password', [NewPasswordController::class, 'store'])->middleware('guest')->name('password.update');
