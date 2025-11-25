<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\PhaseController;
use App\Http\Controllers\ThemeController;
use App\Http\Controllers\QuestionController;
use App\Http\Controllers\AnswerController;
use App\Http\Controllers\QuizController;

// 🔑 Authentification
Route::post('login',[AuthController::class,'login']);
Route::post('register',[AuthController::class,'register']);

// 🔒 Routes protégées (token Sanctum obligatoire)
Route::middleware('auth:sanctum')->group(function () {

    // Utilisateur
    Route::get('stats/{id}',[UserController::class,'stats']);
    Route::get('users/{id}/answered',[UserController::class,'answered']);
    Route::post('users/{id}/reset',[UserController::class,'reset']);

    // Quiz
    Route::post('submit-answers',[QuizController::class,'submit']);

});

    // CRUD Phases / Thèmes / Questions / Réponses
    Route::apiResource('phases', PhaseController::class);
    Route::apiResource('themes', ThemeController::class);
    Route::apiResource('questions', QuestionController::class);
    Route::apiResource('answers', AnswerController::class);

    Route::post('/answer-text', [QuizController::class, 'answerByText']);

    
