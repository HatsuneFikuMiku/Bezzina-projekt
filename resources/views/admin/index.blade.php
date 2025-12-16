<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel Main</title>
</head>
<body>
    <h1>Admin Panel</h1>

    @if (!empty($quizzes))
        <ul>
            @foreach ($quizzes as $quiz)
                <li>
                    <strong>{{ $quiz['quiz_name'] }}</strong><br>
                    <small>{{ $quiz['desc'] }}</small><br>

                    <a href="{{ route('admin.quizzes.edit', $quiz) }}">Edytuj</a>

                    <form method="POST" action="{{ route('admin.quizzes.destroy', $quiz) }}" style="display:inline;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" onclick="return confirm('Na pewno usunąć quiz?')">Usuń</button>
                    </form>
                </li>                
            @endforeach
        </ul>

        <a href="{{ route('admin.quizzes.create') }}">
            Dodaj quiz
        </a>
 
        <br><br>  
    @else
        <p>Brak quizów do wyświetlenia.</p>
    @endif

    <a href="{{ url('/') }}">Wróć na stronę główną</a>
    <br><br>  
    <form method="POST" action="{{ route('admin.logout') }}">
        @csrf
        <button type="submit">Wyloguj</button>
    </form>
</body>
</html>