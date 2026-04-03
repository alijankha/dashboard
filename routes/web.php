<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\ServiceController;
use App\Http\Controllers\SeoController;
use App\Http\Controllers\LanguageController;
use App\Http\Controllers\CityController;
use App\Http\Controllers\CountryController;
use App\Http\Controllers\SettingController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application.
|
*/

// Dashboard
Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

// Posts CRUD
Route::get('/posts', [PostController::class, 'index'])->name('posts.index');
Route::get('/posts/create', [PostController::class, 'create'])->name('posts.create');
Route::post('/posts', [PostController::class, 'store'])->name('posts.store');
Route::get('/posts/{post}/edit', [PostController::class, 'edit'])->name('posts.edit');
Route::put('/posts/{post}', [PostController::class, 'update'])->name('posts.update');
Route::delete('/posts/{post}', [PostController::class, 'destroy'])->name('posts.destroy');

// Services CRUD
Route::resource('services', ServiceController::class);

// SEO CRUD
Route::resource('seo', SeoController::class);

// Languages CRUD
Route::resource('languages', LanguageController::class);

// Cities CRUD
Route::resource('cities', CityController::class);
// Countries CRUD
Route::resource('countries', CountryController::class);

// Settings CRUD
Route::resource('settings', SettingController::class);

// Optional: Redirect root to dashboard
Route::get('/', function() {
    return redirect()->route('dashboard');
});