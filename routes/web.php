<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TaskController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\RoleController;

Route::get('/', function () {
    return redirect()->route('login');
});

Auth::routes();

Route::middleware(['auth'])->group(function () {
    Route::get('/home', function () {
        return view('home');
    })->name('home');

    Route::resource('tasks', TaskController::class);
    Route::delete('tasks/documents/{id}', [TaskController::class, 'deleteDocument'])->name('tasks.documents.delete');
    
    Route::resource('users', UserController::class);
    Route::resource('roles', RoleController::class);
});

Auth::routes();

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');
