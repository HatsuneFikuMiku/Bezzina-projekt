<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dodaj pytanie</title>
</head>
<body>
    <h1>Dodaj pytanie</h1>
    <h2>Quiz: {{ $quiz->quiz_name }}</h2>

    @if($errors->any())
        <ul style="color:red">
            @foreach($errors->all() as $oneError)
                <li>{{$oneError}}</li>
            @endforeach
        </ul>
    @endif

    <form method="POST" action="{{ route('admin.questions.store', $quiz) }}">
        @csrf

        <label>
            Treść pytania:
            <input type="text" name="question">
        </label>

        <h3>Odpowiedzi</h3>

        @for ($i = 0; $i < 4; $i++)
            <label>
                Odpowiedź {{ $i }}:
                <input type="text" name="answers[{{ $i }}]">
            </label><br>
        @endfor

        <label>
            Poprawna odpowiedź (0–3):
            <input type="number" name="correct_answer" min="0" max="3">
        </label>

        <br><br>
        <button type="submit">Zapisz</button>
    </form>

    <br><br>
    <a href="{{ route('admin.quizzes.edit', $quiz) }}">Wróć do quizu</a>
</body>
</html>