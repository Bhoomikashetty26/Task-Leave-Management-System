<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name','email','password','role','first_name', 'last_name', 'gender',  'phone','dob', 'country', 'language', 'time_zone', 'profile_picture','employee_id','is_edited', 'age',
    'department','marital_status',
        'father_name',
        'mother_name',
        'alt_phone',
        'present_address',
        'permanent_address',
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
        'date_of_joining',
        'employment_type',
        'work_location',
        'reporting_manager',
        'bank_name',
        'account_holder_name',
        'account_number',
        'ifsc_code',
        'salary_structure',
        'pf_number',
        'esi_number',
        'secondary_education',
        'higher_secondary_education',
        'undergraduate_education',
        'post_graduate_education',
        'work_experience',
        'pan_card_file',
        'passport_file',
        'license_file',
        'voter_id_file',
    ];
   
    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
        'secondary_education' => 'array',
        'higher_secondary_education' => 'array',
        'undergraduate_education' => 'array',
        'post_graduate_education' => 'array',
        'work_experience' => 'array',
    ];

    public function tasks()
    {
        return $this->hasMany(Task::class, 'assigned_to');
    }

    public function isAdmin() {
        return $this->role === 'admin';
    }

protected $connection = 'mysql';

// Define the relationship to LeaveRequest
public function leaveRequests()
{
    return $this->hasMany(LeaveRequest::class, 'user_id');
}
}
