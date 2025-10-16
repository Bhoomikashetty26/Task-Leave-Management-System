<!DOCTYPE html>
<html>
<head>
    <title>Task Report - {{ $task->title }}</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            padding: 30px;
            background-color: #f8f9fa;
            color: #333;
        }

        .print-btn {
            padding: 10px 20px;
            background-color: #007bff;
            color: #fff;
            border: none;
            margin-bottom: 30px;
            font-size: 16px;
            border-radius: 5px;
            cursor: pointer;
        }

        .print-btn:hover {
            background-color: #0056b3;
        }

        .report-container {
            background-color: #ffffff;
            padding: 25px 30px;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }

        h2 {
            text-align: center;
            margin-bottom: 30px;
            color: #2c3e50;
        }

        .section {
            margin-bottom: 20px;
        }

        .section-title {
            font-weight: bold;
            font-size: 18px;
            border-bottom: 2px solid #3490dc;
            padding-bottom: 5px;
            margin-bottom: 10px;
        }

        .task-info {
            line-height: 1.8;
        }

        .task-info span {
            display: inline-block;
            min-width: 160px;
            font-weight: bold;
            color: #555;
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

    <button onclick="window.print()" class="print-btn">Download / Print Report</button>

    <div class="report-container">
        <h2>Task Report</h2>

        <div class="section">
            <div class="section-title">Task Details</div>
            <div class="task-info">
                <p><span>Title:</span> {{ $task->title }}</p>
                <span>Description:</span>
{!! nl2br(
    preg_replace(
        '/(https?:\/\/[^\s<]+)/',
        '<a href="$1" target="_blank">$1</a>',
        strip_tags($task->description)
    )
) !!}
<p><span>Status:</span> {{ ucfirst($task->status) }}</p>
<p><span>Priority:</span> {{ ucfirst($task->priority) }}</p>
<p><span>Start Date:</span> {{ \Carbon\Carbon::parse($task->created_on)->format('d M, Y') }}</p>
<p><span>Due Date:</span> {{ \Carbon\Carbon::parse($task->end)->format('d M, Y') ?? 'N/A' }}</p> 
<p><span>Completed At:</span> 
    {{ $task->completed_at ? \Carbon\Carbon::parse($task->completed_at)->format('d M, Y h:i A') : 'Not Completed' }}
</p>


            </div>
        </div>

        <div class="section">
            <div class="section-title">Assignment Info</div>
            <div class="task-info">
                <p><span>Assigned To:</span> {{ $task->assigned_to_name ?? 'Not Assigned' }}</p>
                <p><span>Assigned By:</span> {{ $task->created_by_name ?? 'N/A' }}</p>
                <p><span>Department:</span> {{ $task->department_name ?? 'N/A' }}</p>
            </div>
        </div>

        <div class="section">
            <div class="section-title">Meta</div>
            <div class="task-info">
                <p><span>Created On:</span> {{ \Carbon\Carbon::parse($task->created_at)->format('d M, Y h:i A') }}</p>
                <p><span>Last Updated:</span> {{ \Carbon\Carbon::parse($task->updated_at)->format('d M, Y h:i A') }}</p>
            </div>
        </div>
    </div>

</body>
</html>
