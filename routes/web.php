<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use App\Http\Controllers\AlatOlahragaController;

Route::get('/', function () {
    return redirect()->route('alat-olahraga.index');
});

Route::get('/alat-olahraga', [AlatOlahragaController::class, 'index'])
    ->name('alat-olahraga.index');

Route::get('/alat-olahraga/create', [AlatOlahragaController::class, 'create'])
    ->name('alat-olahraga.create');

Route::post('/alat-olahraga', [AlatOlahragaController::class, 'store'])
    ->name('alat-olahraga.store');

Route::get('/alat-olahraga/{alat}/edit', [AlatOlahragaController::class, 'edit'])
    ->name('alat-olahraga.edit');

Route::put('/alat-olahraga/{alat}', [AlatOlahragaController::class, 'update'])
    ->name('alat-olahraga.update');

Route::delete('/alat-olahraga/{alat}', [AlatOlahragaController::class, 'destroy'])
    ->name('alat-olahraga.destroy');

Route::post('/logout', function (Request $request) {
    Auth::logout();
    $request->session()->invalidate();
    $request->session()->regenerateToken();

    return Route::has('login')
        ? redirect()->route('login')
        : redirect('/');
    })->name('logout');
    Route::get('/api/alat-olahraga', function () {
    return \App\Models\AlatOlahraga::all();
});
