<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BookController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\LoanController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\DashboardController;

Route::get('/register', [AuthController::class, 'showRegister'])
    ->name('register');
Route::post('/register', [AuthController::class, 'register'])
    ->name('register.store');
Route::get('/login', [AuthController::class, 'showLogin'])
    ->name('login');
Route::post('/login', [AuthController::class, 'login'])
    ->name('login.store');
Route::post('/logout', [AuthController::class, 'logout'])
    ->name('logout');


Route::get('/', function () {
    return view('welcome');
});

Route::resource('books', BookController::class);

Route::middleware('auth')->group(function () {
    Route::resource('books', BookController::class)
        ->except(['destroy']);
    // any other route that changes data goes in here too
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::get('/loans', [LoanController::class, 'index'])->name('loans.index');
    Route::post('/books/{book}/borrow', [LoanController::class, 'store'])->name('loans.store');
    Route::post('/loans/{loan}/return', [LoanController::class, 'return'])->name('loans.return');
});

Route::middleware(['auth', 'admin'])->group(function () {
    Route::delete('/books/{book}', [BookController::class, 'destroy'])
        ->name('books.destroy');
});

Route::middleware(['auth', 'admin'])->get('/dashboard', [DashboardController::class, 'index'])
    ->name('dashboard');
