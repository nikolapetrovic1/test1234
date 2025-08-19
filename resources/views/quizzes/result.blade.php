@extends('layouts.app')

@section('title', 'Quiz Results')
@section('content')
<div class="container mt-5">
    <h1>Quiz Results</h1>

    @foreach($results as $res)
        @php
            $correctOption = $res['quiz']->correct_answer; // e.g., "option_a"
            $correctText = $res['quiz']->$correctOption; // get actual option text dynamically
        @endphp 
        <div class="card mb-3 p-3">
            <p><strong>Question:</strong> {{ $res['quiz']->question }}</p>
            <p><strong>Your Answer:</strong> {{ $res['userAnswer'] }}</p>
            <p><strong>Correct Answer:</strong> {{ $correctText }}</p>

            @if($res['correct'])
                <div class="alert alert-success">Correct! 🎉</div>
            @else
                <div class="alert alert-danger">Incorrect ❌</div>
            @endif
        </div>
    @endforeach

    <a href="{{ route('quizzes.take.random') }}" class="btn btn-primary">Try Another Quiz</a>
</div>
@endsection