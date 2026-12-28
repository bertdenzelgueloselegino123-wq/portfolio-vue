<?php

use App\Http\Controllers\ProjectController;
use App\Http\Middleware\EnsureOwner;
use App\Models\Project;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

Route::get('/', function () {
    return Inertia::render('Welcome', [
        'projects' => Project::latest()->get(),
    ]);
})->name('home');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::inertia('dashboard', 'Dashboard')->name('dashboard');
});

require __DIR__.'/settings.php';

Route::middleware(['auth', EnsureOwner::class])->group(function () {
    Route::resource('projects', ProjectController::class)
        ->only(['index', 'store', 'update', 'destroy']);
});