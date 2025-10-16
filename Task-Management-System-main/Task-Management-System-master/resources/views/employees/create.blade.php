@extends('layout')
@section('content')

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Employee</title>
    <!-- Font Awesome Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <!-- Custom Styles -->
    <style>
        
        /* Global Styles */
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            background-color: #f5f5f5;
        }
        
.form-row {
    display: flex;
    gap: 20px;
    flex-wrap: wrap;
    justify-content: space-between;
}

.form-group {
    flex: 1;
    min-width: 300px; /* Prevent fields from shrinking too much */
}

.sidebar {
    width: 250px;
    position: fixed;
    left: 0;
    top: 0;
    bottom: 0;
    background-color: linear-gradient(135deg, #008080, #005c99);
    padding: 20px;
    color: white;
}
input, select, button {
    width: 100%; /* Make form elements full width */
    padding: 10px;
    margin-top: 5px;
    border: 1px solid #ccc;
    border-radius: 5px;
}


.main-content {
    margin-left: 270px; /* Ensure form starts after sidebar */
    padding: 20px;
}


        h2 {
            text-align: center;
            color: #333;
            margin-bottom: 20px;
        }
        .form-row {
            display: flex;
            gap: 20px;
            margin-bottom: 15px;
            flex-wrap: wrap; /* Wrap fields if screen size is small */
        }
        .form-group {
            flex: 1;
            min-width: 200px; /* Prevent fields from becoming too narrow */
        }
        .form-group label {
            display: block;
            margin-bottom: 5px;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 1px;
            font-size: 12px;
            color: #666;
        }
        .form-group input,
        .form-group textarea,
        .form-group select {
            width: 100%;
            padding: 8px;
            box-sizing: border-box;
            border: 1px solid #ccc;
            border-radius: 4px;
        }
        button {
            display: inline-block;
            padding: 10px 20px;
            background-color: #008080;
            color: white;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            margin-top: 20px;
        }
        button:hover {
            background-color: #006666;
        }
        #message {
            margin-top: 10px;
            font-weight: bold;
        }
        #message.success {
            color: green;
        }
        #message.error {
            color: red;
        }
        /* Placeholder Icons */
        .form-group input::placeholder {
            font-style: italic;
        }
        .form-group input[type="text"]::before,
        .form-group input[type="email"]::before,
        .form-group input[type="number"]::before,
        .form-group input[type="password"]::before {
            content: attr(placeholder);
            position: absolute;
            left: 10px;
            top: 50%;
            transform: translateY(-50%);
            font-size: 14px;
            color: #aaa;
            pointer-events: none;
        }
        .form-group input:focus::before {
            display: none;
        }
        .form-group input[type="file"] + label {
            display: inline-block;
            padding: 8px 12px;
            background-color: #f0f0f0;
            border: 1px solid #ccc;
            border-radius: 4px;
            cursor: pointer;
        }
        .form-group input[type="file"] {
            display: none;
        }
      
    </style>
<style>
    /* Global Styles */
    body {
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        margin: 0;
        padding: 0;
        background-color: #f8fafc;
        color: #334155;
        line-height: 1.6;
    }

    /* Main Content Container */
    .main-content {
        margin-left: 270px;
        padding: 30px;
        max-width: 1200px;
    }

    /* Form Header */
    h2 {
        text-align: center;
        color: #008080;
        margin-bottom: 30px;
        font-size: 28px;
        font-weight: 600;
        letter-spacing: 0.5px;
        position: relative;
    }

    h2::after {
        content: '';
        display: block;
        width: 80px;
        height: 4px;
        background: #008080;
        margin: 10px auto;
        border-radius: 2px;
    }

    /* Form Container */
    #addEmployeeForm {
        background: white;
        padding: 30px;
        border-radius: 12px;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
    }

    /* Section Titles */
    .section-title {
        display: flex;
        align-items: center;
        gap: 10px;
        color: #008080;
        font-size: 18px;
        font-weight: 600;
        margin: 25px 0 15px;
        padding-bottom: 8px;
        border-bottom: 2px solid #e2e8f0;
    }

    .section-title i {
        font-size: 20px;
    }

    /* Form Layout */
    .form-row {
        display: flex;
        gap: 25px;
        margin-bottom: 20px;
        flex-wrap: wrap;
    }

    .form-group {
        flex: 1;
        min-width: 280px;
    }

    /* Form Labels */
    .form-group label {
        display: block;
        margin-bottom: 8px;
        font-weight: 500;
        color: #475569;
        font-size: 14px;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .required-field::after {
        content: ' *';
        color: #dc2626;
    }

    /* Form Inputs */
    .form-group input,
    .form-group select,
    .form-group textarea {
        width: 100%;
        padding: 12px 15px;
        border: 1px solid #e2e8f0;
        border-radius: 8px;
        font-size: 14px;
        transition: all 0.3s ease;
        background-color: #f8fafc;
    }

    .form-group input:focus,
    .form-group select:focus,
    .form-group textarea:focus {
        outline: none;
        border-color: #008080;
        box-shadow: 0 0 0 3px rgba(0, 128, 128, 0.1);
        background-color: white;
    }

    /* Date Inputs */
    input[type="date"] {
        appearance: none;
        position: relative;
    }

    input[type="date"]::-webkit-calendar-picker-indicator {
        position: absolute;
        top: 0;
        right: 0;
        width: 100%;
        height: 100%;
        opacity: 0;
        cursor: pointer;
    }

    /* Submit Button */
    button[type="submit"] {
        background-color: #008080;
        color: white;
        border: none;
        padding: 12px 24px;
        font-size: 16px;
        font-weight: 500;
        border-radius: 8px;
        cursor: pointer;
        transition: all 0.3s ease;
        margin-top: 30px;
        display: block;
        width: 200px;
        margin-left: auto;
        margin-right: auto;
        letter-spacing: 0.5px;
    }

    button[type="submit"]:hover {
        background-color: #006666;
        transform: translateY(-2px);
        box-shadow: 0 4px 8px rgba(0, 128, 128, 0.2);
    }

    /* Message Display */
    #message {
        margin-top: 20px;
        padding: 12px;
        border-radius: 8px;
        text-align: center;
        font-weight: 500;
    }

    #message.success {
        background-color: #f0fdf4;
        color: #16a34a;
        border: 1px solid #bbf7d0;
    }

    #message.error {
        background-color: #fef2f2;
        color: #dc2626;
        border: 1px solid #fecaca;
    }

    /* Placeholder Styling */
    ::placeholder {
        color: #94a3b8;
        opacity: 1;
    }

    /* Responsive Design */
    @media (max-width: 768px) {
        .main-content {
            margin-left: 0;
            padding: 20px;
        }

        .form-row {
            gap: 15px;
        }

        .form-group {
            min-width: 100%;
        }

        button[type="submit"] {
            width: 100%;
        }
    }

    /* Sidebar Styles */
    .sidebar {
        width: 250px;
        background: linear-gradient(135deg, #008080, #005c99);
        color: white;
        padding: 25px 20px;
        min-height: 100vh;
        position: fixed;
        box-shadow: 2px 0 10px rgba(0, 0, 0, 0.1);
    }

    .sidebar h2 {
        text-align: center;
        margin-bottom: 30px;
        font-size: 20px;
        color: white;
    }

    .sidebar ul {
        list-style: none;
        padding: 0;
    }

    .sidebar ul li {
        margin-bottom: 12px;
    }

    .sidebar ul li a {
        color: rgba(255, 255, 255, 0.9);
        text-decoration: none;
        padding: 12px 15px;
        display: block;
        border-radius: 6px;
        transition: all 0.3s ease;
        font-size: 15px;
    }

    .sidebar ul li a:hover,
    .sidebar ul li a.active {
        background: rgba(255, 255, 255, 0.15);
        color: white;
    }

    .sidebar ul li a i {
        margin-right: 10px;
        width: 20px;
        text-align: center;
    }
    .required::after {
            content: ' *';
            color: red;
        }
</style>
<body>
    <h2>Add Employee</h2>
    <form id="addEmployeeForm" enctype="multipart/form-data">
        <!-- Row 1 -->
        <div class="section-title">
            <i class="fas fa-user"></i>
            <span>Personal Information</span>
        </div>
        <br>
        <div class="form-row">
            <div class="form-group">
                <label>ID NUMBER <span class="required"></span></label>
                <input type="text" id="employee_id" name="employee_id" placeholder="ID number" required />
            </div>
            <div class="form-group">
                <label>GENDER <span class="required"></span></label>
                <select id="gender" name="gender" required>
                    <option value="male">Male</option>
                    <option value="female">Female</option>
                    <option value="other">Other</option>
                </select>
            </div>
        </div>
        <!-- Row 2 -->
        <div class="form-row">
            <div class="form-group">
                <label>FIRST NAME<span class="required"></span></label>
                <input type="text" id="first_name" name="first_name" placeholder="First name" required />
            </div>
            <div class="form-group">
                <label>LAST NAME</label>
                <input type="text" id="last_name" name="last_name" placeholder="Last name" required />
            </div>
        </div>
        <!-- Row 3 -->
        <div class="form-row">
            <div class="form-group">
                        <label class="required-field">Date of Birth</label>
                        <input type="date" id="dob" name="dob" required />
                    </div>
            <!-- <div class="form-group">
                <label>AGE</label>
                <input type="number" id="age" name="age" placeholder="Age" required />
            </div> -->
            <!-- <div class="form-group">
                <label>EMAIL</label>
                <input type="email" id="email" name="email" placeholder="Email" required />
            </div> -->
            <div class="form-group">
                <label>CONTACT <span class="required"></span></label>
                <input type="tel" id="phone" name="phone" placeholder="Phone number" required />
            </div>
           
        </div>
        <!-- Row 4 -->
        <div class="section-title">
            <i class="fas fa-briefcase"></i>
            <span>Employment Details</span>
        </div>
        <br>
        <div class="form-row">
            <div class="form-group">
                <label>DEPARTMENT <span class="required"></span></label>
                <select id="department" name="department" required>
                    <option value="IT">IT</option>
                    <option value="HR">HR</option>
                    <option value="Sales">Sales</option>
                    <option value="Marketing">Marketing</option>
                </select>
            </div>
            <div class="form-group">
                <label>DESIGNATION <span class="required"></span></label>
                <input type="text" id="role" name="role" placeholder="Designation" required />
            </div>   
                     
        </div>
        <div class="form-row">
        <div class="form-group">
                <label>Date of Joining <span class="required"></span></label>
                <input type="date" id="date_of_joining" name="date_of_joining" required placeholder=" ">
            </div> 
            <div class="form-group">
            <label for="employment_type">Employment Type <span class="required"></span></label>
                <select id="employment_type" name="employment_type" required>
                    <option value="" disabled selected hidden></option>
                    <option value="Full-Time">Full-Time</option>
                    <option value="Part-Time">Part-Time</option>
                    <option value="Contract">Contract</option>
                </select>           
            </div>
         </div>
         <div class="form-row">
         <div class="form-group">
         <label for="work_location">Work Location / Branch <span class="required"></span></label>
                <input type="text" id="work_location" name="work_location" required placeholder=" ">               
            </div>
            <div class="form-group">
            <label for="reporting_manager">Reporting Manager <span class="required"></span></label>    
            <input type="text" id="reporting_manager" name="reporting_manager" required placeholder=" ">
                
            </div>
            </div>
            <div class="form-row">
         <div class="form-group">
                <label>Office EMAIL <span class="required"></span></label>
                <input type="email" id="email" name="email" placeholder="Email" required />
            </div>
            <div class="form-group">
                <label>PASSWORD <span class="required"></span></label>
                <input type="password" id="password" placeholder="Enter password" required/>
            </div>
         </div>
         
         
         <div class="section-title">
            <i class="fas fa-university"></i>
            <span>Bank & Salary Information</span>
        </div>
        <br>
        <div class="form-row">
            <div class="form-group">
            <label for="bank_name">Bank Name <span class="required"></span></label>
                <input type="text" id="bank_name" name="bank_name" required placeholder=" ">
                
            </div>
            <div class="form-group">
            <label for="account_holder_name">Account Holder Name <span class="required"></span></label>
                <input type="text" id="account_holder_name" name="account_holder_name" required placeholder=" ">
                
            </div>
        </div>
        
        <div class="form-row">
            <div class="form-group">
            <label for="account_number">Account Number <span class="required"></span></label>
                <input type="text" id="account_number" name="account_number" required placeholder=" ">
                
            </div>
            <div class="form-group">
            <label for="ifsc_code">IFSC Code <span class="required"></span> </label>
                <input type="text" id="ifsc_code" name="ifsc_code" required placeholder=" ">
                
            </div>
        </div>
        <div class="form-row">
            <div class="form-group">
            <label for="salary_structure">Salary Structure / Grade <span class="required"></span></label>
                <input type="text" id="salary_structure" name="salary_structure" required placeholder=" ">
                
            </div>
            <div class="form-group">
            <label for="pf_number">PF Number / UAN <span class="required"></span></label>
                <input type="text" id="pf_number" name="pf_number" placeholder=" ">
               
            </div>
            <div class="form-group">
            <label for="esi_number">ESI Number <span class="required"></span></label>
                <input type="text" id="esi_number" name="esi_number" placeholder=" ">
                
            </div>
        </div>
        <!-- Submit Button -->
        <button type="submit">Submit</button>
        <p id="message"></p>
    </form>

    <script>
 document.getElementById("addEmployeeForm").addEventListener("submit", async (e) => {
    e.preventDefault();

    const submitButton = document.querySelector("#addEmployeeForm button[type='submit']");
    submitButton.disabled = true; // Disable to prevent multiple submissions

    const formData = new FormData();
    formData.append("employee_id", document.getElementById("employee_id").value);
    formData.append("gender", document.getElementById("gender").value);
    formData.append("first_name", document.getElementById("first_name").value);
    formData.append("last_name", document.getElementById("last_name").value);
    formData.append("dob", document.getElementById("dob").value);
    formData.append("email", document.getElementById("email").value);
    formData.append("phone", document.getElementById("phone").value);
    formData.append("department", document.getElementById("department").value);
    formData.append("role", document.getElementById("role").value);
    formData.append("password", document.getElementById("password").value);
    formData.append("date_of_joining", document.getElementById("date_of_joining").value);
    formData.append("employment_type", document.getElementById("employment_type").value);
    formData.append("work_location", document.getElementById("work_location").value);
    formData.append("reporting_manager", document.getElementById("reporting_manager").value);
    formData.append("bank_name", document.getElementById("bank_name").value);
    formData.append("account_holder_name", document.getElementById("account_holder_name").value);
    formData.append("account_number", document.getElementById("account_number").value);
    formData.append("ifsc_code", document.getElementById("ifsc_code").value);
    formData.append("salary_structure", document.getElementById("salary_structure").value);
    formData.append("pf_number", document.getElementById("pf_number").value);
    formData.append("esi_number", document.getElementById("esi_number").value);

    const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
    const messageElement = document.getElementById("message");

    try {
        const response = await fetch("/employees/store", {
            method: "POST",
            headers: {
                "X-CSRF-TOKEN": csrfToken
            },
            body: formData,
        });

        if (response.ok) {
            const result = await response.json();
            messageElement.textContent = result.message || "Employee added successfully and email sent!";
            messageElement.className = "success";
            document.getElementById("addEmployeeForm").reset();
        } else {
            const errorText = await response.text();
            console.log("Error response:", errorText);
            messageElement.textContent = errorText || "Failed to add employee.";
            messageElement.className = "error";
        }
    } catch (error) {
        console.error("Error adding employee:", error);
        messageElement.textContent = "An error occurred while adding the employee.";
        messageElement.className = "error";
    } finally {
        submitButton.disabled = false; // Re-enable the button after request completes
    }
});



    </script>
</body>


@endsection