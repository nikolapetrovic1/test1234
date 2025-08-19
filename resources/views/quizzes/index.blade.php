@extends('layouts.app')

@section('content')
    <div class="container mt-5">
        <h1>All Quizzes</h1>

        <!-- Subject Select + Take Quiz Button -->
        <form action="{{ route('quizzes.pdf') }}" method="GET" class="mb-4 d-flex align-items-center gap-2">
            <label for="subject" class="form-label mb-0">Select Subject:</label>

            <label for="num_questions" class="form-label mb-0">Number of Questions:</label>
            <input type="number" name="num_questions" id="num_questions" class="form-control" style="width:100px;"
                min="1" value="3">

            <select name="subject" id="subject" class="form-select" style="width:200px;">
                <option value="">All Subjects</option>
                @foreach ($subjects as $subject)
                    <option value="{{ $subject }}">{{ $subject }}</option>
                @endforeach
            </select>
            <button type="submit" class="btn btn-success">Generate quiz pdf</button>
        </form>

        <!-- Existing Quiz Table -->
        <table class="table table-bordered table-striped">
            <thead class="table-dark">
                <tr>
                    <th>ID</th>
                    <th>Subject</th>
                    <th>Question</th>
                    <th>Options</th>
                    <th>Correct Answer</th>
                    <th>Type</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($quizzes as $quiz)
                    <tr>
                        <td>{{ $quiz->id }}</td>
                        <td>{{ $quiz->subject }}</td>
                        <td>{{ $quiz->question }}</td>
                        <td>
                            @if ($quiz->option_a)
                                {{ $quiz->option_a }}
                            @endif
                            @if ($quiz->option_b)
                                {{ $quiz->option_b }}
                            @endif
                            @if ($quiz->option_c)
                                {{ $quiz->option_c }}
                            @endif
                            @if ($quiz->option_d)
                                {{ $quiz->option_d }}
                            @endif
                        </td>
                        <td>
                            @if ($quiz->correct_answer)
                                {{ $quiz->correct_answer }}
                            @endif
                        </td>
                        <td>
                            {{ $quiz->type }}
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endsection
