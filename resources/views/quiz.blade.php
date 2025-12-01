<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <title>{{ $quiz['quiz_name'] }}</title>
</head>
<body>
    <h1>{{ $quiz['quiz_name'] }}</h1>
    <p>{{ $quiz['desc'] }}</p>

    @if($errors->any())
        <ul style="color:red">
            @foreach($errors->all() as $oneError)
                <li>{{$oneError}}</li>
            @endforeach
        </ul>
    @endif

    <h2>Pytania</h2>
    <form method="POST" action="{{ route('quiz.submit', $quiz->id) }}">
        @csrf

        <ol>
            @foreach ($quiz->questions as $index => $question)
                <li>
                    <p><strong>{{ $question->question }}</strong></p>

                    <ul>
                        @foreach ($question->answers as $answerIndex => $answer)
                            <li>{{ $answerIndex }}: {{ $answer }}</li>
                        @endforeach
                    </ul>

                    <label>
                        Twoja odpowiedź (0-3):
                        <input type="number"
                            name="answers[{{ $index }}]"
                            min="0"
                            max="3"
                            required
                            value="{{ old("answers.$index") }}">
                    </label>
                </li>
            @endforeach
        </ol>

        <button type="submit">Zatwierdź odpowiedzi</button>
    </form>


    <p>
        <a href="{{ route('quizzes.index') }}">Wróć do listy quizów</a><br>
        <a href="{{ url('/') }}">Wróć na stronę główną</a>
    </p>
</body>
</html>
