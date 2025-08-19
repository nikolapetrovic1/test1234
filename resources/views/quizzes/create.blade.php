@extends('layouts.app')

@section('content')
    <div class="container">
        <h1>Add New Quiz</h1>

        @if ($errors->any())
            <div class="alert alert-danger">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('quizzes.store') }}" method="POST">
            @csrf

            <div class="mb-3">
                <label for="type" class="form-label">Question Type</label>
                <select name="type" id="type" class="form-select" required>
                    <option value="multiple_choice">Multiple Choice</option>
                    <option value="open_ended">Open-Ended</option>
                </select>
            </div>

            <div class="mb-3">
                <label for="subject" class="form-label">Subject</label>
                <input type="text" name="subject" class="form-control" id="subject">
            </div>

            <div class="mb-3">
                <label for="question" class="form-label">Question</label>
                <input type="text" name="question" class="form-control" id="question">
            </div>

            <div class="mb-3">
                <label for="option_a" class="form-label">Option A</label>
                <input type="text" name="option_a" class="form-control" id="option_a" >
            </div>

            <div class="mb-3">
                <label for="option_b" class="form-label">Option B</label>
                <input type="text" name="option_b" class="form-control" id="option_b">
            </div>

            <div class="mb-3">
                <label for="option_c" class="form-label">Option C</label>
                <input type="text" name="option_c" class="form-control" id="option_c" >
            </div>

            <div class="mb-3">
                <label for="option_d" class="form-label">Option D</label>
                <input type="text" name="option_d" class="form-control" id="option_d">
            </div>

            <div class="mb-3">
                <label for="correct_answer" class="form-label">Correct Answer</label>
                <select name="correct_answer" class="form-control" id="correct_answer">
                    <option value="option_a">Option A</option>
                    <option value="option_b">Option B</option>
                    <option value="option_c">Option C</option>
                    <option value="option_d">Option D</option>
                </select>
            </div>

            <button type="submit" class="btn btn-primary">Add Quiz</button>
        </form>
    </div>
@endsection
