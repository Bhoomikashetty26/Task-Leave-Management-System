<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use App\Models\User;
use App\Models\Task;
use App\Models\Data;
use Illuminate\Support\Facades\Mail;
use App\Mail\UserAccountMail;
use App\Mail\UserUpdatedMail;
use App\Models\Project;
use App\Models\Notification;
use App\Models\LeaveRequest;

class AdminController extends Controller
{   
    public function getUsers() {
        $users = User::all();
        return response()->json([
            'message' => 'Data fetched successfully', 
            'data' => $users
        ]);
    }

    public function getAssignedToUsers() {
        $users = User::where('role', 'user') // Filter users whose role is 'user'
                     ->select('id', 'name')  // Select only 'id' and 'name' columns
                     ->get();
    
        return response()->json([
            'message' => 'Data fetched successfully', 
            'data' => $users
        ]);
    }
    

    public function getUserById($id){
        $user = User::findOrFail($id);
        // $user->delete();
        return response()->json(['message' => 'User fetched successfully', 'data'=> $user]);
    }

    public function getTasks(Request $request)
{
    $status = $request->query('status');
    $query = Task::with(['createdBy', 'assignedTo','project']); 

    // Apply filtering based on status
    if ($status === 'completed') {
        $query->where('status', 'completed');
    } elseif ($status === 'created') {
        $query->where('status', '!=', 'completed'); // Exclude completed tasks
    }

    $tasks = $query->get();

    return response()->json([
        'data' => $tasks->map(function ($task) {
            return [
                'id' => $task->id,
                'title' => $task->title,
                'description' => $task->description,
                'priority' => $task->priority ?? 'Medium',
                'status' => $task->status,
                'end' => $task->end,
                'end_time' => $task->end_time ? date('H:i:s', strtotime($task->end_time)) : null,
                'created_at' => $task->created_at,
                'completed_at' => $task->completed_at,         // ✅ make sure this is included
                'total_time' => $task->total_time, 
                'project_name' => $task->project ? $task->project->project_name : null,
                'assigned_to' => $task->assignedTo ? [
                    'id' => $task->assignedTo->id,
                    'name' => $task->assignedTo->name
                ] : null
            ];
            // if ($task->status === 'completed') {
            //     $data['completed_at'] = $task->completed_at;
            //     $data['total_time'] = $task->total_time;
            // }
    
            // return $data;
        })
    ]);
}


    
    public function getStatistics() {
        $totalTasks = Task::count();
        $completedTasks = Task::where('status', 'completed')->count();
        $pendingTasks = Task::where('status', '!=', 'completed')->count();
        $totalUsers = User::count();

        return response()->json([
            'total_tasks' => $totalTasks,
            'completed_tasks' => $completedTasks,
            'total_users' => $totalUsers,
            'pending_tasks' => $pendingTasks
        ]);
    }

    // Manage users (CRUD)
    public function addUser(Request $request)
    {
        try {
            $validated = $request->validate([
                'name' => 'required|string|max:255',
                'email' => 'required|email|unique:users,email|max:255',
                'password' => 'required|string|min:6',
                'employee_id' => 'required|string|max:255',
            ]);
    
            // ✅ Store the plain password before hashing, for email sending
            $plainPassword = $validated['password'];
    
            $user = User::create([
                'name' => $validated['name'],
                'email' => $validated['email'],
                'password' => bcrypt($validated['password']),
                'employee_id' => $validated['employee_id'],
                'role' => 'user'
            ]);
    
            // ✅ Send email
            // ✅ Correct order: name, email, password, employeeId
Mail::to($user->email)->send(new UserAccountMail(
    $validated['name'],
    $validated['email'],
    $plainPassword,
    $validated['employee_id']
));

    
            return response()->json([
                'message' => 'User created successfully',
                'user' => $user
            ], 201);
    
        } catch (ValidationException $e) {
            \Log::error('Validation failed for user creation:', $e->errors());
    
            return response()->json([
                'message' => 'Validation error',
                'errors' => $e->errors()
            ], 422);
        } catch (\Exception $e) {
            \Log::error('Error while creating user: ' . $e->getMessage());
    
            return response()->json([
                'message' => 'Something went wrong',
            ], 500);
        }
    }
    
    public function editUser(Request $request, $id) {
        $user = User::findOrFail($id);
    
        $data = $request->only(['name', 'email', 'employee_id']);
    
        $plainPassword = null;
        if ($request->filled('password')) {
            $plainPassword = $request->input('password');
            $data['password'] = bcrypt($plainPassword);
        }
    
        $user->update($data);
    
        // ✅ Send update email
        Mail::to($user->email)->send(new UserUpdatedMail(
            $user->name,
            $user->email,
            $user->employee_id,
            $plainPassword // will be null if password not updated
        ));
    
        return response()->json(['message' => 'User updated successfully']);
    }
    

    public function deleteUser($id) {
        $user = User::find($id);
    
        if (!$user) {
            return response()->json(['error' => 'User not found'], 404);
        }
    
        // Delete all tasks assigned to the user
        Task::where('assigned_to', $id)->delete();
        LeaveRequest::where('user_id', $id)->delete();
        $user->delete();
        return response()->json(['message' => 'User deleted successfully'], 200);
    }
    
    

    // Manage tasks (CRUD)
    public function addTask(Request $request) {
        try {
            $validated = $request->validate([
                'title' => 'required',
                'description' => 'required',
                'assigned_to' => 'required|exists:users,id',
                'project_name' => 'nullable|exists:projects,id',
                'created_by' => 'required|exists:users,id',
                'priority' => 'required|in:Low,Medium,High',
                'end' => 'required|date',
                'end_time' => 'required|date_format:H:i'
            ]);
    
            // Set default status
            $validated['status'] = 'pending';
    
            // Create task
            $task = Task::create($validated);
    
            // Create notification
            Notification::create([
                'user_id' => $task->assigned_to,
                'message' => "New task assigned: <strong>{$task->title}</strong>",
                'is_read' => false,
                'task_id' => $task->id
            ]);
    
            // Return full task object
            return response()->json([
                'success' => true,
                'message' => 'Task created successfully',
                'task' => $task
            ]);
        } catch (ValidationException $e) {
            return response()->json([
                'message' => 'Validation error',
                'errors' => $e->errors()
            ], 422);
        }
    }
    
    
    public function uploadImage(Request $request)
    {
        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $path = $file->store('uploads', 'public'); // stores in storage/app/public/uploads
            $url = asset('storage/' . $path); // full public URL to access image

            return response()->json(['url' => $url]);
        }

        return response()->json(['error' => 'No file uploaded'], 400);
    }

    public function editTask(Request $request, $id) {
        
        $task = Task::findOrFail($id);
        $task->update($request->only(['title','description','priority','end','end_time','project_name']));
        Notification::create([
            'user_id' => $assignedUserId,
            'title' => 'New Task Assigned',
            'message' => 'You have a new task: ' . $task->title,
            'task_id' => $task->id
        ]);
        
        return response()->json(['message' => 'Task updated successfully']);
    }

    public function deleteTask(Request $request, $id)
    {
        $user = auth()->user();
        \Log::info("Authenticated User: ", [$user]);
    
        if (!$user || $user->role !== 'admin') {
            return response()->json(['message' => 'Unauthorized'], 403);
        }
    
        $task = Task::find($id);
    
        if (!$task) {
            return response()->json(['message' => 'Task not found'], 404);
        }
    
        try {
            $task->delete();
            return response()->json(['message' => 'Task deleted successfully'], 200);
        } catch (\Exception $e) {
            \Log::error('Delete Task Error: ' . $e->getMessage());
            return response()->json(['message' => 'Error deleting task'], 500);
        }
    }
    

    
    public function viewAllTasks()
{
    $tasks = Task::all(); // Fetch all tasks
    $projects = Project::all(); 
    // dd($tasks);
    return view('tasks', compact('tasks','projects')); // Keep tasks.blade.php unaffected
}

}