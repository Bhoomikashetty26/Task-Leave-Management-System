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
    /* Sidebar Styling */
.sidebar {
    position: fixed;
    top: 0;
    left: 0;
    width: 250px; /* Sidebar width */
    height: 100vh; /* Full height */
    background: linear-gradient(to bottom, #0f6c75, #106ba3);
    padding: 20px;
    box-shadow: 2px 0 5px rgba(0, 0, 0, 0.2);
    color: white;
}

/* Main Content Adjusted to Fit Next to Sidebar */
.main-content {
    margin-left: 250px; /* Push content to the right */
    width: calc(100% - 250px); /* Take full remaining width */
    padding: 20px;
}

/* User Tasks Section Aligned Properly */
.user-tasks-container {
    width: 100%;
    display: flex;
    flex-direction: column;
    align-items: flex-start; /* Aligns to the left */
}

.user-tasks-container .task-table {
    width: 100%;
}

        /* Global Styles */
        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            background-color:linear-gradient(135deg, #D6F5F2, #F1F6FF); ;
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
            width: 220px;
            background-color: #fff;
            border-right: 1px solid #ddd;
            min-height: 100vh;
            padding: 20px;
            box-sizing: border-box;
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
            margin-bottom: 15px;
        }

        .sidebar ul li a {
            text-decoration: none;
            font-size: 16px;
            color: #333;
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
<style>
    body {
        font-family: 'Poppins', sans-serif;
        background-color: #f4f6f9;
    }

    .card {
        border-radius: 15px;
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        background: linear-gradient(to right, #e3f2fd, #f1f8e9);
    }

    .sidebar {
        background: linear-gradient(to bottom, #005f73, #0a9396);
    }

    .charts-container {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 20px;
        width: 100%;
    }

    .chart-container {
        background: linear-gradient(135deg, #D6F5F2, #F1F6FF);
        border-radius: 15px;
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        padding: 20px;
        display: flex;
        justify-content: center;
        align-items: center;
    }

    .pie-chart {
        flex: 1;
        max-width: 35%;
    }

    .line-chart {
        flex: 2;
        max-width: 65%;
    }

    html, body {
    height: auto;
    overflow-y: auto; /* Avoid unwanted scrolling */
}

body {
    display: flex;
    flex-direction: column;
}
.chart-container, .content-section {
    margin-bottom: 0;
    padding-bottom: 0;
}

</style>
<style>
              /* Stats Cards */
.stats-cards {
    display: flex;
    justify-content: space-between;
    margin-top: 20px;
    flex-wrap: wrap;
}

.card {
    flex: 1 1 30%;
    margin: 10px;
    padding: 20px;
    border-radius: 12px;
    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
    display: flex;
    align-items: center;
    justify-content: space-between;
    color: black; /* Changed to black for better contrast */
    font-weight: bold;
    transition: transform 0.3s, box-shadow 0.3s;
    background: linear-gradient(135deg, #D6F5F2, #F1F6FF); /* Light Greenish-Blue */
}

/* Image Styling */
.card img {
    width: 50px;
    height: 50px;
}

/* Ensure the main container fills the space properly */
.dashboard-container {
    display: flex;
    flex-direction: column;
    min-height: auto; /* No fixed height */
    height: auto;
}

/* Add spacing below the stats section */
.stats-section {
    width: 80%;
    margin: 20px auto; /* Centers it and adds spacing */
}

/* Charts Section Styling */
.charts-section {
    display: flex;
    justify-content: center;
    align-items: center;
    gap: 30px; /* Space between charts */
    flex-wrap: wrap; /* Ensures charts go below on smaller screens */
    margin-top: 40px; /* Ensures charts move down */
}

/* Ensure Charts are Properly Positioned */
.chart-container {
    width: 350px;
    height: 350px;
    background: linear-gradient(135deg, #D6F5F2, #F1F6FF); /* Light Greenish-Blue */
    border-radius: 10px;
    box-shadow: 0px 4px 8px rgba(0, 0, 0, 0.1);
    display: flex;
    justify-content: center;
    align-items: center;
    padding: 10px;
}

/* Prevent Charts from Floating Above */
.charts-section {
    clear: both; /* Ensures it's below other sections */
    position: relative;
}

/* Mobile Responsiveness */
@media (max-width: 768px) {
    .charts-section {
        flex-direction: column;
    }
}

</style>
<style>

    
        /* Global Styles */
        body {
            margin: 0;
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #e3f2fd, #ffffff);
        }

        .container {
            display: flex;
            flex-wrap: wrap;
        }

        /* Sidebar */
        .sidebar {
            width: 240px;
            background: linear-gradient(135deg, #008080, #005c99);
            color: white;
            min-height: 120vh;
            padding: 20px;
            box-sizing: border-box;
        }
        .sidebar {
    width: 240px; /* Reduce width */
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

        /* Main Content */
        .main-content {
    flex-grow: 1;
    padding-bottom: 20px; /* Reduce excessive padding */
    height: auto; /* Ensures the content fits properly */
}
        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            background-color:linear-gradient(to right, #E6F7F8, #FFFFFF);
            padding: 15px 20px;
            border-radius: 10px;
            box-shadow: 0px 4px 6px rgba(0, 0, 0, 0.1);
        }

        /* Stats Cards */
.card {
    flex: 1 1 30%;
    margin: 10px;
    padding: 20px;
    border-radius: 12px;
    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
    display: flex;
    align-items: center;
    justify-content: space-between;
    color: #333;
    font-weight: bold;
    transition: transform 0.3s, box-shadow 0.3s;
}
.header {
    background-color:linear-gradient(135deg, #D6F5F2, #F1F6FF)!important;
}
/* Sidebar Styling */
.sidebar {
    position: fixed;
    top: 0;
    left: 0;
    width: 250px; /* Fixed sidebar width */
    height: 100vh; /* Full height */
    background: linear-gradient(to bottom, #0f6c75, #106ba3);
    padding: 20px;
    box-shadow: 2px 0 5px rgba(0, 0, 0, 0.2);
    color: white;
}

/* Main Content Positioned Next to Sidebar */
.main-content {
    margin-left: 250px; /* Align with sidebar */
    width: calc(100% - 250px); /* Take full width after sidebar */
    padding: 20px;
    box-sizing: border-box; /* Ensures padding doesn't overflow */
}

/* Centering User Tasks Content */
.user-tasks-container {
    width: 100%;
    display: flex;
    flex-direction: column;
    align-items: center; /* Ensures everything is centered */
}

/* Task Table Full Width */
.task-table {
    width: 100%;
    border-collapse: collapse;
}

/* Ensuring Buttons & Inputs are Aligned */
.task-controls {
    display: flex;
    justify-content: space-between;
    align-items: center;
    width: 100%;
}

/* Responsive Fix for Small Screens */
@media (max-width: 768px) {
    .sidebar {
        width: 200px;
    }
    .main-content {
        margin-left: 200px;
        width: calc(100% - 200px);
    }
    .task-controls {
        flex-direction: column;
        gap: 10px;
    }
}
/ Logo Styling /
.logo-container {
    text-align: center;
    margin-bottom: 20px; / Space between logo and menu items /
}

.logo {
    max-width: 150px; / Reduce the maximum width to make the logo smaller /
    height: auto; / Maintain aspect ratio /
    padding: 10px; / Optional: Padding around the logo /
}
/* Sidebar styling */
.sidebar {
    width: 250px;
    background: #008080; /* Teal as main background */
    color: white;
    height: 100vh;
    position: fixed;
}

.menu-section {
    padding: 15px 20px;
    font-size: 12px;
    text-transform: uppercase;
    color: #e0f2f1; /* Light teal tint for text */
    font-weight: bold;
    border-bottom: 1px solid #006666; /* Darker teal for borders */
    margin-top: 10px;
}

.has-submenu > a {
    position: relative;
    color: white;
    transition: background 0.3s;
}

.has-submenu > a:hover {
    background: #006666; /* Darker teal on hover */
}

.has-submenu > a:after {
    content: '\f107';
    font-family: 'Font Awesome 5 Free';
    font-weight: 900;
    position: absolute;
    right: 15px;
    transition: all 0.3s;
    color: #b2dfdb; /* Light teal for the arrow */
}

.has-submenu.active > a {
    background: #006666; /* Darker teal for active item */
}

.has-submenu.active > a:after {
    transform: rotate(180deg);
    color: white;
}

.submenu {
    display: none;
    padding-left: 0;
    background: #006666; /* Darker teal for submenu */
}

.has-submenu.active .submenu {
    display: block;
}

.submenu li a {
    padding: 10px 15px 10px 30px; /* Increased left padding for indentation */
    display: block;
    font-size: 14px;
    color: #e0f2f1;
    transition: all 0.3s;
}

.submenu li a:hover {
    background: #004d4d; /* Even darker teal for hover */
    padding-left: 35px; /* Slight movement on hover */
}

/* Logo container styling */


/* Active menu item styling */
#menu li a.active {
    background: #004d4d;
    border-left: 3px solid #b2dfdb;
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
            
            <li class="has-submenu">
                <a href="#"><i class="fas fa-tasks"></i> Task Management</a>
                <ul class="submenu">
                    <li><a href={{ route('userlogin', ['id' => Auth::id()]) }}><i class="fas fa-home"></i> Dashboard</a></li>
                    <li><a href={{ route('usertask', ['id' => Auth::id()]) }}><i class="fas fa-tasks"></i> Tasks</a></li>
                    <li><a href={{ route('profile', ['id' => Auth::id()]) }}"><i class="fas fa-user"></i> Profile</a></li>
                </ul>
            </li>
            
            <!-- Leave Management Section -->
           
            <li class="has-submenu">
                <a href="#"><i class="fas fa-calendar-alt"></i>HR Module</a>
                <ul class="submenu">
                    <li><a href="/userleave/dashboard"><i class="fas fa-home"></i> Dashboard</a></li>
                    <li><a href="/userleave/userleaverequest"><i class="fas fa-paper-plane"></i> Leave Request</a></li>
                    <li><a href="/userleave/managerequest"><i class="fas fa-cog"></i> Manage Request</a></li>
                    <li><a href="/userleave/employeeprofile"><i class="fas fa-user-tie"></i> Employee Profile</a></li>
                </ul>
            </li>
            
            <!-- Logout (outside both sections) -->
            <li>
                <a href="{{ route('login') }}"><i class="fas fa-sign-out-alt"></i> Logout</a>
            </li>
        </ul>
    </div>
</div>
<script src="{{ mix('js/app.js') }}"></script>
<script>
     document.addEventListener('DOMContentLoaded', function() {
    const hasSubmenu = document.querySelectorAll('.has-submenu > a');
    
    hasSubmenu.forEach(item => {
        item.addEventListener('click', function(e) {
            e.preventDefault();
            const parent = this.parentElement;
            
            // Close other open submenus
            document.querySelectorAll('.has-submenu').forEach(el => {
                if (el !== parent) {
                    el.classList.remove('active');
                }
            });
            
            // Toggle current submenu
            parent.classList.toggle('active');
        });
    });
});
     $(document).ready(function () {
        displayMenuBasedOnRole();
    });
    function displayMenuBasedOnRole() {
        const role = localStorage.getItem('role');
        $('#userId').text(role);

        if (role === 'user') {
            $('#users-menu').hide();
            fetchStatisticsUser();
            }
        // } else {
        //     fetchStatistics();
        // }
    }
//     function fetchStatistics() {
//     const token = localStorage.getItem('token');
//     const userId = localStorage.getItem('id');

//     if (!userId) {
//         console.error("Error: User ID is missing.");
//         return;
//     }

//     $.ajax({
//         url: `/api/user/statistics/${userId}`,
//         type: 'GET',
//         headers: { 'Authorization': `Bearer ${token}` },
//         success: function (data) {
//             updateStatistics(data);
//         },
//         error: function (error) {
//             console.error('Error fetching statistics:', error);
//         }
//     });
// }

    function fetchStatisticsUser() {
        const token = localStorage.getItem('token');
        const userId = localStorage.getItem('id');

        if (!userId) {
            console.error("User ID is missing from localStorage.");
            return;
        }

        $.ajax({
            url: `/api/user/getStatisticsUser/${userId}`,
            type: 'GET',
            headers: {
                'Authorization': `Bearer ${token}`
            },
            success: function (data) {
                updateStatistics(data);
                $('#assigned_to').text(data.user_name || `User ID: ${userId}`);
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
            url: '/api/logout',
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
</script>

</body>
</html>