<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Dashboard\CategoriesController;




Route::get('/dashboard', function () {
    return view('layout.dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');


Route::get('/dashboard/categories/trash', [CategoriesController::class, 'trash'])->name('categories.trash');
Route::put('/dashboard/categories/{id}/restore', [CategoriesController::class, 'restore'])->name('categories.restore');
Route::delete('/dashboard/categories/{id}/force-delete', [CategoriesController::class, 'forceDelete'])->name('categories.force-delete');
Route::resource('dashboard/categories', CategoriesController::class);

