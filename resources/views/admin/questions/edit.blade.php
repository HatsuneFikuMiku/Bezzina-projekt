<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edytuj Pytanie</title>
</head>
<body>
    <h1>Edytuj pytanie</h1>

    <h2>Quiz: {{ $question->quiz->quiz_name }}</h2>

    @if ($errors->any())
        <ul style="color:red;">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    @endif

    <form method="POST" action="{{ route('admin.questions.update', $question) }}">
        @csrf
        @method('PUT')

        <label>
            Treść pytania:
            <input type="text" name="question" value="{{ $question->question }}">
        </label>

        <h3>Odpowiedzi</h3>

        @foreach ($question->answers as $i => $answer)
            <label>
                Odpowiedź {{ $i }}:
                <input type="text" name="answers[{{ $i }}]" value="{{ $answer }}">
            </label><br>
        @endforeach

        <label>
            Poprawna odpowiedź (0–3):
            <input type="number" name="correct_answer" min="0" max="3"
                value="{{ $question->correct_answer }}">
        </label>

        <br><br>
        <button type="submit">Zapisz</button>
    </form>

    <br><br>
    <a href="{{ route('admin.quizzes.edit', $question->quiz_id) }}">Wróć do quizu</a>
</body>
</html>