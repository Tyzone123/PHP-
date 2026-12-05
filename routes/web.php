<?php

use App\Http\Controllers\DisplayHelloWorld;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\WelcomeController;
use Illuminate\Support\Facades\Route;

Route::get('/', [WelcomeController::class, 'index']);

// Connect to your controller (accessible at http://myblog.test)
Route::get('/helloworld', [DisplayHelloWorld::class, 'index'])->name('helloworld.index');

// Optional: Keep this ONLY if you specifically must visit http://myblog.test
Route::get('/public/helloworld', [DisplayHelloWorld::class, 'index']);

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
