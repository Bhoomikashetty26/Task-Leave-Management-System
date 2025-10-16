@extends('userlayout')
<!DOCTYPE html>
<html lang="en" data-sidenav-size="full" data-bs-theme="light" data-menu-color="dark" data-topbar-color="brand" data-layout-mode="fluid">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Admin Dashboard')</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('css/tasks.css') }}">
    

<!-- jQuery and jQuery UI (for drag & drop) -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jqueryui/1.12.1/jquery-ui.min.js"></script>

<script src="https://js.pusher.com/7.0/pusher.min.js"></script>


<script src="{{ mix('js/app.js') }}"></script>  <!-- If using Webpack Mix -->
<style>
   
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
                <li><a href={{ route('userlogin', ['id' => Auth::id()]) }}><i class="fas fa-home"></i> Dashboard</a></li>
                <!-- <li id="users-menu"><a href="/users"><i class="fas fa-users"></i> Users</a></li>-->
                <li><a href={{ route('usertask', ['id' => Auth::id()]) }}><i class="fas fa-tasks"></i> Tasks</a></li>
                <li><a href="{{ route('profile', ['id' => Auth::id()]) }}"><i class="fas fa-user"></i> Profile</a></li>
                <li><a href="{{ route('login') }}"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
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
<!-- Stats Cards -->
<div class="stats-cards">
    <div class="card">
    <div class="card-content">
            <h3>Total Tasks</h3>
            <span>{{ $totalTasks ?? 0 }}</span>
        </div>
        <img src="{{ asset('images/totaltasks.png') }}" alt="Tasks Icon" />
    </div>
    <div class="card">
    <div class="card-content">
            <h3>Pending Tasks</h3>
            <span>{{ $pendingTasks ?? 0 }}</span>
        </div>
    
        <img src="{{ asset('images/pend.png') }}" alt="Pending Tasks Icon" />
    </div>
    <div class="card">
    <div class="card-content">
            <h3>Completed Tasks</h3>
            <span>{{ $completedTasks ?? 0 }}</span>
        </div>
        <img src="{{ asset('images/com.png') }}" alt="Completed Tasks Icon" />
    </div>
</div>

</div></div>

<script src="{{ mix('js/app.js') }}"></script>
<script>
     $(document).ready(function () {
        displayMenuBasedOnRole();
        fetchNotifications();
    });
    function displayMenuBasedOnRole() {
        const role = localStorage.getItem('role');
        $('#userId').text(role);

        if (role === 'user') {
            $('#users-menu').hide();
            fetchStatisticsUser();
        }else {
             fetchStatistics();
         }
        }
//      function fetchStatistics() {
//      const token = localStorage.getItem('token');
//      const userId = localStorage.getItem('u_id');

//      if (!userId) {
//          console.error("Error: User ID is missing.");
//          return;
//      }

//      $.ajax({
//          url: `/api/user/statistics/${userId}`,
//          type: 'GET',
//          headers: { 'Authorization': `Bearer ${token}` },
//          success: function (data) {
//              updateStatistics(data);
//          },
//          error: function (error) {
//              console.error('Error fetching statistics:', error);
//          }
//      });
// }

function fetchStatisticsUser() {
    const userId = localStorage.getItem('u_id'); // Ensure correct key is used

    if (!userId) {
        console.error("User ID is missing from localStorage.");
        return;
    }

    $.ajax({
        url: `/userlogin${userId}`, // Call the web route instead of API
        type: 'GET',
        success: function (data) {
            // Since the web route returns an HTML view, extract the stats if needed
            console.log("User Statistics Loaded", data);

            // Assuming you can extract statistics from the response
            // If `data` is a full HTML page, consider rendering it directly
        },
        error: function (error) {
            console.error('Error fetching user statistics:', error);
        }
    });
}

    function updateStatistics(data) {
        $('#total-tasks').text(data.total_tasks ?? 0);
        $('#completed-tasks').text(data.completed_tasks ?? 0);
        $('#pending-tasks').text(data.pending_tasks ?? 0);
    }

    function logout() {
        const token = localStorage.getItem('token');

        $.ajax({
            url: '/logout',
            type: 'POST',
            headers: {
                'Authorization': `Bearer ${token}`,
                'Content-Type': 'application/json'
            },
            success: function () {
                localStorage.clear();
                window.location.href = '/login';
            },
            error: function (error) {
                console.error('Logout failed:', error);
            }
        });
    }

    function toggleProfileMenu() {
        let menu = $("#profileMenu");
        menu.toggle();
    }

    $(document).click(function (event) {
        let profileMenu = $("#profileMenu");
        let profileIcon = $(".profile-icon");

        if (profileMenu.is(":visible") && !profileIcon.is(event.target) && !profileMenu.is(event.target) && profileMenu.has(event.target).length === 0) {
            profileMenu.hide();
        }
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

</body>
</html>