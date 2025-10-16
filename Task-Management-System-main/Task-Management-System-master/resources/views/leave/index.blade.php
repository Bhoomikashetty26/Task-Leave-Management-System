@extends('layout')

@section('content')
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
            display: flex;
            min-height: 100vh;
        }

        /* Main Content Area */
        .main-content {
            flex: 1;
            padding: 20px;
            margin-left: 250px; /* Match sidebar width */
            transition: margin-left 0.3s;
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
            padding: px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            transition: transform 0.3s, box-shadow 0.3s;
            background: linear-gradient(135deg, #D6F5F2, #F1F6FF);
            min-height: 50px;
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

        /* Graph Section */
        .graph-section {
            margin-top: 40px;
            background: linear-gradient(135deg, #D6F5F2, #F1F6FF);
            border-radius: 15px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
            padding: 35px;
        }
        .graph-section canvas {
            max-height: 250px;
            margin-left: 0;
        }
        .graph-section h3 {
            margin-bottom: 20px;
            font-size: 24px;
            color: #333;
            text-align: left;
        }

        /* Pie Chart Legend Styling */
        .pie-chart-legend {
            display: flex;
            flex-wrap: wrap;
            gap: 15px;
            margin-top: 20px;
        }
        .pie-chart-legend-item {
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .pie-chart-legend-item .color-box {
            width: 15px;
            height: 15px;
            border-radius: 3px;
        }

        /* Sidebar Styles */
        .sidebar {
            width: 250px;
            background: linear-gradient(135deg, #008080, #005c99);
            color: white;
            padding: 20px;
            position: fixed;
            height: 100vh;
            z-index: 1000;
            transition: width 0.3s;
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

        /* Responsive Design */
        @media (max-width: 768px) {
            .sidebar {
                width: 100%;
                height: auto;
                position: relative;
            }
            
            .main-content {
                margin-left: 0;
                padding: 15px;
            }
            
            .card-row {
                flex-direction: column;
            }
            
            .graph-section canvas {
                max-height: 200px;
            }
            
            .pie-chart-legend {
                flex-direction: column;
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
</head>
<body>
    <!-- Main Content -->
    <div class="main-content"></div>
        <!-- Stats Cards in 2×3 Layout -->
        <div class="stats-container">
            <!-- First Row with 2 Cards -->
            <div class="card-row">
            <div class="card">
                    <div class="card-content">
                        <h3>Total Employees</h3>
                        <span id="total-users">{{ $totalEmployees }}</span>
                    </div>
                    <img src="{{ asset('images/employee.png') }}" alt="Employee Icon" />
                </div>
                
                <div class="card">
                    <div class="card-content">
                        <h3>Leave Requests</h3>
                        <span id="total-tasks">{{ $totalLeaveRequests }}</span>
                    </div>
                    <img src="{{ asset('images/calendar.png') }}" alt="Leave Icon" />
                </div>
            </div>
            
            <!-- Second Row with 3 Cards -->
            <div class="card-row three-cards-row">
            <div class="card">
                    <div class="card-content">
                        <h3>Approved Leaves</h3>
                        <span id="approved-tasks">{{ $approvedLeaves }}</span>
                    </div>
                    <img src="{{ asset('images/approved.png') }}" alt="Approved Tasks Icon" />
                </div>
                
                <div class="card">
                    <div class="card-content">
                        <h3>Pending Leaves</h3>
                        <span id="pending-tasks">{{ $pendingLeaves }}</span>
                    </div>
                    <img src="{{ asset('images/pend.png') }}" alt="Pending Tasks Icon" />
                </div>
                
            </div>
            <div class="card-row three-cards-row">
            <div class="card">
                    <div class="card-content">
                        <h3>Restricted Holidays</h3>
                        <span id="rh-tasks">{{ $rhLeaves }}</span>
                    </div>
                    <img src="{{ asset('images/rh.png') }}" alt="Approved Tasks Icon" />
                </div>
                
                <div class="card">
                    <div class="card-content">
                        <h3>LWP/ LoP</h3>
                        <span id="lop-tasks">{{ $lopLeaves }}</span>
                    </div>
                    <img src="{{ asset('images/lop.png') }}" alt="Pending Tasks Icon" />
                </div>
                
            </div>
        </div>

        <!-- Leave Types Pie Chart -->
        <div class="graph-section">
            <h3>Types of Leaves Taken</h3>
            <canvas id="typesOfLeavesChart"></canvas>
            <div class="pie-chart-legend">
                <div class="pie-chart-legend-item">
                    <div class="color-box" style="background-color: #9B5DE5;"></div>
                    <span>Sick Leave (SL)</span>
                </div>
                <div class="pie-chart-legend-item">
                    <div class="color-box" style="background-color: #2ECC71;"></div>
                    <span>Casual Leave (CL)</span>
                </div>
                <div class="pie-chart-legend-item">
                    <div class="color-box" style="background-color: #3498DB;"></div>
                    <span>Compensatory Off</span>
                </div>
                <div class="pie-chart-legend-item">
                    <div class="color-box" style="background-color: #F1C40F;"></div>
                    <span>Leave Without Pay (LWP)</span>
                </div>
                <div class="pie-chart-legend-item">
                    <div class="color-box" style="background-color: #E74C3C;"></div>
                    <span>Bereavement Leave</span>
                </div>
                <div class="pie-chart-legend-item">
                    <div class="color-box" style="background-color: #1ABC9C;"></div>
                    <span>Sabbatical Leave</span>
                </div>
                <div class="pie-chart-legend-item">
                    <div class="color-box" style="background-color: #E67E22;"></div>
                    <span>Paid Leave</span>
                </div>
            </div>
        </div>
    </div>

    <!-- JavaScript -->
    <script>

document.addEventListener("DOMContentLoaded", function () {
    console.log("Dashboard loaded successfully!");

    // Convert PHP data to JavaScript
    const leaveTypeCounts = @json($leaveTypeCounts);

    // Define colors for each leave type
    const leaveColors = {
        'Sick Leave': '#9B5DE5',       // Purple
        'Casual Leave': '#2ECC71',    // Green
        'Compensatory Off': '#3498DB',// Blue
        'LWP/LoP': '#F1C40F',         // Yellow
        'Bereavement Leave': '#E74C3C', // Red
        'Sabbatical Leave': '#1ABC9C',// Teal
        'Paid Leave': '#FF8C00'       // Orange
    };

    // Prepare data for the pie chart
    const typesOfLeavesData = {
        labels: Object.keys(leaveTypeCounts),
        datasets: [{
            label: 'Leaves',
            data: Object.values(leaveTypeCounts),
            backgroundColor: Object.keys(leaveTypeCounts).map(type => leaveColors[type]),
            borderWidth: 1
        }]
    };

    // Initialize the pie chart
    const typesOfLeavesCtx = document.getElementById('typesOfLeavesChart').getContext('2d');
    new Chart(typesOfLeavesCtx, {
        type: 'pie',
        data: typesOfLeavesData,
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    display: false // We use a custom legend below the chart
                }
            }
        }
    });
});
</script>
</body>
</html>
@endsection