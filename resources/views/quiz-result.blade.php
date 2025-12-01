<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <title>Wynik quizu</title>
</head>
<body>
    <h1>Wynik quizu: {{ $quiz->quiz_name }}</h1>

    <p>Twój wynik: <strong>{{ $score }} / {{ $max }}</strong></p>

    <a href="{{ route('quizzes.show', $quiz->id) }}">Spróbuj ponownie</a><br>
    <a href="{{ route('quizzes.index') }}">Wróć do listy quizów</a><br>

</body>
</html>
