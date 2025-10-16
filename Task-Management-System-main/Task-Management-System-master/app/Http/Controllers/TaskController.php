<?php

namespace App\Http\Controllers;

use App\Models\Task;
use App\Models\UserTask;
use App\Models\User;
use App\Models\Notification; // ✅ Correct Model
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;
use App\Notifications\TaskUpdateNotification;
use Carbon\Carbon;
use App\Events\TaskNotificationEvent;


class TaskController extends Controller
{
    public function store(Request $request)
{
    Log::info('Received data:', $request->all());

    // Validation logic
    $request->validate([
        'title' => 'required|string|max:255',
        'description' => 'required|string',
        'assigned_to' => 'required_if:role,admin|integer',
        'project_name' => 'required|exists:projects,id',
        'priority' => 'required|string',
        'status' => 'required|string',
        'role' => 'required|string',
        'end' => 'required|date', // ✅ Ensure end is validated
        'end_time' => 'required|date_format:H:i', 
    ]);

    // Determine if the request is for an admin or user task
    $role = $request->input('role');
    $task = $role === 'admin' ? new Task() : new UserTask(); // Use the respective model

    $task->title = $request->input('title');
    $task->description = $request->input('description');
    $task->priority = $request->input('priority');
    $task->status = $request->input('status');
    $task->created_by = Auth::id(); // ✅ Use Auth instead of raw input
    $task->assigned_to = $role === 'admin' ? $request->input('assigned_to') : Auth::id();
    $task->project_name = $request->input('project_name'); // ✅ Add this line
    $task->end = $request->input('end'); // ✅ Add this line
    $task->end_time = $request->input('end_time');


    $task->save();

    Notification::create([
        'user_id' => $task->assigned_to,
        'message' => "New task assigned: <strong>{$task->title}</strong>",
        'is_read' => false,
    ]);
    

    return response()->json(['message' => 'Task created successfully!'], 201);
}

public function update(Request $request, $id)
{
    // Find the task by ID
    $task = Task::findOrFail($id);

    // Update fields with new values or keep old ones if not provided
    $task->title = $request->input('title', $task->title);
    $task->description = $request->input('description', $task->description);
    $task->status = $request->input('status', $task->status);
    $task->priority = $request->input('priority', $task->priority);
    $task->assigned_to = $request->input('assigned_to', $task->assigned_to);
    $task->project_name = $request->input('project_name', $task->project_name);
    $task->end = $request->input('end', $task->end); // ✅ Fix: Save deadline
    $task->end_time = $request->input('end_time',$task->end_time);

    // Save updated task
    $task->save();

    // ✅ Save Notification After Task is Updated
    Notification::create([
        'user_id' => $task->assigned_to, // Use correct ID
        'message' => "Task <strong>{$task->title}</strong> was updated.",
        'is_read' => false,
    ]);
    
    return response()->json([
        'success' => true,
        'message' => 'Task updated successfully',
        'task' => $task
    ]);
}

    // public function assignTask(Request $request)
    // {
    //     $task = new Task();
    //     $task->title = $request->title;
    //     $task->description = $request->description;
    //     $task->assigned_to = $request->assigned_to;
    //     $task->project_name = $request->project_name; // ✅ Added
    //     $task->status = 'Pending';
    //     $task->save();

    //     // ✅ Save Notification After Task is Assigned
    //     Notification::create([
    //         'user_id' => $task->assigned_to, // Use correct ID
    //         'message' => "Task <strong>{$task->title}</strong> assigned.",
    //         'is_read' => false,
    //     ]);
        
    //     return redirect()->back()->with('success', 'Task assigned successfully!');
    // }
  
    public function index(Request $request)
{
    $tasks = Task::query(); // Start with a query builder

    // Search by title or description
    if ($request->has('search') && !empty($request->search)) {
        $tasks->where(function ($query) use ($request) {
            $query->where('title', 'LIKE', "%{$request->search}%")
                  ->orWhere('description', 'LIKE', "%{$request->search}%")
                  ->orWhere('status', 'LIKE', "%{$request->search}%")
                  ->orWhere('priority', 'LIKE', "%{$request->search}%")
                  ->orWhereDate('created_at', $request->search);
                //  ->orWhere('created_at','LIKE', "%{$request->search}%");
        });
    }

    // Filter by status
    if ($request->has('filter_status') && !empty($request->filter_status)) {
        $tasks->where('status', $request->filter_status);
    }
    if ($request->has('filter_priority') && !empty($request->filter_priority)) {
        $tasks->where('priority', $request->filter_priority);
    }

    // Paginate the results
    $tasks = $tasks->orderBy('created_at', 'desc')->paginate(10);

    return view('filter.index', compact('tasks'));
}
public function show($id)
{
    $task = Task::with('user')->findOrFail($id); // Ensure task has user data
    $user = $task->user; // Get assigned user for the task

    return view('filter.show', compact('task', 'user')); // Pass $user to view
}

public function stores(Request $request)
{
    $task = Task::create([
        'title' => $request->title,
        'description' => $request->description,
        'status' => 'pending',
        'priority' => $request->priority,
        'assigned_to' => $request->assigned_to,
        'created_by' => auth()->id(),
        'end' => $request->end,
    ]);

    event(new TaskNotificationEvent("New Task Created: {$task->title}", $task->id, 'new'));

    return redirect()->back()->with('success', 'Task added successfully!');
}


public function updatePreferences(Request $request)
{
    auth()->user()->update([
        'notification_preferences' => $request->preferences,
    ]);
    return back()->with('success', 'Preferences updated');
}
public function getTaskById($id)
{
    $task = Task::find($id);
    if (!$task) {
        return response()->json(['error' => 'Task not found'], 404);
    }

    return response()->json(['data' => $task]);
}

public function getTasks()
{
    $tasks = Task::with(['assignedTo'])->get();

    return response()->json([
        'data' => $tasks->map(function ($task) {
            return [
                'id' => $task->id,
                'title' => $task->title,
                'description' => $task->description,
                'priority' => $task->priority ?? 'Medium',
                'status' => $task->status,
                'end' => $task->end,
                'created_at' => $task->created_at,
                'assigned_to' => $task->assignedTo ? [
        'id' => $task->assignedTo->id,
        'name' => $task->assignedTo->name
    ] : null
            ];
        })
    ]);
}
public function acceptTask($id)
{
    $task = Task::findOrFail($id);
    if ($task->status === 'Pending') {
        $task->status = 'In Progress';
        $task->start_time = now(); // Store the start time
        $task->save();
        return response()->json(['success' => true, 'message' => 'Task accepted successfully']);
    }
    return response()->json(['success' => false, 'message' => 'Task cannot be accepted']);
}

public function pauseTask($id)
{
    $task = Task::findOrFail($id);
    \Log::info("Task ID: $id, Current Status: " . $task->status);

    if ($task->status === 'In Progress') {
        if ($task->start_time) {
            $task->total_time += now()->diffInSeconds($task->start_time);
        }
        $task->status = 'Paused';
        $task->start_time = null; // Reset start time
        $task->save();
        return response()->json(['success' => true, 'message' => 'Task paused successfully','task_id' => $id, // Return task ID
            'total_time' => gmdate("H:i:s", $task->total_time)]);
    }

    return response()->json(['success' => false, 'message' => 'Task cannot be paused']);
}

public function resumeTask($id)
{
    $task = Task::findOrFail($id);
    if ($task->status === 'Paused') {
        $task->status = 'In Progress';
        $task->start_time = now(); // Restart timer
        $task->save();
        return response()->json(['success' => true, 'message' => 'Task resumed successfully','task_id' => $id ]);
    }
    return response()->json(['success' => false, 'message' => 'Task cannot be resumed']);
}

public function completeTask($id)
{
    $task = Task::findOrFail($id);
    
    if ($task->status !== 'Completed') {
        if ($task->start_time) {
            $task->total_time = ($task->total_time ?? 0) + now()->diffInSeconds($task->start_time);
            $task->start_time = null;
        }
        
        $task->status = 'Completed';
        $task->completed_at = now();
        $task->save();
        $admin = \App\Models\User::where('role', 'admin')->first();
        if ($admin && $task->assignedTo) {
            Notification::create([
                'user_id' => $admin->id,
                'message' => "User '{$task->assignedTo->name}' completed the task: '{$task->title}'",
                'is_read' => false,
            ]);
        }
        return response()->json([
            'success' => true, 
            'message' => 'Task completed successfully',
            'total_time' => $task->total_time, // Send total time in seconds
            'formatted_time' => gmdate("H:i:s", $task->total_time) // Send formatted time in response
        ]);
    }

    return response()->json(['success' => false, 'message' => 'Task is already completed']);
}



public function exportCsv()
{
    $tasks = \App\Models\Task::all();

    $filename = "tasks_" . now()->format('Ymd_His') . ".csv";
    $headers = [
        "Content-type" => "text/csv",
        "Content-Disposition" => "attachment; filename=$filename",
        "Pragma" => "no-cache",
        "Cache-Control" => "must-revalidate, post-check=0, pre-check=0",
        "Expires" => "0"
    ];

    $columns = ['ID', 'Title', 'Description', 'Status', 'Priority', 'Assigned To (ID - Name)', 'Start Date', 'Due Date', 'Completed At'];

    $callback = function() use ($tasks, $columns) {
        $file = fopen('php://output', 'w');
        fputcsv($file, $columns);

        foreach ($tasks as $task) {
            $user = \App\Models\User::find($task->assigned_to);
            $assignedTo = $user ? "{$task->assigned_to} - {$user->name}" : "{$task->assigned_to} - Unknown";

            fputcsv($file, [
                $task->id,
                $task->title,
                strip_tags($task->description),
                $task->status,
                $task->priority,
                $assignedTo,
                $task->created_at,
                $task->end,
                $task->completed_at,
            ]);
        }

        fclose($file);
    };

    return response()->stream($callback, 200, $headers);
}


}