<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\QuizController;

Route::get('/', function () {
    return view('welcome');
});

//lista quizów
Route::get('/quizzes', [QuizController::class, 'index'])
    ->name('quizzes.index');


//detale quizu
Route::get('/quizzes/{id}', [QuizController::class, 'show'])
    ->name('quizzes.show');

//wynik
Route::post('/quiz/{id}/submit', [QuizController::class, 'submit'])
->name('quiz.submit');