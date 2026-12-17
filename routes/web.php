<?php

use App\Http\Controllers\AnswerController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PlayerController;
use App\Http\Controllers\QuizController;
use App\Http\Controllers\QuizSessionController;
use Illuminate\Support\Facades\Route;

Route::middleware('auth')->group(function() {
    Route::get('/', [QuizController::class, 'index'])->name('home');
    Route::get('/quizzes/create', [QuizController::class, 'create'])->name('quizzes.create');
    Route::post('/quizzes/{quiz}/start-session', [QuizSessionController::class, 'host'])->name('quizzes.host');
    Route::post('/sessions/{session}/start-game', [QuizSessionController::class, 'start'])->name('game.start');
    Route::get('/sessions/{session}/control', [QuizSessionController::class, 'control'])->name('game.control');
    Route::get('/sessions/{session}/play', [PlayerController::class, 'play'])->name('game.play');
    Route::get('/quiz/join', [PlayerController::class, 'create'])->name('quiz.join');
    Route::post('/quiz/join', [PlayerController::class, 'store'])->name('quiz.joined');
    Route::post('/quizzes', [QuizController::class, 'store'])->name('quizzes.store');
    Route::post('/user/logout', [AuthController::class, 'logout'])->name('user.logout');  
    Route::post('/sessions/{session}/questions/{question}/answer', [AnswerController::class, 'store'])->name('answers.store');  
    Route::post('/sessions/{session}/reveal-answer', [QuizSessionController::class, 'reveal'])->name('answers.reveal');  
    Route::post('/sessions/{session}/next-question', [QuizSessionController::class, 'nextQuestion'])->name('questions.next');  
});


Route::middleware('guest')->group(function() {
    Route::get('/user/create', [AuthController::class, 'showRegistrationForm'])->name('user.create');
    Route::post('/user/create', [AuthController::class, 'registerUser'])->name('user.store');
    Route::get('/user/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/user/login', [AuthController::class, 'loginUser'])->name('user.auth');
});
