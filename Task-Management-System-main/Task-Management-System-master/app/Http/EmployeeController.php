<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;

class EmployeeController extends Controller
{

    public function Manage()
    {
        return view('employees.Manage'); // Make sure 'employees/index.blade.php' exists
    }
    // Method to display the Add Employee page
    public function create()
    {
        return view('employees.create'); // Returns the "create.blade.php" view
    }
}