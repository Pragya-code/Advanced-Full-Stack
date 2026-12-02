
<?php

use App\Http\Controllers\CourseController;
use App\Http\Controllers\StudentController;
use Illuminate\Support\Facades\Route;

// Welcome Page
Route::get('/', function () {
    return view('welcome');
});

// Student Resource Routes
Route::resource('students', StudentController::class);

// Course Resource Routes
Route::resource('courses', CourseController::class);
