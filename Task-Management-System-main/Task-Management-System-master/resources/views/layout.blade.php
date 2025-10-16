<!DOCTYPE html>
<html lang="en" data-sidenav-size="full" data-bs-theme="light" data-menu-color="dark" data-topbar-color="brand" data-layout-mode="fluid">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Admin Dashboard')</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('css/tasks.css') }}">
   <!-- FullCalendar CSS & JS -->
   <link href="https://cdnjs.cloudflare.com/ajax/libs/fullcalendar/5.11.3/main.min.css" rel="stylesheet">
   <link href="https://cdnjs.cloudflare.com/ajax/libs/jqueryui/1.12.1/jquery-ui.min.css" rel="stylesheet">
<script src='https://cdn.jsdelivr.net/npm/fullcalendar@5.10.1/main.min.js'></script>
<script src='https://cdn.jsdelivr.net/npm/@fullcalendar/interaction@5.10.1/main.min.js'></script>
<!-- jQuery and jQuery UI (for drag & drop) -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jqueryui/1.12.1/jquery-ui.min.js"></script>

<!-- FullCalendar JS -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/fullcalendar/5.11.3/main.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/fullcalendar/5.11.3/locales-all.min.js"></script>


<script src="{{ mix('js/app.js') }}"></script>  <!-- If using Webpack Mix -->

    <style>
        /* Global Styles */
        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            background: linear-gradient(to right,#E6F7F8, #FFFFFF);
            padding: 20px 30px;
            border-radius: 8px;
            box-shadow: 0px 4px 6px rgba(0, 0, 0, 0.1);
            margin-bottom: 20px;
        }

        .header-left h1 {
            font-size: 24px;
            margin: 0;
            font-weight: bold;
            color: #333;
        }

        .header-left p {
            font-size: 14px;
            color: #777;
            margin: 5px 0 0 0;
        }

        .header-right {
            display: flex;
            align-items: center;
        }

        .header-right img {
            margin-left: 20px;
            width: 40px;
            height: 40px;
            object-fit: contain;
        }

        .profile-icon {
            border-radius: 50%;
            width: 50px;
            height: 50px;
        }

        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background-color: #f5f5f5;
        }

        .container {
            display: flex;
            flex-wrap: wrap;
        }

       /* Sidebar Styles */
       .sidebar {
    width: 180px; /* Adjust width */
    background-color: #fff;
    border-right: 1px solid #ddd;
    min-height: 100vh;
    padding: 15px; /* Reduce padding */
    box-sizing: border-box;
}

        .sidebar h2 {
            text-align: center;
            margin-bottom: 20px;
        }

        .sidebar ul {
    padding: 0;
    margin: 0;
}

        .sidebar ul li {
    margin-bottom: 10px; /* Reduce space between list items */
}
.sidebar {
            width: 240px;
            background: linear-gradient(135deg, #008080, #005c99);
            color: white;
            min-height: 120vh;
            padding: 20px;
            box-sizing: border-box;
        }
        .sidebar {
    width: 260px; /* Reduce width */
    min-width: 200px;
    transition: all 0.3s ease-in-out;
}

        .sidebar h2 {
            text-align: center;
            margin-bottom: 20px;
        }
        .sidebar ul {
            list-style: none;
            padding: 0;
        }
        .sidebar ul li a {
            text-decoration: none;
            font-size: 16px;
            color: white;
            display: flex;
            align-items: center;
            padding: 10px;
            border-radius: 5px;
            transition: 0.3s;
        }
        .sidebar ul li a:hover {
            background: rgba(255, 255, 255, 0.2);
        }
        .sidebar ul li a i {
            margin-right: 10px;
        }

        .sidebar ul li a {
            text-decoration: none;
            font-size: 16px;
            color: #fff;
            display: flex;
            align-items: center;
        }

        .sidebar ul li a i {
            margin-right: 10px;
        }

        /* Main Content */
        .main-content {
            flex-grow: 1;
            padding: 40px;
        }

        .main-content h1 {
            font-size: 24px;
            margin-bottom: 30px;
        }

        .stats-cards {
            display: flex;
            justify-content: space-between;
            margin-bottom: 40px;
            flex-wrap: wrap;
        }

        .card {
            flex: 1 1 25%; /* This allows the cards to adjust width dynamically */
            margin: 10px;
            padding: 20px;
            background-color: #fff;
            border-radius: 10px;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .card-content {
            text-align: left;
        }

        .card h3 {
            margin: 0;
            font-size: 18px;
            margin-bottom: 10px;
        }

        .card span {
            font-size: 36px;
            color: #333;
        }

        .card img {
            width: 50px; /* Adjust the width as needed */
            height: 50px; /* Adjust the height as needed */
            object-fit: contain;
        }

        /* Notification */
        
        .profile-dropdown {
    position: relative;
    display: inline-block;
}

.profile-icon {
    width: 40px;
    height: 40px;
    border-radius: 50%;
    cursor: pointer;
}

.dropdown-content {
    display: none;  /* Initially hidden */
    position: absolute;
    right: 0;
    background-color: white;
    min-width: 150px;
    box-shadow: 0px 4px 8px rgba(0, 0, 0, 0.2);
    z-index: 1000;
    border-radius: 5px;
    overflow: hidden;
}

.dropdown-content a {
    display: block;
    padding: 10px;
    text-decoration: none;
    color: black;
    transition: 0.3s;
}

.dropdown-content a:hover {
    background-color: #f1f1f1;
}
#external-events .fc-event {
    cursor: pointer;
    margin: 5px 0;
    padding: 5px;
    background: #3788d8;
    color: #fff;
    border-radius: 3px;
}

        /* Responsive Styles */
        @media (max-width: 1200px) {
            .card {
                width: 30%;
            }
        }

        @media (max-width: 992px) {
            .card {
                width: 45%;
            }
        }

        @media (max-width: 768px) {
            .container {
                flex-direction: column;
            }

            .sidebar {
                width: 100%;
                border-right: none;
                border-bottom: 1px solid #ddd;
            }
            
            .main-content {
                padding: 20px;
            }

            .header {
                flex-direction: column;
                align-items: flex-start;
            }

            .header-right {
                margin-top: 10px;
            }

            .stats-cards {
                flex-direction: column;
            }

            .card {
                width: 100%;
                margin-bottom: 20px;
            }
        }

        @media (max-width: 576px) {
            .header-left h1 {
                font-size: 20px;
            }

            .header-left p {
                font-size: 12px;
            }

            .card h3 {
                font-size: 16px;
            }

            .card span {
                font-size: 28px;
            }

            .header-right img {
                width: 30px;
                height: 30px;
            }
        }

        @media (max-width: 400px) {
            .header-left h1 {
                font-size: 18px;
            }

            .header-left p {
                font-size: 10px;
            }

            .card h3 {
                font-size: 14px;
            }

            .card span {
                font-size: 24px;
            }

            .header-right img {
                width: 25px;
                height: 25px;
            }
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
    color:  #008080;
    border: none;
    font-size: 24px;
    cursor: pointer;
    position: relative;
}
.notification-count {
    position: absolute;
    top: -5px;
    right: -10px;
    background: red;
    color: white;
    font-size: 14px;
    padding: 3px 6px;
    border-radius: 50%;
    display: none;
}/* Notification Dropdown Styling */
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
    .task-box {
    flex: 1 1 calc(33% - 1rem);
    background: #f9f9f9;
    padding: 1rem;
    border: 1px solid #ddd;
    border-radius: 8px;
    box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
    transition: transform 0.2s ease;
}

.task-box:hover {
    transform: translateY(-5px);
}
.logo-container {
    text-align: center;
    margin-bottom: 20px; /* Space between logo and menu items */
}

.logo {
    max-width: 150px; /* Reduce the maximum width to make the logo smaller */
    height: auto; /* Maintain aspect ratio */
    padding: 10px; /* Optional: Padding around the logo */
}
.animate-bell {
    animation: ring 0.5s ease-in-out;
}

@keyframes ring {
    0% { transform: rotate(0); }
    25% { transform: rotate(15deg); }
    50% { transform: rotate(-15deg); }
    75% { transform: rotate(15deg); }
    100% { transform: rotate(0); }
}
.notification-item {
    display: block;
    padding: 10px;
    border-bottom: 1px solid #eee;
    text-decoration: none;
    color: #333;
    transition: background 0.2s;
}

.notification-item:hover {
    background-color: #f5f5f5;
}

.notification-item.unread a{
    font-weight: bold;
    background-color: #f0f8ff; /* Light blue background for attention */
    border-left: 4px solid #3498db;
}

.notification-item.read {
    font-weight: normal;
    background-color: #fff;
    border-left: 4px solid transparent;
}
.notification-message.unread {
    font-weight: bold;
    background-color: #f9f9f9;
}
/* Submenu styling */
/* Reduce the font size of submenu items */
.sidebar-item .submenu li a {
    font-size: 14px;  /* Adjust the size as needed */
    padding: 5px 10px; /* Adjust padding for better spacing */
}

/* Ensure the main sidebar items remain the same */
.sidebar-item > a {
    font-size: 16px;  /* Keep main sidebar text larger */
    
}
/* Submenu styling */
.submenu {
    display: none;
    padding-left: 15px;
    background-color: rgba(0, 0, 0, 0.05);
    border-left: 2px solid #008080;
}

.sidebar-item.has-sub.active > .submenu {
    display: block;
}

/* Nested submenu positioning */
.submenu .submenu {
    margin-left: 10px;
    border-left: 2px solid #4CAF50;
}

/* Dropdown icon rotation */
.has-sub.active .dropdown-icon {
    transform: rotate(180deg);
}

/* Better spacing for nested items */
.submenu li a {
    padding: 8px 15px;
    font-size: 14px;
}
/* Dropdown Icon Styling */
.dropdown-icon {
    margin-left: auto; /* Push to the far right */
    transition: transform 0.3s ease;
    font-size: 12px; /* Adjust size as needed */
    width: 15px; /* Fixed width for consistent spacing */
    text-align: center;
}

/* Rotate icon when active */
.has-sub.active .dropdown-icon {
    transform: rotate(180deg);
}

/* Ensure proper spacing for sidebar links */
.sidebar-link {
    display: flex;
    align-items: center;
    justify-content: space-between;
    width: 100%;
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
@php
        $notifications = App\Models\Notification::where('user_id', auth()->id())
            ->where('is_read', false)
            ->orderBy('created_at', 'desc')
            ->get();
    @endphp

   
    <div class="container">
    <!-- Sidebar -->
    <div class="sidebar">
        <div class="logo-container">
            <img src="{{ asset('images/logo-dark.png') }}" alt="Logo" class="logo" />
        </div>
        <ul id="menu">
            <!-- Task Management Section -->
            <li class="sidebar-item has-sub">
                <a href="#" class="sidebar-link">
                    <i class="fas fa-tasks text-success"></i>
                    <span>Task Management</span>
                    <i class="fa fa-chevron-down dropdown-icon"></i> <!-- Dropdown Icon -->
                </a>
                <ul class="submenu">
                    <li><a href="/dashboard"><i class="fas fa-home"></i> Dashboard</a></li>
                    <li><a href="/tasks"><i class="fas fa-tasks"></i> Tasks</a></li>
                    <li><a href="/users"><i class="fas fa-user"></i> Users</a></li>
                    <li><a href="/project"><i class="fas fa-user"></i> Projects</a></li>
                    <li><a href="/calendar"><i class="fas fa-calendar"></i> Calendar</a></li>
                </ul>
            </li>
            <!-- Leave Management Section -->
<li class="sidebar-item has-sub">
    <a href="#" class="sidebar-link">
        <i class="fas fa-calendar-check text-success"></i>
        <span>HR Module</span>
        <i class="fa fa-chevron-down dropdown-icon"></i> <!-- Dropdown Icon -->
    </a>
    <ul class="submenu">
        <li><a href="/leave/index"><i class="fas fa-home"></i> Dashboard</a></li>
        <li class="sidebar-item has-sub">
            <a href="#" class="sidebar-link">
                <i class="fa fa-users text-success"></i>
                <span>Employees</span>
                <i class="fa fa-chevron-down dropdown-icon"></i> <!-- Dropdown Icon -->
            </a>
            <ul class="submenu">
                <li><a href="/employees/create">Add Employee</a></li>
                <li><a href="/employees/Manage">Manage Employee</a></li>
            </ul>
        </li>
        <li class="sidebar-item has-sub">
            <a href="#" class="sidebar-link">
                <i class="fas fa-calendar-check text-success"></i>
                <span>Leaves</span>
                <i class="fa fa-chevron-down dropdown-icon"></i> <!-- Dropdown Icon -->
            </a>
            <ul class="submenu">
                <li><a href="/leave/leaverequest">Leave Request</a></li>
                <li><a href="/leave/allleave">All Leave</a></li>
            </ul>
        </li>
        <!-- New Calendar Section (No Dropdown) -->
        <li class="sidebar-item">
            <a href="/leave/calendar" class="sidebar-link">
                <i class="fas fa-calendar-alt text-success"></i>
                <span>Calendar</span>
            </a>
        </li>
    </ul>
</li>

                
                <li><a href="/login"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
                <li class="dropdown">
    <a href="javascript:void(0);" onclick="toggleFormDropdown()">
       <!-- <i class="fas fa-file-alt"></i> Form ▼
    </a>
    <ul id="formDropdown" class="dropdown-content1">
    <a href="{{ route('submitted.users') }}"><i class="fas fa-users"></i> Submitted Leads</a>
    <a href="{{ route('not_submitted.users') }}
    "><i class="fas fa-user-slash"></i> Not Submitted Leads</a>
    </ul>
</li>-->
                <li>
                    <a href="#" onclick="logout()">
                        <!--<i class="fas fa-sign-out-alt"></i> Logout -->
                    </a>
                </li>

            </ul>
        </div>
        <!-- Main Content -->
        <div class="main-content">
            <div class="header">
                <div class="header-left">
                    <h1>Welcome Admin!</h1>
                
                </div>
                <div class="header-right">
    <!-- Notification Icon with Badge -->
    <!-- Notification Bell -->
    <div class="notification-container" style="position: relative;">
    <!-- Notification Bell Icon -->
    <i class="fas fa-bell" id="notification-btn" style="cursor: pointer;"></i>

    <!-- Count Badge -->
    <span id="notification-count" class="notification-count">0</span>
    <!-- <a href="{{ url('/admin/tasks/export-csv') }}" title="Export All Tasks" style="margin-left: 15px;">
    <i class="fas fa-sign-out-alt" style="color: teal; font-size: 25px; cursor: pointer;"></i>
</a> -->


    <!-- Dropdown -->
    <div class="notification-dropdown" id="notificationList" style="display: none;"></div>
    <!-- Export Icon -->
   
</div>



    <!-- Message Icon (unchanged) -->
    <!--<img src="{{ asset('images/chat.png') }}" alt="Messages" />-->

    <!-- Profile Dropdown -->
    <!-- <div class="profile-dropdown">
        <img src="{{ asset('images/group.png') }}" alt="Profile Icon" class="profile-icon" onclick="toggleProfileMenu()" />
        <div id="profileMenu" class="dropdown-content">
            <a href="/users"><i class="fas fa-user"></i> Profile</a>
            <a href="#" onclick="logout()"><i class="fas fa-sign-out-alt"></i> Logout</a>
        </div>
    </div> -->
</div>
</div>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<script>
 document.addEventListener("DOMContentLoaded", function() {
    // Handle all sidebar dropdown toggles
    document.querySelectorAll('.sidebar-item.has-sub > .sidebar-link').forEach(link => {
        link.addEventListener('click', function(e) {
            // Prevent default only for parent items with submenus
            if (this.parentElement.querySelector('.submenu')) {
                e.preventDefault();
            }
            
            // Close siblings at the same level
            const siblings = Array.from(this.parentElement.parentElement.children)
                .filter(child => child !== this.parentElement);
            
            siblings.forEach(sibling => {
                sibling.classList.remove('active');
                const siblingSubmenu = sibling.querySelector('.submenu');
                if (siblingSubmenu) siblingSubmenu.style.display = 'none';
            });

            // Toggle current item
            this.parentElement.classList.toggle('active');
            const submenu = this.nextElementSibling;
            if (submenu) {
                submenu.style.display = this.parentElement.classList.contains('active') ? 'block' : 'none';
            }
        });
    });

    // Allow submenu links to work normally
    document.querySelectorAll('.submenu a').forEach(link => {
        if (!link.parentElement.classList.contains('has-sub')) {
            link.addEventListener('click', function() {
                window.location.href = this.href;
            });
        }
    });
});
document.addEventListener("DOMContentLoaded", function () {
    fetchNotifications(); // Initial fetch
    setInterval(fetchNotifications, 5000); // Polling every 5s
});

let previousCount = 0;
let dropdownOpen = false;

// ✅ Label formatter moved outside
// function getNotificationLabel(message) {
//     if (message.includes('completed')) {
//         return '✅ ' + message;
//     } else if (message.includes('updated')) {
//         return '🔄 ' + message;
//     } else if (message.includes('assigned')) {
//         return '📌 ' + message;
//     } else {
//         return '🔔 ' + message;
//     }
// }
function getNotificationLabel(message) {
    if (!message) return null;

    // Case insensitive check for different keywords
    if (message.toLowerCase().includes('completed')) {
        return '✅ ' + message;
    } else if (message.toLowerCase().includes('leave request updated')) {
        return '📄 ' + message;  // Handle updated leave requests
    } else if (message.toLowerCase().includes('leave request')) {
        return '📄 ' + message;  // Handle new leave requests
    } else {
        return null; // Ignore other types
    }
}


// Polling unread notifications
function fetchNotifications() {
    if (dropdownOpen) return;

    $.ajax({
        url: '/notifications',
        type: 'GET',
        dataType: 'json',
        success: function (response) {
            let notifications = response.notifications;
            let notificationCount = $('#notification-count');

            if (notifications.length > previousCount) {
                let audio = new Audio('/sounds/notify.mp3');
                audio.play();
                $('#notification-btn').addClass('animate-bell');
                setTimeout(() => $('#notification-btn').removeClass('animate-bell'), 1500);
            }

            previousCount = notifications.length;

            if (notifications.length > 0) {
                notificationCount.text(notifications.length).show();
            } else {
                notificationCount.text(0).hide();
            }
        },
        error: function () {
            console.error("Error fetching notifications");
        }
    });
}

// ✅ Bell click → toggle dropdown and fetch all notifications
$(document).on('click', '#notification-btn', function (e) {
    e.stopPropagation();
    dropdownOpen = !dropdownOpen;

    let notificationList = $('#notificationList');

    if (dropdownOpen) {
        notificationList.show();
        notificationList.html(`
            <div class="notification-item">
                <i class="fa fa-spinner fa-spin"></i> Loading notifications...
            </div>
        `);
        // Load full notification history
        $.ajax({
    url: '/notifications/history',
    type: 'GET',
    success: function (response) {
        let notifications = response.notifications;
        notificationList.empty();

        let hasCompleted = false;

        if (notifications.length > 0) {
            notifications.forEach(notification => {
                let label = getNotificationLabel(notification.message);
                if (!label) return; // ✅ Skip if label is null

                hasCompleted = true;

                notificationList.append(`
                    <div class="notification-item">
                        <a href="/tasks/${notification.task_id || '#'}" style="text-decoration: none; color: inherit;">
                            <div class="notification-message ${notification.is_read ? 'read' : 'unread'}">
                                ${label}
                            </div>
                            <div class="notification-time">
                                ${new Date(notification.created_at).toLocaleString()}
                            </div>
                        </a>
                    </div>
                `);
            });
        }

        if (!hasCompleted) {
            notificationList.append('<div class="notification-item">No completed tasks found.</div>');
        }
    },
    error: function () {
        console.error("Error loading notifications");
    }
});

        // Mark all unread as read
        $.ajax({
            url: '/notifications/read',
            type: 'POST',
            data: {
                _token: $('meta[name="csrf-token"]').attr('content')
            },
            success: function () {
                $('#notification-count').text(0).hide();
            },
            error: function () {
                console.error("Error marking notifications as read");
            }
        });

    } else {
        notificationList.hide();
    }
});

// Click outside dropdown → close it
$(document).on('click', function (event) {
    if (!$(event.target).closest('#notification-btn, #notificationList').length) {
        $('#notificationList').hide();
        dropdownOpen = false;
    }
});

// Prevent default on notification clicks (optional)
$(document).on('click', '.notification-item', function (e) {
    e.preventDefault(); // You can remove this if you want links to open
});

// Optional: form dropdown handling (unchanged)
function toggleFormDropdown() {
    let dropdown = document.getElementById("formDropdown");
    dropdown.style.display = dropdown.style.display === "block" ? "none" : "block";
}

document.addEventListener("click", function (event) {
    let dropdown = document.getElementById("formDropdown");
    let button = document.querySelector(".menu-item button");
    if (dropdown && button) {
        if (dropdown.style.display === "block" && !button.contains(event.target) && !dropdown.contains(event.target)) {
            dropdown.style.display = "none";
        }
    }
});
</script>

<main>
@yield('content')  <!-- This is where the content of each page will go -->
</main>        
</div>
    </div>
  

</body>
</html>