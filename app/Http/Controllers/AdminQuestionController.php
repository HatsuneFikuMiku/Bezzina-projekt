<?php

namespace App\Http\Controllers;


use Illuminate\Http\Request;
use App\Models\Quiz;
use App\Models\Question;

class AdminQuestionController extends Controller
{
    // C - dodaj nowe pytanie
    public function create(Quiz $quiz)
    {
        return view('admin.questions.create', compact('quiz'));
    }

    // C - zapis
    public function store(Request $request, Quiz $quiz)
    {
        $data = $request->validate([
            'question' => ['required', 'string'],
            'answers' => ['required', 'array', 'size:4'],
            'answers.*' => ['required', 'string'],
            'correct_answer' => ['required', 'integer', 'between:0,3'],
        ]);

        // możemy tu wskazać na questions bo model Quiz ma HasMany
        $quiz->questions()->create($data);

        return redirect()->route('admin.quizzes.edit', $quiz);
    }

    // D - usuń
    public function destroy(Question $question)
    {
        // to wskazuje dla routera żeby poprawnie przekierował, bo edit dotyczy konkretnego quizu
        $quizId = $question->quiz_id;

        $question->delete();

        return redirect()->route('admin.quizzes.edit', ['quiz' => $quizId]);
    }

    // U - edycja
    public function edit(Question $question)
    {
        return view('admin.questions.edit', compact('question'));
    }

    // U - update
    public function update(Request $request, Question $question)
    {
        $data = $request->validate([
            'question' => ['required', 'string'],
            'answers' => ['required', 'array', 'size:4'],
            'answers.*' => ['required', 'string'],
            'correct_answer' => ['required', 'integer', 'between:0,3'],
        ]);

        $question->update($data);

        return redirect()->route('admin.quizzes.edit', ['quiz' => $question->quiz_id]);
    }
}
