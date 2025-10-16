@extends('layout')

@section('content')
<style>
    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
    }

    h1 {
        font-size: 24px;
        color: #333;
        margin-bottom: 20px;
    }

    .filter-section {
        display: flex;
        gap: 15px;
        align-items: center;
        margin-bottom: 20px;
        flex-wrap: wrap;
    }

    .filter-section label {
        font-weight: bold;
        margin-right: 10px;
    }

    .filter-section input {
        padding: 6px;
        font-size: 12px;
        border: 1px solid #ccc;
        border-radius: 4px;
        width: 120px;
    }
    
    .filter-section button {
        background-color: #008080;
        color: white;
        border: none;
        padding: 6px 12px;
        font-size: 12px;
        border-radius: 4px;
        cursor: pointer;
        transition: background-color 0.3s ease;
    }

    .filter-section button:hover {
        background-color: #006666;
    }

    .leave-table {
        width: 100%;
        border-collapse: collapse;
        box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
        border-radius: 8px;
    }

    .leave-table th,
    .leave-table td {
        padding: 12px;
        text-align: left;
        border: 1px solid #ddd;
    }

    .leave-table th {
        background-color: #008080;
        color: white;
        font-weight: bold;
    }
    
    .leave-table tr:nth-child(even) {
        background-color: #f9f9f9;
    }

    .leave-table tr:hover {
        background-color: #f1f1f1;
    }

    .status-badge {
        display: inline-block;
        padding: 5px 10px;
        border-radius: 4px;
        font-weight: bold;
        color: #fff;
        text-transform: uppercase;
    }

    .pending {
        background-color: #ff9900;
    }

    .approved {
        background-color: #28a745;
    }
    
    .rejected {
        background-color: #dc3545;
    }

    .action-btn {
        background-color: transparent;
        border: none;
        color: #fff;
        font-size: 12px;
        padding: 6px 12px;
        border-radius: 4px;
        cursor: pointer;
        transition: background-color 0.3s ease;
        margin: 2px;
    }

    .approve-btn {
        background-color: #28a745;
    }

    .reject-btn {
        background-color: #dc3545;
    }

    .approve-btn:hover {
        background-color: #218868;
    }
    
    .reject-btn:hover {
        background-color: #c82333;
    }

    .comment-section {
        display: none;
        margin-top: 10px;
    }

    .comment-section textarea {
        width: 100%;
        padding: 8px;
        border: 1px solid #ddd;
        border-radius: 4px;
        resize: vertical;
        min-height: 60px;
        font-size: 12px;
    }

    .comment-section button {
        margin-top: 5px;
        padding: 5px 10px;
        font-size: 12px;
    }

    .cancel-btn {
        background-color: #6c757d;
        color: white;
    }

    .pagination {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-top: 20px;
    }

    .pagination span {
        font-size: 12px;
        color: #777;
    }

    .pagination-controls {
        display: flex;
        gap: 10px;
    }
    
    .prev-page,
    .next-page {
        background-color: #f0f0f0;
        border: none;
        color: #333;
        padding: 6px 12px;
        font-size: 12px;
        border-radius: 4px;
        cursor: pointer;
        transition: background-color 0.3s ease;
    }

    .prev-page:hover,
    .next-page:hover {
        background-color: #e0e0e0;
    }

    /* Responsive Design */
    @media (max-width: 768px) {
        .filter-section {
            flex-direction: column;
            align-items: flex-start;
        }
        
        .filter-section input {
            width: 100%;
        }
        
        .leave-table th,
        .leave-table td {
            font-size: 10px;
            padding: 6px;
        }
        
        .action-buttons {
            display: flex;
            flex-direction: column;
        }
        
        .action-btn {
            margin: 2px 0;
        }
    }
    .status-badge.approved {
    background-color: #4CAF50;
    color: white;
    padding: 4px 10px;
    border-radius: 5px;
    font-weight: bold;
}

.status-badge.rejected {
    background-color: #f44336;
    color: white;
    padding: 4px 10px;
    border-radius: 5px;
    font-weight: bold;
    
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

<!-- Filter Section -->
<div class="filter-section">
    <label for="search-emp-id">Search by Employee ID:</label>
    <input type="text" id="search-emp-id" placeholder="Enter ID">
    <label for="search-emp-name">Search by Name:</label>
    <input type="text" id="search-emp-name" placeholder="Enter Name">
    <button onclick="applyFilters()">Search</button>
    <button id="resetFilter" class="btn-secondary">
            <i class="fas fa-undo"></i> Reset
        </button>
</div>

<!-- Leave Table -->
<table class="leave-table">
    <thead>
        <tr>
            <th>Employee ID</th>
            <th>Employee Name</th>
            <th>Duration</th>
            <th>From Date</th>
            <th>To Date</th>
            <th>Reason</th>
            <th>Action</th>
        </tr>
    </thead>
    <tbody>
    @foreach ($leaveRequests as $request)
    <tr data-leave-request-id="{{ $request->id }}">
            <td>{{ $request->employee_id }}</td>
            <td>{{ $request->employee_name }}</td>
            <td>{{ $request->duration }}</td>
<td>
    @if ($request->from_date)
        {{ \Carbon\Carbon::parse($request->from_date)->format('d M Y') }}
    @else
        N/A
    @endif
</td>
<td>
    @if ($request->to_date)
        {{ \Carbon\Carbon::parse($request->to_date)->format('d M Y') }}
    @else
        N/A
    @endif
</td>
            <td>{{ $request->reason }}</td>
            <td>
            @if ($request->status == 'pending')
                <div class="action-buttons">
                    <button class="action-btn approve-btn" onclick="showCommentSection(this, 'approve')">Approve</button>
                    <button class="action-btn reject-btn" onclick="showCommentSection(this, 'rejected')">Reject</button>
                </div>
            @elseif ($request->status == 'approved')
                <span class="status-badge approved">Approved</span>
            @elseif ($request->status == 'rejected')
                <span class="status-badge rejected">Rejected</span>
            @endif

            <div class="comment-section">
                <textarea placeholder="Enter your comment "></textarea>
                <button class="action-btn approve-btn" onclick="submitAction(this, 'approved')">Confirm Approve</button>
                <button class="action-btn reject-btn" onclick="submitAction(this, 'rejected')">Confirm Reject</button>
                <button class="action-btn cancel-btn" onclick="hideCommentSection(this)">Cancel</button>
            </div>
        </td>
        </tr>
    @endforeach
</tbody>
</table>

<script>
    document.addEventListener('DOMContentLoaded', function () {
    // Select DOM elements
    const resetFilterBtn = document.getElementById('resetFilter');
    const searchEmpId = document.getElementById('search-emp-id');
    const searchEmpName = document.getElementById('search-emp-name');
    const leaveTable = document.querySelector('.leave-table tbody');
    const tableRows = leaveTable.querySelectorAll('tr');

    // Reset button functionality
    resetFilterBtn.addEventListener('click', function () {
        // Clear input fields
        if (searchEmpId) searchEmpId.value = '';
        if (searchEmpName) searchEmpName.value = '';

        // Show all rows
        tableRows.forEach(row => {
            row.style.display = '';
        });
    });

    // Filter functionality
    document.getElementById('applyFilter').addEventListener('click', function () {
        applyFilters();
    });

    // function applyFilters() {
    //     const empIdFilter = searchEmpId ? searchEmpId.value.toLowerCase() : '';
    //     const empNameFilter = searchEmpName ? searchEmpName.value.toLowerCase() : '';

    //     tableRows.forEach(row => {
    //         const empId = row.cells[0].innerText.toLowerCase();
    //         const empName = row.cells[1].innerText.toLowerCase();
    //         let showRow = true;

    //         if (empIdFilter && !empId.includes(empIdFilter)) {
    //             showRow = false;
    //         }

    //         if (empNameFilter && !empName.includes(empNameFilter)) {
    //             showRow = false;
    //         }

    //         row.style.display = showRow ? '' : 'none';
    //     });
    // }
});
    function applyFilters() {
        const empIdFilter = document.getElementById('search-emp-id').value.toLowerCase();
        const empNameFilter = document.getElementById('search-emp-name').value.toLowerCase();
        const rows = document.querySelectorAll('.leave-table tbody tr');
        const resetFilterBtn = document.getElementById('resetFilter');

        rows.forEach(row => {
            const empId = row.cells[0].innerText.toLowerCase();
            const empName = row.cells[1].innerText.toLowerCase();
            let showRow = true;

            if (empIdFilter && !empId.includes(empIdFilter)) {
                showRow = false;
            }

            if (empNameFilter && !empName.includes(empNameFilter)) {    
                showRow = false;
            }

            row.style.display = showRow ? '' : 'none';
        });
    }

    function showCommentSection(button, action) {
        const row = button.closest('tr');
        const actionButtons = row.querySelector('.action-buttons');
        const commentSection = row.querySelector('.comment-section');
        const confirmApproveBtn = commentSection.querySelector('.approve-btn');
        const confirmRejectBtn = commentSection.querySelector('.reject-btn');
        
        // Hide all other comment sections first
        document.querySelectorAll('.comment-section').forEach(section => {
    if (section !== commentSection) {
        section.style.display = 'none';
        const otherActionButtons = section.closest('tr')?.querySelector('.action-buttons');
        if (otherActionButtons) {
            otherActionButtons.style.display = '';
        }
    }
});

        
        actionButtons.style.display = 'none';
        commentSection.style.display = 'block';
        
        // Show/hide appropriate confirm buttons based on action
        if (action === 'approve') {
            confirmApproveBtn.style.display = 'inline-block';
            confirmRejectBtn.style.display = 'none';
        } else {
            confirmApproveBtn.style.display = 'none';
            confirmRejectBtn.style.display = 'inline-block';
        }
        
        // Focus on textarea if rejecting
        if (action === 'rejected') {
            commentSection.querySelector('textarea').focus();
        }
    }

    function hideCommentSection(button) {
        const commentSection = button.closest('.comment-section');
        const row = commentSection.closest('tr');
        
        commentSection.style.display = 'none';
        row.querySelector('.action-buttons').style.display = '';
    }

    function submitAction(button, action) {
    const commentSection = button.closest('.comment-section');
    const comment = commentSection.querySelector('textarea').value.trim();
    const row = commentSection.closest('tr');
    const leaveRequestId = row.getAttribute('data-leave-request-id'); // Assuming ID is in column 0
    // Assuming ID is in column 0
    const actionText = action === 'approved' ? 'approved' : 'rejected';

    fetch('/leave/updateLeaveStatus', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        },
        body: JSON.stringify({
            leave_request_id: leaveRequestId,
            action: action,
            comment: comment
        })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            alert(`Leave request for  ${leaveRequestId} has been ${actionText}.`);

            // Dynamically update the status in the UI
            const statusCell = document.createElement('span');
            statusCell.classList.add('status-badge', action === 'approved' ? 'approved' : 'rejected');
            statusCell.innerText = actionText.charAt(0).toUpperCase() + actionText.slice(1);

            const actionCell = row.querySelector('td:last-child');
            actionCell.innerHTML = '';
            actionCell.appendChild(statusCell);

            // Optionally remove the comment section after update
            commentSection.style.display = 'none'; // Hide the comment section
        } else {
            alert(data.message || 'Error updating leave request status.');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('An error occurred while updating the leave request!.');
    });
}


// resetFilterBtn.addEventListener('click', function() {
//             filterEmpId.value = '';
//             filterName.value = '';
//             filterType.value = '';
//             filterStatus.value = '';
            
//             for (let i = 0; i < tableRows.length; i++) {
//                 tableRows[i].style.display = '';
//             }
//         });

</script>
@endsection