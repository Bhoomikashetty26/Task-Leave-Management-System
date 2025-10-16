@extends('userlayout')
<style>
    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }
    /* Header Styles */
    .header {
        background-color: white;
        padding: 20px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        margin-bottom: 20px;
    }
    .header-left h1 {
        font-size: 24px;
        font-weight: 600;
        color: #2c3e50;
        margin-bottom: 5px;
    }
    .header-left h4 {
        font-size: 16px;
        font-weight: 400;
        color: #7f8c8d;
    }
    .header-left h4 span {
        color: #008080;
        font-weight: 500;
    }
    .notification-container {
        position: relative;
        cursor: pointer;
    }
    .notification-icon {
        font-size: 22px;
        color: #2c3e50;
    }
    .notification-count {
        position: absolute;
        top: -8px;
        right: -8px;
        background-color: #e74c3c;
        color: white;
        border-radius: 50%;
        width: 20px;
        height: 20px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 12px;
        font-weight: 600;
    }
    .notification-dropdown {
        position: absolute;
        right: 0;
        top: 40px;
        width: 350px;
        max-height: 400px;
        overflow-y: auto;
        background-color: white;
        border-radius: 8px;
        box-shadow: 0 5px 20px rgba(0, 0, 0, 0.2);
        z-index: 100;
        display: none;
        padding: 15px;
    }
    .notification-dropdown.show {
        display: block;
    }
    .main-content {
        padding: 20px;
        background-color: #f5f7fa;
        min-height: calc(100vh - 120px);
    }
    .page-title {
        margin-bottom: 30px;
    }
    h1.title {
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
        background-color: #006666;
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
        color: #006666;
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
        border: none;
    }
    .view-btn {
        background-color: #008080;
        color: white;
    }
    .view-btn:hover {
        background-color: #006666;
    }
    .edit-btn {
        background-color: #008080;
        color: #ffff;
    }
    .edit-btn:hover {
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
        background-color: #006666;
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
        border: none;
    }
    .btn-secondary {
        background-color: #e9ecef;
        color: #2c3e50;
    }
    .btn-secondary:hover {
        background-color: #d1d8e0;
    }
    .btn-primary {
        background-color: #008080;
        color: white;
    }
    .btn-primary:hover {
        background-color: #006666;
    }
    .form-control {
        width: 100%;
        padding: 8px 12px;
        border: 1px solid #ddd;
        border-radius: 4px;
        margin-top: 5px;
    }
    textarea.form-control {
        min-height: 100px;
    }
    .document-link {
        color: #008080;
        text-decoration: none;
    }
    .document-link:hover {
        text-decoration: underline;
    }
    /* Responsive Design */
    @media (max-width: 768px) {
        .header {
            flex-direction: column;
            align-items: flex-start;
            gap: 15px;
        }
        .header-right {
            width: 100%;
            justify-content: flex-end;
        }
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
        .notification-dropdown {
            width: 280px;
            right: -50px;
        }
    }
    .header-left h3 {
        font-size: 18px;
        color: #555;
        margin-bottom: 5px;
        font-weight: 500;
    }
    .module-info {
        font-size: 14px;
        color: #777;
        margin-top: 5px;
    }
    hr {
        margin: 15px 0;
        border: 0;
        border-top: 1px solid #eee;
    }
    .filter-section {
        background: transparent;
        box-shadow: none;
        padding: 15px 0;
        margin-bottom: 15px;
    }
    .filter-group {
        display: flex;
        align-items: center;
        margin-right: 15px;
    }
    .filter-group label {
        margin-right: 8px;
        white-space: nowrap;
    }

    /* Style for the notification container */
.notification-container {
    position: relative;
    display: inline-block;
}

.notification-icon {
    font-size: 24px;
    color: #333;
    cursor: pointer;
}

.notification-count {
    position: absolute;
    top: -8px;
    right: -8px;
    background-color: red;
    color: white;
    font-size: 12px;
    padding: 2px 6px;
    border-radius: 50%;
}

.notification-dropdown {
    display: none; /* Hidden by default */
    position: absolute;
    top: 100%;
    right: 0;
    background-color: white;
    border: 1px solid #ddd;
    box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
    z-index: 1000;
    min-width: 200px;
    max-height: 300px;
    overflow-y: auto;
}
.notification-container {
    position: relative;
    display: inline-block;
    cursor: pointer;
}



.notification-badge {
    position: absolute;
    top: -5px;
    right: -5px;
    background: red;
    color: white;
    border-radius: 50%;
    padding: 5px 8px;
    font-size: 12px;
    display: none; /* Initially hidden */
}

.dropdown-content {
    display: none;
    position: absolute;
    right: 0;
    background: white;
    box-shadow: 0px 4px 8px rgba(0, 0, 0, 0.1);
    width: 100px;
    z-index: 10;
    border-radius: 5px;
    padding: 10px;
}

.dropdown-header {
    font-weight: bold;
    padding-bottom: 5px;
    border-bottom: 1px solid #ccc;
}

.notification-container {
    position: relative;
    display: inline-block;
    cursor: pointer;
}

.notification-icon {
    width: 30px; /* Bell size */
    height: 30px; /* Bell size */
    font-size: 30px; /* Bell icon size */
}
#notification-btn {
    background: none;
    color: #008080;
    border: none;
    font-size: 24px;
    cursor: pointer;
    position: relative;
}
/* .notification-count {
    position: absolute;
    top: -5px;
    right: -10px;
    background: red;
    color: white;
    font-size: 14px;
    padding: 3px 6px;
    border-radius: 50%;
    display: none;
} */
/* Notification Dropdown Styling */
.notification-dropdown {
    display: none;
    position: absolute;
    right: 0;
    width: 300px;
    background: white;
    border: 1px solid #ddd;
    box-shadow: 0px 4px 6px rgba(0, 0, 0, 0.1);
    padding: 10px;
    max-height: 250px; /* Set a height limit for scrolling */
    overflow-y: auto; 
    overflow-x: hidden;
    scrollbar-width: thin;
    scrollbar-color: #888 #f1f1f1;
}

/* Scrollbar Styling (For Chrome & Edge) */
.notification-dropdown::-webkit-scrollbar {
    width: 8px;
}

.notification-dropdown::-webkit-scrollbar-thumb {
    background-color: #888;
    border-radius: 5px;
}

.notification-dropdown::-webkit-scrollbar-track {
    background: #f1f1f1;
}
.notification-item.read {
    color: #aaa; /* Grey out the notification when it's read */
    pointer-events: none; /* Disable any pointer (click) events */
}
.dropdown {
    position: relative;
    display: inline-block;
}
.dropdown-content1 {
    display: none;
    position: absolute;
    background-color: white;
    min-width: 180px;
    box-shadow: 0px 4px 8px rgba(0,0,0,0.2);
    border-radius: 5px;
    padding: 10px;
    list-style-type: none;
    left: 0;
}
.dropdown-content1 li {
    padding: 6px;
}

.dropdown-content1 a {
    display: block;
    padding: 8px;
    text-decoration: none;
    color: black;
}

.dropdown-content1 a:hover {
    background-color: #f1f1f1;
}
#external-events {
        width: 200px;
        padding: 10px;
        background: #f8f9fa;
        border-radius: 5px;
    }
    .fc-event {
        cursor: pointer;
        padding: 5px;
        border-radius: 3px;
    }
 
.notification-dropdown {
    display: none;
    position: absolute;
    right: 0;
    top: 40px;
    background: #fff;
    width: 300px;
    max-height: 400px;
    overflow-y: auto;
    box-shadow: 0 4px 8px rgba(0,0,0,0.2);
    z-index: 1000;
    border-radius: 8px;
}

.notification-dropdown.show {
    display: block;
}

.notification-item {
    padding: 10px;
    border-bottom: 1px solid #ddd;
    font-size: 14px;
}

.notification-count {
    display: none;
    background: red;
    color: white;
    padding: 2px 6px;
    border-radius: 50%;
    font-size: 12px;
    position: absolute;
    top: -8px;
    right: -8px;
}
.blink {
    animation: blink-animation 1s steps(5, start) infinite;
}

@keyframes blink-animation {
    to {
        visibility: hidden;
    }
    
}
.notification-item {
    padding: 10px;
    border-bottom: 1px solid #e5e7eb;
    transition: background-color 0.2s ease;
}

.notification-item:hover {
    background-color: #f3f4f6;
}

.notification-message {
    font-size: 14px;
}

.notification-time {
    font-size: 12px;
    color: #6b7280;
}

.notification-item.unread .notification-message {
    font-weight: bold;
    color: #111827;
}

.notification-item.read .notification-message {
    font-weight: normal;
    color: #4b5563;
}
.header {
    background: linear-gradient(to right, #e3f2fd,#ffff);
}
</style>
<!-- Main Content -->
<div class="main-content">
    <div class="header">
        <div class="header-left">
            <h1>Welcome Admin!</h1>
        </div>
        <div class="header-right">
                <!-- Notification Icon with Badge -->
                <div class="notification-container">
                    <i class="fas fa-bell notification-icon" id="notification-btn"></i>
                    <span id="notification-count" class="notification-count">10</span>
                    <div class="notification-dropdown" id="notificationList">
                        <!-- Notifications will be loaded dynamically here -->
                    </div>
                </div>
            </div>
    </div>
    <!-- Horizontal Line Separator -->
    <hr style="margin: 15px 0; border: 0; border-top: 1px solid #eee;">
    <!-- Filter Section -->
    <div class="filter-section">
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
            <label for="filterFromDate">From Date:</label>
            <input type="date" id="filterFromDate">
        </div>
        <div class="filter-group">
            <label for="filterToDate">To Date:</label>
            <input type="date" id="filterToDate">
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
    </div>
    <!-- Leave Management Table -->
    <div class="table-container">
        <table class="leave-table" id="leaveTable">
            <thead>
                <tr>
                    <th>Leave Type</th>
                    <th>Start Date</th>
                    <th>End Date</th>
                    <th>Days</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($leaveRequests as $leave)
                <tr data-leave-id="{{ $leave->id }}"
                    data-leave-type="{{ $leave->leave_type }}"
                    data-leave-from="{{ $leave->from_date }}"
                    data-leave-to="{{ $leave->to_date }}"
                    data-leave-duration="{{ $leave->duration }}"
                    data-leave-status="{{ $leave->status }}"
                    data-leave-reason="{{ $leave->reason }}"
                    data-leave-applied="{{ $leave->created_at }}"
                    data-leave-manager-comment="{{ $leave->manager_comment }}"
                    data-leave-documents="{{ $leave->document ? asset('storage/' . $leave->document) : '' }}">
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
                            <button class="action-btn view-btn">
                                <i class="fas fa-eye"></i> View
                            </button>
                            <button class="action-btn edit-btn">
                                <i class="fas fa-edit"></i> Edit
                            </button>
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    <!-- Pagination -->
    <div class="pagination-container">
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
    <!-- Leave Details Modal -->
    <div class="modal-overlay" id="leaveDetailsModal">
        <div class="modal-content">
            <div class="modal-header">
                <h3 class="modal-title">Leave Application Details</h3>
                <button class="modal-close" id="closeModal">&times;</button>
            </div>
            <div class="modal-body">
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
    <!-- Edit Leave Modal -->
    <div class="modal-overlay" id="editLeaveModal">
        <div class="modal-content">
            <div class="modal-header">
                <h3 class="modal-title">Edit Leave Application</h3>
                <button class="modal-close" id="closeEditModal">&times;</button>
            </div>
            <form action="{{ route('userleave.updateleaverequest')}}" method="POST" enctype="multipart/form-data">
    @csrf
    @method('PUT')
    <input type="hidden" name="leave_id" id="edit-leave-id">
                <div class="modal-body">
                    <div class="detail-row">
                        <strong>Leave Type:</strong>
                        <select name="leave_type" id="edit-type" class="form-control" required>
                            <option value="Casual Leave">Casual Leave (CL)</option>
                            <option value="Sick Leave">Sick Leave (SL)</option>
                            <option value="Compensatory Off">Compensatory Off (Comp-off)</option>
                            <option value="LWP/LoP">Leave Without Pay (LWP)/ Loss of Pay (LoP)</option>
                            <option value="Bereavement Leave">Bereavement Leave</option>
                            <option value="Sabbatical Leave">Sabbatical Leave</option>
                            <option value="Paid Leave">Paid Leave</option>
                        </select>
                    </div>
                    <div class="detail-row">
                        <strong>Start Date:</strong>
                        <input type="date" name="from_date" id="edit-start" class="form-control" required>
                    </div>
                    <div class="detail-row">
                        <strong>End Date:</strong>
                        <input type="date" name="to_date" id="edit-end" class="form-control" required>
                    </div>
                    <div class="detail-row">
                        <strong>Days:</strong>
                        <input type="number" name="duration" id="edit-days" class="form-control" readonly>
                    </div>
                    <div class="detail-row">
                        <strong>Reason:</strong>
                        <textarea name="reason" id="edit-reason" class="form-control" rows="3" required></textarea>
                    </div>
                    <div class="detail-row">
                        <strong>Supporting Documents:</strong>
                        <input type="file" name="document" id="edit-document" class="form-control">
                        <small class="text-muted">Upload new document (optional)</small>
                        <div id="current-document" class="mt-2"></div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" id="cancelEditBtn">Cancel</button>
                    <button type="submit" class="btn btn-primary">Save Changes</button>
                </div>
            </form>
        </div>
    </div>
</div>
<!-- Scripts -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/js/all.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    // View Modal functionality
    const modal = document.getElementById('leaveDetailsModal');
    const viewDetailsBtns = document.querySelectorAll('.view-btn');
    const closeModalBtn = document.getElementById('closeModal');
    const cancelBtn = document.getElementById('cancelBtn');
    // Edit Modal functionality
    const editModal = document.getElementById('editLeaveModal');
    const editBtns = document.querySelectorAll('.edit-btn');
    const closeEditModalBtn = document.getElementById('closeEditModal');
    const cancelEditBtn = document.getElementById('cancelEditBtn');
    const editLeaveForm = document.getElementById('editLeaveForm');
    // Filter functionality
    const applyFilterBtn = document.getElementById('applyFilter');
    const resetFilterBtn = document.getElementById('resetFilter');
    const filterType = document.getElementById('filterType');
    const filterFromDate = document.getElementById('filterFromDate');
    const filterToDate = document.getElementById('filterToDate');
    const filterStatus = document.getElementById('filterStatus');
    const leaveRows = Array.from(document.querySelectorAll('#leaveTable tbody tr'));
    // Pagination functionality
    const prevPageBtn = document.getElementById('prevPage');
    const nextPageBtn = document.getElementById('nextPage');
    const paginationInfo = document.querySelector('.pagination-info');
    const tableRows = document.querySelectorAll('#leaveTable tbody tr');
    const totalEntries = tableRows.length;
    const perPage = 7;
    let currentPage = 1;
    // Open view modal
    viewDetailsBtns.forEach(btn => {
        btn.addEventListener('click', function () {
            const row = this.closest('tr');
            const leaveId = row.getAttribute('data-leave-id');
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
                `<a href="${documents}" class="document-link" target="_blank"><i class="fas fa-file-pdf"></i> View Document</a>` : 
                'No documents';
            modal.classList.add('active');
        });
    });
    // Open edit modal
    editBtns.forEach(btn => {
        btn.addEventListener('click', function () {
            const row = this.closest('tr');
            const leaveId = row.getAttribute('data-leave-id');
            const leaveType = row.getAttribute('data-leave-type');
            const fromDate = row.getAttribute('data-leave-from');
            const toDate = row.getAttribute('data-leave-to');
            const duration = row.getAttribute('data-leave-duration');
            const reason = row.getAttribute('data-leave-reason');
            const documents = row.getAttribute('data-leave-documents');
            // Set form values
            document.getElementById('edit-leave-id').value = leaveId;
            document.getElementById('edit-type').value = leaveType;
            document.getElementById('edit-start').value = fromDate;
            document.getElementById('edit-end').value = toDate;
            document.getElementById('edit-days').value = duration;
            document.getElementById('edit-reason').value = reason || '';

            const leaveTypeSelect = document.getElementById('edit-type');
        if (leaveType === 'LWP/LoP') {
            leaveTypeSelect.disabled = true;
        } else {
            leaveTypeSelect.disabled = false;
        }
            // Show current document if exists
            const currentDocDiv = document.getElementById('current-document');
            if (documents) {
                currentDocDiv.innerHTML = `
                    <p>Current Document: <a href="${documents}" target="_blank" class="document-link">View</a></p>
                    <input type="hidden" name="current_document" value="${documents}">
                `;
            } else {
                currentDocDiv.innerHTML = '<p>No document uploaded</p>';
            }
            editModal.classList.add('active');
        });
    });
    // Close modals
    closeModalBtn.addEventListener('click', () => modal.classList.remove('active'));
    cancelBtn.addEventListener('click', () => modal.classList.remove('active'));
    closeEditModalBtn.addEventListener('click', () => editModal.classList.remove('active'));
    cancelEditBtn.addEventListener('click', () => editModal.classList.remove('active'));
    // Close modals by clicking outside
    modal.addEventListener('click', function (e) {
        if (e.target === modal) {
            modal.classList.remove('active');
        }
    });
    editModal.addEventListener('click', function (e) {
        if (e.target === editModal) {
            editModal.classList.remove('active');
        }
    });
    // Calculate days when dates change in edit form
    document.getElementById('edit-start').addEventListener('change', calculateDays);
    document.getElementById('edit-end').addEventListener('change', calculateDays);
    function calculateDays() {
        const startDate = new Date(document.getElementById('edit-start').value);
        const endDate = new Date(document.getElementById('edit-end').value);
        if (startDate && endDate && startDate <= endDate) {
            const diffTime = Math.abs(endDate - startDate);
            const diffDays = Math.ceil(diffTime / (1000 * 60 * 60 * 24)) + 1;
            document.getElementById('edit-days').value = diffDays;
        }
    }
    // Helper function to get status class
    function getStatusClass(status) {
        switch (status.toLowerCase()) {
            case 'approved': return 'approved';
            case 'pending': return 'pending';
            case 'rejected': return 'not-approved';
            default: return '';
        }
    }
    // Pagination functions
    function updateTable() {
        const start = (currentPage - 1) * perPage;
        const end = start + perPage;
        tableRows.forEach((row, index) => {
            if (index >= start && index < end) {
                row.style.display = '';
            } else {
                row.style.display = 'none';
            }
        });
    }
    function updatePagination() {
        const start = (currentPage - 1) * perPage + 1;
        let end = currentPage * perPage;
        if (end > totalEntries) end = totalEntries;
        paginationInfo.textContent = `Showing ${start} to ${end} of ${totalEntries} entries`;
        prevPageBtn.disabled = currentPage === 1;
        nextPageBtn.disabled = currentPage * perPage >= totalEntries;
    }
    nextPageBtn.addEventListener('click', function () {
        if (currentPage * perPage < totalEntries) {
            currentPage++;
            updateTable();
            updatePagination();
        }
    });
    prevPageBtn.addEventListener('click', function () {
        if (currentPage > 1) {
            currentPage--;
            updateTable();
            updatePagination();
        }
    });
    // Initialize pagination and table
    updateTable();
    updatePagination();
    // Filter functionality
    function applyFilter() {
        const type = filterType.value.toLowerCase();
        let fromDate = filterFromDate.value ? normalizeDate(new Date(filterFromDate.value)) : null;
        let toDate = filterToDate.value ? normalizeDate(new Date(filterToDate.value)) : null;
        const status = filterStatus.value.toLowerCase();
        // Validate dates
        if (!filterFromDate.value || isNaN(fromDate)) fromDate = null;
        if (!filterToDate.value || isNaN(toDate)) toDate = null;
        leaveRows.forEach(row => {
            const leaveType = row.getAttribute('data-leave-type').toLowerCase();
            const leaveFromDate = normalizeDate(new Date(row.getAttribute('data-leave-from')));
            const leaveToDate = normalizeDate(new Date(row.getAttribute('data-leave-to')));
            const leaveStatus = row.getAttribute('data-leave-status').toLowerCase();
            const matchesType = type ? leaveType.includes(type) : true;
            const matchesFromDate = fromDate ? leaveFromDate >= fromDate : true;
            const matchesToDate = toDate ? leaveToDate <= toDate : true;
            const matchesStatus = status ? leaveStatus === status : true;
            if (matchesType && matchesFromDate && matchesToDate && matchesStatus) {
                row.style.display = '';
            } else {
                row.style.display = 'none';
            }
        });
        updatePagination();
    }
    // Helper function to normalize dates
    function normalizeDate(date) {
        return new Date(date.getFullYear(), date.getMonth(), date.getDate());
    }
    function resetFilter() {
        filterType.value = '';
        filterFromDate.value = '';
        filterToDate.value = '';
        filterStatus.value = '';
        leaveRows.forEach(row => row.style.display = '');
        updatePagination();
    }
    applyFilterBtn.addEventListener('click', applyFilter);
    resetFilterBtn.addEventListener('click', resetFilter);
});


function fetchNotifications() {
    $.ajax({
        url: '/tasks/notification/count',
        type: 'GET',
        success: function (data) {
            
            const count = data.count;
            console.log(count);

            if (count > 0) {
    $('#notification-count').text(count).show();
    let audio = new Audio('/sounds/notification.mp3');
    audio.play();
    $('#notification-btn').addClass('blink');
} else {
    $('#notification-count').text('0').show(); // Keep it visible even if 0
    $('#notification-btn').removeClass('blink');
}

        },
        error: function (err) {
            console.error("Error fetching notification count:", err);
        }
    });
}


let hideTimeout;

document.getElementById('notification-btn').addEventListener('click', function (e) {
    e.stopPropagation();
    const dropdown = document.getElementById('notificationList');
    dropdown.classList.toggle('show');

    if (dropdown.classList.contains('show')) {
        loadNotificationHistory(); // Load all notifications
        clearTimeout(hideTimeout);
        hideTimeout = setTimeout(() => {
            dropdown.classList.remove('show');
        }, 5000);

        // ✅ Mark unread notifications as read
        $.ajax({
            url: '/tasks/notification/mark-read',
            type: 'POST',
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            success: function () {
                $('#notification-count').hide();
            },
            error: function (err) {
                console.error("Error marking notifications as read:", err);
            }
        });
    }
});

function loadNotificationHistory() {
    let list = $('#notificationList');

    // Show loading spinner
    list.html('<div class="notification-item"><i class="fa fa-spinner fa-spin"></i> Loading notifications...</div>');

    $.ajax({
        url: '/tasks/notification/all',
        type: 'GET',
        success: function (data) {
            list.empty();

            const notifications = data.notifications.filter(n => n.message && n.message.trim() !== '');

            if (notifications.length > 0) {
                notifications.forEach(n => {
                    const statusClass = n.is_read === true || n.is_read === 1 ? 'read' : 'unread';

                    list.append(`
                        <div class="notification-item ${statusClass}">
                            <div class="notification-message">${n.message}</div>
                            <div class="notification-time">${new Date(n.created_at).toLocaleString()}</div>
                        </div>
                    `);
                });
            } else {
                list.append('<div class="notification-item">No notifications found.</div>');
            }
        },
        error: function (err) {
            list.html('<div class="notification-item text-red-500">Error loading notifications.</div>');
            console.error("Error loading notification history:", err);
        }
    });
}



// Close dropdown when clicking outside
document.addEventListener('click', function (event) {
    const dropdown = document.getElementById('notificationList');
    const button = document.getElementById('notification-btn');

    if (!dropdown.contains(event.target) && !button.contains(event.target)) {
        dropdown.classList.remove('show');
    }
});
</script>