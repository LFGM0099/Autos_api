<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AutosController;

Route::get('/autos', [AutosController::class, 'index'])->name('autos.index');

Route::get('/autos/{id}', [AutosController::class, 'show'])->name('autos.show');

Route::get('/autos/{id}/info', [AutosController::class, 'info'])->name('autos.info');

