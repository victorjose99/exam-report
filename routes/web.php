<?php

use Illuminate\Support\Facades\Route;

// Route::get('/', function () {
//     return view('welcome');
// });

use App\Http\Controllers\ExamController;
Route::redirect('/', '/reports');

Route::get('/reports', [ExamController::class, 'index']);

Route::get('/reports/result/{attempt}', [ExamController::class, 'viewResult'])
    ->name('reports.result');
