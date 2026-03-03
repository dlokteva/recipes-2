<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\RecipeController;
use App\Http\Controllers\UserController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/


Route::redirect('/', '/recipes');
Route::get('/register', [UserController::class, 'showRegisterForm'])->name('registerForm')->middleware('guest');
Route::post('/register', [UserController::class, 'register'])->name('register')->middleware('guest');

Route::get('/login', [UserController::class, 'showLoginForm'])->name('login')->middleware('guest');

Route::post('/login', [UserController::class, 'login'])->name('login.perform')->middleware('guest');

Route::get('/login-form', function () {
    return redirect()->route('login');
})->name('loginForm')->middleware('guest');


Route::post('/logout', [UserController::class, 'logout'])->name('logout')->middleware('auth');

Route::get('/recipes', [RecipeController::class, 'index'])->name('recipes.index');

Route::middleware('auth')->group(function () {

Route::get('/recipes/create', [RecipeController::class, 'create'])->name('recipes.create');
Route::post('/recipes', [RecipeController::class, 'store'])->name('recipes.store');
Route::get('/recipes/{recipe}/edit', [RecipeController::class, 'edit'])->name('recipes.edit');
Route::put('/recipes/{recipe}', [RecipeController::class, 'update'])->name('recipes.update');
Route::delete('/recipes/{recipe}', [RecipeController::class, 'destroy'])->name('recipes.destroy');
});

Route::get('/recipes/{recipe}', [RecipeController::class, 'show'])->name('recipes.show');


Route::get('/profile/{user}', [UserController::class, 'index'])->name('profiles.index');

Route::middleware('auth')->group(function () {
Route::get('/profile/{user}/edit', [UserController::class, 'edit'])->name('profiles.edit');
Route::put('/profile/{user}', [UserController::class, 'update'])->name('profiles.update');
});