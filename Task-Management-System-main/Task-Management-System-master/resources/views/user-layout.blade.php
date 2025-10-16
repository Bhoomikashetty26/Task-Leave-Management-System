@extends('userlayout')
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Dashboard</title>
    <!-- <link rel="stylesheet" href="{{ asset('css/style.css') }}"> -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
</head>
<body>

            <!-- Dashboard Content -->
            <div class="dashboard-content">
                @yield('content')
            </div>
        </main>
<style>
    .profile-icon {
    width: 40px;
    height: 40px;
    border-radius: 50%;
    cursor: pointer;
}
/* Notification Icon */
#notification-btn {
    font-size: 22px;
    color: #008080;
    
}

/* Notification Badge */
.notification-count {
    position: absolute;
    top: -5px;
    right: -5px;
    background-color: red;
    color: white;
    font-size: 12px;
    font-weight: bold;
    padding: 3px 7px;
    border-radius: 50%;
}

/* Notification Dropdown */
/* User Menu (Notification + Profile) */
.user-menu {
    display: flex;
    align-items: center;
    gap: 20px; /* Add spacing between elements */
    position: relative;
}

/* Notification Icon */
.notification-container {
    position: relative;
    display: flex;
    align-items: center;
}

/* Notification Bell Icon */
#notification-btn {
    font-size: 22px;
    color: #008080;
    cursor: pointer;
    position: relative;
}

/* Notification Badge (Counter) */
.notification-count {
    position: absolute;
    top: -5px;
    right: -5px;
    background-color: red;
    color: white;
    font-size: 12px;
    font-weight: bold;
    padding: 3px 7px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
}

/* Dropdown for Notifications */
.notification-dropdown {
    position: absolute;
    right: 0;
    top: 30px;
    background: white;
    width: 200px;
    border-radius: 5px;
    box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
    display: none;
}
/* User Menu Container */
.user-menu {
    display: flex;
    align-items: center;
    gap: 25px; /* Adjust space between notification and profile */
    position: relative;
}

/* Notification Container */
.notification-container {
    position: relative;
    display: flex;
    align-items: center;
}

/* Notification Icon */
#notification-btn {
    font-size: 22px;
    color: #008080;
    cursor: pointer;
    position: relative;
}

/* Notification Count (Badge) */
.notification-count {
    position: absolute;
    top: -5px;
    right: -5px;
    background-color: red;
    color: white;
    font-size: 12px;
    font-weight: bold;
    padding: 3px 7px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
}

/* Profile Icon */
.profile-dropdown img {
    width: 35px;
    height: 35px;
    border-radius: 50%;
    cursor: pointer;
}

</style>
    <script>
        // Dropdown toggle
        $(document).ready(function () {
            $(".profile-icon").click(function () {
                $(".dropdown-content").toggle();
            });
        });
    </script>
    <style>
        /* General Styling */
body {
    font-family: 'Poppins', sans-serif;
    margin: 0;
    padding: 0;
    background-color: #f4f6f9;
}

/* Sidebar */

.sidebar {
    width: 200px;
    background:   #008080;
    width :240px;
    color: white;
    height: 100vh;
    position: fixed;
    padding-top: 20px;
}

.sidebar .logo {
    text-align: center;
    font-size: 20px;
    font-weight: bold;
    margin-bottom: 30px;
}

.nav-links {
    list-style: none;
    padding: 0;
}

.nav-links li {
    padding: 15px;
    transition: 0.3s;
}

.nav-links li:hover {
    background: rgba(255, 255, 255, 0.1);
}

.nav-links li a {
    color: white;
    text-decoration: none;
    display: flex;
    align-items: center;
}

.nav-links li a i {
    margin-right: 10px;
}

/* Main Content */
.content {
    margin-left: 200px;
    padding: 20px;
}

/* Top Bar */
.topbar {
    background:linear-gradient(135deg, #D6F5F2, #F1F6FF); ;
    padding: 15px;
    border-radius: 10px;
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.user-menu {
    display: flex;
    align-items: center;
    gap: 15px;
}

.profile-dropdown {
    position: relative;
    cursor: pointer;
}

.dropdown-content {
    display: none;
    position: absolute;
    right: 0;
    background: white;
    border-radius: 5px;
    box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
    width: 120px;
}

.dropdown-content a {
    display: block;
    padding: 10px;
    text-decoration: none;
    color: black;
}

.dropdown-content a:hover {
    background: #f0f0f0;
}

/* Task Cards */
.task-overview {
    display: flex;
    gap: 20px;
    margin-top: 20px;
}

.task-card {
    flex: 1;
    background: white;
    padding: 20px;
    border-radius: 10px;
    box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
    text-align: center;
    position: relative;
}

.task-card i {
    font-size: 30px;
    position: absolute;
    top: 15px;
    right: 15px;
}

.total-tasks {
    background: linear-gradient(to right, #d0f0ff, #b0e0ff);
}

.pending-tasks {
    background: linear-gradient(to right, #ffeb99, #ffcc00);
}

.completed-tasks {
    background: linear-gradient(to right, #c8f7c5, #58d68d);
}
 /* Main Content */
 .content {
            flex-grow: 1;
            padding: 40px;
        }

        .content h1 {
            font-size: 24px;
            margin-bottom: 30px;
        }

        .stats-cards {
            display: flex;
            justify-content: space-between;
            margin-bottom: 40px;
            flex-wrap: wrap;
        }
        /* Sidebar - Ensure consistent width */
.sidebar {
    width: 240px; /* Use the correct width */
    background: #008080;
    color: white;
    height: 100vh;
    position: fixed;
    padding-top: 20px;
}

/* Main Content - Adjust margin to match sidebar */
.content {
    margin-left: 240px; /* Updated to match sidebar width */
    padding: 20px;
}

/* Topbar - Ensure alignment */
.topbar {
    display: flex;
    justify-content: space-between;
    align-items: center;
    background:  linear-gradient(135deg, #D6F5F2, #F1F6FF); ;
    padding: 15px;
    border-radius: 10px;
}
.user-menu {
    display: flex;
    align-items: center;
    gap: 35px; /* Increase spacing between notification and profile */
    position: relative;
}

.notification-container {
    position: relative;
    display: flex;
    align-items: center;
    gap: 30px;
    margin-right: 10px; /* Ensures spacing */
}

/* Notification Icon */
#notification-btn {
    font-size: 26px;
    color: #008080;
    cursor: pointer;
    position: relative;
}

/* Profile Icon */
.profile-dropdown img {
    width: 40px;
    height: 40px;
    border-radius: 50%;
    cursor: pointer;
}
body {
    font-family: 'Poppins', sans-serif;
    margin: 0;
    padding: 0;
    background: linear-gradient(135deg, #e3f2fd, #ffffff);
}


</style>
</body>
</html>
