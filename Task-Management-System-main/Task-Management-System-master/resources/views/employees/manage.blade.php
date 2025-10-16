@extends('layout')
@section('content')
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Employee Management</title>
    <!-- Font Awesome Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- DataTables CSS -->
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.4/css/jquery.dataTables.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/select/1.7.0/css/select.dataTables.min.css">
    <!-- Custom Styles -->
    <style>
        :root {
            --primary-color: #008080;
            --secondary-color: #006666;
            --success-color: #4cc9f0;
            --danger-color: #f72585;
            --warning-color: #f8961e;
            --info-color: #4895ef;
            --light-color: #f8f9fa;
            --dark-color: #212529;
            --border-radius: 8px;
            --box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            --transition: all 0.3s ease;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            margin: 0;
            padding: 0;
            background-color: #f8fafc;
            color: #334155;
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
            padding-bottom: 15px;
            border-bottom: 1px solid #e2e8f0;
        }

        .header h2 {
            margin: 0;
            color: var(--primary-color);
            font-size: 28px;
            font-weight: 600;
        }

        .btn {
            padding: 10px 20px;
            border-radius: var(--border-radius);
            border: none;
            cursor: pointer;
            font-weight: 500;
            transition: var(--transition);
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }

        .btn-primary {
            background-color: var(--primary-color);
            color: white;
        }

        .btn-primary:hover {
            background-color: var(--secondary-color);
            transform: translateY(-2px);
        }

        .table-container {
            margin-top: 20px;
            border-radius: var(--border-radius);
            overflow: hidden;
            box-shadow: var(--box-shadow);
        }

        table.dataTable {
            width: 100% !important;
            margin: 0 !important;
            border-collapse: collapse;
        }

        table.dataTable thead th {
            background-color: var(--primary-color);
            color: white;
            font-weight: 500;
            padding: 15px;
            text-align: left;
        }

        table.dataTable tbody td {
            padding: 12px 15px;
            border-bottom: 1px solid #e2e8f0;
            vertical-align: middle;
        }

        table.dataTable tbody tr:hover {
            background-color: #f1f5f9;
        }

        .status-badge {
            display: inline-block;
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 500;
            text-transform: capitalize;
        }

        .status-badge.active {
            background-color: #e6f7ee;
            color: #10b981;
        }

        .status-badge.inactive {
            background-color: #fee2e2;
            color: #ef4444;
        }

        .status-badge.pending {
            background-color: #fef3c7;
            color: #f59e0b;
        }

        .action-buttons {
            display: flex;
            gap: 8px;
        }

        .action-btn {
            width: 32px;
            height: 32px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: var(--transition);
            border: none;
            color: white;
        }

        .action-btn:hover {
            transform: scale(1.1);
        }

        .edit-btn {
            background-color: var(--primary-color);
        }

        .dept-badge {
            display: inline-block;
            padding: 4px 8px;
            border-radius: 4px;
            font-size: 12px;
            font-weight: 500;
            background-color: #e0f2f1;
            color: var(--primary-color);
        }

        .dataTables_wrapper .dataTables_paginate .paginate_button {
            padding: 6px 12px;
            border-radius: 4px;
            margin-left: 2px;
            transition: var(--transition);
        }

        .dataTables_wrapper .dataTables_paginate .paginate_button.current,
        .dataTables_wrapper .dataTables_paginate .paginate_button.current:hover {
            background: var(--primary-color);
            color: white !important;
            border: none;
        }

        .dataTables_wrapper .dataTables_paginate .paginate_button:hover {
            background: #e0f2f1;
            color: var(--primary-color) !important;
            border: none;
        }

        .dataTables_wrapper .dataTables_filter input {
            padding: 8px 12px;
            border-radius: 4px;
            border: 1px solid #cbd5e1;
        }

        /* Filter Section */
        .filter-section {
            background-color: white;
            padding: 15px;
            border-radius: var(--border-radius);
            margin-bottom: 20px;
            box-shadow: var(--box-shadow);
        }

        .filter-row {
            display: flex;
            flex-wrap: wrap;
            gap: 15px;
            margin-bottom: 10px;
        }

        .filter-group {
            flex: 1;
            min-width: 200px;
        }

        .filter-group label {
            display: block;
            margin-bottom: 5px;
            font-weight: 500;
            font-size: 14px;
        }

        .filter-group select, 
        .filter-group input {
            width: 100%;
            padding: 8px 4px;
            border-radius: 4px;
            border: 1px solid #cbd5e1;
            background-color: white;
        }

        .filter-actions {
            display: flex;
            justify-content: flex-end;
            gap: 10px;
            margin-top: 10px;
        }

        .reset-btn {
            background-color: #e2e8f0;
            color: #334155;
        }

        .reset-btn:hover {
            background-color: #cbd5e1;
        }

        /* Modal Styles */
        .modal {
            display: none;
            position: fixed;
            z-index: 1000;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.5);
            overflow-y: auto;
        }

        .modal-content {
            background-color: #fff;
            margin: 5% auto;
            padding: 25px;
            border-radius: var(--border-radius);
            width: 50%;
            max-width: 600px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.3);
            animation: modalopen 0.3s;
        }

        @keyframes modalopen {
            from { opacity: 0; transform: translateY(-50px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .modal-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
            padding-bottom: 15px;
            border-bottom: 1px solid #e2e8f0;
        }

        .modal-header h3 {
            margin: 0;
            color: var(--primary-color);
        }

        .close-btn {
            background: none;
            border: none;
            font-size: 24px;
            cursor: pointer;
            color: #64748b;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: 500;
        }

        .form-group input, .form-group select {
            width: 100%;
            padding: 10px;
            border-radius: 4px;
            border: 1px solid #cbd5e1;
            transition: var(--transition);
        }

        .form-group input:focus, .form-group select:focus {
            outline: none;
            border-color: var(--primary-color);
            box-shadow: 0 0 0 2px rgba(0, 128, 128, 0.2);
        }

        .modal-footer {
            display: flex;
            justify-content: flex-end;
            gap: 10px;
            margin-top: 20px;
            padding-top: 15px;
            border-top: 1px solid #e2e8f0;
        }

        /* Responsive Styles */
        @media (max-width: 768px) {
            .container {
                margin: 15px;
                padding: 15px;
            }
            
            .modal-content {
                width: 90%;
                margin: 20% auto;
            }
            
            .header {
                flex-direction: column;
                gap: 15px;
                align-items: flex-start;
            }

            .filter-group {
                min-width: 100%;
            }
        }
        / Sidebar /
.sidebar {
width: 250px;
background: linear-gradient(135deg, #008080, #005c99);
color: white;
padding: 20px;
min-height: 100vh;
}
.sidebar h2 {
text-align: center;
margin-bottom: 20px;
}
.sidebar ul {
list-style: none;
padding: 0;
}
.sidebar ul li {
margin-bottom: 10px;
}
.sidebar ul li a {
color: white;
text-decoration: none;
padding: 10px;
display: block;
border-radius: 5px;
transition: 0.3s;
}
.sidebar ul li a:hover, .sidebar ul li a.active {
background: rgba(255, 255, 255, 0.2);
}
    </style>
</head>
<body>
    
        <!-- Filter Section -->
        <div class="filter-section">
            <div class="filter-row">
            <div class="filter-group">
                    <label for="filter-employee_id">Employee ID</label>
                    <input type="text" id="filter-employee_id" placeholder="Filter by ID">
                </div>
                <div class="filter-group">
                    <label for="filter-department">Department</label>
                    <select id="filter-department">
                        <option value="">All Departments</option>
                        <option value="IT">IT</option>
                        <option value="Marketing">Marketing</option>
                        <option value="HR">HR</option>
                        <option value="Sales">Sales</option>
                    </select>
                </div>
                <div class="filter-group">
                    <label for="filter-designation">Designation</label>
                    <input type="text" id="filter-designation" placeholder="Filter by Designation">
                </div>
            </div>
            <div class="filter-actions">
                <button id="reset-filters" class="btn reset-btn">
                    <i class="fas fa-undo"></i> Reset 
                </button>
                <button id="apply-filters" class="btn btn-primary">
                    <i class="fas fa-filter"></i> Apply 
                </button>
                <button id="export-data" class="btn export-btn">
    <i class="fas fa-download"></i> Export
</button>
            </div>
        </div>

        <div class="table-container">
            <table id="employeeTable" class="display">
                <thead>
                    <tr>
                        <th>Emp ID</th>
                        <th>Full Name</th>
                        <th>Department</th>
                        <th>Designation</th>
                        <th>Email</th>
                        <th>Join Date</th>
                        <th>Phone</th>
                    </tr>
                </thead>
                <tbody>
                @foreach($users as $user)
            <tr>
                <td>{{ $user->employee_id ?? '-' }}</td>
                <td>{{ $user->first_name }} {{ $user->last_name }}</td>
                <td>{{ $user->department}}</td>
                <td>{{ $user->role}}</td>
                <td>{{ $user->email }}</td>
                <td>{{ $user->date_of_joining }}</td> 
                <td>{{ $user->phone }}</td><!-- Assuming there's a relation with Department -->
            </tr>
        @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <!-- Edit Employee Modal -->
    <!-- <div id="employeeModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h3 id="modalTitle">Edit Employee</h3>
                <button class="close-btn">&times;</button>
            </div>
            <form id="employeeForm">
                <input type="hidden" id="employeeId">
                <div class="form-group">
                    <label for="fullName">Full Name</label>
                    <input type="text" id="fullName" required>
                </div>
                <div class="form-group">
                    <label for="email">Email</label>
                    <input type="email" id="email" required>
                </div>
                <div class="form-group">
                    <label for="department">Department</label>
                    <select id="department" required>
                        <option value="">Select Department</option>
                        <option value="IT">IT</option>
                        <option value="Marketing">Marketing</option>
                        <option value="HR">HR</option>
                        <option value="Sales">Sales</option>
                    </select>
                </div>
                <div class="form-group">
                    <label for="position">Position</label>
                    <input type="text" id="position" required>
                </div>
                <div class="form-group">
                    <label for="joinDate">Join Date</label>
                    <input type="date" id="joinDate" required>
                </div>
                <div class="form-group">
                    <label for="status">Status</label>
                    <select id="status" required>
                        <option value="Active">Active</option>
                        <option value="Inactive">Inactive</option>
                    </select>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn close-btn">Cancel</button>
                    <button type="submit" class="btn btn-primary">Save Changes</button>
                </div>
            </form>
        </div> -->
    <!-- </div> -->

    <!-- Scripts -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.4/js/jquery.dataTables.min.js"></script>
    <script>
        $(document).ready(function () {
            // Initialize DataTable
            const table = $('#employeeTable').DataTable({
                responsive: true,
                order: [[5, 'desc']], // Order by join date descending
                lengthMenu: [[10, 25, 50, -1], [10, 25, 50, "All"]],
                language: {
                    search: "_INPUT_",
                    searchPlaceholder: "Search employees...",
                    lengthMenu: "Show _MENU_ employees",
                    info: "Showing _START_ to _END_ of _TOTAL_ employees",
                    infoEmpty: "No employees found",
                    zeroRecords: "No matching employees found",
                    paginate: {
                        first: "First",
                        last: "Last",
                        next: "<i class='fas fa-chevron-right'></i>",
                        previous: "<i class='fas fa-chevron-left'></i>"
                    }
                }
            });
              // Export functionality
              $('#export-data').click(function () {
    // Get the current filter values
    const department = $('#filter-department').val().trim();
    const position = $('#filter-designation').val().trim();
    const employee_id = $('#filter-employee_id').val().trim();

    // Send an AJAX request to fetch filtered data from the server
    $.ajax({
        url: '/employees/getEmployees', // Endpoint to fetch data
        method: 'GET',
        data: {
            department: department,
            position: position,
            employee_id: employee_id
        },
        success: function (response) {
            if (response.length === 0) {
                alert('No data to export!');
                return;
            }

            // Define the CSV content with headers for all fields
            let csvContent = "Emp ID,Full Name,Department,Designation,Email,Join Date,Phone,Gender,Date of Birth,Country,Marital Status,Father's Name,Mother's Name,Alt Phone,PAN Number,Aadhar Number,Passport Number,Driving License,Voter ID,Highest Qualification,University,Year of Passing,Previous Employer,Total Experience,Relevant Experience,Blood Group,Medical Condition,Emergency Contact Name,Emergency Contact Relationship,Emergency Contact Number,Employment Type,Work Location,Reporting Manager,Bank Name,Account Holder Name,Account Number,IFSC Code,Salary Structure,PF Number,ESI Number\n";

            // Add each row of data
            response.forEach(user => {
                csvContent += `"${user.employee_id ?? '-'}","${user.first_name} ${user.last_name}","${user.department}","${user.role}","${user.email}","${user.date_of_joining}","${user.phone}","${user.gender}","${user.dob}","${user.country}","${user.marital_status}","${user.father_name}","${user.mother_name}","${user.alt_phone}","${user.pan_number}","${user.aadhar_number}","${user.passport_number}","${user.driving_license}","${user.voter_id_number}","${user.highest_qualification}","${user.university}","${user.year_of_passing}","${user.previous_employer}","${user.total_experience}","${user.relevant_experience}","${user.blood_group}","${user.medical_condition}","${user.emergency_contact_name}","${user.emergency_contact_relationship}","${user.emergency_contact_number}","${user.employment_type}","${user.work_location}","${user.reporting_manager}","${user.bank_name}","${user.account_holder_name}","${user.account_number}","${user.ifsc_code}","${user.salary_structure}","${user.pf_number}","${user.esi_number}"\n`;
            });

            // Create a Blob for the CSV content
            const blob = new Blob([csvContent], { type: 'text/csv;charset=utf-8;' });

            // Create a link element to trigger the download
            const link = document.createElement('a');
            const url = URL.createObjectURL(blob);
            link.setAttribute('href', url);
            link.setAttribute('download', 'filtered_employees.csv'); // File name
            link.style.visibility = 'hidden';
            document.body.appendChild(link);
            link.click();
            document.body.removeChild(link);
        },
        error: function () {
            alert('An error occurred while fetching data for export.');
        }
    });
});
            // Modal handling
            const modal = $('#employeeModal');
            const form = $('#employeeForm');
            const modalTitle = $('#modalTitle');
            const employee_id = $('#employee_id');

            

            // Close modal
            $('.close-btn').click(function() {
                modal.hide();
            });

            // Click outside modal to close
            $(window).click(function(event) {
                if (event.target === modal[0]) {
                    modal.hide();
                }
            });

            // Form submission
            form.on('submit', function(e) {
                e.preventDefault();
                
                // Here you would typically send data to your backend
                const formData = {
                    id: employee_id.val(),
                    fullName: $('#fullName').val(),
                    email: $('#email').val(),
                    department: $('#department').val(),
                    position: $('#position').val(),
                    joinDate: $('#joinDate').val(),
                    status: $('#status').val()
                };
                
                console.log('Form submitted:', formData);
                alert('Employee updated successfully!');
                modal.hide();
                
                // In a real app, you would:
                // 1. Send data to server via AJAX
                // 2. On success, refresh the DataTable
                // table.ajax.reload();
            });

            // Edit employee (attached to dynamically created buttons)
            $('#employeeTable tbody').on('click', '.edit-btn', function() {
                const data = table.row($(this).parents('tr')).data();
                console.log('Editing:', data);
                
                // Populate form with existing data
                employee_id.val(data[0]); // Assuming first column is ID
                $('#fullName').val(data[1]);
                $('#department').val(data[2].replace('<span class="dept-badge">', '').replace('</span>', ''));
                $('#designation').val(data[3]);
                $('#status').val(data[4].includes('Active') ? 'Active' : 'Inactive');
                
                modalTitle.text('Edit Employee');
                modal.show();
                
                // Scroll to top of modal
                $('html, body').animate({
                    scrollTop: modal.offset().top
                }, 200);
            });

            // Filter functionality
            $('#apply-filters').click(function() {
                applyFilters();
            });

            // Reset filters
            $('#reset-filters').click(function() {
                $('#filter-department, #filter-employee_id').val('');
                $('#filter-designation').val('');
                table.search('').columns().search('').draw();
            });

            // Apply filters when pressing Enter in position filter
            $('#filter-designation').keypress(function(e) {
                if (e.which === 13) {
                    applyFilters();
                }
            });

            function applyFilters() {
                const department = $('#filter-department').val();
                const position = $('#filter-designation').val();
                const employee_id = $('#filter-employee_id').val();

                // Filter by department (column 2)
                if (department) {
                    table.column(2).search(department, false, true).draw();
                } else {
                    table.column(2).search('').draw();
                }

                // Filter by position (column 3)
                if (position) {
                    table.column(3).search(position, false, true).draw();
                } else {
                    table.column(3).search('').draw();
                }
                
                // Filter by status (column 4)
                if (employee_id) {
        table.column(0).search(employee_id, false, true).draw();
    } else {
        table.column(0).search('').draw();
    }

            }
        });
      
    </script>
</body>
</html>
@endsection