@extends('layout')
@section('title', 'Tasks')
@section('header-title', 'Tasks')
@section('content')

<script src="{{ asset('js/popup.js') }}"></script>

<style>
    body {
        margin: 0;
        font-family: 'Poppins', sans-serif;
        background-color: #f8f9fa;
    }

    .container {
        display: flex;
    }

    /* Sidebar */
    .sidebar {
        width: 250px;
        background: white;
        padding: 20px;
        border-right: 1px solid #ddd;
    }

    .sidebar ul {
        list-style: none;
        padding: 0;
    }

    .sidebar ul li a {
        text-decoration: none;
        font-size: 16px;
        color: #333;
        display: flex;
        align-items: center;
        padding: 10px;
        transition: 0.3s;
    }

    .sidebar ul li a:hover, .sidebar ul .active {
        background: #e9ecef;
        border-radius: 5px;
    }

    .sidebar ul li a i {
        margin-right: 10px;
    }

    /* Main Content */
    .main-content {
        flex-grow: 1;
        padding: 30px;
    }

    .header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 15px 20px;
        background: white;
        border-radius: 10px;
        box-shadow: 0px 4px 6px rgba(0, 0, 0, 0.1);
        background: linear-gradient(135deg, #D6F5F2, #F1F6FF); 
    }

    .header h1 {
        font-size: 22px;
        color: #005c99;
    }

    .icons i {
        font-size: 18px;
        margin-left: 15px;
        cursor: pointer;
        color: #008080;
    }

    .icons i:hover {
        color: #005c99;
    }

    /* Task List */
    .task-list {
        background: white;
        border-radius: 10px;
        padding: 20px;
        box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
    }

    .task-item {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 10px 15px;
        border-bottom: 1px solid #ddd;
        background: linear-gradient(135deg,rgb(250, 251, 251),rgb(242, 243, 246))
    }

    .task-item:last-child {
        border-bottom: none;
    }

    .task-title {
        font-weight: 600;
        color: #333;
    }

    .badge {
        padding: 5px 10px;
        border-radius: 5px;
        font-size: 12px;
        color: white;
    }

    .badge.high { background: #ff4d4d; }
    .badge.normal { background: #5bc0de; }
    .badge.medium { background: #ffa500; }
    .badge.low { background: #28a745; }
    .badge.urgent { background: #dc3545; }

    .profile-img {
        width: 30px;
        height: 30px;
        border-radius: 50%;
        object-fit: cover;
    }

    .view-task-btn {
        font-size: 14px;
        padding: 5px 10px;
        background: #008080;
        color: white;
        border: none;
        border-radius: 5px;
        cursor: pointer;
        text-decoration: none;
    }

    .view-task-btn:hover {
        background: #008080;
    }

    /* Task Card Grid */
    .row {
        display: flex;
        flex-wrap: wrap;
        margin-top: 20px;
    }

    .col-md-4 {
        width: 30%;
        margin: 10px;
    }

    .card {
        background: white;
        border-radius: 10px;
        box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
        padding: 15px;
    }

    .card-body {
        padding: 15px;
    }

    .btn-info {
        background: #17a2b8;
        color: white;
        padding: 6px 12px;
        border-radius: 5px;
        text-decoration: none;
    }

    .btn-info:hover {
        background: #138496;
    }

    @media (max-width: 768px) {
        .container {
            flex-direction: column;
        }
        .sidebar {
            width: 100%;
            border-right: none;
        }
        .col-md-4 {
            width: 100%;
        }
    }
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
    padding: 40px;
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
.header-left {
    display: flex;
    align-items: center;
}
.header h1 {
    font-size: 22px;
    color: #005c99;
    margin-right: 15px;
}
.icons {
    display: flex;
    align-items: center;
}
.icons i {
    font-size: 18px;
    color: #008080;
    margin-left: 15px;
    cursor: pointer;
}
.icons i:hover {
    color: #005c99;
}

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
    background: white;
    border-radius: 10px;
    box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
    display: flex;
    align-items: center;
    justify-content: space-between;
    transition: transform 0.3s;
}
.card:hover {
    transform: translateY(-5px);
}
.card h3 {
    font-size: 16px;
    margin: 0;
    color: #005c99;
}
.card span {
    font-size: 24px;
    font-weight: bold;
    color: #008080;
}
.card i {
    font-size: 36px;
    color: #005c99;
}

/* Modal Header Styles */
.modal-header {
    background-color: #008080;
    color: white;
    padding: 15px;
    text-align: center;
    border-top-left-radius: 10px;
    border-top-right-radius: 10px;
}

@media (max-width: 768px) {
    .container {
        flex-direction: column;
    }
    .sidebar {
        width: 100%;
        height: auto;
        text-align: center;
    }
    .sidebar ul {
        display: flex;
        justify-content: center;
    }
    .sidebar ul li {
        margin-right: 10px;
    }
    .stats-cards {
        flex-direction: column;
    }
    .card {
        width: 100%;
    }
}

</style>


    <!-- Main Content -->
    <div class="main-content">
        <div class="header">
            <h1>Tasks</h1>
            
        </div>

      
    <style>
        /* Task Section Styling */
.task-section {
    background: #fff;
    padding: 15px;
    border-radius: 8px;
    box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
    background: linear-gradient(135deg,rgb(243, 249, 248), #F1F6FF)
}

.task-header {
    font-size: 18px;
    font-weight: bold;
    margin-bottom: 10px;
}

/* Grid Layout */
.task-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(350px, 1fr)); /* Two-column layout */
    gap: 15px;
}

/* Task Card */
.task-card {
    background: #f9f9f9;
    padding: 15px;
    border-radius: 8px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    border: 1px solid #e0e0e0;
    transition: 0.3s;
}

.task-card:hover {
    background: #f1f1f1;
}

/* Task Content */
.task-title {
    font-size: 16px;
    font-weight: bold;
    color: #333;
}

.task-desc {
    font-size: 14px;
    color: #666;
    margin: 5px 0 10px;
}

/* Priority Badge */
.badge {
    padding: 4px 8px;
    border-radius: 4px;
    font-size: 12px;
    color: white;
    display: inline-block;
    margin-left: 10px;
}

/* Priority Colors */
.badge.high { background: #dc3545; }
.badge.medium { background: #ffc107; }
.badge.low { background: #28a745; }

/* Task Actions */
.task-actions {
    display: flex;
    align-items: center;
}

/* View Task Button */
.view-task-btn {
    background: #008080;
    color: white;
    padding: 6px 10px;
    border-radius: 4px;
    font-size: 14px;
    text-decoration: none;
    transition: 0.3s;
}

.view-task-btn:hover {
    background: #008080;
}
.row {
    display: flex;
    flex-wrap: wrap;
    justify-content: space-between;
}
.col-md-4 {
    width: calc(33.333% - 20px); /* Ensures 3 items per row with spacing */
    margin: 10px;
}
.task-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
    gap: 20px;
}
.row {
    display: flex;
    flex-wrap: wrap;
    justify-content: space-between;
}
.col-md-4 {
    width: calc(33.333% - 20px); /* Ensures 3 items per row with spacing */
    margin: 10px;
}
.task-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(300px, 1fr)); /* Auto-fit tasks into columns */
    gap: 20px; /* Ensure spacing */
}

.task-card {
    background: white;
    border-radius: 10px;
    box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
    padding: 15px;
    transition: 0.3s;
}

.task-card:hover {
    background: #f1f1f1;
}

.task-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(300px, 1fr)); /* Auto-adjusting grid */
    gap: 20px; /* Ensure spacing */
}

.task-card {
    background: white;
    border-radius: 10px;
    box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
    padding: 15px;
    transition: 0.3s;
}

.task-card:hover {
    background: #f1f1f1;
}

/* Priority Badge */
.badge {
    padding: 4px 8px;
    border-radius: 4px;
    font-size: 12px;
    color: white;
    display: inline-block;
}

/* Priority Colors */
.badge.high { background: #dc3545; }
.badge.medium { background: #ffc107; }
.badge.low { background: #28a745; }

/* Responsive Design */
@media (max-width: 768px) {
    .task-grid {
        grid-template-columns: 1fr; /* Single column layout for smaller screens */
    }
}
.task-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(300px, 1fr)); /* Auto-adjusting grid */
    gap: 20px; /* Space between cards */
    padding: 20px; /* Adds spacing around the grid */
}

.task-card {
    background: white;
    border-radius: 10px;
    box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
    padding: 15px;
    transition: 0.3s;
    margin-bottom: 20px; /* Extra spacing at the bottom */
}

.task-card:hover {
    background: #f1f1f1;
}

/* Responsive Design */
@media (max-width: 768px) {
    .task-grid {
        grid-template-columns: 1fr; /* Single column layout for smaller screens */
    }
}

</style>
<div class="tasks-container">
    <div class="tasks-sidebar">
        <h2>Tasks</h2>


        <ul class="menu">
            <li><i class="fas fa-list"></i> New</li>
            <li><i class="fas fa-clock"></i> Pending</li>
            <li><i class="fas fa-check-circle"></i> Completed</li>
        </ul>

        <h3>PRIORITY</h3>
        <ul class="priority-list">
            <li><span class="dot green"></span> Low</li>
            <li><span class="dot yellow"></span> Medium</li>
            <li><span class="dot red"></span> High</li>
           
        </ul>
    </div>

    <div class="tasks-content">
            <div class="task-header">Task Assigned</div>

            @foreach ($tasks as $task)
                <div class="task-item">
                    <div>
                        <span class="task-title">{{ $task->title }}</span>
                        <span class="badge {{ strtolower($task->priority) }}">{{ ucfirst($task->priority) }}</span>
                        <p style="font-size: 14px; color: #555;">{{ Str::limit($task->description, 100) }}</p>
                    </div>
                    <div style="display: flex; align-items: center;">
                        
                        <a href="{{ route('tasks.show', $task->id) }}" class="view-task-btn">View</a>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</div>
<style>
    .tasks-container {
    display: flex;
    background: #fff;
    padding: 20px;
    border-radius: 10px;
    box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
}

.tasks-sidebar {
    width: 250px;
    background: #f8f9fa;
    padding: 20px;
    border-radius: 10px;
}

.tasks-sidebar h2 {
    font-size: 20px;
    color: #333;
    margin-bottom: 15px;
}

.add-task-btn {
    width: 100%;
    padding: 10px;
    background: #1e40af;
    color: white;
    border: none;
    border-radius: 5px;
    cursor: pointer;
    font-weight: bold;
}

.menu {
    list-style: none;
    padding: 0;
}

.menu li {
    padding: 10px;
    display: flex;
    align-items: center;
    cursor: pointer;
    font-size: 16px;
    color: #555;
}

.menu li i {
    margin-right: 10px;
}

.priority-list {
    list-style: none;
    padding: 0;
}

.priority-list li {
    padding: 8px;
    display: flex;
    align-items: center;
    font-size: 14px;
}

.dot {
    width: 10px;
    height: 10px;
    border-radius: 50%;
    display: inline-block;
    margin-right: 10px;
}

.green { background: green; }
.blue { background: blue; }
.yellow { background: yellow; }
.red { background: red; }
.orange { background: orange; }

.tasks-content {
    flex-grow: 1;
    padding-left: 20px;
}
</style>
    </div>
</div>
@endsection