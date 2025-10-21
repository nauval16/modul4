<?php

use App\Http\Controllers\StmController;
use App\Http\Controllers\StudentController;
use Illuminate\Support\Facades\Route;

Route::get('/students', [StudentController::class, 'index'])->name('students.index');
Route::get('/stm', [StmController::class, 'index'])->name('stm.index');