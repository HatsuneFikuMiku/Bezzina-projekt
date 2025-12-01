<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Quiz;
use App\Models\Question;

class QuizWithQuestionSeeder extends Seeder
{

    public function run(): void
    {
        //Quizy
        $phpQuiz = Quiz::create([
            'quiz_name' => 'Quiz z PHP',
            'desc' => 'Sprawdź swoją wiedzę z podstaw PHP.',
        ]);

        $laravelQuiz = Quiz::create([
            'quiz_name' => 'Quiz z Laravel',
            'desc' => 'Podstawowe pytania o Laravel.',
        ]);


        //pytania
        //php
        Question::create([
            'quiz_id' => $phpQuiz->id,
            'question' => 'Którym znakiem zaczyna się zmienna w PHP?',
            'answers' => ['#', '$', '@', '&'],
            'correct_answer' => 1,
        ]);

        Question::create([
            'quiz_id' => $phpQuiz->id,
            'question' => 'Która funkcja wyświetla tekst w PHP?',
            'answers' => ['echo', 'print_text', 'console.log', 'System.out.println'],
            'correct_answer' => 0,
        ]);

        
        //laravel
        Question::create([
            'quiz_id' => $laravelQuiz->id,
            'question' => 'W którym pliku definiuje się trasy webowe w Laravel?',
            'answers' => ['routes/api.php', 'routes/web.php', 'app/routes.php', 'config/routes.php'],
            'correct_answer' => 1,
        ]);

        Question::create([
            'quiz_id' => $laravelQuiz->id,
            'question' => 'Jak nazywa się ORM w Laravel?',
            'answers' => ['Doctrine', 'Eloquent', 'Hibernate', 'ActiveRecord'],
            'correct_answer' => 1,
        ]);
    }
}
