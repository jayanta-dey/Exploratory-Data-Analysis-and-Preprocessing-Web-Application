<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AssessmentController;




Route::get('/', [AssessmentController::class,'create'])->name('assessments.create');
Route::post('/assessments', [AssessmentController::class,'store'])->name('assessments.store');
Route::get('/assessments/{assessment}', [AssessmentController::class,'show'])->name('assessments.show');
Route::get('/assessments', [AssessmentController::class,'index'])->name('assessments.index');

