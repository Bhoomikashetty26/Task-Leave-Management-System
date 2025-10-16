<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use App\Mail\UserAccountMailHR;
use App\Models\LeaveRequest;
use Illuminate\Support\Facades\DB;

class EmployeeController extends Controller
{

    public function Manage()
    {
        $users = User::all(); // Fetch all users from the database
        return view('employees.Manage', compact('users'));
    }
    // Method to display the Add Employee page
    public function create()
    {
        return view('employees.create'); // Returns the "create.blade.php" view
    }
   


    public function store(Request $request)
    {
        Log::info('Employee data received: ', $request->all());
    
        // Validate the input
        $validated = $request->validate([
            'first_name' => 'nullable|string|max:255',
            'last_name' => 'nullable|string|max:255',
            'email' => 'required|email|unique:users,email|max:255',
            'password' => 'required|string|min:6',
            'role' => 'nullable|string|max:50',
            'gender' => 'nullable|string|max:10',
            'phone' => 'nullable|string|max:20',
            'employee_id' => 'required|string|max:255',
            'dob' => 'nullable|date',
            'department' => 'nullable|string|max:255',
            'date_of_joining' => 'nullable|date',
            'employment_type' => 'nullable|string|max:100',
            'work_location' => 'nullable|string|max:255',
            'reporting_manager' => 'nullable|string|max:255',
            'bank_name' => 'nullable|string|max:255',
            'account_holder_name' => 'nullable|string|max:255',
            'account_number' => 'nullable|string|max:50',
            'ifsc_code' => 'nullable|string|max:50',
            'salary_structure' => 'nullable|string|max:255',
            'pf_number' => 'nullable|string|max:100',
            'esi_number' => 'nullable|string|max:100',
        ]);
    
        // Combine first and last name into one 'name' field
        $validated['name'] = trim(($validated['first_name'] ?? '') . ' ' . ($validated['last_name'] ?? ''));
    
        // Store plain password before hashing (for email)
        $plainPassword = $validated['password'];
    
        // Hash the password
        $validated['password'] = bcrypt($validated['password']);
    
        try {
            // Save to users table
            $user = User::create($validated);
           
            // Send account creation email
            Mail::to($user->email)->send(new UserAccountMailHR(
                $user->name,
                $user->email,
                $plainPassword,
                $user->employee_id,
                $user->role,
                $user->phone,
                $user->department,
                $user->date_of_joining,
                $user->employment_type,
                $user->work_location,
                $user->reporting_manager,
                $user->bank_name,
                $user->account_holder_name,
                $user->account_number,
                $user->ifsc_code,
                $user->salary_structure,
                $user->pf_number,
                $user->esi_number
            ));
    
            return response()->json(['message' => 'Employee added successfully and email sent!'], 200);
    
        } catch (\Exception $e) {
            Log::error('Error adding employee: ' . $e->getMessage());
            return response()->json(['message' => 'Error adding employee. Please try again later.'], 500);
        }
    }
    
  
    public function getEmployees(Request $request)
    {
        try {
            $query = DB::table('users')
                ->select(
                    'id',
                    'employee_id',
                    'first_name',
                    'last_name',
                    'email',
                    'role',
                    'phone',
                    'department',
                    'date_of_joining',
                    'gender',
                    'dob',
                    'country',           
                    'marital_status',
                    'father_name',
                    'mother_name',
                    'alt_phone',
                    'pan_number',
                    'aadhar_number',
                    'passport_number',
                    'driving_license',
                    'voter_id_number',
                    'resume_file',
                    'address_proof_file',
                    'offer_letter_file',
                    'highest_qualification',
                    'university',
                    'year_of_passing',
                    'previous_employer',
                    'total_experience',
                    'relevant_experience',
                    'blood_group',
                    'medical_condition',
                    'emergency_contact_name',
                    'emergency_contact_relationship',
                    'emergency_contact_number',
                    'employment_type',
                    'work_location',
                    'reporting_manager',
                    'bank_name',
                    'account_holder_name',
                    'account_number',
                    'ifsc_code',
                    'salary_structure',
                    'pf_number',
                    'esi_number'
                );
    
            // Apply filters
            if ($request->has('department') && $request->department) {
                $query->where('department', $request->department);
            }
            if ($request->has('designation') && $request->designation) {
                $query->where('role', $request->position);
            }
            if ($request->has('employee_id') && $request->employee_id) {
                $query->where('employee_id', 'like', '%' . trim($request->employee_id) . '%');
            }
            $users = $query->get();
    
            return response()->json($users);
        } catch (\Exception $e) {
            // Log the error
            \Log::error('Error fetching employees: ' . $e->getMessage());
    
            // Return a meaningful error response
            return response()->json(['error' => 'An error occurred while fetching data.'], 500);
        }
    }
  
}