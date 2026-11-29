<?php

use App\Http\Controllers\CentroAssistenzaController;
use App\Http\Controllers\MalfunzionamentoController;
use App\Http\Controllers\ProdottoController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;


Route::get('/', function ()
{   if(Auth::check() and Auth::user()->hasRuolo(3)) return redirect()->route('prodotto.index');
    elseif (Auth::check() and Auth::user()->hasRuolo(4)) return redirect()->route('profile.gestione');
    return view('home');})
    ->name('home');


//accessibile a tutti
Route::get('/prodotto/index', [ProdottoController::class, 'index'])->name('prodotto.index');
Route::get('/prodotto/search', [ProdottoController::class, 'search'])->name('prodotto.search');
Route::get('/prodotto/filtro', [ProdottoController::class, 'filtro'])->name('prodotto.filtro');
Route::get('/prodotto/show/{id}', [ProdottoController::class, 'show'])->name('prodotto.show');


//accessibile solo all'admin
Route::middleware('can:isAdmin')->group(function () {
    Route::get('/prodotto/create', [ProdottoController::class, 'create'])->name('prodotto.create');
    Route::post('/prodotto/store', [ProdottoController::class, 'store'])->name('prodotto.store');
    Route::get('/prodotto/edit/{id}', [ProdottoController::class, 'edit'])->name('prodotto.edit');
    Route::put('/prodotto/update/{id}', [ProdottoController::class, 'update'])->name('prodotto.update');
    Route::delete('/prodotto/destroy/{id}', [ProdottoController::class, 'destroy'])->name('prodotto.destroy');

    Route::get('/centro_assistenza/create', [CentroAssistenzaController::class, 'create'])->name('centro_assistenza.create');
    Route::post('centro_assistenza/store', [CentroAssistenzaController::class, 'store'])->name('centro_assistenza.store');
    Route::get('/centro_assistenza/edit/{id}', [CentroAssistenzaController::class, 'edit'])->name('centro_assistenza.edit');
    Route::put('/centro_assistenza/update/{id}', [CentroAssistenzaController::class, 'update'])->name('centro_assistenza.update');
    Route::delete('/centro_assistenza/destroy/{id}', [CentroAssistenzaController::class, 'destroy'])->name('centro_assistenza.destroy');
});


//accessibile solo allo staff
Route::middleware('can:isStaff')->group(function () {
    Route::post('/prodotto/malfunzionamento/store', [MalfunzionamentoController::class, 'store'])->name('malfunzionamento.store');
    Route::put('/prodotto/malfunzionamento/update/{id}', [MalfunzionamentoController::class, 'update'])->name('malfunzionamento.update');
    Route::delete('/prodotto/malfunzionamento/destroy/{id}', [MalfunzionamentoController::class, 'destroy'])->name('malfunzionamento.destroy');
});



//accessibile a guest, tecnico e admin
Route::middleware('can:accessCentriAssistenza')->group(function () {
    Route::get('/centri_assistenza', [CentroAssistenzaController::class, 'index'])->name('centro_assistenza.index');
});


//accessibile solo a tecnico e staff
Route::middleware('can:accessMalfunzionamentoSearch')->group(function () {
    Route::get('/prodotto/malfunzionamento/search', [MalfunzionamentoController::class, 'search'])->name('malfunzionamento.search');
});



Route::get('/dashboard', function () {return view('dashboard');})->middleware(['auth', 'verified'])->name('dashboard');

Route::get('/login-form-fragment', function () {
    return view('auth.login');
})->name('login.form.fragment');


require __DIR__.'/auth.php';
