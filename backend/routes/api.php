<?php

use App\Http\Controllers\DiagnosisController;
use Illuminate\Support\Facades\Route;

Route::get('/questions', [DiagnosisController::class, 'questions']);
Route::post('/diagnose', [DiagnosisController::class, 'diagnose']);
