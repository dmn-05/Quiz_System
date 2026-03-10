<?php

use App\Models\Attempt;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\QuizController;
use App\Http\Controllers\Admin\QuestionController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\AttemptController;



Route::get('/quizzes', [QuizController::class, 'index'])->name('admin.quiz.index');

Route::get('/quizzes/create', [QuizController::class, 'create'])->name('admin.quiz.create');

Route::post('/quizzes', [QuizController::class, 'store'])->name('admin.quiz.store');

Route::get('/quizzes/{id}/edit', [QuizController::class, 'edit'])->name('admin.quiz.edit');

Route::put('/quizzes/{id}', [QuizController::class, 'update'])->name('admin.quiz.update');

Route::delete('/quizzes/{id}', [QuizController::class, 'destroy'])->name('admin.quiz.destroy');

Route::get('/questions', [QuestionController::class, 'index'])->name('admin.question.index');

Route::get('/questions/create/{quiz}', [QuestionController::class, 'create'])
  ->name('admin.question.create');

Route::post('/questions/store/{quiz}', [QuestionController::class, 'store'])
  ->name('admin.question.store');

Route::get('/questions/{id}/edit', [QuestionController::class, 'edit'])
  ->name('admin.question.edit');

Route::put('/questions/{id}', [QuestionController::class, 'update'])
  ->name('admin.question.update');

Route::delete('/questions/{id}', [QuestionController::class, 'destroy'])
  ->name('admin.question.destroy');

Route::get('/attempts', [AttemptController::class, 'index'])
  ->name('admin.attempt.index');

Route::get('/users', [UserController::class, 'index'])
  ->name('admin.user.index');