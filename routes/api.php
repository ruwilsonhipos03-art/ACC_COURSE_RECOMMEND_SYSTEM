<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DepartmentController;
use App\Http\Controllers\InstructorController;
use App\Http\Controllers\OfficeController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\ExamScheduleController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\StudentListController;
use App\Http\Controllers\SubjectController;
use App\Http\Controllers\OmrController;

use App\Http\Controllers\ExamSubjectController;
use App\Http\Controllers\ExamController;
use App\Http\Controllers\ProgramController;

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

// Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
//     return $request->user();
// });

Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth:sanctum');
Route::post('/student/register', [StudentController::class, 'register']);

Route::middleware('auth:sanctum')->group(function () {

    Route::prefix('admin')->group(function () {
        Route::apiResource('/offices', OfficeController::class);
        Route::apiResource('/instructors', InstructorController::class);
        Route::apiResource('/users', UserController::class);
        Route::apiResource('/departments', DepartmentController::class);
        Route::apiResource('/programs', ProgramController::class);
    });

    Route::prefix('instructor')->group(function () {
        Route::get('/students-list/{id}/print', [StudentListController::class, 'printBubbleSheet']);
        Route::get('/students-list/print-all', [StudentListController::class, 'printAll']);
        Route::post('/detect-answers', [OmrController::class, 'detectAnswers']);
        Route::apiResource('/students-list', StudentListController::class);
        Route::apiResource('/exam-schedules', ExamScheduleController::class);
        Route::apiResource('/subjects', SubjectController::class);
        Route::apiResource('/exam-subjects', ExamSubjectController::class);
        Route::apiResource('/exams', ExamController::class);
        Route::get('/exams/{id}/image', [ExamController::class, 'getImage']);
    });

    Route::prefix('student')->group(function () {
        Route::get('/notifications', [NotificationController::class, 'index']);
        Route::patch('/notifications/{id}/read', [NotificationController::class, 'markAsRead']);
        Route::delete('/notifications/{id}', [NotificationController::class, 'destroy']);
    });
});
