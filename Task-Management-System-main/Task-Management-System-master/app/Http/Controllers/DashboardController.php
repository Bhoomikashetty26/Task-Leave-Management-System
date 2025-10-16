<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Task;
use App\Models\Data;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    // In your DashboardController (or equivalent)
public function showDashboard()
{
    $statistics = [
        'total_users' => User::count(),
        'total_tasks' => Task::count(),
        'completed_tasks' => Task::where('status', 'completed')->count(),
        'pending_tasks' => Task::whereIn('status', ['pending', 'in progress', 'paused'])->count(),
        'tasks_per_day' => Task::groupBy(DB::raw('DAY(created_at)'))
                              ->select(DB::raw('DAY(created_at) as day'), DB::raw('count(*) as task_count'))
                              ->get(),
    ];
// dd($statistics);
    return view('dashboard', compact('statistics'));
}

    public function showUsers(){
        return view('users');
    }
    public function showTasks(){
        return view('tasks');
    }
    public function index()
    {
        return view('dashboard');
    }
    public function showProjects(){
        return view('project');
    }
    public function notifications()
    {
    $notifications = Notification::where('user_id', auth()->id())
    ->where('is_read', false)
    ->orderBy('created_at', 'desc')
    ->get();

return view('yourview', compact('notifications'));
    }
    public function show(){
        return view('tasks');
    }
    // public function getUserStatistics(){
    //     return view('userlogin');
    // }
    
}
