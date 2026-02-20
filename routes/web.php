<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MessageController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\DraftController;
use App\Http\Controllers\FolderController; // ⬅️ NUEVO

// Ir directo al login (sin vista welcome)
Route::redirect('/', '/login');

// Rutas protegidas (correo, dashboard, borradores y carpetas)
Route::middleware(['auth', 'verified'])
    ->scopeBindings()
    ->group(function () {
        // Dashboard → bandeja de entrada
        Route::get('/dashboard', fn() => redirect()->route('mail.index', ['folder' => 'inbox']))
            ->name('dashboard');

        // Correo interno
        Route::get('/mail/{folder?}', [MessageController::class, 'index'])->name('mail.index');
        Route::get('/compose', [MessageController::class, 'create'])->name('mail.create');
        Route::post('/compose', [MessageController::class, 'store'])->name('mail.store');

        Route::get('/message/{message}', [MessageController::class, 'show'])->name('mail.show');
        Route::post('/message/{message}/archive', [MessageController::class, 'archive'])->name('mail.archive');
        Route::post('/message/{message}/unarchive', [MessageController::class, 'unarchive'])->name('mail.unarchive');

        // Descarga de adjuntos de mensajes
        Route::get(
            '/message/{message}/attachment/{attachment}',
            [MessageController::class, 'downloadAttachment']
        )->name('mail.attachment.download');

        // Borradores
        Route::get('/drafts', [DraftController::class, 'index'])->name('drafts.index');
        Route::post('/drafts', [DraftController::class, 'store'])->name('drafts.store');
        Route::get('/drafts/{draft}/edit', [DraftController::class, 'edit'])->name('drafts.edit');
        Route::put('/drafts/{draft}', [DraftController::class, 'update'])->name('drafts.update');
        Route::post('/drafts/{draft}/send', [DraftController::class, 'send'])->name('drafts.send');
        Route::delete('/drafts/{draft}', [DraftController::class, 'destroy'])->name('drafts.destroy');

        // Descargar adjunto de borrador
        Route::get(
            '/drafts/{draft}/attachment/{attachment}',
            [DraftController::class, 'downloadAttachment']
        )->name('drafts.attachment.download');

        // ==============================
        //        Carpetas personalizadas
        // ==============================
        Route::get('/folders', [FolderController::class, 'index'])->name('folders.index'); // primero la ruta estática
        Route::post('/folders', [FolderController::class, 'store'])->name('folders.store');
        Route::put('/folders/{folder}', [FolderController::class, 'update'])->name('folders.update');
        Route::delete('/folders/{folder}', [FolderController::class, 'destroy'])->name('folders.destroy');
        Route::get('/folders/{folder}', [FolderController::class, 'show'])->name('folders.show');

        // Mover / quitar mensaje de carpeta
        Route::post('/message/{message}/move', [MessageController::class, 'moveToFolder'])->name('mail.move');
        Route::post('/message/{message}/remove-folder', [MessageController::class, 'removeFromFolder'])->name('mail.removeFolder');

        // ==============================
        //            Secciones
        // ==============================
        Route::get('/sistemas', fn () => view('sections.sistemas'))->name('sec.sistemas');
        Route::get('/redes', fn () => view('sections.redes'))->name('sec.redes');
        Route::get('/soporte-tecnico', fn () => view('sections.soporte'))->name('sec.soporte');
        Route::get('/pool-general', fn () => view('sections.pool'))->name('sec.pool');
        Route::get('/manual-usuario', fn () => view('sections.manual'))->name('sec.manual');
    });

// Perfil (solo requiere autenticación)
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
