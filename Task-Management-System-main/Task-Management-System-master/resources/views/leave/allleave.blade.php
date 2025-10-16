@extends('layout')
@section('content')
<style>
    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }

    .main-content {
        padding: 20px;
        background-color: #f5f7fa;
    }

    .page-title {
        margin-bottom: 30px;
    }

    h1 {
        font-size: 28px;
        color: #2c3e50;
        margin-bottom: 25px;
        font-weight: 600;
    }

    .filter-section {
        display: flex;
        gap: 15px;
        align-items: center;
        margin-bottom: 25px;
        flex-wrap: wrap;
        background-color: white;
        padding: 15px;
        border-radius: 8px;
        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
    }

    .filter-section label {
        font-weight: 500;
        margin-right: 5px;
        color: #34495e;
        font-size: 14px;
    }

    .filter-section input, 
    .filter-section select {
        padding: 8px 12px;
        font-size: 14px;
        border: 1px solid #d1d8e0;
        border-radius: 6px;
        width: 150px;
        background-color: #f8fafc;
        transition: all 0.3s ease;
    }

    .filter-section input:focus, 
    .filter-section select:focus {
        outline: none;
        border-color: #008080;
        box-shadow: 0 0 0 3px rgba(52, 152, 219, 0.1);
    }

    .filter-section button {
        background-color: #008080;
        color: white;
        border: none;
        padding: 8px 16px;
        font-size: 14px;
        border-radius: 6px;
        cursor: pointer;
        transition: all 0.3s ease;
        display: flex;
        align-items: center;
        gap: 5px;
    }

    .filter-section button:hover {
        background-color: #008080;
        transform: translateY(-1px);
    }

    .filter-section button i {
        font-size: 14px;
    }

    .table-container {
        background-color: white;
        border-radius: 8px;
        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
        overflow: hidden;
    }

    .leave-table {
        width: 100%;
        border-collapse: collapse;
    }

    .leave-table th,
    .leave-table td {
        padding: 14px 16px;
        text-align: left;
        border-bottom: 1px solid #e9ecef;
    }

    .leave-table th {
        background-color: #008080;
        color: white;
        font-weight: 600;
        text-transform: uppercase;
        font-size: 13px;
        letter-spacing: 0.5px;
    }

    .leave-table tr:nth-child(even) {
        background-color: #f8fafc;
    }

    .leave-table tr:hover {
        background-color: #f1f7fd;
    }

    .status-badge {
        display: inline-block;
        padding: 6px 12px;
        border-radius: 20px;
        font-weight: 500;
        font-size: 12px;
        color: white;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .pending {
        background-color: #f39c12;
    }

    .approved {
        background-color: #2ecc71;
    }
    
    .not-approved {
        background-color: #e74c3c;
    }

    .action-icon {
        color: #008080;
        font-size: 18px;
        cursor: pointer;
        transition: all 0.3s ease;
    }

    .action-icon:hover {
        color: #008080;
        transform: scale(1.1);
    }

    .action-buttons {
        display: flex;
        gap: 8px;
    }

    .action-btn {
        padding: 6px 10px;
        border-radius: 4px;
        font-size: 12px;
        cursor: pointer;
        transition: all 0.2s;
        display: flex;
        align-items: center;
        gap: 4px;
    }

    .view-btn {
        background-color: #008080;
        color: white;
        border: none;
    }

    .view-btn:hover {
        background-color: #008080;
    }

    .pagination-container {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-top: 20px;
        padding: 15px;
        background-color: white;
        border-radius: 8px;
        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
    }

    .pagination-info {
        font-size: 14px;
        color: #7f8c8d;
    }

    .pagination-controls {
        display: flex;
        gap: 8px;
    }

    .pagination-btn {
        background-color: #008080;
        color: white;
        border: none;
        padding: 8px 14px;
        font-size: 14px;
        border-radius: 6px;
        cursor: pointer;
        transition: all 0.3s ease;
        display: flex;
        align-items: center;
        gap: 5px;
    }

    .pagination-btn:hover:not(:disabled) {
        background-color: #008080;
    }

    .pagination-btn:disabled {
        background-color: #bdc3c7;
        cursor: not-allowed;
    }

    /* Modal styles */
    .modal-overlay {
        position: fixed;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background-color: rgba(0, 0, 0, 0.5);
        display: flex;
        justify-content: center;
        align-items: center;
        z-index: 1000;
        opacity: 0;
        visibility: hidden;
        transition: all 0.3s ease;
    }

    .modal-overlay.active {
        opacity: 1;
        visibility: visible;
    }

    .modal-content {
        background-color: white;
        border-radius: 8px;
        width: 600px;
        max-width: 90%;
        max-height: 90vh;
        overflow-y: auto;
        box-shadow: 0 5px 20px rgba(0, 0, 0, 0.2);
        transform: translateY(-20px);
        transition: all 0.3s ease;
    }

    .modal-overlay.active .modal-content {
        transform: translateY(0);
    }

    .modal-header {
        padding: 16px 20px;
        border-bottom: 1px solid #e9ecef;
        display: flex;
        justify-content: space-between;
        align-items: center;
        position: sticky;
        top: 0;
        background-color: white;
        z-index: 10;
    }

    .modal-title {
        font-size: 18px;
        font-weight: 600;
        color: #008080;
    }

    .modal-close {
        background: none;
        border: none;
        font-size: 20px;
        cursor: pointer;
        color: #7f8c8d;
    }

    .modal-body {
        padding: 20px;
    }

    .detail-row {
        margin-bottom: 15px;
        padding-bottom: 15px;
        border-bottom: 1px solid #f1f1f1;
    }

    .detail-row:last-child {
        border-bottom: none;
        margin-bottom: 0;
        padding-bottom: 0;
    }

    .detail-row p {
        margin-top: 5px;
        color: #555;
        line-height: 1.5;
    }

    .modal-footer {
        padding: 16px 20px;
        border-top: 1px solid #e9ecef;
        display: flex;
        justify-content: flex-end;
        gap: 10px;
        position: sticky;
        bottom: 0;
        background-color: white;
    }

    .btn {
        padding: 8px 16px;
        border-radius: 6px;
        font-size: 14px;
        font-weight: 500;
        cursor: pointer;
        transition: all 0.3s ease;
    }

    .btn-secondary {
        background-color: #e9ecef;
        color: #2c3e50;
        border: none;
    }

    .btn-secondary:hover {
        background-color: #d1d8e0;
    }

    /* Responsive Design */
    @media (max-width: 768px) {
        .filter-section {
            flex-direction: column;
            align-items: flex-start;
        }
        
        .filter-section input, 
        .filter-section select {
            width: 100%;
        }
        
        .leave-table {
            display: block;
            overflow-x: auto;
        }
        
        .pagination-container {
            flex-direction: column;
            gap: 15px;
            align-items: flex-start;
        }

        .action-buttons {
            flex-direction: column;
            gap: 5px;
        }

        .action-btn {
            width: 100%;
            justify-content: center;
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

<div class="main-content container-fluid">
    <div class="page-title">
        <div class="row">
           
            <div class="col-12 col-md-6 order-md-2 order-first">
                <nav aria-label="breadcrumb" class='breadcrumb-header'></nav>
            </div>
        </div>
    </div>
    <div class="filter-section">
    <div class="filter-group">
            <label for="filterEmpId">Employee ID:</label>
            <input type="text" id="filterEmpId" placeholder="Search by ID">
        </div>
        <div class="filter-group">
            <label for="filterName">Name:</label>
            <input type="text" id="filterName" placeholder="Search by Name">
        </div>
        <div class="filter-group">
    <label for="filterType">Leave Type:</label>
    <select id="filterType">
        <option value="">All Types</option>
        <option value="Casual Leave">Casual Leave (CL)</option>
        <option value="Sick Leave">Sick Leave (SL)</option>
        <option value="Compensatory Off">Compensatory Off (Comp-off)</option>
        <option value="LWP/LoP">Leave Without Pay (LWP)/ Loss of Pay (LoP)</option>
        <option value="Bereavement Leave">Bereavement Leave</option>
        <option value="Sabbatical Leave">Sabbatical Leave</option>
        <option value="Paid Leave">Paid Leave</option>
    </select>
</div>

        <div class="filter-group">
            <label for="filterStatus">Status:</label>
            <select id="filterStatus">
                <option value="">All Statuses</option>
                <option value="Approved">Approved</option>
                <option value="Pending">Pending</option>
                <option value="Rejected">Rejected</option>
            </select>
        </div>
        <button id="applyFilter">
            <i class="fas fa-search"></i> Search
        </button>
        <button id="resetFilter" class="btn-secondary">
            <i class="fas fa-undo"></i> Reset
        </button>
        <button id="export-data" class="btn export-btn">
            <i class="fas fa-download"></i> Export
        </button>
    </div>

    <!-- Leave Management Table -->
    <div class="table-container">
    <table class="leave-table" id="leaveTable">
        <thead>
            <tr>
                   <th>Employee ID</th>
                    <th>Full Name</th>
                    <th>Leave Type</th>
                    <th>Start Date</th>
                    <th>End Date</th>
                    <th>Days</th>
                    <th>Status</th>
                    <th>Actions</th>
            </tr>
        </thead>
        <tbody>
    @foreach ($leaveRequests as $user)
        @foreach ($user->leaveRequests as $leave)
            <tr data-leave-id="{{ $leave->id }}"
                data-leave-empId="{{ $leave->user->employee_id }}"
                data-leave-name="{{ $leave->user->first_name }} {{ $leave->user->last_name }}"
                data-leave-type="{{ $leave->leave_type }}"
                data-leave-from="{{ $leave->from_date }}"
                data-leave-to="{{ $leave->to_date }}"
                data-leave-duration="{{ $leave->duration }}"
                data-leave-status="{{ $leave->status }}"
                data-leave-reason="{{ $leave->reason }}"
                data-leave-applied="{{ $leave->created_at }}"
                data-leave-manager-comment="{{ $leave->comment }}"
                data-leave-documents="{{ $leave->document ? asset('storage/' . $leave->document) : '' }}">
                <td>{{ $user->employee_id }}</td> <!-- Employee ID -->
                <td>{{ $leave->user->first_name }} {{ $leave->user->last_name}}</td> <!-- Full Name -->
                <td>{{ $leave->leave_type }}</td>
                <td>{{ $leave->from_date }}</td>
                <td>{{ $leave->to_date }}</td>
                <td>{{ $leave->duration }}</td>
                <td>
                    <span class="status-badge 
                        @if($leave->status == 'rejected') not-approved 
                        @elseif($leave->status == 'approved') approved 
                        @elseif($leave->status == 'pending') pending 
                        @endif">
                        {{ $leave->status }}
                    </span>
                </td>
                <td>
                    <div class="action-buttons">
                        <button class="action-btn view-btn" data-id="{{ $leave->id }}">
                            <i class="fas fa-eye"></i> View
                        </button>
                    </div>
                </td>
            </tr>
        @endforeach
    @endforeach
</tbody>
    </table>
</div>


<!-- Pagination -->
<!-- <div class="pagination-container">
    <div class="pagination-info">
        Showing 1 to 7 of 15 entries
    </div>
    <div class="pagination-controls">
        <button class="pagination-btn" id="prevPage" disabled>
            <i class="fas fa-chevron-left"></i> Previous
        </button>
        <button class="pagination-btn" id="nextPage">
            Next <i class="fas fa-chevron-right"></i>
        </button>
    </div>
</div>
</div> -->
<div class="modal-overlay" id="leaveDetailsModal">
    <div class="modal-content">
        <div class="modal-header">
            <h3 class="modal-title">Leave Application Details</h3>
            <button class="modal-close" id="closeModal">&times;</button>
        </div>
        <div class="modal-body">
        <div class="detail-row">
                <strong>Employee ID:</strong> <span id="detail-empId"></span>
            </div>
            <div class="detail-row">
                <strong>Full Name:</strong> <span id="detail-name"></span>
            </div>
            <div class="detail-row">
                <strong>Leave Type:</strong> <span id="detail-type"></span>
            </div>
            <div class="detail-row">
                <strong>Start Date:</strong> <span id="detail-start"></span>
            </div>
            <div class="detail-row">
                <strong>End Date:</strong> <span id="detail-end"></span>
            </div>
            <div class="detail-row">
                <strong>Days:</strong> <span id="detail-days"></span>
            </div>
            <div class="detail-row">
                <strong>Status:</strong> <span id="detail-status" class="status-badge not-approved"></span>
            </div>
            <div class="detail-row">
                <strong>Reason:</strong> 
                <p id="detail-reason"></p>
            </div>
            <div class="detail-row">
                <strong>Applied On:</strong> <span id="detail-applied"></span>
            </div>
            <div class="detail-row">
                <strong>Manager's Comment:</strong> 
                <p id="detail-comment"></p>
            </div>
            <div class="detail-row">
    <strong>Supporting Documents:</strong>
    <p id="detail-documents">
        @if (session('documentPath'))
            <a href="{{ asset('storage/' . session('documentPath')) }}" class="document-link" target="_blank">
                <i class="fas fa-file-pdf"></i> View Document
            </a>
            <br>
            <span>Document URL: {{ asset('storage/' . session('documentPath')) }}</span>
        @else
            No document uploaded.
        @endif
    </p>
</div>




        </div>
        <div class="modal-footer">
            <button class="btn btn-secondary" id="cancelBtn">Close</button>
        </div>
    </div>
</div>


<!-- Scripts -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/js/all.min.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {


        // Filter functionality
        const applyFilterBtn = document.getElementById('applyFilter');
        const resetFilterBtn = document.getElementById('resetFilter');
        const exportLeavesBtn = document.getElementById('export-data');
        const filterEmpId = document.getElementById('filterEmpId');
        const filterName = document.getElementById('filterName');
        const filterType = document.getElementById('filterType');
        const filterStatus = document.getElementById('filterStatus');
        const leaveTable = document.getElementById('leaveTable');
        const tableRows = leaveTable.getElementsByTagName('tbody')[0].rows;
        
        applyFilterBtn.addEventListener('click', function() {
            const empIdValue = filterEmpId.value.toLowerCase();
            const nameValue = filterName.value.toLowerCase();
            const typeValue = filterType.value;
            const statusValue = filterStatus.value.toLowerCase();
            
            for (let i = 0; i < tableRows.length; i++) {
                const row = tableRows[i];
                const empId = row.cells[0].textContent.toLowerCase();
                const name = row.cells[1].textContent.toLowerCase();
                const type = row.cells[2].textContent;
                const status = row.getAttribute('data-leave-status').toLowerCase();
                
                const empIdMatch = empId.includes(empIdValue);
                const nameMatch = name.includes(nameValue);
                const typeMatch = typeValue === '' || type === typeValue;
                const statusMatch = statusValue === '' || status === statusValue;
                
                if (empIdMatch && nameMatch && typeMatch && statusMatch) {
                    row.style.display = '';
                } else {
                    row.style.display = 'none';
                }
            }
        });
        
        resetFilterBtn.addEventListener('click', function() {
            filterEmpId.value = '';
            filterName.value = '';
            filterType.value = '';
            filterStatus.value = '';
            
            for (let i = 0; i < tableRows.length; i++) {
                tableRows[i].style.display = '';
            }
        });
        
    // Export Filtered Data
    exportLeavesBtn.addEventListener('click', function () {
        const empIdValue = filterEmpId.value.trim();
        const nameValue = filterName.value.trim();
        const typeValue = filterType.value.trim();
        const statusValue = filterStatus.value.trim();

        // Send an AJAX request to fetch filtered data from the server
        $.ajax({
            url: '/leave/getLeaves', // Endpoint for exporting filtered data
            method: 'GET',
            data: {
                empId: empIdValue,
                name: nameValue,
                type: typeValue,
                status: statusValue
            },
            success: function (response) {
                if (response.length === 0) {
                    alert('No data to export!');
                    return;
                }

                // Define the CSV content with headers
                let csvContent = "Employee ID,Full Name,Leave Type,From Date,To Date,Reason,Status,Duration,Applied On,Manager Comment\n";

                // Add each row of data
                response.forEach(row => {
                    csvContent += `"${row.employee_id}","${row.name}","${row.leave_type}","${row.from_date}","${row.to_date}","${row.reason}","${row.status}","${row.duration}","${row.applied_on}","${row.comment}"\n`;
                });

                // Create a Blob for the CSV content
                const blob = new Blob([csvContent], { type: 'text/csv;charset=utf-8;' });

                // Create a link element to trigger the download
                const link = document.createElement('a');
                const url = URL.createObjectURL(blob);
                link.setAttribute('href', url);
                link.setAttribute('download', 'filtered_leaves.csv'); // File name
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
        // Modal functionality
        const modal = document.getElementById('leaveDetailsModal');
        const viewDetailsBtns = document.querySelectorAll('.view-btn');
        const closeModalBtn = document.getElementById('closeModal');
        const cancelBtn = document.getElementById('cancelBtn');
        
        viewDetailsBtns.forEach(btn => {
        btn.addEventListener('click', function () {
            const row = this.closest('tr');
            const leaveId = row.getAttribute('data-leave-id');
            const empId = row.getAttribute('data-leave-empId');
            const name = row.getAttribute('data-leave-name');
            const leaveType = row.getAttribute('data-leave-type');
            const fromDate = row.getAttribute('data-leave-from');
            const toDate = row.getAttribute('data-leave-to');
            const duration = row.getAttribute('data-leave-duration');
            const status = row.getAttribute('data-leave-status');
            const reason = row.getAttribute('data-leave-reason');
            const appliedOn = row.getAttribute('data-leave-applied');
            const managerComment = row.getAttribute('data-leave-manager-comment');
            const documents = row.getAttribute('data-leave-documents');

            // Set modal content
            document.getElementById('detail-empId').textContent = empId;
            document.getElementById('detail-name').textContent = name;
            document.getElementById('detail-type').textContent = leaveType;
            document.getElementById('detail-start').textContent = fromDate;
            document.getElementById('detail-end').textContent = toDate;
            document.getElementById('detail-days').textContent = duration;
            document.getElementById('detail-status').textContent = status;
            document.getElementById('detail-status').className = 'status-badge ' + getStatusClass(status);
            document.getElementById('detail-reason').textContent = reason || 'N/A';
            document.getElementById('detail-applied').textContent = appliedOn || 'N/A';
            document.getElementById('detail-comment').textContent = managerComment || 'No comment';
            document.getElementById('detail-documents').innerHTML = documents ? 
    `<a href="${documents}" class="document-link"><i class="fas fa-file-pdf"></i> View Document</a>` : 'No documents';


            modal.classList.add('active'); // Show modal
        });
    });

    function getStatusClass(status) {
        switch (status.toLowerCase()) {
            case 'approved': return 'approved';
            case 'pending': return 'pending';
            case 'rejected': return 'not-approved';
            default: return '';
        }
    }

    // Close the modal
    closeModalBtn.addEventListener('click', () => modal.classList.remove('active'));
    cancelBtn.addEventListener('click', () => modal.classList.remove('active'));

    // Close modal by clicking outside
    modal.addEventListener('click', function (e) {
        if (e.target === modal) {
            modal.classList.remove('active');
        }
    });
    
        // Pagination functionality
    //     const prevPageBtn = document.getElementById('prevPage');
    //     const nextPageBtn = document.getElementById('nextPage');
    //     let currentPage = 1;
        
    //     nextPageBtn.addEventListener('click', function() {
    //         currentPage++;
    //         prevPageBtn.disabled = false;
    //         // In a real app, you would fetch the next page of data
    //         // For demo, we'll just show an alert
    //         if (currentPage === 3) {
    //             nextPageBtn.disabled = true;
    //         }
    //         document.querySelector('.pagination-info').textContent = `Showing ${(currentPage-1)*5+1} to ${currentPage*5} of 15 entries`;
    //     });
        
    //     prevPageBtn.addEventListener('click', function() {
    //         currentPage--;
    //         nextPageBtn.disabled = false;
    //         // In a real app, you would fetch the previous page of data
    //         if (currentPage === 1) {
    //             prevPageBtn.disabled = true;
    //         }
    //         document.querySelector('.pagination-info').textContent = `Showing ${(currentPage-1)*5+1} to ${currentPage*5} of 15 entries`;
    //     });
    });
</script>
@endsection