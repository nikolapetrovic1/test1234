@extends('layouts.app')

@section('title', 'Take Quiz')

@section('content')
<div class="container mt-5">
    <h1>Take a Quiz</h1>

    <form action="{{ route('quizzes.submit') }}" method="POST">
        @csrf

        @foreach($quizzes as $index => $quiz)
            <div class="card mb-3 p-3">
                <h5>Q{{ $index + 1 }} ({{ $quiz->subject }})</h5>
                <p>{{ $quiz->question }}</p>

                @if($quiz->type === 'multiple_choice')
                    <div class="form-check">
                        <input class="form-check-input" type="radio" name="answers[{{ $quiz->id }}]" id="quiz{{ $quiz->id }}A" value="A" required>
                        <label class="form-check-label" for="quiz{{ $quiz->id }}A">{{ $quiz->option_a }}</label>
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" type="radio" name="answers[{{ $quiz->id }}]" id="quiz{{ $quiz->id }}B" value="B">
                        <label class="form-check-label" for="quiz{{ $quiz->id }}B">{{ $quiz->option_b }}</label>
                    </div>
                    @if($quiz->option_c)
                    <div class="form-check">
                        <input class="form-check-input" type="radio" name="answers[{{ $quiz->id }}]" id="quiz{{ $quiz->id }}C" value="C">
                        <label class="form-check-label" for="quiz{{ $quiz->id }}C">{{ $quiz->option_c }}</label>
                    </div>
                    @endif
                    @if($quiz->option_d)
                    <div class="form-check">
                        <input class="form-check-input" type="radio" name="answers[{{ $quiz->id }}]" id="quiz{{ $quiz->id }}D" value="D">
                        <label class="form-check-label" for="quiz{{ $quiz->id }}D">{{ $quiz->option_d }}</label>
                    </div>
                    @endif
                @elseif($quiz->type === 'open_ended')
                    <input type="text" class="form-control" name="answers[{{ $quiz->id }}]" placeholder="Write your answer here" required>
                @endif
            </div>
        @endforeach

        <button type="submit" class="btn btn-success">Submit Answers</button>
    </form>
    <a href="{{ route('quizzes.pdf') }}" class="btn btn-primary mb-3">Download PDF</a>
</div>
@endsection