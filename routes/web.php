<?php

use App\Http\Controllers\UserController;
use App\Http\Controllers\AdminController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('users', [UserController::class, 'index'])->name('users.index');
Route::get('users/create', [UserController::class, 'add_form'])->name('users.create');
Route::post('user/store', [UserController::class, 'store'])->name('users.store');
Route::post('user/edit', [UserController::class, 'update'])->name('users.update');
Route::delete('user/destroy', [UserController::class, 'remove'])->name('users.destroy');





Route::resource('admin', AdminController::class);

?>