<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\JobApplicationController;


Route::get('/admin', [JobApplicationController::class, 'admin']);
/* ---------- HOME PAGE ---------- */
Route::get('/', function () {
    return view('home');
});

/* ---------- STEP 1 ---------- */
Route::get('/step1', [JobApplicationController::class, 'step1']);
Route::post('/step1', [JobApplicationController::class, 'step1post']);

/* ---------- STEP 2 ---------- */
Route::get('/step2', [JobApplicationController::class, 'step2']);
Route::post('/step2', [JobApplicationController::class, 'step2post']);

/* ---------- STEP 3 ---------- */
Route::get('/step3', [JobApplicationController::class, 'step3']);
Route::post('/step3', [JobApplicationController::class, 'step3post']);

/* ---------- STEP 4 ---------- */
Route::get('/step4', [JobApplicationController::class, 'step4']);

/* ---------- FINAL SUBMIT ---------- */
Route::post('/submit', [JobApplicationController::class, 'submit']);

/* ---------- SUCCESS PAGE ---------- */
Route::get('/success', function () {
    return view('success');
});