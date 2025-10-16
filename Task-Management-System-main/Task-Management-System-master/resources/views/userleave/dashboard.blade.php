
@extends('userlayout')
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>
    <!-- Font Awesome Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <!-- Chart.js Library -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <!-- Custom Styles -->
    <style>
        /* Global Styles */
        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background-color: #f5f5f5;
        }

        /* Header Styles */
        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 20px;
            background-color: linear-gradient(to right,rgb(148, 220, 223), #FFFFFF);
            border-radius: 10px;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
            margin-bottom: 30px;
        }

        .header-left h1 {
            margin: 0;
            font-size: 28px;
            color: #333;
        }

        .header-left h4 {
            margin: 5px 0 0;
            font-size: 16px;
            color: #666;
        }

        .header-left h4 span {
            color: #2a8bf2;
            font-weight: bold;
        }

        /* Notification Styles */
        .notification-container {
            position: relative;
            cursor: pointer;
        }

        .notification-icon {
            font-size: 22px;
            color: #555;
        }

        .notification-count {
            position: absolute;
            top: -8px;
            right: -8px;
            background-color: #ff4d4f;
            color: white;
            border-radius: 50%;
            width: 20px;
            height: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 12px;
        }

        .notification-dropdown {
            display: none;
            position: absolute;
            right: 0;
            top: 40px;
            background-color: white;
            min-width: 300px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
            border-radius: 8px;
            z-index: 1000;
            padding: 15px;
        }

        .notification-container:hover .notification-dropdown {
            display: block;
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

        /* Stats Cards Container */
        .stats-container {
            display: flex;
            flex-direction: column;
            gap: 20px;
            margin-top: 20px;
        }

        /* Card Rows */
        .card-row {
            display: flex;
            justify-content: space-between;
            gap: 20px;
            width: 100%;
        }

        /* Individual Cards */
        .card {
            flex: 1;
            background-color: #fff;
            border-radius: 10px;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
            padding: 25px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            transition: transform 0.3s, box-shadow 0.3s;
            background: linear-gradient(135deg, #D6F5F2, #F1F6FF);
            min-height: 120px;
        }

        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
        }

        .card-content {
            text-align: left;
        }

        .card h3 {
            margin: 0;
            font-size: 18px;
            margin-bottom: 10px;
            color: #555;
        }

        .card span {
            font-size: 32px;
            color: #333;
            font-weight: bold;
        }

        .card img {
            width: 50px;
            height: 50px;
            object-fit: contain;
        }

        

        /* Responsive Design */
        @media (max-width: 768px) {
            .header {
                flex-direction: column;
                align-items: flex-start;
                gap: 15px;
            }
            
            .card-row {
                flex-direction: column;
            }
           
        }
        /* Apply the gradient to the header */
.header {
    background: linear-gradient(to right, #E6F7F8, #FFFFFF);
    background-size: cover; /* Ensures the gradient spans the entire width */
    background-repeat: no-repeat; /* Prevents the gradient from repeating */
    padding: 20px; /* Add padding for spacing */
    display: flex; /* Align content horizontally */
    justify-content: space-between; /* Space out left and right sections */
    align-items: center; /* Vertically center the content */
    border-radius: 8px; /* Optional: Adds rounded corners */
    box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1); /* Optional: Adds a subtle shadow */
}

/* Style for the header-left section */
.header-left h1 {
    margin: 0;
    font-size: 24px;
    color: #333;
}

.header-left h4 {
    margin: 5px 0 0 0;
    font-size: 18px;
    color: #555;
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
.modal-content {
    background: rgba(255, 255, 255, 0.85);
    margin: 5% auto;
    padding: 30px 40px;
    border-radius: 16px;
    width: 60%;
    max-width: 700px;
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    box-shadow: 0 15px 30px rgba(0, 0, 0, 0.25);
    color: #222;
    position: relative;
    animation: fadeSlide 0.4s ease;
}
.modal-content h2 {
    font-size: 26px;
    margin-bottom: 15px;
    color: #333;
}

.modal-content p,
.modal-content ul {
    font-size: 16px;
    line-height: 1.7;
    margin-bottom: 10px;
    color: #444;
}

.modal-content ul {
    padding-left: 20px;
}

.modal-content ul li {
    margin-bottom: 8px;
}

/* Policy Button Styling */
#openModal {
    padding: 10px 20px;
    background: linear-gradient(to right, #00b4db, #0083b0);
    color: white;
    border: none;
    border-radius: 8px;
    cursor: pointer;
    font-size: 14px;
    box-shadow: 0 4px 10px rgba(0,0,0,0.1);
    transition: background 0.3s, transform 0.2s;
}

#openModal:hover {
    background: linear-gradient(to right, #00c6ff, #0072ff);
    transform: scale(1.03);
}
/* Style for the header-left section */
.header-left h1 {
    margin: 0;
    font-size: 24px;
    color: #333;
}

.header-left h4 {
    margin: 5px 0 0 0;
    font-size: 18px;
    color: #555;
}
/* Close Button */
.close-btn {
    position: absolute;
    top: 20px;
    right: 30px;
    font-size: 24px;
    color: #555;
    cursor: pointer;
    transition: color 0.3s, transform 0.3s;
}

.close-btn:hover {
    color: #e74c3c;
    transform: rotate(90deg);
}

/* Modal Animations */
@keyframes fadeSlide {
    from {
        opacity: 0;
        transform: translateY(-30px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

    </style>
</head>
<body>
    <div class="main-content container-fluid">
        <!-- Header Section -->
        <div class="header">
            <div class="header-left">
                <h1>Welcome !</h1>
                <h4> <span>{{ auth()->user()->first_name }}</span></h4>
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
<div style="text-align: right; margin: 20px;">
    <button id="openModal" style="padding: 10px 20px; background: #008080; color: white; border: none; border-radius: 5px; cursor: pointer;">
        View Leave Policy
    </button>
</div>

<!-- Modal Structure -->
<div id="leavePolicyModal" class="modal">
    <div class="modal-content">
        <span class="close-btn">&times;</span>
        <h2>Leave Policy</h2>
        <p><strong>During Probation:</strong> You will be entitled to One (1) day per month (Maximum ceiling of 12 CLs/SLs per annum on a pro-rata basis), which shall be adjusted with the leave entitlement on confirmation. On confirmation, availed SUCL will be adjusted against the balance annual entitled SUCL on pro-rate.</p>
        <p><strong>General Conditions:</strong></p>
        <ul>
            <li>Casual leave cannot be taken for more than 1 day at a stretch unless it is for medical reasons.</li>
            <li>Prior to proceeding on leave, you are required to get your leave sanctioned by applying on the prescribed application form.</li>
            <li>Any unsanctioned leave will invite a deduction in salary for the corresponding days.</li>
        </ul>
    </div>
</div>
        <!-- Stats Cards in 2×3 Layout -->
        <div class="stats-container">
            <!-- First Row with 2 Cards -->
            <div class="card-row">
                <div class="card">
                    <div class="card-content">
                        <h3>Total Leaves</h3>
                        <span id="total-leaves">{{ $totalLeaves }}</span>
                    </div>
                    <img src="{{ asset('images/employee.png') }}" alt="Employee Icon" />
                </div>
               
                <div class="card">
                    <div class="card-content">
                        <h3>Approved Leaves</h3>
                        <span id="approved-leaves">{{ $approvedLeaves }}</span>
                    </div>
                    <img src="{{ asset('images/approved.png') }}" alt="Leave Icon" />
                </div>
            </div>
           
            <!-- Second Row with 3 Cards -->
            <div class="card-row three-cards-row">
                <div class="card">
                    <div class="card-content">
                        <h3>Pending Leaves</h3>
                        <span id="pending-leaves">{{ $pendingLeaves }}</span>
                    </div>
                    <img src="{{ asset('images/pend.png') }}" alt="Approved Tasks Icon" />
                </div>
               
                <div class="card">
                    <div class="card-content">
                        <h3>Cancelled Leaves</h3>
                       <span id="cancelled-leaves">{{ $cancelledLeaves }}</span>
                    </div>
                    <img src="{{ asset('images/cancel.png') }}" alt="Rejected Tasks Icon" />
                </div>
                <div class="card">
                    <div class="card-content">
                        <h3>Remaining Leaves</h3>
                       <span id="cancelled-leaves">{{ $remainingLeaves }}</span>
                    </div>
                    <img src="{{ asset('images/remleaves.png') }}" alt="Rejected Tasks Icon" />
                </div>
            </div>
        </div>
    </div>
</body>
<script>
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

    const modal = document.getElementById("leavePolicyModal");
    const btn = document.getElementById("openModal");
    const span = document.querySelector(".close-btn");

    btn.onclick = function () {
        modal.style.display = "block";
    }

    span.onclick = function () {
        modal.style.display = "none";
    }

    window.onclick = function (event) {
        if (event.target == modal) {
            modal.style.display = "none";
        }
    }
</script>
</html>