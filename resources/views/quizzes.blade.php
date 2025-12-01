<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <title>quiz list</title>
</head>
<body>
    <h1>Lista quizów</h1>

    @if (!empty($quizzes))
        <ul>
            @foreach ($quizzes as $quiz)
                <li>
                    <strong>{{ $quiz['quiz_name'] }}</strong><br>
                    <small>{{ $quiz['desc'] }}</small><br>
                    <a href="{{ route('quizzes.show', $quiz['id']) }}">
                        Przejdź do quizu
                    </a>
                </li>                
            @endforeach
        </ul>
    @else
        <p>Brak quizów do wyświetlenia.</p>
    @endif

    <p>
        <a href="{{ url('/') }}">Wróć na stronę główną</a>
    </p>
</body>
</html>