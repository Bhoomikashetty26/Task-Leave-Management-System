@extends('tasks')

@section('content')
<script src="{{ asset('js/popup.js') }}"></script>
<style>
    body {
        margin: 0;
        font-family: 'Poppins', sans-serif;
        background: linear-gradient(135deg, #f0f8ff, #ffffff);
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

    .task-container {
        max-width: 600px;
        margin: 40px auto;
        padding: 20px;
        background: #ffffff;
        border-radius: 10px;
        box-shadow: 0px 3px 8px rgba(0, 0, 0, 0.15);
        display: grid;
        grid-template-columns: 100px auto;
        gap: 20px;
        align-items: center;
    }

    .profile-img {
        width: 100px;
        height: 100px;
        border-radius: 50%;
        object-fit: cover;
        border: 3px solid #008080;
        box-shadow: 0px 3px 6px rgba(0, 0, 0, 0.2);
    }

    .task-details {
        font-size: 16px;
        color: #333;
        line-height: 1.5;
    }

    .task-details h4 {
        font-size: 20px;
        color: #005c99;
        margin-bottom: 8px;
    }

    .status {
        font-size: 14px;
        font-weight: bold;
        padding: 6px 12px;
        border-radius: 5px;
        display: inline-block;
        color: white;
    }

    .status.pending {
        background: #008080;
    }

    .status.completed {
        background: #4caf50;
    }

    .priority {
        display: inline-block;
        font-size: 14px;
        font-weight: bold;
        padding: 5px 10px;
        border-radius: 5px;
        color: white;
    }

    .priority.low {
        background: #4caf50;
    }

    .priority.medium {
        background: #ff9800;
    }

    .priority.high {
        background: #d32f2f;
    }

    .btn-back {
        display: inline-block;
        background: #008080;
        color: #fff;
        text-decoration: none;
        padding: 10px 15px;
        border-radius: 6px;
        font-size: 14px;
        transition: 0.3s;
        text-align: center;
        margin-top: 15px;
    }

    .btn-back:hover {
        background: #006666;
    }

    @media (max-width: 768px) {
        .task-container {
            grid-template-columns: 1fr;
            text-align: center;
        }
    }
</style>

<div class="task-container">
    <!-- Profile Image -->
    <img src="{{ optional($task->user)->profile_picture ? asset('uploads/' . $task->user->profile_picture) : asset('images/pro.png') }}" 
     alt="User Profile" 
     class="profile-img">


    <!-- Task Details -->
    <div class="task-details">
        <h4>{{ $task->title }}</h4>
        <p><strong>Description:</strong> {{ $task->description }}</p>
        <p><strong>Status:</strong> <span class="status {{ strtolower($task->status) }}">{{ ucfirst($task->status) }}</span></p>
        <p><strong>Priority:</strong> <span class="priority {{ strtolower($task->priority) }}">{{ ucfirst($task->priority) }}</span></p>
        <p><strong>Created On:</strong> {{ \Carbon\Carbon::parse($task->created_at)->format('M d, Y') }}</p>
        <p><strong>Assigned To:</strong> {{ optional($task->assignedTo)->name ?? 'Unassigned' }}</p>
        <a href="{{ route('tasks') }}" class="btn-back">Back to Tasks</a>
    </div>
</div>

@endsection
