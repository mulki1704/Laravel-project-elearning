<?php

use App\Http\Controllers\Web\AcademicCalendarController;
use App\Http\Controllers\Web\AdminController;
use App\Http\Controllers\Web\AssignmentWebController;
use App\Http\Controllers\Web\AuthWebController;
use App\Http\Controllers\Web\CalendarWebController;
use App\Http\Controllers\Web\CourseWebController;
use App\Http\Controllers\Web\DashboardWebController;
use App\Http\Controllers\Web\UserWebController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

// Redirect root to login or dashboard based on auth status
Route::get('/', function () {
    if (auth()->check()) {
        return redirect()->route('dashboard');
    }
    return redirect()->route('login');
});

Route::get('/home', function () {
    return redirect()->route('dashboard');
});

// Authentication Routes
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthWebController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthWebController::class, 'login']);
    Route::get('/register', [AuthWebController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthWebController::class, 'register']);
});

// Protected Routes
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthWebController::class, 'logout'])->name('logout');

    // Dashboard
    Route::get('/dashboard', [DashboardWebController::class, 'index'])->name('dashboard');

    // Courses
    Route::get('/courses', [CourseWebController::class, 'index'])->name('courses.index');
    Route::post('/courses', [CourseWebController::class, 'store'])->name('courses.store');
    Route::get('/courses/{id}', [CourseWebController::class, 'show'])->name('courses.show');
    Route::post('/courses/{courseId}/modules', [CourseWebController::class, 'storeModule'])->name('courses.modules.store');
    Route::post('/courses/{courseId}/discussions', [CourseWebController::class, 'storeDiscussion'])->name('courses.discussions.store');

    // Modules
    Route::get('/modules/{id}', [CourseWebController::class, 'showModule'])->name('modules.show');

    // Assignments
    Route::get('/assignments', [AssignmentWebController::class, 'index'])->name('assignments.index');
    Route::get('/assignments/{id}', [AssignmentWebController::class, 'show'])->name('assignments.show');
    Route::post('/assignments/{id}/submit', [AssignmentWebController::class, 'submit'])->name('assignments.submit');
    Route::get('/assignments/{assignmentId}/submissions/{submissionId}', [AssignmentWebController::class, 'getSubmission'])->name('assignments.submission');
    Route::post('/assignments/{assignmentId}/submissions/{submissionId}/grade', [AssignmentWebController::class, 'grade'])->name('assignments.grade');

    // Users & Profile
    Route::get('/users', [UserWebController::class, 'index'])->name('users.index');
    Route::get('/users/create', [UserWebController::class, 'create'])->name('users.create');
    Route::post('/users', [UserWebController::class, 'store'])->name('users.store');
    Route::get('/users/{id}/edit', [UserWebController::class, 'edit'])->name('users.edit');
    Route::put('/users/{id}', [UserWebController::class, 'update'])->name('users.update');
    Route::delete('/users/{id}', [UserWebController::class, 'destroy'])->name('users.destroy');
    Route::post('/users/{id}/reset-password', [UserWebController::class, 'resetPassword'])->name('users.reset-password');

    Route::get('/profile', [UserWebController::class, 'profile'])->name('profile');
    Route::put('/profile', [UserWebController::class, 'updateProfile'])->name('profile.update');

    // Calendar
    Route::get('/calendar', [CalendarWebController::class, 'index'])->name('calendar.index');
    Route::post('/calendar', [CalendarWebController::class, 'store'])->name('calendar.store');
    Route::put('/calendar/{id}', [CalendarWebController::class, 'update'])->name('calendar.update');
    Route::delete('/calendar/{id}', [CalendarWebController::class, 'destroy'])->name('calendar.destroy');
    Route::get('/calendar/events/json', [CalendarWebController::class, 'getEventsJson'])->name('calendar.events.json');

    // Academic Calendar (Admin Only)
    Route::middleware(['role:admin'])->prefix('academic-calendar')->name('academic-calendar.')->group(function () {
        Route::get('/', [AcademicCalendarController::class, 'index'])->name('index');
        Route::get('/events/json', [AcademicCalendarController::class, 'getEventsJson'])->name('events.json');
        Route::post('/', [AcademicCalendarController::class, 'store'])->name('store');
        Route::put('/{id}', [AcademicCalendarController::class, 'update'])->name('update');
        Route::delete('/{id}', [AcademicCalendarController::class, 'destroy'])->name('destroy');
    });

    // Admin Routes
    Route::prefix('admin')->name('admin.')->group(function () {
        Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');
        Route::get('/courses', [AdminController::class, 'manageCourses'])->name('courses');
        Route::get('/enrollments', [AdminController::class, 'manageEnrollments'])->name('enrollments');
        Route::post('/enrollments', [AdminController::class, 'storeEnrollment'])->name('enrollments.store');
        Route::patch('/enrollments/{id}/status', [AdminController::class, 'updateEnrollmentStatus'])->name('enrollments.status');
        Route::delete('/enrollments/{id}', [AdminController::class, 'deleteEnrollment'])->name('enrollments.destroy');
        Route::get('/reports', [AdminController::class, 'reports'])->name('reports');
        Route::get('/settings', [AdminController::class, 'systemSettings'])->name('settings');

        // Schedule Management
        Route::get('/schedules', [AdminController::class, 'manageSchedules'])->name('schedules');
        Route::post('/schedules', [AdminController::class, 'storeSchedule'])->name('schedules.store');
        Route::delete('/schedules/{id}', [AdminController::class, 'deleteSchedule'])->name('schedules.destroy');
    });
});
