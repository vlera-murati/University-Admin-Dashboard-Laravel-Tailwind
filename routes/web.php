<?php

use Illuminate\Support\Facades\Route;
USE App\Http\Controllers\AdminController;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\ProfessorController;
use App\Http\Controllers\StudentController;


Route::get('/', function () {
    return view('welcome');
});

Route::middleware([
    'auth:sanctum',
    config('jetstream.auth_session'),
    'verified',
])->group(function () {
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');
});

Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function() {

    Route::get('/', [AdminController::class, 'index'])->name('index');

    Route::get('/create-professor', [AdminController::class, 'createProfessor'])->name('createProfessor');
    Route::post('/store-professor', [AdminController::class, 'storeProfessor'])->name('storeProfessor');

    Route::get('/create-student', [AdminController::class, 'createStudent'])->name('createStudent');
    Route::post('/store-student', [AdminController::class, 'storeStudent'])->name('storeStudent');

    Route::resource('courses', CourseController::class);
});


Route::middleware(['auth', 'role:professor'])->prefix('professor')->name('professor.')->group(function() {

    Route::get('/dashboard', [ProfessorController::class, 'index'])->name('index');

    Route::get('/courses/{course}/add-student', [ProfessorController::class, 'addStudent'])->name('addStudent');
    Route::post('/courses/{course}/store-student', [ProfessorController::class, 'storeStudent'])->name('storeStudent');

    Route::get('/courses/{course}/add-homework', [ProfessorController::class, 'addHomework'])->name('addHomework');
    Route::post('/courses/{course}/store-homework', [ProfessorController::class, 'storeHomework'])->name('storeHomework');
});

Route::middleware(['auth', 'role:student'])->prefix('student')->name('student.')->group(function() {

    Route::get('/dashboard', [StudentController::class, 'index'])->name('index');

    Route::resource('student',StudentController::class);

    
});



