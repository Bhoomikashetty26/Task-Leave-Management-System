@extends('layout')

@section('title', 'Dashboard')

@section('header-title', 'Dashboard')

@section('content')
  
            <!-- Stats Cards -->
            <div class="stats-cards">
                <div class="card">
                    <div class="card-content">
                        <h3>Total Users</h3>
                        <span id="total-users">0</span>
                    </div>
                    <img src="{{asset('images/totalusers.png')}}" alt="Users Icon" />
                </div>
                <div class="card">
                    <div class="card-content">
                        <h3>Total Tasks</h3>
                        <span id="total-tasks">0</span>
                    </div>
                    <img src="{{asset('images/totaltasks.png')}}" alt="Tasks Icon" />
                </div>
                <div class="card">
                    <div class="card-content">
                        <h3>Pending Tasks</h3>
                        <span id="pending-tasks">0</span>
                    </div>
                    <img src="{{asset('images/pend.png')}}" alt="Completed Tasks Icon" />
                </div>
                <div class="card">
                    <div class="card-content">
                        <h3>Completed Tasks</h3>
                        <span id="completed-tasks">0</span>
                    </div>
                    <img src="{{asset('images/com.png')}}" alt="Completed Tasks Icon" />
                </div>
            </div>
           <head>
           <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

           </head>
<!-- Charts Section -->
<!-- Charts Section -->
<section class="charts-section">
    <div class="charts-container">
        <div class="chart-container pie-chart">
            <canvas id="pieChart"></canvas>
        </div>

        <div class="chart-container line-chart">
            <canvas id="lineChart"></canvas>
        </div>
    </div>
</section>

<script>
const statistics = @json($statistics); // Pass the statistics as a JavaScript object

const totalUsers = statistics.total_users;
const totalTasks = statistics.total_tasks;
const completedTasks = statistics.completed_tasks;
const pendingTasks = statistics.pending_tasks;

const tasksPerDay = statistics.tasks_per_day.map(task => ({
    day: task.day,
    task_count: task.task_count
}));

// Update the pie chart data
const pieChartData = {
    labels: ['Completed Tasks', 'Pending Tasks', 'Total Users', 'Total Tasks'],
    datasets: [{
        data: [completedTasks, pendingTasks, totalUsers, totalTasks], // Assuming totalUsers and totalTasks are variables
        backgroundColor: ['#28a745', '#ffc107', '#007bff', '#6f42c1'], // New colors for each section
        borderColor: '#fff',
        borderWidth: 2
    }]
};


// Update the line chart data
const lineChartData = {
    labels: tasksPerDay.map(task => 'Day ' + task.day),
    datasets: [{
        label: 'Tasks Completed',
        data: tasksPerDay.map(task => task.task_count),
        borderColor: '#28a745',
        backgroundColor: 'rgba(40, 167, 69, 0.1)',
        borderWidth: 3,
        fill: true,
        tension: 0.3,
        pointStyle: 'circle',
        pointRadius: 5,
        pointBackgroundColor: '#fff',
        pointBorderColor: '#28a745'
    }]
};

// Pie Chart
const ctx1 = document.getElementById('pieChart').getContext('2d');
if (ctx1) {
    new Chart(ctx1, {
        type: 'pie',
        data: pieChartData,
        options: {
            responsive: true,
            plugins: {
                legend: {
                    position: 'bottom',
                    labels: { font: { size: 14 } }
                }
            }
        }
    });
}

// Line Chart
const ctx2 = document.getElementById('lineChart').getContext('2d');
if (ctx2) {
    new Chart(ctx2, {
        type: 'line',
        data: lineChartData,
        options: {
            responsive: true,
            plugins: {
                legend: { display: true, labels: { font: { size: 14 } } }
            },
            scales: {
                y: { beginAtZero: true }
            }
        }
    });
}
</script>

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
            background-color: white;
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

</style>

        <!-- Right Side: FullCalendar -->
        
</div>
    @endsection
    @section('scripts')
    <script src="{{ mix('js/app.js') }}"></script>
    @endsection
    <script>
    document.addEventListener('DOMContentLoaded', function () {
    displayMenuBasedOnRole();
});

// Display Menu Based on Role (Admin or User)
function displayMenuBasedOnRole() {
    const role = localStorage.getItem('role');

    const userNameElement = document.getElementById('user_name');
    const usersMenuElement = document.getElementById('users-menu');

    if (userNameElement) {
        userNameElement.textContent = role;
    }

    if (role === 'user' && usersMenuElement) {
        usersMenuElement.style.display = 'none';
        fetchStatisticsUser();
    } else {
        fetchStatistics();
    }
}

// Fetch and Display Statistics
function fetchStatistics() {
    const token = localStorage.getItem('token');
    $.ajax({
        url: '/api/admin/statistics',
        type: 'GET',
        headers: {
            'Content-Type': 'application/json',
            'Authorization': `Bearer ${token}`
        },
        success: function (data) {
            updateStatistics(data);
        },
        error: function (xhr, status, error) {
            console.error('Error:', error);
        }
    });
}

// function fetchStatisticsUser() {
//     const token = localStorage.getItem('token');
//     const id = localStorage.getItem('u_id');
    
//     $.ajax({
//         url: `/api/user/statistics/${id}`,
//         type: 'GET',
//         headers: {
//             'Content-Type': 'application/json',
//             'Authorization': `Bearer ${token}`
//         },
//         success: function (data) {
//             updateStatistics(data, true);
//         },
//         error: function (xhr, status, error) {
//             console.error('Error:', error);
//         }
//     });
// }

// Update Statistics in HTML
function updateStatistics(data, isUser = false) {
    $('#total-users').text(data.total_users);
    $('#total-tasks').text(isUser ? `Total Task (${data.total_tasks})` : data.total_tasks);
    $('#completed-tasks').text(isUser ? `Completed (${data.completed_tasks})` : data.completed_tasks);
    $('#pending-tasks').text(isUser ? `Pending (${data.pending_tasks})` : data.pending_tasks);
}

// Logout Function
function logout() {
    const token = localStorage.getItem('token');

    $.ajax({
        url: '/api/logout',
        type: 'POST',
        headers: {
            'Authorization': `Bearer ${token}`,
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content'),
        },
        success: function () {
            localStorage.removeItem('token');  // Clear token
            window.location.href = '/login';   // Redirect to login
        },
        error: function (xhr, status, error) {
            console.error('Logout failed:', error);
        }
    });
}

// Profile Menu Toggle
function toggleProfileMenu() {
    let menu = $("#profileMenu");
    if (menu.length) {
        menu.toggle();
    }
}
// Close dropdown when clicking outside
$(document).click(function (event) {
    let profileMenu = $("#profileMenu");
    let profileIcon = $(".profile-icon");

    if (profileMenu.length && profileIcon.length) {
        if (profileMenu.is(":visible") && !profileIcon.is(event.target) && profileMenu.has(event.target).length === 0) {
            profileMenu.hide();
        }
    }
});
</script>
</body>
</html>