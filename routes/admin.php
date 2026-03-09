<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\QuizController;
use App\Http\Controllers\Admin\QuestionController;



Route::get('/quizzes', [QuizController::class, 'index'])->name('quiz.index');

Route::get('/quizzes/create', [QuizController::class, 'create'])->name('quiz.create');

Route::post('/quizzes', [QuizController::class, 'store'])->name('quiz.store');

Route::get('/quizzes/{id}/edit', [QuizController::class, 'edit'])->name('quiz.edit');

Route::put('/quizzes/{id}', [QuizController::class, 'update'])->name('quiz.update');

Route::delete('/quizzes/{id}', [QuizController::class, 'destroy'])->name('quiz.destroy');

Route::get('/questions', [QuestionController::class, 'index'])->name('question.index');

Route::get('/questions/create/{quiz}', [QuestionController::class, 'create'])
  ->name('question.create');

Route::post('/questions/store/{quiz}', [QuestionController::class, 'store'])
  ->name('question.store');

Route::get('/questions/{id}/edit', [QuestionController::class, 'edit'])
  ->name('question.edit');

Route::put('/questions/{id}', [QuestionController::class, 'update'])
  ->name('question.update');

Route::delete('/questions/{id}', [QuestionController::class, 'destroy'])
  ->name('question.destroy');