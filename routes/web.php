<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\BeastController;
use App\Http\Controllers\CageController;
use App\Http\Controllers\ZooController;
use Illuminate\Support\Facades\Route;

Route::prefix('login')->group(static function () {
    Route::get('/', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/', [AuthController::class, 'login']);
});
Route::get('logout', [AuthController::class, 'logout'])->name('logout');

Route::get('/', [ZooController::class, 'index'])->name('index');

Route::middleware('auth')->group(static function () {
    Route::prefix('cage')->name('cage.')->group(static function () {
         Route::get('/{cage?}', [CageController::class, 'showForm'])->name('form');
         Route::post('/', [CageController::class, 'create'])->name('create');
         Route::post('/{cage}/update', [CageController::class, 'update'])->name('update');
         Route::get('/{cage}/delete', [CageController::class, 'delete'])->name('delete');
    });
    Route::prefix('beast')->name('beast.')->group(static function () {
        Route::get('/{beast?}', [BeastController::class, 'showForm'])->name('form');
        Route::post('/', [BeastController::class, 'create'])->name('create');
        Route::post('/{beast}/update', [BeastController::class, 'update'])->name('update');
        Route::get('/{beast}/delete', [BeastController::class, 'delete'])->name('delete');
    });
});
