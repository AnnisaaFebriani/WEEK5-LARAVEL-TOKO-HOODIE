<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HoodieController;

Route::redirect('/', '/hoodies');
Route::resource('hoodies', HoodieController::class)
    ->parameters(['hoodies' => 'hoodie'])
    ->except('show');
Route::get('hoodies/kelola', [HoodieController::class, 'kelola'])->name('hoodies.kelola');