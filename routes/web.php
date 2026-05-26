<?php

use App\Http\Controllers\ImageUploadController;
use Illuminate\Support\Facades\Route;

Route::get('/', [ImageUploadController::class, 'index'])->name('image.index');
Route::get('/create', [ImageUploadController::class, 'create'])->name('image.create');
Route::post('/store', [ImageUploadController::class, 'store'])->name('image.store');
Route::get('/edit/{id}', [ImageUploadController::class, 'edit'])->name('image.edit');
Route::post('/update/{id}', [ImageUploadController::class, 'update'])->name('image.update');
Route::get('/delete/{id}', [ImageUploadController::class, 'delete'])->name('image.delete');