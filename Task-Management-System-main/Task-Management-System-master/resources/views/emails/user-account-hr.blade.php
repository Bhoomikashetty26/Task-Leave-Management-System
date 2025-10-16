@component('mail::message')
# Welcome to the Team, {{ $name }}!

We are excited to have you on board. Below are your login details and other important information.

### Your Account Details:

**Full Name:** {{ $name }}  
**Email:** {{ $email }}  
**Employee ID:** {{ $employeeId }}  
**Role:** {{ $role }}  
**Phone:** {{ $phone }}  
**Department:** {{ $department }}  

**Date of Joining:** {{ $date_of_joining }}  
**Employment Type:** {{ $employment_type }}  
**Work Location / Branch:** {{ $work_location }}  
**Reporting Manager:** {{ $reporting_manager }}  

**Bank Name:** {{ $bank_name }}  
**Account Holder Name:** {{ $account_holder_name }}  
**Account Number:** {{ $account_number }}  
**IFSC Code / SWIFT Code:** {{ $ifsc_code }}  

**Salary Structure / Grade:** {{ $salary_structure }}  
**PF Number / UAN:** {{ $pf_number }}  
**ESI Number:** {{ $esi_number }}  

### Your Login Credentials:

**Password:** {{ $password }}

### Login Instructions:

To log in to your account, click the button below and use the provided email and password:

@component('mail::button', ['url' => 'https://taskmanager.websitescheckup.in/login'])

Login to Your Account
@endcomponent

If you face any issues with your login or need assistance, feel free to contact HR or your department manager.

---

### Important Notes:
- Keep your login details secure and do not share your password.
- You will be required to change your password upon your first login for security purposes.

Thank you for joining us!  
We look forward to working with you.

Best regards,  
Metromindz Team

---

@endcomponent
