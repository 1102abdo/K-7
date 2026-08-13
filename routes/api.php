<?php

use App\Http\Controllers\AboutController;
use App\Http\Controllers\CoacheController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProgramController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth:sanctum'])->get('/user', function (Request $request) {
    return $request->user();
});

//  ============   ADMIN ROUTES  ===========
Route::name('admin.')->group(function () {
    // ==========   HOME SECTION ==========
    Route::name('home.')->prefix('home')->group(function () {
        Route::get('/', [HomeController::class, 'index'])->name('index');
        Route::post('/store', [HomeController::class, 'store'])->name('store');
        Route::post('/update', [HomeController::class, 'update'])->name('update');
        Route::delete('/delete/{home}', [HomeController::class, 'destroy'])->name('delete');
    });

        // ==========   ABOUT SECTION ==========

    Route::name('about.')->prefix('about')->group(function () {
        Route::get('/', [AboutController::class, 'index'])->name('index');
        Route::post('/store', [AboutController::class, 'store'])->name('store');
        Route::post('/update', [AboutController::class, 'update'])->name('update');
        Route::delete('/delete/{about}', [AboutController::class, 'destroy'])->name('delete');
    });

        // ==========   COACHE SECTION ==========
    Route::name('coach.')->prefix('coache')->group(function () {
        Route::get('/', [CoacheController::class, 'index'])->name('index');
        Route::post('/store', [CoacheController::class, 'store'])->name('store');
        Route::post('/update', [CoacheController::class, 'update'])->name('update');
        Route::delete('/delete/{coache}', [CoacheController::class, 'destroy'])->name('delete');
    });
        // ==========   PROGRAM SECTION ==========
    Route::name('program.')->prefix('program')->group(function () {
        Route::get('/', [ProgramController::class, 'index'])->name('index');
        Route::post('/store', [ProgramController::class, 'store'])->name('store');
        Route::post('/update', [ProgramController::class, 'update'])->name('update');
        Route::delete('/delete/{program}', [ProgramController::class, 'destroy'])->name('delete');
    });
        // ==========   CONTACTS SECTION ==========
    Route::name('contact.')->prefix('contact')->group(function () {
        Route::get('/', [ContactController::class, 'index'])->name('index');
        Route::post('/store', [ContactController::class, 'store'])->name('store');
        Route::post('/update', [ContactController::class, 'update'])->name('update');
        Route::delete('/delete/{contact}', [ContactController::class, 'destroy'])->name('delete');
    });
});
