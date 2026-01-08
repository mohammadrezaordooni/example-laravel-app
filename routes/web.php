<?php

use App\Http\Controllers\Admin\PermissionController;
use App\Http\Controllers\Admin\PostController;
use App\Http\Controllers\Admin\RoleController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\UserRoleController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('admin.dashboard.index');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->prefix('admin')
    ->name('admin.')->group(function () {
        Route::resource('posts', PostController::class)
        ->parameters(['posts'=>'post:slug']);

        Route::resource('permissions',PermissionController::class);
        Route::resource('roles', RoleController::class);

        Route::middleware(['auth', 'permission:user.assign-role'])->prefix('users/{user}')->name('users.roles.')->group(function (){
            Route::get('roles', [UserRoleController::class, 'edit'])
                ->name('edit');

            Route::put('roles', [UserRoleController::class, 'update'])
                ->name('update');
        });
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__ . '/auth.php';
