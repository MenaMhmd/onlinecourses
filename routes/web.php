<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\Auth\StudentAuthController;
use App\Http\Controllers\CourseController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/courses', function () {
    return view('courses');
})->name('courses');

Route::get('/coursedetails', function () {
    return view('coursedetails');
})->name('coursedetails');

Route::get('/addcourse', function () {
    return view('admin.addcourse');
})->name('addcourses');

Route::get('/managecourse', function () {
    return view('admin.managecourse');
})->name('admin.managecourse');
Route::get('/student', function () {
    return view('admin.student');
})->name('student');
// Auth routes
Route::get('/terms', function () {
    return view('policyterms');
})->name('terms');

Route::get('/register', [StudentAuthController::class, 'showRegister'])->name('register');

Route::post('/register', [StudentAuthController::class, 'register'])->name('storeregister');;

Route::get('/login', [StudentAuthController::class, 'showLogin'])->name('login');
Route::post('/login', [StudentAuthController::class, 'login'])->name('storelogin');
Route::get('/course/{page}', [CourseController::class, 'show'])->name('managecourse');
Route::middleware('auth:student')->group(function () {
    Route::get('/admin/dashboard', function () {
        // Extra safety — block non-admin students from accessing directly
        if (Auth::guard('student')->user()->email !== 'admin@gmail.com') {
            abort(403, 'Unauthorized');
        }
        $courseController = new CourseController();
        $courses = $courseController->getCoursesForDashboard();
        $students = \App\Models\Student::all();
        $studentsThisWeek = \App\Models\Student::where('created_at', '>=', now()->startOfWeek())->count();
        return view('admin.dashboard', compact('courses', 'students', 'studentsThisWeek'));
    })->name('admin.dashboard');
});

Route::middleware('auth:student')->group(function () {
    Route::post('/courses', [CourseController::class, 'store'])->name('courses.store');
});
Route::middleware('auth:student')->group(function () {
    Route::post('/logout', [StudentAuthController::class, 'logout'])->name('logout');
});
