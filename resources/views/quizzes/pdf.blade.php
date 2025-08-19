<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">

        <div class="header">
        <div></div> <!-- empty left for spacing -->
        <div class="name-field">
            <p><strong>Ime:</strong> ____________________</p>
            <p><strong>Prezime:</strong> ____________________</p>
            <p><strong>Datum:</strong> ____________________</p>
        </div>
    </div>
    <title>Quiz PDF</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; line-height: 1.6; }
        h1 { text-align: center; }
        .quiz-question { margin-bottom: 20px; }
        .options label { display: block; margin-bottom: 5px; }
        input[type="checkbox"] { margin-right: 10px; }
        .blank-line { display: block; border-bottom: 1px solid #000; height: 20px; margin-top: 5px; margin-bottom: 15px; }
    </style>
</head>
<body>
    <h1>Kviz</h1>

    @foreach($quizzes as $index => $quiz)
        <div class="quiz-question">
            <p><strong>Q{{ $index + 1 }} ({{ $quiz->subject }}):</strong> {{ $quiz->question }}</p>

            @if($quiz->type === 'multiple_choice')
                <div class="options">
                    <label><input type="checkbox"> {{ $quiz->option_a }}</label>
                    <label><input type="checkbox"> {{ $quiz->option_b }}</label>
                    @if($quiz->option_c)
                        <label><input type="checkbox"> {{ $quiz->option_c }}</label>
                    @endif
                    @if($quiz->option_d)
                        <label><input type="checkbox"> {{ $quiz->option_d }}</label>
                    @endif
                </div>
            @elseif($quiz->type === 'open_ended')
                <span class="blank-line"></span> <!-- blank line for writing answer -->
                <span class="blank-line"></span>
                <span class="blank-line"></span>
            @endif
        </div>
    @endforeach
</body>
</html>
