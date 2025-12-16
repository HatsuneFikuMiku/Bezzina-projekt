<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
</head>
<body>
    <h1>Logowanie do panelu admina</h1>

    @if ($errors->any())
        <p style="color:red">{{ $errors->first() }}</p>
    @endif

    <form method="POST">
        @csrf
        <label>
            Wpisz token:
            <input type="text" name="token">
        </label>
        <button>Zaloguj</button>
    </form>

    <p>Token: <strong>admin</strong></p>

</body>
</html>