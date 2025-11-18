<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class QuizController extends Controller
{
     private array $quizzes = [
        [
            'id' => 1,
            'title' => 'Quiz z PHP',
            'description' => 'Sprawdź swoją wiedzę z podstaw PHP.',
            'questions' => [
                [
                    'question' => 'Co oznacza skrót PHP?',
                    'answers' => [
                        'Personal Home Page',
                        'PHP Hypertext Preprocessor',
                        'Programming Hypertext Preprocessor',
                        'Precompiled HTML Processor',
                    ],
                    'correct' => 1, // index w tablicy answers
                ],
                [
                    'question' => 'Którym znakiem zaczyna się zmienna w PHP?',
                    'answers' => [
                        '#',
                        '$',
                        '@',
                        '%',
                    ],
                    'correct' => 1,
                ],
                [
                    'question' => 'Która funkcja wyświetla tekst w PHP?',
                    'answers' => [
                        'echo',
                        'print_text',
                        'console.log',
                        'write()',
                    ],
                    'correct' => 0,
                ],
            ],
        ],
        [
            'id' => 2,
            'title' => 'Quiz z Laravel',
            'description' => 'Podstawy frameworka Laravel.',
            'questions' => [
                [
                    'question' => 'Którym poleceniem utworzysz nowy projekt Laravel?',
                    'answers' => [
                        'composer new laravel project',
                        'composer create-project laravel/laravel nazwa',
                        'php artisan make:project',
                        'laravel new project',
                    ],
                    'correct' => 1,
                ],
                [
                    'question' => 'W którym pliku definiuje się trasy webowe w Laravel?',
                    'answers' => [
                        'routes/api.php',
                        'routes/web.php',
                        'app/routes.php',
                        'config/routes.php',
                    ],
                    'correct' => 1,
                ],
                [
                    'question' => 'Jak nazywa się silnik szablonów w Laravel?',
                    'answers' => [
                        'Twig',
                        'Blade',
                        'Smarty',
                        'Mustache',
                    ],
                    'correct' => 1,
                ],
            ],
        ],
    ];

    // Lista quizów
    public function index()
    {
        $quizzes = $this->quizzes;

        return view('quizzes', compact('quizzes'));
    }

    // Strona pojedynczego quizu z pytaniami
    public function show($id)
    {
        // Szukamy quizu po ID
        $quiz = collect($this->quizzes)->firstWhere('id', (int) $id);

        if (!$quiz) {
            abort(404);
        }

        return view('quiz', compact('quiz'));
    }
}
