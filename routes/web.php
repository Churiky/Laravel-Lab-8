<?php
use App\Http\Controllers\StudentController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
use App\Http\Controllers\QueryExerciseController;

use App\Http\Controllers\ProductController;
Route::get('/', function () {
    return view('welcome');
});
Route::get('/users', [UserController::class, 'index']);
Route::get('/students', [StudentController::class, 'index']);
Route::resource('products', ProductController::class);
Route::get('/eloquent-queries', [QueryExerciseController::class, 'advancedQueries']);
