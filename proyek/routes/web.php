<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\TaskController;
use App\Http\Controllers\Auth\LoginController;

// Route::get('/', function () {
//     return view('welcome');
// });

// Route::get('register', [RegisterController::class, 'showRegistrationForm'])->name('register');
// Route::post('register', [RegisterController::class, 'register']);
// Route::get('/home', function () {
//     return view('home');
// })->name('home');

// Route::get('login', [LoginController::class, 'showLoginForm'])->name('login');
// Route::post('login', [LoginController::class, 'login'])->name('login.post');
// Route::post('logout', [LoginController::class, 'logout'])->name('logout');

// Route::get('/home', function () {
//     return redirect()->route('tasks.index');
// })->name('home');

// Route::middleware(['auth'])->group(function () {
//     Route::resource('tasks', TaskController::class);
// });

// Route::resource('tasks', TaskController::class)->middleware('auth');



Route::get('/', function () {
    return view('welcome');
});

Route::get('register', [RegisterController::class, 'showRegistrationForm'])->name('register');
Route::post('register', [RegisterController::class, 'register']);

Route::get('login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('login', [LoginController::class, 'login'])->name('login.post');
Route::post('logout', [LoginController::class, 'logout'])->name('logout');

Route::get('/home', function () {
    return redirect()->route('tasks.index');
})->name('home');

Route::middleware(['auth'])->group(function () {
    Route::resource('tasks', TaskController::class);
});

// Jika ingin memastikan bahwa setelah logout pengguna diarahkan ke halaman login:
Route::get('logout', function () {
    Auth::logout();
    return redirect()->route('login');
})->name('logout');

