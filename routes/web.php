<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;

Route::get('/', function () {
    return view('welcome');
});

// Authentication routes (simple, manual implementation)
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);

Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register']);

Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::get('/dashboard', [AuthController::class, 'dashboard'])->middleware('auth')->name('dashboard');

// Tests
use App\Http\Controllers\TestController;
use App\Http\Controllers\TestHistoryController;

Route::get('/tests', [TestController::class, 'index'])->name('tests.index');
Route::get('/tests/{test}', [TestController::class, 'show'])->name('tests.show');
Route::post('/tests/{test}/submit', [TestController::class, 'submit'])->middleware('auth')->name('tests.submit');
Route::get('/test-history', [TestHistoryController::class, 'index'])->middleware('auth')->name('tests.history');

// Admin Routes
Route::prefix('admin')->middleware(['auth', \App\Http\Middleware\AdminMiddleware::class])->group(function () {
    Route::get('/', [\App\Http\Controllers\Admin\DashboardController::class, 'index'])->name('admin.dashboard');
    
    // Test Management
    Route::resource('tests', \App\Http\Controllers\Admin\TestController::class)->names('admin.tests');
    
    // Question Management
    Route::post('tests/{test}/questions', [\App\Http\Controllers\Admin\TestController::class, 'addQuestion'])->name('admin.questions.store');
    Route::put('questions/{question}', [\App\Http\Controllers\Admin\TestController::class, 'updateQuestion'])->name('admin.questions.update');
    Route::delete('questions/{question}', [\App\Http\Controllers\Admin\TestController::class, 'deleteQuestion'])->name('admin.questions.destroy');
    
    // Answer Management
    Route::post('questions/{question}/answers', [\App\Http\Controllers\Admin\TestController::class, 'addAnswer'])->name('admin.answers.store');
    Route::put('answers/{answer}', [\App\Http\Controllers\Admin\TestController::class, 'updateAnswer'])->name('admin.answers.update');
    Route::delete('answers/{answer}', [\App\Http\Controllers\Admin\TestController::class, 'deleteAnswer'])->name('admin.answers.destroy');
});
