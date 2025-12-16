<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\QuizController;
use App\Http\Controllers\AdminPanelController;
use App\Http\Controllers\AdminQuestionController;
use App\Http\Middleware\AdminAuthorization;

Route::get('/', function () {
    return view('welcome');
});

// lista quizów
Route::get('/quizzes', [QuizController::class, 'index'])
    ->name('quizzes.index');


// detale quizu
Route::get('/quizzes/{id}', [QuizController::class, 'show'])
    ->name('quizzes.show');

//wynik
Route::post('/quiz/{id}/submit', [QuizController::class, 'submit'])
->name('quiz.submit');

// admin 

// login
Route::get('/admin/login', [AdminPanelController::class, 'loginForm'])
    ->name('admin.login');

Route::post('admin/login', [AdminPanelController::class, 'login']);

Route::post('admin/logout', [AdminPanelController::class, 'logout'])
    ->name('admin.logout');

Route::middleware('admin')->group(function () {
    //quizzes
    Route::get('/admin', [AdminPanelController::class, 'index'])
        ->name('admin.index');
    

    Route::get('/admin/quizzes/create', [AdminPanelController::class, 'create'])
        ->name('admin.quizzes.create');

    Route::post('admin/quizzes', [AdminPanelController::class, 'store'])
        ->name('admin.quizzes.store');


    Route::get('/admin/quizzes/{quiz}/edit', [AdminPanelController::class, 'edit'])
        ->name('admin.quizzes.edit');


    Route::delete('admin/quizzes/{quiz}', [AdminPanelController::class, 'destroy'])
        ->name('admin.quizzes.destroy');

    //questions
    Route::get('/admin/quizzes/{quiz}/questions/create', [AdminQuestionController::class, 'create'])
        ->name('admin.questions.create');
    
    Route::post('/admin/quizzes/{quiz}/questions', [AdminQuestionController::class, 'store'])
        ->name('admin.questions.store');

    // te mają /questions bo bezpośrednio ich dotycza, te wyżej są z edita od quizzes jeszcze
    
    Route::delete('/admin/questions/{question}', [AdminQuestionController::class, 'destroy'])
        ->name('admin.questions.destroy');

    Route::get('/admin/questions/{question}/edit', [AdminQuestionController::class, 'edit'])
        ->name('admin.questions.edit');

    Route::put('/admin/questions/{question}', [AdminQuestionController::class, 'update'])
        ->name('admin.questions.update');

    
});

