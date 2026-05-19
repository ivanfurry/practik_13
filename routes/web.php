<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TaskController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

// Единый маршрут для проверки и навигации
Route::get('/verify', function () {
    return view('verify');
})->name('verify');

// === Задание 1 ===
Route::get('/task1/source', [TaskController::class, 'task1Source'])->name('task1.source');
Route::get('/task1/target', [TaskController::class, 'task1Target'])->name('task1.target');

// === Задание 2 ===
Route::get('/task2/form', [TaskController::class, 'task2Form'])->name('task2.form');
Route::post('/task2/submit', [TaskController::class, 'task2Submit'])->name('task2.submit');
Route::get('/task2/success', [TaskController::class, 'task2Success'])->name('task2.success');

// === Задание 3 и 4 ===
Route::get('/task3/users', [TaskController::class, 'task3Index'])->name('task3.index');
Route::get('/task3/create', [TaskController::class, 'task3Create'])->name('task3.create');
Route::post('/task3/store', [TaskController::class, 'task3Store'])->name('task3.store');

// === Задание 5 ===
Route::get('/task5/source', [TaskController::class, 'task5Source'])->name('task5.source');
Route::get('/task5/target', [TaskController::class, 'task5Target'])->name('task5.target');

// === Задание 6 ===
Route::get('/task6/source', [TaskController::class, 'task6Source'])->name('task6.source');
Route::get('/task6/target/{id}', [TaskController::class, 'task6Target'])->name('task6.target');