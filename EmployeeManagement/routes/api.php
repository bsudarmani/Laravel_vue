<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\TaskController;
use App\Http\Controllers\AttendanceController;

Route::prefix('auth')->group(function () {

    // Public routes
    Route::post('/register', [AuthController::class, 'register']);
    Route::post('/login', [AuthController::class, 'login']);

    // Refresh token
    Route::post('/refresh', [AuthController::class, 'refresh']);

    // Protected routes
    Route::middleware('auth:api')->group(function () {

        Route::get('/me', [AuthController::class, 'me']);

        Route::post('/logout', [AuthController::class, 'logout']);

    });
});

// ADMIN ONLY - EMPLOYEE MANAGEMENT
Route::middleware(['auth:api', 'role:admin'])
    ->prefix('admin')
    ->group(function () {

        Route::get('/dashboard', function () {
            return response()->json([
                'message' => 'Welcome Admin Dashboard'
            ]);
        });

        Route::get('/employees', [EmployeeController::class, 'index']);

        Route::post('/employees', [EmployeeController::class, 'store']);

        Route::get('/employees/{id}', [EmployeeController::class, 'show']);

        Route::put('/employees/{id}', [EmployeeController::class, 'update']);

        Route::delete('/employees/{id}', [EmployeeController::class, 'destroy']);

        Route::get('/employee-users', [EmployeeController::class, 'availableUsers']);

        Route::get('/tasks', [TaskController::class, 'index']);

        Route::post('/tasks', [TaskController::class, 'store']);

        Route::get('/attendance', [AttendanceController::class, 'index']);



    });
///admin/employee-users

// EMPLOYEE ONLY
Route::middleware(['auth:api', 'role:employee'])
    ->prefix('employee')
    ->group(function () {

        Route::get('/dashboard', function () {
            return response()->json([
                'message' => 'Welcome Employee Dashboard'
            ]);
        });


        Route::get('/my-profile', [EmployeeController::class, 'myProfile']);


        Route::get('/tasks', [TaskController::class, 'myTasks']);

        Route::patch('/tasks/{id}/status', [
    TaskController::class,
    'updateStatus'
]);


Route::get('/attendance', [
    AttendanceController::class,
    'myAttendance'
]);

Route::post('/attendance/check-in', [
    AttendanceController::class,
    'checkIn'
]);

Route::post('/attendance/check-out', [
    AttendanceController::class,
    'checkOut'
]);

    });





