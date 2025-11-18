<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\QuizController;

Route::get('/', function () {
    return view('welcome');
});

// Lista quizów
Route::get('/quizzes', [QuizController::class, 'index'])
    ->name('quizzes.index');

// Szczegóły pytania
Route::get('/quizzes/{id}', [QuizController::class, 'show'])
    ->name('quizzes.show');