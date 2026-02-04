<?php

use App\Http\Controllers\Api\AssignmentController;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\CalendarController;
use App\Http\Controllers\Api\CourseController;
use App\Http\Controllers\Api\DashboardController;
use App\Http\Controllers\Api\DiscussionController;
use App\Http\Controllers\Api\ModuleController;
use App\Http\Controllers\Api\UserController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

// Public routes
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

// Protected routes
Route::middleware('auth:sanctum')->group(function () {

    // Authentication
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/profile', [AuthController::class, 'profile']);
    Route::put('/profile', [AuthController::class, 'updateProfile']);

    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index']);

    // User Management
    Route::apiResource('users', UserController::class);

    // Course Management
    Route::get('/courses', [CourseController::class, 'index']);
    Route::post('/courses', [CourseController::class, 'store']);
    Route::get('/courses/{id}', [CourseController::class, 'show']);
    Route::put('/courses/{id}', [CourseController::class, 'update']);
    Route::delete('/courses/{id}', [CourseController::class, 'destroy']);
    Route::post('/courses/{id}/enroll', [CourseController::class, 'enroll']);
    Route::get('/my-enrollments', [CourseController::class, 'myEnrollments']);

    // Module Management
    Route::get('/courses/{courseId}/modules', [ModuleController::class, 'index']);
    Route::post('/courses/{courseId}/modules', [ModuleController::class, 'store']);
    Route::get('/modules/{id}', [ModuleController::class, 'show']);
    Route::put('/modules/{id}', [ModuleController::class, 'update']);
    Route::delete('/modules/{id}', [ModuleController::class, 'destroy']);

    // Assignment Management
    Route::get('/modules/{moduleId}/assignments', [AssignmentController::class, 'index']);
    Route::post('/modules/{moduleId}/assignments', [AssignmentController::class, 'store']);
    Route::get('/assignments/{id}', [AssignmentController::class, 'show']);
    Route::put('/assignments/{id}', [AssignmentController::class, 'update']);
    Route::delete('/assignments/{id}', [AssignmentController::class, 'destroy']);

    // Assignment Submission
    Route::post('/assignments/{id}/submit', [AssignmentController::class, 'submit']);
    Route::post('/assignments/{assignmentId}/submissions/{submissionId}/grade', [AssignmentController::class, 'grade']);
    Route::get('/my-submissions', [AssignmentController::class, 'mySubmissions']);

    // Discussion Forum
    Route::get('/courses/{courseId}/discussions', [DiscussionController::class, 'index']);
    Route::post('/courses/{courseId}/discussions', [DiscussionController::class, 'store']);
    Route::get('/discussions/{id}', [DiscussionController::class, 'show']);
    Route::delete('/discussions/{id}', [DiscussionController::class, 'destroy']);
    Route::post('/discussions/{discussionId}/replies', [DiscussionController::class, 'reply']);
    Route::delete('/discussions/{discussionId}/replies/{replyId}', [DiscussionController::class, 'destroyReply']);

    // Calendar Events
    Route::get('/calendar', [CalendarController::class, 'index']);
    Route::post('/calendar', [CalendarController::class, 'store']);
    Route::get('/calendar/{id}', [CalendarController::class, 'show']);
    Route::put('/calendar/{id}', [CalendarController::class, 'update']);
    Route::delete('/calendar/{id}', [CalendarController::class, 'destroy']);
    Route::get('/calendar/date/{date}', [CalendarController::class, 'getEventsByDate']);
});
