<?php

namespace App\Http\Controllers;

use App\Models\Quiz;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf; // import facade

class QuizController extends Controller
{
    public function index()
    {
        $quizzes = Quiz::all();
        $subjects = Quiz::select('subject')->distinct()->pluck('subject'); // get unique subjects
        return view('quizzes.index', compact('quizzes', 'subjects'));
    }

    public function create()
    {
        return view('quizzes.create');
    }

    public function store(Request $request)
    {
        Quiz::create($request->all());
        $quizzes = Quiz::all();
         $subjects = Quiz::select('subject')->distinct()->pluck('subject'); // get unique subjects
        return view('quizzes.index', compact('quizzes', 'subjects'));
    }

    public function answer(Request $request, $id)
    {
        $quiz = Quiz::findOrFail($id);
        $correct = strtoupper($quiz->correct_answer) === strtoupper($request->answer);
        return response()->json(['correct' => $correct]);
    }

    public function takeRandom(Request $request)
    {

        $subject = $request->input('subject');

        $query = Quiz::query();
        if ($subject) {
            $query->where('subject', $subject);
        }
        // Get 3 random quizzes
        $quizzes = $query->inRandomOrder()->take(3)->get();
        return view('quizzes.take', compact('quizzes'));
    }

    public function submitMultiple(Request $request)
    {
        $answers = $request->input('answers', []);
        $results = [];

        foreach ($answers as $quizId => $userAnswer) {
            $quiz = Quiz::find($quizId);
            $results[] = [
                'quiz' => $quiz,
                'userAnswer' => strtoupper($userAnswer),
                'correct' => strtoupper($userAnswer) === strtoupper(substr($quiz->correct_answer, -1))
            ];
        }

        return view('quizzes.result', compact('results'));
    }

    public function exportPdf(Request $request)
    {
        $subject = $request->input('subject');

        $questions = $request->input('num_questions');

        $query = Quiz::query();
        if ($subject) {
            $query->where('subject', $subject);
        }
        $quizzes = $query->inRandomOrder()->take($questions)->get();
        $pdf = Pdf::loadView('quizzes.pdf', compact('quizzes'));

        return $pdf->download('quizzes.pdf'); // downloads the file
        // or use ->stream('quizzes.pdf') to open in browser
    }
}
