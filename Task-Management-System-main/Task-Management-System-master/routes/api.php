<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\TaskController;
use App\Http\Controllers\CalendarController;
use Illuminate\Support\Facades\Auth;
use App\Models\Notification;
use App\Models\Task;

// Route::post('/login', [AuthController::class, 'login']);
// Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth:sanctum');
// Route::get('/notifications', function (Request $request) {
//     $userId = $request->user()->id; // Get logged-in user ID
//     $unreadCount = Notification::where('user_id', $userId)->where('is_read', false)->count();

//     return response()->json([
//         'unread_notifications' => $unreadCount
//     ]);
// })->middleware('auth:sanctum');
Route::put('/tasks/{id}', [TaskController::class, 'update'])->middleware('auth');
Route::get('/get-tasks', function () {
    return response()->json(Task::select('title', 'created_on', 'status')->get());
});
Route::middleware(['auth:sanctum','api.auth'])->group(function () {
    // Admin routes
    Route::middleware(['auth:sanctum', 'admin'])->group(function () { // Use 'admin' middleware here
        Route::get('admin/statistics', [AdminController::class, 'getStatistics']);
        Route::post('admin/users', [AdminController::class, 'addUser']);
        Route::get('admin/users/{id}', [AdminController::class, 'getUserById']);
        Route::put('admin/users/{id}', [AdminController::class, 'editUser']);
        // Route::delete('admin/users/{id}', [AdminController::class, 'deleteUser']);
        Route::get('admin/users', [AdminController::class, 'getUsers']);

        // Route::post('admin/tasks', [AdminController::class, 'addTask']);
        Route::put('admin/tasks/{id}', [AdminController::class, 'editTask']);
        Route::delete('admin/tasks/{id}', [AdminController::class, 'deleteTask']);
        Route::get('admin/tasks', [AdminController::class, 'getTasks']);

        Route::get('admin/getAssignedToUsers', [AdminController::class, 'getAssignedToUsers']);

        
        Route::get('/getTasks', [TaskController::class, 'getTasks']);
        Route::get('/api/admin/tasks', [TaskController::class, 'index']);

    });

    // User routes
   

    // Route::middleware('auth:sanctum')->get('/userlogin/tasks', [UserController::class, 'getTaskUser']);


    // Route::post('/admin/tasks', [TaskController::class, 'store']);
    // Route::post('/user/tasks', [TaskController::class, 'store']);
    Route::get('tasks/tasks', [TaskController::class, 'getTasks']);
    Route::get('/user/getTaskById/{id}', [TaskController::class, 'getTaskById']);
    // Route::put('/user/tasks/{id}', [TaskController::class, 'update']);
    
    
});

// Route::get('/calendar/tasks', [CalendarController::class, 'getEvents']);
// Route::middleware('auth:sanctum')->post('/calendar/tasks', [CalendarController::class, 'store']);
// Route::put('/calendar/tasks/{id}', [CalendarController::class, 'update']); // Update event
// Route::delete('/calendar/tasks/{id}', [CalendarController::class, 'destroy']);
// Route::get('/events', [CalendarController::class, 'getEvents']);
// Route::get('/calendar/tasks/{id}', [CalendarController::class, 'getTaskById']);

// Route::middleware('auth:sanctum')->group(function () {
//     Route::put('/user/tasks/{id}/accept', [TaskController::class, 'acceptTask']);
//     Route::put('/user/tasks/{id}/pause', [TaskController::class, 'pauseTask']);
//     Route::put('/user/tasks/{id}/resume', [TaskController::class, 'resumeTask']);
//     Route::put('/user/tasks/{id}/complete', [TaskController::class, 'completeTask']);
// });



