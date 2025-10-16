@extends('userlayout')
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta name="csrf-token" content="{{ csrf_token() }}">
<title>Apply for Leave</title>
<!-- Font Awesome Icons -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
<!-- Google Fonts -->
<link href="https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;500;700&display=swap" rel="stylesheet">
<!-- Custom Styles -->
<style>
    /* Global Reset */
    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
    }
    /* Full Height Layout */
    html, body {
        height: 100%;
        font-family: 'Roboto', Arial, sans-serif;
        background-color: #f5f5f5;
        color: #202124;
    }
    /* Main Container */
    .app-container {
        display: flex;
        min-height: 100vh;
    }
    /* Sidebar */
    .sidebar {
        width: 250px;
        background-color: #1a73e8;
        color: white;
        padding: 20px;
    }
    /* Main Content Area */
    .main-content {
        flex: 1;
        padding: 20px;
        display: flex;
        flex-direction: column;
    }
    /* Header Section */
    .header {
        background-color: white;
        border-radius: 8px;
        padding: 20px;
        margin-bottom: 20px;
        box-shadow: 0 1px 2px rgba(0,0,0,0.1);
    }
    .header-left h1 {
        font-size: 24px;
        font-weight: 500;
        margin-bottom: 4px;
    }
    .header-left h4 {
        font-size: 16px;
        font-weight: 400;
        color: #5f6368;
    }
    .header-left h4 span {
        color: #1a73e8;
        font-weight: 500;
    }
    /* Form Container */
    .form-container {
        flex: 1;
        background-color: white;
        border-radius: 8px;
        box-shadow: 0 1px 2px rgba(0,0,0,0.1);
        padding: 30px;
        display: flex;
        flex-direction: column;
    }
    /* Form Header */
    .form-header {
        margin-bottom: 30px;
    }
    .form-header h2 {
        font-size: 24px;
        font-weight: 400;
        color: #202124;
        margin-bottom: 8px;
    }
    .form-header p {
        color: #5f6368;
        font-size: 14px;
    }
    /* Form Grid Layout */
    .form-grid {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 20px;
        flex: 1;
    }
    /* Form Groups */
    .form-group {
        margin-bottom: 20px;
    }
    .form-group label {
        display: block;
        margin-bottom: 8px;
        font-size: 14px;
        color: #202124;
        font-weight: 500;
    }
    .form-group label.required:after {
        content: " *";
        color: #d93025;
    }
    .form-group input,
    .form-group select,
    .form-group textarea {
        width: 100%;
        padding: 12px;
        border: 1px solid #dadce0;
        border-radius: 4px;
        font-size: 14px;
        transition: border 0.2s;
    }
    .form-group input:focus,
    .form-group select:focus,
    .form-group textarea:focus {
        border-color: #1a73e8;
        outline: none;
        box-shadow: 0 0 0 2px #e8f0fe;
    }
    .form-group textarea {
        min-height: 20px;
        resize: vertical;
    }
    /* Info Button */
    .info-btn {
        background-color: #008080;
        color: white;
        border: none;
        border-radius: 50%;
        width: 30px;
        height: 30px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-left: 10px;
        cursor: pointer;
        font-size: 16px;
        transition: background-color 0.2s;
    }
    .info-btn:hover {
        background-color: #008080;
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
        display: flex;
        justify-content: center;
        align-items: center;
    }
    .modal-content {
        background-color: white;
        padding: 20px;
        border-radius: 8px;
        box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        max-width: 400px;
        width: 100%;
        position: relative;
    }
    .modal-content h3 {
        margin-top: 0;
        font-size: 18px;
        color: #202124;
    }
    .close {
        position: absolute;
        top: 10px;
        right: 10px;
        font-size: 20px;
        cursor: pointer;
        color: #5f6368;
    }
    .close:hover {
        color: #1a73e8;
    }
    .leave-type-list {
        list-style: none;
        padding: 0;
        margin: 0;
    }
    .leave-type-list li {
        padding: 10px;
        cursor: pointer;
        border-bottom: 1px solid #dadce0;
        transition: background-color 0.2s;
    }
    .leave-type-list li:last-child {
        border-bottom: none;
    }
    .leave-type-list li:hover {
        background-color: #f5f5f5;
    }
    /* Global Reset */
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

/* Full Height Layout */
html, body {
    height: 100%;
    font-family: 'Roboto', Arial, sans-serif;
    background-color: #f5f5f5;
    color: #202124;
}

/* Main Container */
.app-container {
    display: flex;
    min-height: 100vh;
}

/* Sidebar */
.sidebar {
    width: 250px;
    background-color: #1a73e8;
    color: white;
    padding: 20px;
    position: fixed;
    top: 0;
    left: 0;
    height: 100vh;
    overflow-y: auto;
    z-index: 1000;
}

/* Main Content Area */
.main-content {
    flex: 1;
    padding: 20px;
    margin-left: 250px; /* To account for the sidebar */
    display: flex;
    flex-direction: column;
}

/* Header Section */
.header {
    background: linear-gradient(to right, #E6F7F8, #FFFFFF);
    padding: 20px;
    margin-bottom: 20px;
    border-radius: 8px;
    box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.header-left h1 {
    font-size: 24px;
    font-weight: 500;
    margin-bottom: 4px;
}

.header-left h4 {
    font-size: 16px;
    font-weight: 400;
    color: #5f6368;
}

.header-left h4 span {
    color: #1a73e8;
    font-weight: 500;
}

/* Form Container */
.form-container {
    flex: 1;
    background-color: white;
    border-radius: 8px;
    box-shadow: 0 1px 2px rgba(0, 0, 0, 0.1);
    padding: 30px;
    display: flex;
    flex-direction: column;
}

/* Form Header */
.form-header {
    margin-bottom: 30px;
}

.form-header h2 {
    font-size: 24px;
    font-weight: 400;
    color: #202124;
    margin-bottom: 8px;
}

.form-header p {
    color: #5f6368;
    font-size: 14px;
}

/* Form Grid Layout */
.form-grid {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 20px;
    flex: 1;
}

/* Form Groups */
.form-group {
    margin-bottom: 20px;
}

.form-group label {
    display: block;
    margin-bottom: 8px;
    font-size: 14px;
    color: #202124;
    font-weight: 500;
}

.form-group label.required:after {
    content: " *";
    color: #d93025;
}

.form-group input,
.form-group select,
.form-group textarea {
    width: 100%;
    padding: 12px;
    border: 1px solid #dadce0;
    border-radius: 4px;
    font-size: 14px;
    transition: border 0.2s;
}

.form-group input:focus,
.form-group select:focus,
.form-group textarea:focus {
    border-color: #1a73e8;
    outline: none;
    box-shadow: 0 0 0 2px #e8f0fe;
}

.form-group textarea {
    min-height: 20px;
    resize: vertical;
}


/* Read-only fields */
.form-group input[readonly] {
    background-color: #f5f5f5;
    border-color: #e0e0e0;
}

/* Submit Button */
.submit-btn {
    background-color: #008080;
    color: white;
    border: none;
    border-radius: 4px;
    padding: 12px 24px;
    font-size: 14px;
    font-weight: 500;
    cursor: pointer;
    transition: background-color 0.2s;
    margin-top: 20px;
    align-self: flex-start;
}

.submit-btn:hover {
    background-color: #008080;
    box-shadow: 0 1px 2px rgba(0, 0, 0, 0.3);
}




/* Responsive Design */
@media (max-width: 768px) {
    .app-container {
        flex-direction: column;
    }
    .sidebar {
        width: 100%;
    }
    .form-grid {
        grid-template-columns: 1fr;
    }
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
    display: flex;
    justify-content: center;
    align-items: center;
}

.modal-content {
    background-color: white;
    padding: 20px;
    border-radius: 8px;
    box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
    max-width: 400px;
    width: 100%;
    position: relative;
    animation: fadeIn 0.3s ease-in-out;
}

@keyframes fadeIn {
    from {
        opacity: 0;
        transform: translateY(-10px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

.modal-content h3 {
    margin-top: 0;
    font-size: 18px;
    color: #202124;
    font-weight: 500;
}

.modal-content p {
    margin: 10px 0;
    font-size: 14px;
    color: #5f6368;
    line-height: 1.6;
}

.close {
    position: absolute;
    top: 10px;
    right: 10px;
    font-size: 20px;
    cursor: pointer;
    color: #5f6368;
    transition: color 0.2s;
}

.close:hover {
    color: #008080;
}

.button-group {
    display: flex;
    gap: 10px;
    margin-top: 15px;
}

#okButton {
    background-color: #008080;
    color: white;
    border: none;
    border-radius: 4px;
    padding: 10px 20px;
    font-size: 14px;
    font-weight: 500;
    cursor: pointer;
    transition: background-color 0.2s;
}

#okButton:hover {
    background-color: #006464; /* Slightly darker shade for hover effect */
}

#cancelButton {
    background-color: #e0e0e0;
    color: #202124;
    border: none;
    border-radius: 4px;
    padding: 10px 20px;
    font-size: 14px;
    font-weight: 500;
    cursor: pointer;
    transition: background-color 0.2s;
}

#cancelButton:hover {
    background-color: #c0c0c0; /* Slightly darker shade for hover effect */
}
 /* Enhanced Modal Styles */
 .enhanced-modal {
        display: none; /* Start hidden */
        position: fixed;
        z-index: 1050;
        left: 0;
        top: 0;
        width: 100%;
        height: 100%;
        background-color: rgba(0, 0, 0, 0.5);
        justify-content: center;
        align-items: center;
    }

    .enhanced-modal-content {
        background-color: white;
        padding: 30px;
        border-radius: 12px;
        box-shadow: 0 10px 25px rgba(0, 0, 0, 0.2);
        max-width: 450px;
        width: 90%;
        position: relative;
        animation: modalSlideIn 0.3s ease-out;
    }

    @keyframes modalSlideIn {
        from { opacity: 0; transform: translateY(20px); }
        to { opacity: 1; transform: translateY(0); }
    }

    .modal-icon {
        text-align: center;
        margin-bottom: 20px;
        font-size: 48px;
        color: #FF9800;
    }

    .enhanced-modal-content h3 {
        margin-top: 0;
        font-size: 20px;
        color: #202124;
        font-weight: 600;
        text-align: center;
        margin-bottom: 15px;
    }

    .enhanced-modal-content p {
        margin: 0 0 25px;
        font-size: 15px;
        color: #5f6368;
        line-height: 1.6;
        text-align: center;
    }

    .enhanced-button-group {
        display: flex;
        gap: 15px;
        margin-top: 20px;
        justify-content: center;
    }

    .enhanced-ok-button {
        background-color: #008080;
        color: white;
        border: none;
        border-radius: 6px;
        padding: 12px 24px;
        font-size: 14px;
        font-weight: 500;
        cursor: pointer;
        transition: all 0.2s;
        min-width: 100px;
    }

    .enhanced-ok-button:hover {
        background-color: #006464;
        transform: translateY(-1px);
    }

    .enhanced-cancel-button {
        background-color: #f1f3f4;
        color: #5f6368;
        border: none;
        border-radius: 6px;
        padding: 12px 24px;
        font-size: 14px;
        font-weight: 500;
        cursor: pointer;
        transition: all 0.2s;
        min-width: 100px;
    }

    .enhanced-cancel-button:hover {
        background-color: #e0e0e0;
        transform: translateY(-1px);
    }

    .modal-close {
        position: absolute;
        top: 15px;
        right: 15px;
        font-size: 22px;
        cursor: pointer;
        color: #9aa0a6;
        transition: color 0.2s;
        background: none;
        border: none;
        padding: 5px;
    }

    .modal-close:hover {
        color: #008080;
    }
/* Modal background */
.modal {
    display: none; /* Hidden by default */
    position: fixed;
    z-index: 1000;
    padding-top: 60px;
    left: 0;
    top: 0;
    width: 100%;
    height: 100%;
    overflow: auto;
    background-color: rgba(0, 0, 0, 0.6); /* Slightly dark overlay */
}

/* Modal content box */
.modal-content {
    background-color: #ffffff;
    margin: auto;
    padding: 30px;
    border-radius: 12px;
    width: 80%;
    max-width: 600px;
    box-shadow: 0px 8px 20px rgba(0, 0, 0, 0.2);
    animation: fadeIn 0.5s;
}

/* Close button */
.close {
    color: #666;
    float: right;
    font-size: 28px;
    font-weight: bold;
    cursor: pointer;
    transition: color 0.3s ease;
}

.close:hover,
.close:focus {
    color: #008080;
}

/* Heading */
.modal-content h3 {
    margin-bottom: 20px;
    font-size: 26px;
    color: #008080;
    text-align: center;
}

/* Leave list */
.leave-type-list {
    list-style: none;
    padding: 0;
}

.leave-type-list li {
    background-color: #f0fafa; /* Very light teal background */
    border-left: 5px solid #008080;
    margin-bottom: 15px;
    padding: 15px;
    border-radius: 8px;
    transition: background-color 0.3s, border-color 0.3s;
}

.leave-type-list li:hover {
    background-color: #e0f5f5; /* Slightly darker teal background */
    border-left-color: #006666; /* Darker teal for hover */
}

/* Text inside list */
.leave-type-list strong {
    display: block;
    font-size: 18px;
    color: #004d4d; /* Deep teal for titles */
    margin-bottom: 5px;
}

.leave-type-list p {
    margin: 0;
    color: #555;
    font-size: 15px;
    line-height: 1.5;
}

/* Animation for modal fade-in */
@keyframes fadeIn {
    from {opacity: 0;}
    to {opacity: 1;}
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
 /* Main Content */
 .main-content {
            padding: 20px;
        }
        .page-title {
            text-align: center;
            margin-bottom: 30px;
        }
        .page-title h3 {
            font-size: 28px;
            font-weight: bold;
            color: #333;
        }
        .enhanced-modal-content {
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    background: #fff;
    border-radius: 10px;
    padding: 25px;
    box-shadow: 0 8px 20px rgba(0,0,0,0.15);
    max-width: 500px;
    margin: auto;
}

.enhanced-ok-button, .enhanced-cancel-button {
    padding: 10px 20px;
    border: none;
    border-radius: 6px;
    cursor: pointer;
    font-weight: 500;
}

.enhanced-ok-button:hover {
    background-color: #005f66;
    color: white;
}

.enhanced-cancel-button:hover {
    background-color: #bbb;
}

</style>
<body>

        <!-- Main Content -->
        <div class="main-content">
            <div class="header">
                <div class="header-left">
                    <h1>Welcome!</h1>
                    <h4> <span>{{ auth()->user()->first_name }}</span></h4>
                </div>
                <div class="header-right">
    <!-- Notification Icon with Badge -->
    <!-- Notification Bell -->
    <div class="notification-container">
    <i class="fas fa-bell notification-icon" id="notification-btn"></i>
    <span id="notification-count" class="notification-count">10</span>


    <div class="notification-dropdown" id="notificationList">
    <!-- Notifications will be loaded dynamically here -->
</div>

</div>



    <!-- Message Icon (unchanged) -->
    <!--<img src="{{ asset('images/chat.png') }}" alt="Messages" />-->

    <!-- Profile Dropdown -->
    <!-- <div class="profile-dropdown">
        <img src="{{ asset('images/group.png') }}" alt="Profile Icon" class="profile-icon" onclick="toggleProfileMenu()" />
        <div id="profileMenu" class="dropdown-content">
        <a href="{{ route('profile', ['id' => Auth::id()]) }}"><i class="fas fa-user"></i> Profile</a>
            <a href="login" onclick="logout()"><i class="fas fa-sign-out-alt"></i> Logout</a> 
        </div>
    </div> -->
</div>
</div>
        <!-- Form Container -->
        <div class="form-container">
            <div class="form-header">
                <h2>Leave Application Form</h2>
                <p>Fill out this form to request leave from work</p>
            </div>
            <form id="leaveRequestForm" method="POST" action="{{ url('/userleave/userleaverequest') }}" enctype="multipart/form-data">
                @csrf
                <div class="form-grid">
                    <!-- Left Column -->
                    <div>
                        <div class="form-group">
                            <label class="required">LEAVE TYPE</label>
                            <div style="display: flex; align-items: center;">
                                <!-- Dropdown -->
                                 <input type="hidden" id="remainingLeaves" value="{{ $remainingLeaves }}">
                                <select id="leaveType" name="leaveType" onchange="toggleFileUpload()" required>
                                    <option value="">Select Leave Type</option>
                                    <option value="Casual Leave">Casual Leave (CL)</option>
                                    <option value="Sick Leave">Sick Leave (SL)</option>
                                    <option value="Compensatory Off">Compensatory Off (Comp-off)</option>
                                    <option value="LWP/LoP">Leave Without Pay (LWP)/ Loss of Pay (LoP)</option>
                                    <option value="Bereavement Leave">Bereavement Leave</option>
                                    <option value="Sabbatical Leave">Sabbatical Leave</option>
                                    <option value="Paid Leave">Paid Leave</option>
                                </select>
                                <!-- Info Button -->
                                <button type="button" id="leaveTypeInfoBtn" class="info-btn">
                                    <i class="fas fa-info-circle"></i>
                                </button>
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="required">FROM DATE</label>
                            <input type="date" id="fromDate" name="fromDate" required />
                        </div>
                        <div class="form-group">
                            <label class="required">REASON</label>
                            <textarea id="reason" name="reason" placeholder="Enter reason for leave" required></textarea>
                        </div>
                    </div>
                    <!-- Right Column -->
                    <div>
                        <div class="form-group">
                            <label>DURATION</label>
                            <input type="number" id="duration" name="duration" placeholder="Duration (in days)" readonly />
                        </div>
                        <div class="form-group">
                            <label class="required">TO DATE</label>
                            <input type="date" id="toDate" name="toDate" required />
                        </div>
                        <div class="form-group" id="fileUploadSection" style="display: none;">
                            <label for="fileUpload">UPLOAD FILE</label>
                            <div class="file-upload-box">
                                <!-- Label for file input -->
                              
                                </label>
                                <!-- File input -->
                                <input type="file" id="fileUpload" name="document" accept=".pdf,.jpg,.jpeg,.png" onchange="updateFileName()" />
                                <!-- Display chosen file name -->
                                <span id="fileName"></span>
                            </div>
                        </div>
                    </div>
                </div>
                <button type="submit" class="submit-btn">Submit</button>
                <p id="message"></p>
            </form>
        </div>
    </div>
<!-- Modal for Leave Descriptions -->
<div id="leaveDescriptionModal" class="modal">
    <div class="modal-content">
        <span class="close">&times;</span>
        <h3>Leave Types and Descriptions</h3>
        <ul class="leave-type-list">
            <li data-value="Casual Leave">
                <strong>Casual Leave (CL):</strong> 
                <p>Short-term leave for personal matters, urgent needs, or unforeseen situations.</p>
            </li>
            <li data-value="Sick Leave">
                <strong>Sick Leave (SL):</strong> 
                <p>Leave taken due to illness, injury, or medical treatment.</p>
            </li>
            <li data-value="Compensatory Off">
                <strong>Compensatory Off (Comp-off):</strong> 
                <p>Granted as compensation for working extra hours, weekends, or holidays.</p>
            </li>
            <li data-value="LWP/LoP">
                <strong>Leave Without Pay (LWP/LoP):</strong> 
                <p>Unpaid leave taken when no paid leaves are available or applicable.</p>
            </li>
            <li data-value="Bereavement Leave">
                <strong>Bereavement Leave:</strong> 
                <p>Leave provided to mourn and attend ceremonies after the death of a close family member.</p>
            </li>
            <li data-value="Sabbatical Leave">
                <strong>Sabbatical Leave:</strong> 
                <p>Extended leave typically granted for professional development, research, or personal growth.</p>
            </li>
            <li data-value="Paid Leave">
                <strong>Paid Leave:</strong> 
                <p>Fully paid time off for vacation, personal rest, or rejuvenation.</p>
            </li>
        </ul>
    </div>
</div>

<div id="enhancedModal" class="enhanced-modal">
    <div class="enhanced-modal-content">
        <button class="modal-close" aria-label="Close Modal">&times;</button>
        <div class="modal-icon">
            <i class="fas fa-exclamation-triangle" style="color: #f39c12; font-size: 36px;"></i>
        </div>
        <h3 style="color: #333;">Leave Alert</h3>
        <p style="color: #555; font-size: 15px;">
            Weekends are not counted as leave days per policy. Your selected dates include a weekend. Proceed or adjust your request.
        </p>
        <div class="enhanced-button-group" style="margin-top: 20px;">
            <button id="enhancedOkButton" class="enhanced-ok-button" style="background-color: #007B8A;">Proceed</button>
            <button id="enhancedCancelButton" class="enhanced-cancel-button" style="background-color: #ccc; color: #333;">Adjust Dates</button>
        </div>
    </div>
</div>


<!-- JavaScript -->

    <!-- JavaScript -->
    <script>
        // File Upload Display Name
        const fileUploadInput = document.getElementById("fileUpload");
        const fileNameSpan = document.getElementById("fileName");
        fileUploadInput.addEventListener("change", function () {
            if (this.files.length > 0) {
                fileNameSpan.textContent = this.files[0].name;
            } else {
                fileNameSpan.textContent = "No file chosen";
            }
        });
 // Open Modal
 document.getElementById('leaveTypeInfoBtn').addEventListener('click', function () {
        document.getElementById('leaveDescriptionModal').style.display = 'flex';
    });

    // Close Modal
    document.querySelector('.close').addEventListener('click', function () {
        document.getElementById('leaveDescriptionModal').style.display = 'none';
    });

    // Close Modal on Outside Click
    window.addEventListener('click', function (event) {
        const modal = document.getElementById('leaveDescriptionModal');
        if (event.target === modal) {
            modal.style.display = 'none';
        }
    });

        // Form Submission
        document.getElementById("leaveRequestForm").addEventListener("submit", async (e) => {
            e.preventDefault();
            const formData = new FormData();
            formData.append("leave_type", document.getElementById("leaveType").value);
            formData.append("from_date", document.getElementById("fromDate").value);
            formData.append("to_date", document.getElementById("toDate").value);
            formData.append("reason", document.getElementById("reason").value);
            if (fileUploadInput.files.length > 0) {
                formData.append("document", fileUploadInput.files[0]);
            }

            try {
                const response = await fetch("/userleave/userleaverequest", {
                    method: "POST",
                    headers: {
                        "X-CSRF-TOKEN": document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                    },
                    body: formData,
                });
                const messageElement = document.getElementById("message");
                if (response.ok) {
                    const successData = await response.json();
                    messageElement.textContent = successData.message || "Leave request submitted successfully!";
                    messageElement.className = "success";
                    document.getElementById("leaveRequestForm").reset();
                    fileNameSpan.textContent = "No file chosen";
                } else {
                    const errorData = await response.json();
                    messageElement.textContent = errorData.message || "Failed to submit leave request.";
                    messageElement.className = "error";
                }
            } catch (error) {
                console.error("Error submitting leave request:", error);
                const messageElement = document.getElementById("message");
                messageElement.textContent = "An error occurred while submitting the leave request.";
                messageElement.className = "error";
            }
        });

  // Calculate Duration
document.getElementById("fromDate").addEventListener("change", calculateDuration);
document.getElementById("toDate").addEventListener("change", calculateDuration);

function calculateDuration() {
    const from = new Date(document.getElementById("fromDate").value);
    const to = new Date(document.getElementById("toDate").value);

    if (!isNaN(from) && !isNaN(to) && to >= from) {
        let duration = 0;
        let includesWeekend = false; // Flag to check if weekends are included

        for (let date = new Date(from); date <= to; date.setDate(date.getDate() + 1)) {
            const day = date.getDay();
            const formatted = date.toISOString().split('T')[0]; // 'YYYY-MM-DD'

            // Check if the date is a weekend
            if (day === 0 || day === 6) { // 0 = Sunday, 6 = Saturday
                includesWeekend = true;
            }

            // Skip weekends and leave dates
            if (day !== 0 && day !== 6 && !leaveDates.includes(formatted)) {
                duration++;
            }
        }

        // Show alert if weekends are included
        if (includesWeekend) {
            const proceed = confirm(
                "According to the leave policy, you cannot take leave if it includes weekends. " +
                "If you need to proceed, click 'OK'. Otherwise, adjust your leave dates."
            );

            if (!proceed) {
                // Clear the input fields if the user cancels
                document.getElementById("fromDate").value = "";
                document.getElementById("toDate").value = "";
                document.getElementById("duration").value = "";
                return; // Exit the function
            }
        }

        // Update the duration field
        document.getElementById("duration").value = duration;
    } else {
        document.getElementById("duration").value = "";
    }
}
function toggleFileUpload() {
    const leaveType = document.getElementById('leaveType').value;
    const fileSection = document.getElementById('fileUploadSection');
    const fileInput = document.getElementById('fileUpload');

    if (leaveType === 'Sick Leave') {
        fileSection.style.display = 'block';
        fileInput.disabled = false;

        // Show popup alert
        alert("📎 Please upload a valid document for Sick Leave.");
    } else {
        fileSection.style.display = 'none';
        fileInput.disabled = true;
        fileInput.value = '';
        document.getElementById('fileName').textContent = 'No file chosen';
    }
}

function updateFileName() {
    const fileInput = document.getElementById('fileUpload');
    const fileName = fileInput.files.length > 0 ? fileInput.files[0].name : 'No file chosen';
    document.getElementById('fileName').textContent = fileName;
}
window.onload = function () {
    const remainingLeaves = parseInt(document.getElementById('remainingLeaves').value);
    const leaveTypeSelect = document.getElementById('leaveType');

    if (remainingLeaves === 0) {
        leaveTypeSelect.value = 'LWP/LoP';
        leaveTypeSelect.disabled = true;

        alert("You have no remaining leaves. Leave type is set to Loss of Pay (LoP).");

        toggleFileUpload(); // In case you want to disable file input as well
    }
};
// Function to show the enhanced modal
function showEnhancedModal() {
        const modal = document.getElementById("enhancedModal");
        modal.style.display = "flex";

        // Handle OK button click
        document.getElementById("enhancedOkButton").addEventListener("click", () => {
            hideEnhancedModal();
            calculateFinalDuration(); // Proceed with calculation
        });

        // Handle Cancel button click
        document.getElementById("enhancedCancelButton").addEventListener("click", () => {
            hideEnhancedModal();
            document.getElementById("fromDate").value = "";
            document.getElementById("toDate").value = "";
            document.getElementById("duration").value = "";
        });

        // Handle close button click
        document.querySelector(".modal-close").addEventListener("click", () => {
            hideEnhancedModal();
        });
    }

    function hideEnhancedModal() {
        const modal = document.getElementById("enhancedModal");
        modal.style.display = "none";
    }

    function calculateFinalDuration() {
        const from = new Date(document.getElementById("fromDate").value);
        const to = new Date(document.getElementById("toDate").value);
        let duration = 0;

        for (let date = new Date(from); date <= to; date.setDate(date.getDate() + 1)) {
            const day = date.getDay();
            const formatted = date.toISOString().split('T')[0];
            
            if (day !== 0 && day !== 6 && !leaveDates.includes(formatted)) {
                duration++;
            }
        }

        document.getElementById("duration").value = duration;
    }

    // Update your calculateDuration function to use the enhanced modal
    function calculateDuration() {
        const from = new Date(document.getElementById("fromDate").value);
        const to = new Date(document.getElementById("toDate").value);

        if (!isNaN(from) && !isNaN(to) && to >= from) {
            let includesWeekend = false;

            // Quick check if weekends are included
            for (let date = new Date(from); date <= to; date.setDate(date.getDate() + 1)) {
                const day = date.getDay();
                if (day === 0 || day === 6) {
                    includesWeekend = true;
                    break;
                }
            }

            if (includesWeekend) {
                showEnhancedModal();
            } else {
                calculateFinalDuration();
            }
        } else {
            document.getElementById("duration").value = "";
        }
    }
    </script>
    <script>
    const leaveDates = @json($leaveDates);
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

    
</body>