<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Leave;
use Illuminate\Support\Facades\Validator;

class LeaveCalendarController extends Controller
{
    // Load calendar view
    public function calendar()
    {
        return view('calendar');
    }
    public function index()
    {
        try {
            $leaves = Leave::all(); // or however you're fetching
            return response()->json($leaves);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }
    
    // Get all leaves as JSON
    public function getLeaves()
    {
        try {
            $leaves = Leave::all();
            return response()->json($leaves);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Failed to fetch leaves'], 500);
        }
    }

    // Store new leave
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'title' => 'required|string|max:255',
            'start' => 'required|date',
            'color' => 'nullable|string',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $leave = Leave::create([
            'title' => $request->title,
            'start' => $request->start,
            'color' => $request->color ?? '#3788d8',
        ]);

        return response()->json($leave);
    }

    // Show a specific leave
    public function show($id)
    {
        try {
            $leave = Leave::findOrFail($id);
            return response()->json($leave);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Leave not found'], 404);
        }
    }

    // Update an existing leave
    public function update(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'title' => 'required|string|max:255',
            'start' => 'required|date',
            'color' => 'nullable|string',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        try {
            $leave = Leave::findOrFail($id);
            $leave->update([
                'title' => $request->title,
                'start' => $request->start,
                'color' => $request->color ?? '#3788d8',
            ]);
            return response()->json($leave);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Leave not found or update failed'], 500);
        }
    }

    // Delete a leave
    public function destroy($id)
    {
        try {
            $leave = Leave::findOrFail($id);
            $leave->delete();
            return response()->json(['success' => 'Leave deleted']);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Leave not found or delete failed'], 500);
        }
    }
}
