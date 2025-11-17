<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return ['Laravel' => app()->version()];
});

Route::get('/favorite', function () {
    return view('favorite');
});

Route::get('/menu', function () {
    return view('menu');
});

Route::get('/content', function () {
    return view('content');
});


Route::get('/settings', function () {
    return view('settings');
});

// PORTUGUES -------------------------------------------------------------------

Route::get('/portuguese', function () {
    return view('portuguese');
});

Route::get('/portuguese1', function () {
    return view('portuguese1');
});

Route::get('/portuguese2', function () {
    return view('portuguese2');
});

Route::get('/portuguese3', function () {
    return view('portuguese3');
});

// HISTORIA -------------------------------------------------------------------

Route::get('/history', function () {
    return view('history');
});

Route::get('/history1', function () {
    return view('history1');
});

Route::get('/history2', function () {
    return view('history2');
});
    
Route::get('/history3', function () {
    return view('history3');
});

// GEOGRAFIA -------------------------------------------------------------------

Route::get('/geograph', function () {
    return view('geograph');
});

Route::get('/geograph1', function () {
    return view('geograph1');
});

Route::get('/geograph2', function () {
    return view('geograph2');
});

Route::get('/geograph3', function () {
    return view('geograph3');
});

Route::get('/geograph4', function () {
    return view('geograph4');
});

Route::get('/geograph5', function () {
    return view('geograph5');
});

Route::get('/geograph6', function () {
    return view('geograph6');
});

Route::get('/geograph7', function () {
    return view('geograph7');
});

Route::get('/geograph8', function () {
    return view('geograph8');
});

// BIOLOGIA -------------------------------------------------------------------

Route::get('/biology', function () {
    return view('biology');
});

Route::get('/biology1', function () {
    return view('biology1');
});

Route::get('/biology2', function () {
    return view('biology2');
});

Route::get('/biology3', function () {
    return view('biology3');
});

// MATEMATICA -------------------------------------------------------------------

Route::get('/mathematics', function () {
    return view('mathematics');
});

Route::get('/mathematics1', function () {
    return view('mathematics1');
});

Route::get('/mathematics2', function () {
    return view('mathematics2');
});

Route::get('/mathematics3', function () {
    return view('mathematics3');
});

Route::get('/mathematics4', function () {
    return view('mathematics4');
});

Route::get('/mathematics5', function () {
    return view('mathematics5');
});

Route::get('/mathematics6', function () {
    return view('mathematics6');
});

// FISICA -------------------------------------------------------------------

Route::get('/physical', function () {
    return view('physical');
});

Route::get('/physical1', function () {
    return view('physical1');
});

Route::get('/physical2', function () {
    return view('physical2');
});

Route::get('/physical3', function () {
    return view('physical3');
});

Route::get('/physical4', function () {
    return view('physical4');
});

Route::get('/physical5', function () {
    return view('physical5');
});

Route::get('/physical6', function () {
    return view('physical6');
});

Route::get('/physical7', function () {
    return view('physical7');
});

Route::get('/physical8', function () {
    return view('physical8');
});

Route::get('/physical9', function () {
    return view('physical9');
});

Route::get('/physical10', function () {
    return view('physical10');
});

Route::get('/physical11', function () {
    return view('physical11');
});

// QUIMICA -------------------------------------------------------------------

Route::get('/chemical', function () {
    return view('chemical');
});

Route::get('/chemical1', function () {
    return view('chemical1');
});

Route::get('/chemical2', function () {
    return view('chemical2');
});

Route::get('/chemical3', function () {
    return view('chemical3');
});

Route::get('/welcome', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
