<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Quiz</title>
</head>
<body>
    <h1>Edit</h1>

    <h2>{{ $quiz['quiz_name'] }}</h2>
    <p>{{ $quiz['desc'] }}</p>

    @foreach ($quiz->questions as $question)
        <li>
            <p><strong>{{ $question->question }}</strong></p>

            <ul>
                @foreach ($question->answers as $i => $answer)
                    <li>{{ $i }}: {{ $answer }}</li>
                @endforeach
            </ul>
            <a href="{{ route('admin.questions.edit', $question) }}">Edytuj pytanie</a>

            <form method="POST" action="{{ route('admin.questions.destroy', $question) }}" onsubmit="return confirm('Na pewno usunąć pytanie?')">
                @csrf
                @method('DELETE')
                <button type="submit">Usuń pytanie</button>
            </form>
        </li>

        <br><br>
    @endforeach

    <br><br>

    <a href="{{ route('admin.questions.create', $quiz) }}">Dodaj pytanie</a>

    <br><br>

    <a href="{{ url('/admin') }}">Wróc do panelu admina</a>
</body>
</html>