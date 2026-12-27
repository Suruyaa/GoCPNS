<?php

use App\Http\Controllers\QuizController;
use App\Http\Controllers\TryoutController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| GoCPNS JSON API Routes (/api/v1)
|--------------------------------------------------------------------------
| Mounted under the "web" middleware group in bootstrap/app.php so encrypted
| guest cookies (gocpns_guest), session auth, and CSRF protection work
| seamlessly on every AJAX call.
*/

Route::post('/attempts/{attempt:uuid}/answer', [QuizController::class, 'submitAnswer'])
    ->middleware('throttle:quiz-answer')
    ->name('api.attempts.answer');

Route::post('/attempts/{attempt:uuid}/flag', [TryoutController::class, 'toggleFlag'])
    ->middleware('throttle:quiz-answer')
    ->name('api.attempts.flag');

Route::post('/attempts/{attempt:uuid}/finish', [QuizController::class, 'finishAttempt'])
    ->middleware('throttle:quiz-start')
    ->name('api.attempts.finish');
