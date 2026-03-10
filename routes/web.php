<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AccountController;
use App\Http\Controllers\QuizController;
use App\Http\Controllers\AttemptController;
/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('/', function () {
    return view('layouts.app');
});

Route::get('/register', [AccountController::class, 'registerForm']);
Route::post('/register', [AccountController::class, 'register']);

Route::get('/login',[AccountController::class,'loginForm']);
Route::post('/login',[AccountController::class,'login']);

Route::get('/logout',[AccountController::class,'logout']);

Route::get('/quiz',[QuizController::class,'index'])->name('quiz.index');
Route::get('/quiz/{id}',[QuizController::class,'show'])->name('quiz.show');

Route::post('/quiz/{id}/submit',[QuizController::class,'submit'])->name('quiz.submit');

Route::get('/result/{id}',[AttemptController::class,'result'])->name('attempt.result');

Route::prefix('admin')
    ->middleware('web')
    ->group(base_path('routes/admin.php'));