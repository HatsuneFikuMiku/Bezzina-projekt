<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <title>{{ $quiz['title'] }}</title>
</head>
<body>
    <h1>{{ $quiz['title'] }}</h1>
    <p>{{ $quiz['description'] }}</p>

    <h2>Pytania</h2>

    @if (!empty($quiz['questions']))
        <ol>
            @foreach ($quiz['questions'] as $index => $question)
                <li>
                    <p><strong>{{ $question['question'] }}</strong></p>

                    <ul>
                        @foreach ($question['answers'] as $answerIndex => $answer)
                            <li>
                                {{ $answer }}
                                {{-- Na razie tylko wyświetlamy odpowiedzi.
                                     Jak będziesz chciał, możemy dodać formularz, sprawdzanie odpowiedzi itd. --}}
                            </li>
                        @endforeach
                    </ul>
                </li>
            @endforeach
        </ol>
    @else
        <p>Brak pytań w tym quizie.</p>
    @endif

    <p>
        <a href="{{ route('quizzes.index') }}">← Wróć do listy quizów</a><br>
        <a href="{{ url('/') }}">Wróć na stronę główną</a>
    </p>
</body>
</html>
