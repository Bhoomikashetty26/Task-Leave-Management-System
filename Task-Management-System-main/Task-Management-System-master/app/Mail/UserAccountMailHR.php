<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class UserAccountMailHR extends Mailable
{
    use Queueable, SerializesModels;

    public $name, $email, $password, $employeeId, $role, $phone, $department;
    public $date_of_joining, $employment_type, $work_location, $reporting_manager;
    public $bank_name, $account_holder_name, $account_number, $ifsc_code;
    public $salary_structure, $pf_number, $esi_number;

    public function __construct(
        $name, $email, $password, $employeeId, $role, $phone, $department,
        $date_of_joining, $employment_type, $work_location, $reporting_manager,
        $bank_name, $account_holder_name, $account_number, $ifsc_code,
        $salary_structure, $pf_number, $esi_number
    ) {
        $this->name = $name;
        $this->email = $email;
        $this->password = $password;
        $this->employeeId = $employeeId;
        $this->role = $role;
        $this->phone = $phone;
        $this->department = $department;

        $this->date_of_joining = $date_of_joining;
        $this->employment_type = $employment_type;
        $this->work_location = $work_location;
        $this->reporting_manager = $reporting_manager;

        $this->bank_name = $bank_name;
        $this->account_holder_name = $account_holder_name;
        $this->account_number = $account_number;
        $this->ifsc_code = $ifsc_code;

        $this->salary_structure = $salary_structure;
        $this->pf_number = $pf_number;
        $this->esi_number = $esi_number;
    }

    public function build()
    {
        return $this->markdown('emails.user-account-hr')
            ->with([
                'name' => $this->name,
                'email' => $this->email,
                'password' => $this->password,
                'employeeId' => $this->employeeId,
                'role' => $this->role,
                'phone' => $this->phone,
                'department' => $this->department,

                'date_of_joining' => $this->date_of_joining,
                'employment_type' => $this->employment_type,
                'work_location' => $this->work_location,
                'reporting_manager' => $this->reporting_manager,

                'bank_name' => $this->bank_name,
                'account_holder_name' => $this->account_holder_name,
                'account_number' => $this->account_number,
                'ifsc_code' => $this->ifsc_code,

                'salary_structure' => $this->salary_structure,
                'pf_number' => $this->pf_number,
                'esi_number' => $this->esi_number,
            ]);
    }
}
