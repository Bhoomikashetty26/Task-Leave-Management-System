<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use Illuminate\Support\Facades\Log;
use App\Models\Leave;
use Illuminate\Support\Facades\Storage;
use App\Models\LeaveRequest;
class UserLeaveController extends Controller
{
    public function store(Request $request)
    {
        // Validate request
        $request->validate([
            'leave_type' => 'required|string',
            'from_date' => 'required|date',
            'to_date' => 'required|date|after_or_equal:from_date',
            'reason' => 'nullable|string',
            'document' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:10240',
        ]);
    
        // Get the authenticated user
        $user = Auth::user();
    
        if (!$user) {
            return response()->json(['error' => 'User not authenticated.'], 401);
        }
        $documentPath = null;
        if ($request->hasFile('document')) {
            $document = $request->file('document');
            // Store the file in the 'leave_documents' directory and get the file path
            $documentPath = $document->store('leave_documents', 'public');
            
            // Store the document path in the session
            session(['documentPath' => $documentPath]);
        }
        
        
        // Calculate the working days (excluding weekends)
        $from = Carbon::parse($request->from_date);
        $to = Carbon::parse($request->to_date);
        $duration = $this->calculateWorkingDays($from, $to);
    
        // Insert into leave_requests table in leave_management DB
        try {
            DB::table('leave_requests')->insert([
                'user_id'       => $user->id, 
                'leave_type'    => $request->leave_type,
                'duration'      => $duration,
                'from_date'     => $request->from_date,
                'to_date'       => $request->to_date,
                'reason'        => $request->reason,
                'document'      => $documentPath,
                'created_at'    => now(),
                'updated_at'    => now(),
            ]);
            // Notify the admin about the leave request
$adminUsers = DB::table('users')->where('role', 'admin')->get(); // Assuming you have 'role' column

foreach ($adminUsers as $admin) {
    DB::table('notifications')->insert([
        'user_id'    => $admin->id,
        'message'    => 'New leave request submitted by ' . $user->name,
        'is_read'    => false,
        'created_at' => now(),
        'updated_at' => now(),
    ]);
}

    
            return response()->json(['success' => 'Leave request submitted successfully.']);
        } catch (\Exception $e) {
            \Log::error('Leave request failed', ['error' => $e->getMessage()]);
            return response()->json(['error' => 'Server error: ' . $e->getMessage()], 500);
        }
    }
    
    /**
     * Calculate the working days between two dates, excluding weekends.
     *
     * @param \Carbon\Carbon $start
     * @param \Carbon\Carbon $end
     * @return int
     */
    protected function calculateWorkingDays($start, $end)
    {
        $workingDays = 0;
    
        // Get all global leave dates (public holidays, etc.)
        $leaveDates = Leave::pluck('start')->map(function ($date) {
            return Carbon::parse($date)->format('Y-m-d');
        })->toArray();
    
        while ($start->lte($end)) {
            $currentDate = $start->format('Y-m-d');
    
            // Exclude weekends and dates in leaveDates
            if (!$start->isWeekend() && !in_array($currentDate, $leaveDates)) {
                $workingDays++;
            }
    
            $start->addDay();
        }
    
        return $workingDays;
    }
    
    

    public function showLeaveStats()
    {
        $userId = Auth::id();
    
        $totalLeaves = DB::table('leave_requests')
            ->where('user_id', $userId)
            ->count();
    
        $approvedLeaves = DB::table('leave_requests')
            ->where('user_id', $userId)
            ->where('status', 'approved')
            ->count();
    
        $pendingLeaves = DB::table('leave_requests')
            ->where('user_id', $userId)
            ->where('status', 'pending')
            ->count();
    
        $cancelledLeaves = DB::table('leave_requests')
            ->where('user_id', $userId)
            ->where('status', 'rejected') // or 'cancelled'
            ->count();
    
        // Leave limit
        $maxLeavesPerYear = 12;
    
        // Calculate remaining
        $remainingLeaves = $maxLeavesPerYear - $approvedLeaves;
    
        return view('userleave.dashboard', compact(
            'totalLeaves',
            'approvedLeaves',
            'pendingLeaves',
            'cancelledLeaves',
            'remainingLeaves',
            'maxLeavesPerYear'
        ));
    }
    
    
    public function showRequests()
    {
        $leaveRequests = DB::table('leave_requests') // Use the updated table name for leave_requests
        ->join('users', 'leave_requests.user_id', '=', 'users.id')
        ->select(
            'leave_requests.id',
            'users.employee_id as employee_id',
            DB::raw("CONCAT(users.first_name, ' ', users.last_name) as employee_name"),
            'leave_requests.from_date',
            'leave_requests.to_date',
            'leave_requests.reason',
            'leave_requests.duration',
            'leave_requests.status'
        )
        ->orderBy('leave_requests.created_at', 'desc')
        ->get();
    
    
        return view('leave.leaverequest', compact('leaveRequests'));
    }
    public function updateLeaveStatus(Request $request)
    {
        // Validate incoming data
        $request->validate([
            'leave_request_id' => 'required|integer', // Ensure the leave_request_id is passed
            'action' => 'required|in:approved,rejected', // The action can be 'approved' or 'rejected'
            'comment' => 'nullable|string', // The comment is optional
        ]);
    
        // Start a database transaction
        DB::beginTransaction();
        try {
            // Get the leave request by leave_request_id and check if it's pending
            $leaveRequest = DB::table('leave_requests')
                ->where('id', $request->leave_request_id) // Using 'id' for leave request
                ->where('status', 'pending') // Make sure it's a pending request
                ->first();
    
            if (!$leaveRequest) {
                // If no matching leave request found or it's already processed
                return response()->json(['success' => false, 'message' => 'No pending leave request found for the given ID.']);
            }
    
            // Get the user associated with the leave request
            $user = DB::table('users')->where('id', $leaveRequest->user_id)->first();
    
            // Update the status based on action (approve or reject)
            DB::table('leave_requests')
                ->where('id', $leaveRequest->id)
                ->update([
                    'status' => $request->action, // Set status as 'approve' or 'rejected'
                    'comment' => $request->comment,
                    'updated_at' => now(),
                ]);
    
            // Insert notification for the user
            DB::table('notifications')->insert([
                'user_id' => $user->id, // User receiving the notification
                'message' => 'Your leave request has been ' . $request->action . ' by the admin. Comment: ' . $request->comment,
                'is_read' => false,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
    
            // Commit the transaction
            DB::commit();
    
            return response()->json(['success' => true, 'message' => 'Leave request updated successfully and user notified.']);
        } catch (\Exception $e) {
            // Rollback the transaction in case of error
            DB::rollBack();
    
            // Log the error for debugging purposes
            \Log::error('Error updating leave request: ' . $e->getMessage());
    
            // Return an error response
            return response()->json(['success' => false, 'message' => 'An error occurred while updating the leave request.']);
        }
    }
    
    public function userLeaveRequestForm()
{
    // Fetch all leave dates
    $leaveDates = Leave::pluck('start')->map(function ($date) {
        return \Carbon\Carbon::parse($date)->format('Y-m-d');
    });

    // Count approved leaves for the authenticated user
    $approvedLeaves = DB::table('leave_requests')
        ->where('user_id', auth()->id())
        ->where('status', 'approved')
        ->count();

    // Define maximum leaves per year
    $maxLeavesPerYear = 12;

    // Calculate remaining leaves, ensuring it does not go below 0
    $remainingLeaves = max(0, $maxLeavesPerYear - $approvedLeaves);

    // Pass data to the view
    return view('userleave.userleaverequest', [
        'leaveDates' => $leaveDates,
        'remainingLeaves' => $remainingLeaves,
        'isLop' => $approvedLeaves > $maxLeavesPerYear, // Add a flag for LoP
    ]);
}
    
public function update(Request $request)
{
    $request->validate([
        'leave_id' => 'nullable|exists:leave_requests,id',
        'leave_type' => 'nullable|string',
        'from_date' => 'nullable|date',
        'to_date' => 'nullable|date|after_or_equal:from_date',
        'reason' => 'nullable|string',
        'document' => 'nullable|file|mimes:pdf,jpg,png|max:2048',
    ]);

    $leave = LeaveRequest::findOrFail($request->leave_id);

    if ($request->hasFile('document')) {
        // Delete old document if exists
        if ($leave->document) {
            Storage::delete($leave->document);
        }

        // Store the new document
        $documentPath = $request->file('document')->store('leave_documents');
        $request->merge(['document' => $documentPath]);
    }

    // Recalculate duration
    $from = Carbon::parse($request->from_date);
    $to = Carbon::parse($request->to_date);
    $duration = $this->calculateWorkingDays($from, $to);
    $request->merge([
        'duration' => $duration,
        'status' => 'pending' // ⚠️ Reset status to pending on update
    ]);

    // Update the leave request
    $leave->update($request->except('leave_id'));
    $user = Auth::user(); // Make sure user is available

    $adminUsers = DB::table('users')->where('role', 'admin')->get(); // Adjust role column as needed
    foreach ($adminUsers as $admin) {
        DB::table('notifications')->insert([
            'user_id'    => $admin->id,
            'message'    => 'Leave request updated by ' . $user->name,
            'is_read'    => false,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }
    return redirect()->back()->with('success', 'Leave application updated successfully and sent for approval');
}
}