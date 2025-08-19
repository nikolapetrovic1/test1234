<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\QuizController;


Route::get('/', function () {
    return view('welcome');
});


Route::get('/quizzes', [QuizController::class, 'index'])->name('quizzes.index');
Route::get('/quizzes/create', [QuizController::class, 'create'])->name('quizzes.create');
Route::post('/quizzes', [QuizController::class, 'store'])->name('quizzes.store');
Route::post('/quizzes/{id}/answer', [QuizController::class, 'answer']);
Route::get('/quizzes/take', [QuizController::class, 'takeRandom'])->name('quizzes.take.random');
Route::post('/quizzes/submit', [QuizController::class, 'submitMultiple'])->name('quizzes.submit');
Route::get('/quizzes/pdf', [QuizController::class, 'exportPdf'])->name('quizzes.pdf');