<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\TaskController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    $unfinished = \App\Models\Task::where('user_id', auth()->id())->where('is_done', false)->count();
    $done = \App\Models\Task::where('user_id', auth()->id())->where('is_done', true)->count();

    return view('dashboard', compact('unfinished', 'done'));
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    Route::resource('tasks', TaskController::class)->except('show');
});

require __DIR__ . '/auth.php';
