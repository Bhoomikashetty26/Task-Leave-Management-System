<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Task;
use App\Models\User;

class UserController extends Controller
{
    // View tasks for the logged-in user
    public function viewTasks()
    {
        $tasks = Task::where('assigned_to', auth()->id())->get();
        return view('usertask' , compact('tasks'));
    }

    // Update task status
    public function updateTaskStatus(Request $request, $id)
    {
        $task = Task::findOrFail($id);
        $task->update(['status' => $request->status]);

        return response()->json(['message' => 'Task status updated successfully']);
    }

    // Get user-specific statistics
//     public function getUserStatistics($id)
    
// {
//     $user = User::find($id);

//     if (!$user) {
//         return response()->json(['error' => 'User not found'], 404);
//     }

//     $totalTasks = Task::where('assigned_to', $id)->count();
//     $completedTasks = Task::where('assigned_to', $id)->where('status', 'completed')->count();
//     $pendingTasks = Task::where('assigned_to', $id)->where('status', 'pending')->count();

//     return response()->json([
//         'user_name' => $user->name,
//         'total_tasks' => $totalTasks,
//         'completed_tasks' => $completedTasks,
//         'pending_tasks' => $pendingTasks
//     ]);
// }

    

    // Fetch tasks assigned to a specific user
    public function getTaskUser($id)
    {
        $tasks = Task::with([
            'assignedTo:id,name',
            'createdBy:id,name'
        ])->where('assigned_to', $id)->get();

        return response()->json([
            'message' => 'Data fetched successfully',
            'data' => $tasks
        ]);
    }

    // Fetch a specific task by ID
    public function getTaskById($id)
    {
        $task = Task::findOrFail($id);
        return response()->json([
            'message' => 'Task fetched successfully',
            'data' => $task
        ]);
    }

    // Admin dashboard statistics
    public function index($id)
    {
        // dd($id);
        $userId = auth()->id(); // Get the logged-in user's ID
    
        // Ensure the user is authenticated
        if (!$userId) {
            return redirect()->route('login')->with('error', 'Please log in first.');
        }
    
        $totalTasks = Task::where('assigned_to', $userId)->count();
        $completedTasks = Task::where('assigned_to', $userId)->where('status', 'completed')->count();
        $pendingTasks = Task::where('assigned_to', $userId)
            ->whereIn('status', ['Pending', 'In Progress', 'Paused'])
            ->count();
    
        // If AJAX request, return JSON instead of rendering view
        // if ($request->ajax()) {
        //     return response()->json([
        //         'totalTasks' => $totalTasks,
        //         'completedTasks' => $completedTasks,
        //         'pendingTasks' => $pendingTasks
        //     ]);
        // }
    
        // Return the view with task data
        return view('userlogin', compact('totalTasks', 'completedTasks', 'pendingTasks'));
    }
    


public function display(Request $request)
{
    $query = Task::where('assigned_to', auth()->id()); // Fetch tasks assigned to the logged-in user

    // Apply search filter
    if ($request->has('search') && !empty($request->search)) {
        $query->where(function ($q) use ($request) {
            $q->where('title', 'LIKE', "%{$request->search}%")
              ->orWhere('description', 'LIKE', "%{$request->search}%");
        });
    }

    // Apply status filter (Ensure it includes completed status)
    if ($request->has('filter_status') && !empty($request->filter_status)) {
        $statusArray = explode(',', $request->filter_status);
        $query->whereIn('status', $statusArray);
    }

    // Apply priority filter
    if ($request->has('filter_priority') && !empty($request->filter_priority)) {
        $query->where('priority', $request->filter_priority);
    }

    // Fetch paginated results
    $tasks = $query->orderBy('created_at', 'desc')->paginate(10)->appends($request->query());

    // Fetch counts for pending & completed tasks
    $pendingTasks = Task::where('assigned_to', auth()->id())
                        ->whereIn('status', ['Pending', 'In Progress', 'Paused'])
                        ->count();

    $completedTasks = Task::where('assigned_to', auth()->id())
                          ->where('status', 'Completed') // Ensure it filters 'Completed'
                          ->count();

    return view('usertask', compact('tasks', 'pendingTasks', 'completedTasks'));
}


public function userDashboard()
{
    $userId = auth()->user()->id;
    $tasks = Task::where('assigned_to', $userId)->get();
    return view('user.dashboard', compact('tasks'));
}

    
    public function profile()
    {
        $user = auth()->user(); // Get the logged-in user
        return view('profile', compact('user')); // Pass user data to the view
    }
}
