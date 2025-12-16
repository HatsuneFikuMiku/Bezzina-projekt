<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dodaj nowy Quiz</title>
</head>
<body>
    <h1>Dodaj Quiz</h1>

    @if ($errors->any())
        <p style="color:red">{{ $errors->first() }}</p>
    @endif

    <form method="POST" action="{{ route('admin.quizzes.store') }}">
        @csrf
        <label>
            Quiz name:
            <input type="text" name="quiz_name">
        </label>
        <label>
            Description:
            <input type="text" name="desc">
        </label>
        <button>Dodaj</button>
    </form>
    <br><br>
    <a href="{{ url('/admin') }}">Wróc do panelu admina</a>
</body>
</html>