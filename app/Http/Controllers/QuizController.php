<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Quiz;

class QuizController extends Controller
{

    // Lista quizów
    public function index()
    {
        // select * z quizów
        $quizzes = Quiz::all();

        return view('quizzes', compact('quizzes'));
    }

    // Strona pojedynczego quizu z pytaniami
    public function show($id)
    {
        $quiz = Quiz::with('questions')->findOrFail($id);
        return view('quiz', compact('quiz'));
    }

    public function submit(Request $request, $id)
    {
        $quiz = Quiz::with('questions')->findOrFail($id);

        //liczba całkowita 0-3
        $validated = $request->validate([
            'answers' => ['required', 'array'],
            'answers.*' => ['required', 'integer', 'between:0,3'],
        ], [
            'answers.*.integer' => 'Odpowiedź musi być liczbą całkowitą.',
            'answers.*.between' => 'Odpowiedź musi być liczbą od 0 do 3.',
        ]);

        $userAnswers = $validated['answers'];
        $score = 0;

        foreach ($quiz->questions as $index => $question) {
            if ($userAnswers[$index] == $question->correct_answer) {
                $score++;
            }
        }

        return view('quiz-result', [
            'quiz' => $quiz,
            'score' => $score,
            'max' => count($quiz->questions),
        ]);
    }
}
