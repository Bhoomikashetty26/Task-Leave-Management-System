<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\LeaveRequest;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Response;

class LeaveController extends Controller
{
    public function index()
{
    return $this->statistics();
}

    public function leaverequest()
    {
        return view('leave.leaverequest'); // Ensure 'resources/views/leave/index.blade.php' exists
    }
    public function allleave()
    {
        // Fetch all users with their leave requests, sorted by the most recent leave request
        $leaveRequests = User::with(['leaveRequests' => function ($query) {
            $query->orderBy('created_at', 'desc'); // Sort leave requests by creation date (descending)
        }])->get();
    
        // Pass the data to the view
        return view('leave.allleave', compact('leaveRequests'));
    }

        // Method to export filtered leave data
        public function getLeaves(Request $request)
        {
            try {
                // Fetch filtered leave requests
                $query = DB::table('leave_requests')
                    ->join('users', 'leave_requests.user_id', '=', 'users.id')
                    ->select(
                        'users.employee_id',
                        DB::raw("CONCAT(users.first_name, ' ', users.last_name) as name"),
                        'leave_requests.leave_type',
                        'leave_requests.from_date',
                        'leave_requests.to_date',
                        'leave_requests.reason',
                        'leave_requests.status',
                        'leave_requests.duration',
                        'leave_requests.created_at as applied_on',
                        'leave_requests.comment'
                    );
        
                // Apply filters
                if ($request->has('empId') && $request->empId) {
                    $query->where('users.employee_id', 'like', '%' . trim($request->empId) . '%'); // Partial match
                }
                if ($request->has('name') && $request->name) {
                    $query->where(DB::raw("CONCAT(users.first_name, ' ', users.last_name)"), 'like', '%' . trim($request->name) . '%');
                }
                if ($request->has('type') && $request->type) {
                    $query->where('leave_requests.leave_type', trim($request->type));
                }
                if ($request->has('status') && $request->status) {
                    $query->where('leave_requests.status', trim($request->status));
                }
        
                // Fetch the results
                $results = $query->get();
        
                // Return JSON response
                return response()->json($results);
            } catch (\Exception $e) {
                // Log the error
                \Log::error('Error exporting filtered leaves: ' . $e->getMessage());
        
                // Return a meaningful error response
                return response()->json(['error' => 'An error occurred while exporting data.'], 500);
            }
        }
    
    public function calendar()
    {
        return view('leave.calendar'); // Ensure 'resources/views/leave/index.blade.php' exists
    }
    public function dashboard()
    {
        return view('userleave.dashboard'); 
    }
    public function create()
    {
        return view('userleave.userleaverequest'); 
    }
    public function employeeprofile()
    {
        // Get the authenticated user
        $user = auth()->user();
    
        if (!$user) {
            return back()->with('error', 'User not found.');
        }
    
        // Pass the user data to the view
        return view('userleave.employeeprofile', [
            'user' => $user,
        ]);
    }

    public function managerequest()
    {
        $userId = Auth::id(); // Get current user ID
    
        // Fetch only their leave requests from the task_management database and order them by created_at descending
        $leaveRequests = LeaveRequest::where('user_id', $userId)
                                     ->orderBy('created_at', 'desc') // Sort by created_at in descending order (most recent first)
                                     ->get();
    
        return view('userleave.managerequest', compact('leaveRequests'));
    }
    
    public function statistics()
    {
        // From Task Management DB (default)
        $totalEmployees = User::count();
    
        // From Leave Requests Model
        $totalLeaveRequests = LeaveRequest::count();
        $approvedLeaves = LeaveRequest::where('status', 'approved')->count();
        $pendingLeaves = LeaveRequest::where('status', 'pending')->count();
        $rhLeaves = DB::table('leaves')->where('title', 'RH')->count();// Count Restricted Holidays
        $lopLeaves = LeaveRequest::where('leave_type', 'LWP/LoP')->count();
        $leaveTypeCounts = LeaveRequest::selectRaw('leave_type, COUNT(*) as count')
                                        ->groupBy('leave_type')
                                        ->pluck('count', 'leave_type');
    
        // Define all possible leave types
        $allLeaveTypes = [
            'Casual Leave',
            'Sick Leave',
            'Compensatory Off',
            'LWP/LoP',
            'Bereavement Leave',
            'Sabbatical Leave',
            'Paid Leave'
        ];
    
        // Ensure all leave types are included, even if no data is available for a type
        foreach ($allLeaveTypes as $type) {
            $leaveTypeCounts[$type] = $leaveTypeCounts[$type] ?? 0;
        }
    
        return view('leave.index', compact('totalEmployees', 'totalLeaveRequests', 'approvedLeaves', 'pendingLeaves','rhLeaves','lopLeaves', 'leaveTypeCounts'));
    }
    
}
