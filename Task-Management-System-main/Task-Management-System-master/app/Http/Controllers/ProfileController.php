<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;

class ProfileController extends Controller
{
    public function updateProfile(Request $request, $id)
    {
        $user = User::find($id);
    
        if (!$user) {
            return back()->with('error', 'User not found.');
        }
    
        $request->validate([
            'first_name' => 'nullable|string|max:255',
            'last_name' => 'nullable|string|max:255',
            'gender' => 'nullable|string|max:10',
            'role' => 'nullable|string|max:50',
            'phone' => 'nullable|string|max:20',
            'dob' => 'nullable|date',
            'email' => 'nullable|email|max:255|unique:users,email,' . $id,
            'country' => 'nullable|string|max:100',
            'profile_picture' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);
    
        // Allow updates only if the user has not edited before (except phone)
        if (!$user->is_edited || $request->hasAny([
            'first_name', 'last_name', 'gender', 'role', 'dob', 
            'country', 
        ])) {
            $user->fill($request->only([
                'first_name', 'last_name', 'gender', 'role', 'dob', 
                'country', 
            ]));
            $user->is_edited = true; // Mark as edited
        }
        
    
        // Always allow phone number update
        if ($request->has('phone')) {
            $user->phone = $request->phone;
        }
    
        // Handle Profile Picture Upload
        if ($request->hasFile('profile_picture')) {
            // Delete old file
            if ($user->profile_picture) {
                Storage::delete('public/uploads/' . $user->profile_picture);
            }
    
            $file = $request->file('profile_picture');
            $filename = time() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('uploads'), $filename);
            $user->profile_picture = $filename;
        }
    
        $user->save(); // Save all changes
    
        return back()->with('success', 'Profile updated successfully!');
    }

    public function handleProfile(Request $request, $id)
    {
        // Validate input
        $validated = $request->validate([
            'employee_id' => 'required|string|max:255',
            'full_name' => 'nullable|string|max:255',
            'gender' => 'nullable|string|max:10',
            'dob' => 'nullable|date',
            'marital_status' => 'nullable|string|max:20',
            'country' => 'nullable|string|max:50',
            'parentName' => 'nullable|string|max:255',
            'mobileNumber' => 'nullable|string|max:20',
            'alternatePhone' => 'nullable|string|max:20',
            'email' => 'required|email|max:255',
    
            // Address and IDs
            'presentAddress' => 'nullable|string|max:500',
            'permanentAddress' => 'nullable|string|max:500',
            'panNumber' => 'nullable|string|max:20',
            'aadhaarNumber' => 'nullable|string|max:20',
            'passportNumber' => 'nullable|string|max:20',
            'drivingLicense' => 'nullable|string|max:20',
            'voterId' => 'nullable|string|max:20',
    
            // Education and Experience
            // 'highestQualification' => 'nullable|string|max:255',
            // 'institutionName' => 'nullable|string|max:255',
            // 'yearOfPassing' => 'nullable|string|max:10',
            // 'previousEmployers' => 'nullable|string|max:255',
            // 'totalExperience' => 'nullable|string|max:50',
            // 'relevantExperience' => 'nullable|string|max:50',
    
            // Medical & Emergency Info
            'bloodGroup' => 'nullable|string|max:10',
            'medicalConditions' => 'nullable|string|max:255',
            'emergencyContactName' => 'nullable|string|max:255',
            'emergencyContactRelationship' => 'nullable|string|max:100',
            'emergencyContactNumber' => 'nullable|string|max:20',

            
            // Education Fields (ADDED THESE VALIDATION RULES)
            'tenthInstitution' => 'nullable|string|max:255',
            'tenthBoard' => 'nullable|string|max:255',
            'tenthYear' => 'nullable|integer|min:1950|max:2099',
            'tenthScore' => 'nullable|string|max:50',
            
            'twelfthInstitution' => 'nullable|string|max:255',
            'twelfthBoard' => 'nullable|string|max:255',
            'twelfthYear' => 'nullable|integer|min:1950|max:2099',
            'twelfthScore' => 'nullable|string|max:50',
            'twelfthStream' => 'nullable|string|max:50',
            'coreSubjects' => 'nullable|string|max:255',
            
            'ugType' => 'nullable|string|max:50',
            'beBranch' => 'nullable|string|max:100',
            'bscSpecialization' => 'nullable|string|max:100',
            'baSpecialization' => 'nullable|string|max:100',
            'diplomaField' => 'nullable|string|max:100',
            'otherCourse' => 'nullable|string|max:100',
            'ugInstitution' => 'nullable|string|max:255',
            'higherUGEducationBoard' => 'nullable|string|max:255',
            'higherPGEducationBoard' => 'nullable|string|max:255',
            'ugYear' => 'nullable|integer|min:1950|max:2099',
            'ugScore' => 'nullable|string|max:50',
            
            'pgType' => 'nullable|string|max:50',
            'mtechSpecialization' => 'nullable|string|max:100',
            'mbaSpecialization' => 'nullable|string|max:100',
            'otherPgCourse' => 'nullable|string|max:100',
            'pgInstitution' => 'nullable|string|max:255',
            'pgYear' => 'nullable|integer|min:1950|max:2099',
            'pgScore' => 'nullable|string|max:50',
            
            // Work Experience Fields (ADDED THESE VALIDATION RULES)
            'isFresher' => 'nullable|string|in:yes,no',
            'totalYears' => 'nullable|integer|min:0|max:50',
            'totalMonths' => 'nullable|integer|min:0|max:11',
            'currentCompany' => 'nullable|string|max:255',
            'currentDesignation' => 'nullable|string|max:255',
            'currentJoiningDate' => 'nullable|date',
            'currentLeavingDate' => 'nullable|date',

    
            // File uploads
            'resume_file' => 'nullable|file|mimes:pdf,doc,docx|max:2048',
            'address_proof_file' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:2048',
            'offer_letter_file' => 'nullable|file|mimes:pdf,doc,docx|max:2048',
            'profile_picture' => 'nullable|image|mimes:jpg,jpeg,png,gif|max:2048',
            'pan_card_file' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:2048',
            'aadhaar_file' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:2048',
            'passport_file' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:2048',
            'license_file' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:2048',
            'voter_id_file' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:2048',
        ]);

        // dd($validated);
    
        try {
            // Find the user by ID
            $user = User::findOrFail($id);
    
            // Assign basic information
            $user->employee_id = $request->employee_id;
            $user->name = $request->full_name;
            $user->gender = $request->gender;
            $user->dob = $request->dob;
            $user->marital_status = $request->marital_status;
            $user->country = $request->country;
            $user->father_name = $request->parentName;
            $user->phone = $request->mobileNumber;
            $user->alt_phone = $request->alternatePhone;
            $user->email = $request->email;
    
            // Address & ID details
            $user->present_address = $request->presentAddress;
            $user->permanent_address = $request->permanentAddress;
            $user->pan_number = $request->panNumber;
            $user->aadhar_number = $request->aadhaarNumber;
            $user->passport_number = $request->passportNumber;
            $user->driving_license = $request->drivingLicense;
            $user->voter_id_number = $request->voterId;
    
            // Education & Experience
            $user->highest_qualification = $request->highestQualification;
            $user->university = $request->institutionName;
            $user->year_of_passing = $request->yearOfPassing;
            $user->previous_employer = $request->previousEmployers;
            $user->total_experience = $request->totalExperience;
            $user->relevant_experience = $request->relevantExperience;
    
            // Emergency & medical
            $user->blood_group = $request->bloodGroup;
            $user->medical_condition = $request->medicalConditions;
            $user->emergency_contact_name = $request->emergencyContactName;
            $user->emergency_contact_relationship = $request->emergencyContactRelationship;
            $user->emergency_contact_number = $request->emergencyContactNumber;
    
            // Education details (JSON fields)
            $user->secondary_education = $this->buildSecondaryEducation($request);
            $user->higher_secondary_education = $this->buildHigherSecondaryEducation($request);
            $user->undergraduate_education = $this->buildUndergraduateEducation($request);
            $user->post_graduate_education = $this->buildPostGraduateEducation($request);
            $user->work_experience = $this->buildWorkExperience($request);
    
            // Handle file uploads
            $this->handleFileUploads($request, $user);
    
            $user->is_profile_completed = true;
            $user->save();
    
            return redirect('/userlogin/' . $user->id)->with('success', 'Profile submitted successfully!');

    
        } catch (\Exception $e) {
            Log::error('Profile update failed: ' . $e->getMessage());
            return response()->json(['error' => 'Failed to update profile. Please try again.'], 500);
        }
    }
    
    // Helper methods for building education/experience JSON data
    protected function buildSecondaryEducation($request)
    {
        return json_encode([
            'institution_name' => $request->input('tenthInstitution'),
            'board' => $request->input('tenthBoard'),
            'year_of_completion' => $request->input('tenthYear'),
            'score' => $request->input('tenthScore')
        ]);
    }
    
    protected function buildHigherSecondaryEducation($request)
    {
        // dd($request);
        return json_encode([
            'institution_name' => $request->input('twelfthInstitution'),
            'board' => $request->input('twelfthBoard'),
            'year_of_completion' => $request->input('twelfthYear'),
            'score' => $request->input('twelfthScore'),
            'stream' => $request->input('twelfthStream'),
            'core_subjects' => $request->input('coreSubjects')
        ]);
    }
    
    protected function buildUndergraduateEducation($request)
    {
        return json_encode([
            'education_type' => $request->input('ugType'),
            'branch' => $request->input('beBranch') ?? $request->input('bscSpecialization') ?? 
                       $request->input('baSpecialization') ?? $request->input('diplomaField') ?? 
                       $request->input('otherCourse'),
            'institution_name' => $request->input('ugInstitution'),
            'university' => $request->input('higherUGEducationBoard'),
            'year_of_passing' => $request->input('ugYear'),
            'score' => $request->input('ugScore')
        ]);
    }
    
    protected function buildPostGraduateEducation($request)
    {
        if (!$request->filled('pgType')) {
            return null;
        }
    
        return json_encode([
            'education_type' => $request->input('pgType'),
            'specialization' => $request->input('mtechSpecialization') ?? 
                              $request->input('mbaSpecialization') ?? 
                              $request->input('otherPgCourse'),
            'institution_name' => $request->input('pgInstitution'),
            'university' => $request->input('higherPGEducationBoard'),
            'year_of_passing' => $request->input('pgYear'),
            'score' => $request->input('pgScore')
        ]);
    }
    
    protected function buildWorkExperience($request)
    {
        $workExperience = [
            'is_fresher' => $request->input('isFresher') === 'yes'
        ];
    
        if (!$workExperience['is_fresher']) {
            $workExperience['total_experience'] = [
                'years' => $request->input('totalYears'),
                'months' => $request->input('totalMonths')
            ];
    
            $workExperience['current_employment'] = [
                'organization_name' => $request->input('currentCompany'),
                'designation' => $request->input('currentDesignation'),
                'joining_date' => $request->input('currentJoiningDate'),
                'leaving_date' => $request->input('currentLeavingDate'),
                'offer_letter' => $this->storeFile($request->file('currentOfferLetter'), 'documents'),
                'experience_letter' => $this->storeFile($request->file('currentExpLetter'), 'documents')
            ];
    
            // Handle previous employments (you'll need to implement this based on your form)
            $workExperience['previous_employments'] = $this->processPreviousEmployments($request);
    
            $workExperience['resume'] = $this->storeFile($request->file('resumeUpload'), 'resumes');
        }
    
        return json_encode($workExperience);
    }
    
    protected function handleFileUploads($request, $user)
    {
        $fileFields = [
            'resume_file' => 'uploads',
            'address_proof_file' => 'uploads',
            'offer_letter_file' => 'uploads',
            'profile_picture' => 'uploads',
            'pan_card_file' => 'uploads',
            'aadhaar_file' => 'uploads',
            'passport_file' => 'uploads',
            'license_file' => 'uploads',
            'voter_id_file' => 'uploads'
        ];
    
        foreach ($fileFields as $field => $folder) {
            if ($request->hasFile($field)) {
                $file = $request->file($field);
                $fileName = time() . '_' . $field . '.' . $file->getClientOriginalExtension();
                $file->storeAs('public/' . $folder, $fileName);
                $user->{$field} = $fileName;
            }
        }
    }
    
    protected function storeFile($file, $folder)
    {
        if (!$file) {
            return null;
        }
    
        $fileName = time() . '_' . $file->getClientOriginalName();
        $file->storeAs('public/' . $folder, $fileName);
        return $folder . '/' . $fileName;
    }
    
    // Implement this based on how you handle multiple previous employments in your form
    protected function processPreviousEmployments($request)
    {
        $previousEmployments = [];
        
        // Loop through previous employment fields (assuming you have a set of fields like previousCompany1, previousCompany2, etc.)
        $count = $request->input('previousEmploymentCount'); // or any count indicator you may use
        
        for ($i = 1; $i <= $count; $i++) {
            $employment = [
                'organization_name' => $request->input("previousCompany{$i}"),
                'designation' => $request->input("previousDesignation{$i}"),
                'joining_date' => $request->input("previousJoiningDate{$i}"),
                'leaving_date' => $request->input("previousLeavingDate{$i}"),
                'offer_letter' => $this->storeFile($request->file("previousOfferLetter{$i}"), 'documents'),
                'experience_letter' => $this->storeFile($request->file("previousExpLetter{$i}"), 'documents')
            ];
            
            // Only add to the array if there's data
            if (!empty($employment['organization_name'])) {
                $previousEmployments[] = $employment;
            }
        }
        
        return $previousEmployments;
    }
    
}