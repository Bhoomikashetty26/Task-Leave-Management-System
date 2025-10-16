<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\DashboardController;
use App\Models\Notification;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\AdminController;
use App\Exports\SubmittedUsersExport;
use App\Http\Controllers\TaskController;
use App\Http\Controllers\CalendarController;
use App\Http\Controllers\EventController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Password;
use Illuminate\Http\Request;
use App\Http\Controllers\Auth\ForgotPasswordController;
use App\Http\Controllers\Auth\ResetPasswordController;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\LeaveController;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\UserLeaveController;
use App\Http\Controllers\LeaveCalendarController;
/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('/', function () {
    return redirect('/login');
});
Route::middleware(['auth'])->group(function () {
    Route::get('/notifications', [NotificationController::class, 'getNotifications']);
    Route::post('/notifications/read', [NotificationController::class, 'markAsRead']);
    Route::get('/notifications/fetch', [NotificationController::class, 'getNotifications'])->name('notifications.fetch');
    Route::get('/tasks/notification/count', [NotificationController::class, 'getNotificationCount']);
    Route::post('/tasks/notification/mark-read', [NotificationController::class, 'markAsRead']);
    Route::get('/tasks/notification/all', [NotificationController::class, 'getAllNotifications']);
    Route::get('/notifications/history', [NotificationController::class, 'getAllNotifications']);
});




Route::get('/dashboard', function () {
    return view('dashboard'); // Ensure you have a 'dashboard.blade.php' view file
})->name('dashboard');

// Fetch all events from the database
Route::get('/events', function () {
    return response()->json(Event::all());
});

// Route::get('/userlogin', function () {
//     return view('userlogin'); // Ensure this view exists in resources/views
// });
// Store a new event in the database
Route::post('/events', function (Request $request) {
    $event = Event::create([
        'title' => $request->title,
        'start_date' => $request->start_date,
        'color' => $request->color
    ]);

    return response()->json(['success' => 'Event added successfully!', 'event' => $event]);
});


Route::get('/login', [LoginController::class, 'showLoginPage']);

Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');


Route::get('/dashboard', [DashboardController::class, 'showDashboard'])->middleware('auth:sanctum');
Route::get('/users', [DashboardController::class, 'showUsers'])->middleware('auth:sanctum');
Route::get('/project', [DashboardController::class, 'showProjects'])->middleware('auth:sanctum');
Route::get('/tasks', [DashboardController::class, 'showTasks']);

Route::get('/submitted-users', [AdminController::class, 'submittedUsers'])->name('submitted.users');
Route::post('/update-comment', [AdminController::class, 'updateComment'])->name('update.comment');
Route::post('/update-submit-users-status', [AdminController::class, 'updateSubmitUserStatus'])->name('update.sub-user-status');
route::get('/view-submit-user/{id}', [AdminController::class, 'viewUser'])->name('view.submit-user');
Route::get('/edit-submit-user/{id}', [AdminController::class, 'editSubmitUser'])->name('edit.submit-user');
Route::post('/update-submit-user/{id}', [AdminController::class, 'updateSubmitUser'])->name('update.submit-user');
Route::delete('/delete-submit-user/{id}', [AdminController::class, 'deleteSubmitUser'])->name('delete.submit-user');

Route::get('/not-submitted-users', [AdminController::class, 'notSubmittedUsers'])->name('not_submitted.users');
Route::post('/update-status', [AdminController::class, 'updateStatus'])->name('update.status');
Route::get('/edit-user/{id}', [AdminController::class, 'editSubmittedUser'])->name('edit');
Route::post('/update-user/{id}', [AdminController::class, 'updateSubmittedUser'])->name('update.user');
Route::delete('/delete-user/{id}', [AdminController::class, 'deleteSubmittedUser'])->name('delete.user');
Route::get('/tasks', [TaskController::class, 'index'])->name('tasks');
Route::get('/calendar',[CalendarController::class,'calendar']);

Route::get('/filter', [TaskController::class, 'index'])->name('filter.index');
Route::get('/filter/{id}', [TaskController::class, 'show'])->name('filter.show');
Route::get('/tasks', [DashboardController::class, 'show'])->name('tasks');
Route::get('/tasks/{id}', [TaskController::class, 'show'])->name('tasks.show');

Route::post('/events/store', [CalendarController::class, 'storeEvent']);
Route::get('/events', [CalendarController::class, 'getEvents']);
Route::middleware(['auth'])->group(function () {
// Route::get('/userlogin/{id}', [UserController::class, 'index'])->name('userlogin'); // Admin dashboard
Route::get('/userlogin/{id}', [UserController::class, 'index'])->name('userlogin');

});
Route::get('/usertask/{id}', [UserController::class, 'display'])->name('usertask');
 Route::get('/tasks', [AdminController::class, 'viewAllTasks'])->name('tasks');
//  Route::get('/task', [UserController::class, 'display'])->name('usertask');
 Route::put('/user/tasks/{id}/update', [UserController::class, 'updateStatus']);
 Route::get('/profile', [UserController::class, 'profile'])->name('profile');
 Route::post('/login', [LoginController::class, 'logout'])->name('login');
 Route::put('/profile/update/{id}', [ProfileController::class, 'updateProfile'])->name('profile.update');
//  Route::put('/profile/update', [ProfileController::class, 'update'])->name('profile.update');
Route::middleware(['auth:sanctum'])->group(function () {
    // Route::get('/userlogin', [UserController::class, 'viewTasks']); // View logged-in user tasks
    Route::put('/user/task/{id}/status', [UserController::class, 'updateTaskStatus']); // Update task status
    Route::get('/user/statistics/{id}', [UserController::class, 'getUserStatistics']); // User-specific stats
    Route::get('/user/tasks/{id}', [UserController::class, 'getTaskUser']); // Fetch tasks assigned to a user
    Route::get('/task/{id}', [UserController::class, 'getTaskById']); // Fetch specific task by ID
    // Route::get('/userlogin',[UserController::class,'index']);
    
});
Route::post('/login', [AuthController::class, 'login'])->name('login');
Route::middleware('auth:sanctum')->get('/userlogin/{id}/tasks', [UserController::class, 'getTaskUser']);


Route::middleware('auth:sanctum')->group(function () {
    Route::put('/user/tasks/{id}/accept', [TaskController::class, 'acceptTask']);
    Route::put('/user/tasks/{id}/pause', [TaskController::class, 'pauseTask']);
    Route::put('/user/tasks/{id}/resume', [TaskController::class, 'resumeTask']);
    Route::put('/user/tasks/{id}/complete', [TaskController::class, 'completeTask']);
});

Route::prefix('admin')->group(function () {
    // other admin routes...

    // 👇 This is what you need to export tasks
    Route::get('/tasks/export-csv', [TaskController::class, 'exportCsv'])->name('tasks.export.csv');
});




Route::delete('admin/users/{id}', [AdminController::class, 'deleteUser']);
// Route::get('/web-login', [AuthController::class, 'showLoginForm']);
// Route::post('/login', [AuthController::class, 'login']);


Route::middleware('auth:sanctum')->post('/calendar/tasks', [CalendarController::class, 'store']);
Route::put('/calendar/tasks/{id}', [CalendarController::class, 'update']); // Update event
Route::delete('/calendar/tasks/{id}', [CalendarController::class, 'destroy']);
Route::get('/events', [CalendarController::class, 'getEvents']);
Route::get('/calendar/tasks/{id}', [CalendarController::class, 'getTaskById']);

Route::get('/forgot-password', [ForgotPasswordController::class, 'showForgotPasswordForm'])->name('password.request');

// Handle Forgot Password Form Submission (POST)
Route::post('/forgot-password', [ForgotPasswordController::class, 'sendResetLink'])->name('password.email');

// Show Reset Password Form (GET)
Route::get('/reset-password/{token}', [ResetPasswordController::class, 'showResetPasswordForm'])->name('password.reset');

// Handle Reset Password Submission (POST)
Route::post('/reset-password', [ResetPasswordController::class, 'reset'])->name('password.update');

Route::post('/upload-image', [AdminController::class, 'uploadImage'])->name('upload.image');



// routes/web.php or routes/api.php
Route::get('/project/data', [ProjectController::class, 'getProjects']);
Route::get('/project/{id}', [ProjectController::class, 'show']);
Route::post('/project', [ProjectController::class, 'store']);
Route::put('/project/{id}', [ProjectController::class, 'update']);
Route::delete('/project/{id}', [ProjectController::class, 'destroy']);

Route::post('/admin/tasks', [AdminController::class, 'addTask']);
Route::put('/user/tasks/{id}', [TaskController::class, 'update']);
Route::post('/admin/tasks', [TaskController::class, 'store']);
Route::post('/user/tasks', [TaskController::class, 'store']);

Route::get('/employees/create', [EmployeeController::class, 'create'])->name('employees.create');
Route::get('/employees/Manage', [EmployeeController::class, 'Manage'])->name('employees.Manage');
Route::get('/employees/getEmployees', [EmployeeController::class, 'getEmployees'])->name('employees.getEmployees');


Route::get('/leave/index', [LeaveController::class, 'index'])->name('leave.index');
// Route::get('/leave/index', [LeaveController::class, 'leaveCount'])->name('leave.leaveCount');
Route::get('/leave/leaverequest', [UserLeaveController::class, 'showRequests'])->name('leave.leaverequest');
Route::post('/leave/updateLeaveStatus', [UserLeaveController::class, 'updateLeaveStatus'])->name('leave.updateLeaveStatus');
Route::get('/leave/allleave', [LeaveController::class, 'allleave'])->name('leave.allleave');
Route::get('/leave/getLeaves', [LeaveController::class, 'getLeaves'])->name('leave.getLeaves');
Route::get('/leave/calendar', [LeaveController::class, 'calendar'])->name('leave.calendar');


//userleave
Route::middleware('auth')->get('/userleave/dashboard', [UserLeaveController::class, 'showLeaveStats'])->name('userleave.dashboard');
Route::get('/userleave/userleaverequest', [LeaveController::class, 'create']);
Route::post('/userleave/userleaverequest', [UserLeaveController::class, 'store'])->name('userleave.userleaverequest');
Route::put('/userleave/managerequest', [UserLeaveController::class, 'update'])->name('userleave.updateleaverequest');
// Route::put('/leave/{leave}',  [UserLeaveController::class, 'update'])->name('leave.update');

Route::get('/userleave/managerequest', [LeaveController::class, 'managerequest'])->name('userleave.managerequest');
Route::get('/userleave/employeeprofile', [LeaveController::class, 'employeeprofile'])->name('userleave.employeeprofile');
Route::put('/userleave/employeeprofile/{id}', [ProfileController::class, 'handleProfile'])->name('userleave.handleProfile');


// Route::get('/userleave/userleaverequest', [UserLeaveController::class, 'show']);




Route::get('/leave-dashboard', [LeaveController::class, 'statistics']);
Route::post('/employees/store', [EmployeeController::class, 'store'])->name('employees.store');
// web.php or api.php (depending on how you're using it)
Route::get('/leaves', [LeaveCalendarController::class, 'index']);

Route::get('/calendar', [LeaveCalendarController::class, 'calendar']);
Route::get('/leaves', [LeaveCalendarController::class, 'getLeaves']);
Route::post('/calendar/leave', [LeaveCalendarController::class, 'store']);
Route::get('/calendar/leave/{id}', [LeaveCalendarController::class, 'show']);
Route::put('/calendar/leave/{id}', [LeaveCalendarController::class, 'update']);
Route::delete('/calendar/leave/{id}', [LeaveCalendarController::class, 'destroy']);
Route::get('/userleave/userleaverequest', [UserLeaveController::class, 'userLeaveRequestForm']);