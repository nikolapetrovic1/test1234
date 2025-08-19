<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Quiz App')</title>
    @vite('resources/css/app.css')
</head>

<body>
    <nav class="navbar navbar-light bg-light mb-4">
        <div class="container d-flex justify-content-start gap-3">
            <a class="navbar-brand" href="{{ url('/') }}">Quiz App</a>
            <a class="nav-link" href="{{ url('/quizzes') }}">Quizzes</a>
            <a class="nav-link" href="{{ url('/quizzes/create') }}">Create Quiz</a>
        </div>
    </nav>

    <div class="container">
        @yield('content')
    </div>

    @vite('resources/js/app.js')
</body>

</html>
