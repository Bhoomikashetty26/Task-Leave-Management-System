@extends('userlayout')
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <title>User Tasks</title>
    <style>
        /* ONLY ADDED THESE STYLES TO FIX OVERLAPPING */
        body {
            margin: 0;
            padding: 0;
            display: flex;
            min-height: 100vh;
        }
        .sidebar {
            position: fixed;
            width: 250px;
            height: 100vh;
        }
        .main-content {
            margin-left: 250px;
            flex: 1;
            padding: 20px;
        }
        /* END OF OVERLAP FIX STYLES */

        /* KEEP ALL YOUR EXISTING STYLES EXACTLY AS THEY WERE */
        .user-tasks-container {
            background: #008080;
            color:rgb(246, 252, 252);
            text-align: center;
            padding: 20px;
            border-radius: 12px;
            font-size: 28px;
            font-weight: bold;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.2);
            margin-bottom: 20px;
            border: 3px solid #008080;
            text-transform: uppercase;
            letter-spacing: 1.5px;
        }
        .task-tabs {
            display: flex;
            justify-content: center;
            gap: 10px;
            margin-bottom: 15px;
        }
        .tab {
            background: #008080;
            color: white;
            padding: 8px 16px;
            border-radius: 10px;
            font-weight: bold;
            width: 120px;
            text-align: center;
            cursor: pointer;
            transition: all 0.3s ease-in-out;
            box-shadow: 0 3px 6px rgba(0, 0, 0, 0.15);
        }
        .tab:hover {
            background: #005959;
            transform: scale(1.05);
        }
        .tab.active {
            background: #004d4d;
        }
        .search-form {
            background: #ffffff;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            display: flex;
            justify-content: center;
            align-items: center;
            flex-wrap: wrap;
            gap: 15px;
            width: 100%;
            max-width: 900px;
            margin: 20px auto;
        }
        .form-row {
            display: flex;
            flex-wrap: wrap;
            gap: 15px;
            width: 100%;
            justify-content: center;
        }
        .form-group {
            flex: 1;
            min-width: 250px;
        }
        .form-control {
            width: 100%;
            padding: 12px;
            font-size: 16px;
            border: 2px solid #008080;
            border-radius: 8px;
            outline: none;
            transition: 0.3s ease-in-out;
        }
        .form-control:focus {
            border-color: #005959;
            box-shadow: 0 0 5px rgba(0, 128, 128, 0.5);
        }
        .form-buttons {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
            justify-content: center;
            width: 100%;
        }
        .btn {
            padding: 12px 20px;
            font-size: 16px;
            font-weight: bold;
            border-radius: 8px;
            border: none;
            cursor: pointer;
            transition: all 0.3s ease-in-out;
            text-align: center;
            text-decoration: none;
        }
        .btn-primary {
            background-color: #008080;
            color: white;
        }
        .btn-primary:hover {
            background-color: #005959;
        }
        .btn-secondary {
            background-color: #008080;
            color: white;
        }
        .btn-secondary:hover {
            background-color: #005959;
        }
        .task-container {
            width: 100%;
            padding: 10px;
            overflow-x: auto;
        }
        .task-table {
            width: 100%;
            border-collapse: collapse;
            background: white;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 1px 1px 8px rgba(0, 0, 0, 0.1);
        }
        .task-table th, .task-table td {
            padding: 8px;
            text-align: left;
            border: 1px solid #ddd;
            font-size: 14px;
        }
        .task-table th {
            background: #008080;
            color: white;
            font-weight: bold;
            text-transform: uppercase;
        }
        .task-table tr:nth-child(even) {
            background: #f8f9fa;
        }
        .task-table tr:hover {
            background: #e9f5ff;
        }
        .priority-label {
            display: inline-block;
            padding: 4px 8px;
            border-radius: 3px;
            font-weight: 500;
            font-size: 12px;
        }
        .priority-low { background: #a6dcef; color: #005c7a; }
        .priority-medium { background: #ffe7a3; color: #846200; }
        .priority-high { background: #f9b3b3; color: #8a1a1a; }
        .status-label {
            display: inline-block;
            padding: 4px 8px;
            border-radius: 3px;
            font-weight: 500;
            font-size: 12px;
        }
        .status-pending { background: #ffedc2; color: #7a5700; }
        .status-in-progress { background: #cce5ff; color: #004085; }
        .status-paused { background: #d6d8db; color: #383d41; }
        .status-completed { background: #c3e6cb; color: #155724; }
        .accept-btn {
            padding: 5px 8px;
            border-radius: 4px;
            cursor: pointer;
            border: none;
            color: white;
            background: #008080;
            font-size: 12px;
            transition: 0.3s;
            margin-right: 4px;
        }
        .accept-btn:hover {
            opacity: 0.8;
        }
        @media (max-width: 768px) {
            body {
                flex-direction: column;
            }
            .sidebar {
                position: relative;
                width: 100%;
                height: auto;
            }
            .main-content {
                margin-left: 0;
                width: 100%;
            }
            .task-table th, .task-table td {
                font-size: 12px;
                padding: 6px;
            }
            .btn {
                font-size: 10px;
                padding: 4px 6px;
            }
        }
        
        /* Ensure buttons in the Actions column are inline */
.task-table td {
    padding: 8px;
    text-align: left;
    border: 1px solid #ddd;
    font-size: 14px;
}

.task-table td button {
    display: inline-block; /* Ensure buttons sit side by side */
    margin-right: 5px; /* Add spacing between buttons */
    vertical-align: middle; /* Align buttons vertically */
}

/* Optional: Increase width of the Actions column */
.task-table th:nth-child(9), .task-table td:nth-child(9) {
    width: 150px; /* Adjust as needed */
}
/* Search Form */
.search-form {
            background: #ffffff;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
            margin-bottom: 15px;
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
        }
        .form-row {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            align-items: center;
        }
        .form-group {
            flex: 1;
            min-width: 200px;
        }
        .form-control {
            width: 100%;
            padding: 12px 2px;
            font-size: 14px;
            border: 1px solid #ddd;
            border-radius: 6px;
            outline: none;
            transition: 0.2s;
        }
        .form-control:focus {
            border-color: #008080;
            box-shadow: 0 0 0 2px rgba(0, 128, 128, 0.2);
        }
        .form-buttons {
            display: flex;
            gap: 8px;
        }
        .btn {
            padding: 8px 16px;
            font-size: 14px;
            font-weight: 500;
            border-radius: 6px;
            border: none;
            cursor: pointer;
            transition: all 0.2s;
        }
        .btn-primary {
            background-color: #008080;
            color: white;
        }
        .btn-secondary {
            background-color: #e0e0e0;
            color: #333;
        }
        .btn:hover {
            opacity: 0.9;
            transform: translateY(-1px);
        }
        /* Task Table */
        .task-container {
            width: 100%;
            overflow-x: auto;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }
        .task-table {
            width: 100%;
            border-collapse: collapse;
            background: white;
            font-size: 13px;
            border: 1px solid #ddd; /* Add border to the table */
        }
        .task-table th,
        .task-table td {
            padding: 8px;
            border: 1px solid #ddd; /* Add border to each cell */
            vertical-align: middle;
            text-align: left;
        }
        .task-table th {
            background: #008080;
            color: white;
            font-weight: 600;
            position: sticky;
            top: 0;
        }
        .task-table tr:hover {
            background-color: #f5f5f5;
        }
        /* Priority Labels */
        .priority-label {
            display: inline-block;
            padding: 3px 8px;
            border-radius: 4px;
            font-weight: 500;
            font-size: 12px;
        }
        .priority-high { background: #fee2e2; color: #b91c1c; }
        .priority-medium { background: #fef3c7; color: #92400e; }
        .priority-low { background: #d1fae5; color: #065f46; }
        /* Action Buttons */
        .action-buttons {
            display: flex;
            gap: 5px;
            flex-wrap: wrap;
        }
        .action-btn {
            padding: 4px 8px;
            border-radius: 4px;
            font-size: 12px;
            font-weight: 500;
            border: none;
            cursor: pointer;
            transition: all 0.2s;
        }
        .accept-btn { background: #3b82f6; color: white; }
        .pause-btn { background: #f59e0b; color: white; }
        .resume-btn { background: #10b981; color: white; }
        .complete-btn { background: #ef4444; color: white; }
        .action-btn:disabled {
            opacity: 0.5;
            cursor: not-allowed;
        }
        /* Status Indicators */
        .status-indicator {
            display: inline-block;
            width: 10px;
            height: 10px;
            border-radius: 50%;
            margin-right: 5px;
        }
        .status-pending { background: #f59e0b; }
        .status-in-progress { background: #3b82f6; }
        .status-paused { background: #6b7280; }
        .status-completed { background: #10b981; }
        /* Time Display */
        .time-display {
            font-family: 'Arial', sans-serif;
            font-size: 14px;
            color: #333;
        }
        /* Responsive Design */
        @media (max-width: 768px) {
            .sidebar {
                width: 100%;
                height: auto;
                position: relative;
                padding: 10px;
            }
            .main-content {
                margin-left: 0;
                width: 100%;
                padding: 10px;
            }
            .form-group {
                min-width: 100%;
            }
            .form-buttons {
                width: 100%;
                justify-content: space-between;
            }
            .btn {
                flex: 1;
            }
            .task-table th, 
            .task-table td {
                padding: 6px;
                font-size: 12px;
            }
        }
        .accept-btn {
    background: #008080;
    color: white;
}
    </style>

    </style>
</head>
<body>
    <!-- Sidebar -->
   

    <!-- Main Content - KEEP ALL YOUR EXISTING CONTENT EXACTLY THE SAME -->
    <div class="main-content">
        <div class="user-tasks-container">
            <h2>User Tasks</h2>
        </div>

        <!-- Tab Buttons for Pending and Completed Tasks -->
        <div class="task-tabs">
            <div class="tab active" id="total-tasks" onclick="fetchTask(['pending', 'in progress', 'paused'])">
                Pending ({{ $pendingTasks ?? 0 }})
            </div>
            <div class="tab" id="completed-tasks" onclick="fetchTask('completed')">
                Completed ({{ $completedTasks ?? 0 }})
            </div>
        </div>

        <!-- Search and Filter Form -->
        <form class="search-form" action="{{ route('usertask', ['id' => auth()->id()]) }}" method="GET">
            <div class="form-row">
                <!-- Search Input -->
                <div class="form-group">
                    <input type="hidden" name="user_id" value="{{ auth()->id() }}">
                    <input type="text" name="search" class="form-control" placeholder="Search by Title, Description or Date" value="{{ request('search') }}">
                </div>
                <div class="form-group">
                    <select name="filter_status" class="form-control">
                        <option value="">📌 All Status</option>
                        <option value="pending,in progress,paused" 
                            {{ request('filter_status') == 'pending,in progress,paused' ? 'selected' : '' }}>
                            Pending
                        </option>
                        <option value="completed" {{ request('filter_status') == 'completed' ? 'selected' : '' }}>Completed</option>
                    </select>
                </div>
                <div class="form-group">
                    <select name="filter_priority" class="form-control">
                        <option value="">⭐ All Priorities</option>
                        <option value="High" {{ request('filter_priority') == 'High' ? 'selected' : '' }}>High</option>
                        <option value="Medium" {{ request('filter_priority') == 'Medium' ? 'selected' : '' }}>Medium</option>
                        <option value="Low" {{ request('filter_priority') == 'Low' ? 'selected' : '' }}>Low</option>
                    </select>
                </div>
                <div class="form-buttons">
                    <button type="submit" class="btn btn-primary">Search</button>
                    <button type="button" id="clearSearch" class="btn btn-secondary" onclick="window.location.href='{{ route('usertask', ['id' => auth()->id()]) }}'">Clear</button>
                <button type="button" id="clearSearch" class="btn btn-secondary" onclick="window.location.href='{{ route('userlogin', ['id' => auth()->id()]) }}'">Back</button>
                </div>
            </div>
        </form>

        <!-- Task Table -->
        <div class="task-container">
    <table class="task-table">
        <thead>
            <tr>
                <th>Task Title</th>
                <th>Description</th>
                <th>Priority</th>
                <th>Project</th>
                <th>Created Date</th>
                <th>Deadline Date</th>
                <th>Deadline time</th>
                <th>Time Left</th>
                <!-- <th>Status</th> -->
                <th>Time Spent</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
    @foreach ($tasks->sortByDesc('created_at') as $task) 
    @if($task->assigned_to == auth()->user()->id)
    <tr>
    
    <td>{{ $task->title }}</td>
    <td>
    @php
        $cleanText = strip_tags($task->description);

        // Match URLs in the text
        $descriptionWithLinks = preg_replace_callback(
            '/(https?:\/\/[^\s]+)/',
            function ($matches) {
                $url = $matches[0];
                $display = strlen($url) > 40 ? substr($url, 0, 37) . '...' : $url;
                return '<a href="' . $url . '" target="_blank" style="color: blue; text-decoration: underline;">' . $display . '</a>';
            },
            e($cleanText)
        );
    @endphp

    {!! nl2br($descriptionWithLinks) !!}
</td>

                <td>
                    <span class="priority-label priority-{{ strtolower($task->priority) }}">
                        {{ ucfirst($task->priority) }}
                    </span>
                </td>
                <td>{{ $task->project ? $task->project->project_name : 'No Project' }}</td>
                <td>{{ $task->created_at->format('d M Y') }}</td>
                <td>{{ $task->end ? \Carbon\Carbon::parse($task->end)->format('d M Y') : 'No Deadline' }}</td>

<td>
    @php
        try {
            [$hours, $minutes, $seconds] = array_pad(explode(':', $task->end_time), 3, 0);
            echo (int)$hours . ' hrs ' . (int)$minutes . ' min';
        } catch (\Exception $e) {
            echo '<span class="text-danger">Invalid Duration</span>';
        }
    @endphp
</td>

<td>
    @if($task->end && $task->end_time)
        @php
            try {
                $workStart = [9, 30];
                $workEnd = [18, 30];
                $minutesPerDay = 8 * 60;

                $endDate = \Carbon\Carbon::parse($task->end)->copy()->setTime(0, 0);
                [$h, $m, $s] = array_pad(explode(':', $task->end_time), 3, 0);
                $deadline = $endDate->copy()->addHours((int)$h)->addMinutes((int)$m)->addSeconds((int)$s);

                $now = \Carbon\Carbon::now();

                if ($now->greaterThanOrEqualTo($deadline)) {
                    $status = 'Deadline Passed';
                } else {
                    $totalMinutes = 0;
                    $current = $now->copy();

                    while ($current < $deadline) {
                        if (!$current->isWeekend()) {
                            $workStartTime = $current->copy()->setTime($workStart[0], $workStart[1]);
                            $workEndTime = $current->copy()->setTime($workEnd[0], $workEnd[1]);

                            $from = $current->greaterThan($workStartTime) ? $current : $workStartTime;
                            $to = $deadline->lessThan($workEndTime) ? $deadline : $workEndTime;

                            if ($from < $to) {
                                $totalMinutes += $from->diffInMinutes($to);
                            }
                        }
                        $current->addDay()->setTime(0, 0);
                    }

                    $hours = floor($totalMinutes / 60);
                    $minutes = $totalMinutes % 60;
                    $status = "{$hours} hrs";
                    if ($minutes > 0) $status .= " {$minutes} min";
                    $status .= " left";
                }
            } catch (\Exception $e) {
                $status = '<span class="text-danger">Invalid Deadline</span>';
            }
        @endphp

        {!! $status !!}
    @else
        No Deadline
    @endif
</td>


<!-- 
<td>

                <span id="status-{{ $task->id }}" style="color: {{ $task->status == 'completed' ? 'green' : 'red' }};">
        {{ ucfirst($task->status) }}
    </span>
                </td> -->
                <td>
        Time Spent: 
    <span id="timer-{{ $task->id }}" 
        data-status="{{ $task->status }}" 
        data-start="{{ $task->start_time }}" 
        data-total="{{ $task->total_time ?? 0 }}">
        @if($task->status === 'Completed')
            {{ gmdate("H\h i\m s\s", $task->total_time) }}  <!-- Display formatted total time -->
        @endif
    </span>
</td>
<td>
    @if($task->status !== 'Completed')
        @if($task->status === 'Pending')
            <button id="accept-btn-{{ $task->id }}" 
                class="accept-btn" 
                onclick="acceptTask({{ $task->id }})" 
                >
                Accept
            </button>
        @endif

        @if($task->status === 'In Progress')
            <button id="accept-btn-{{ $task->id }}" 
                class="accept-btn" 
                onclick="pauseTask({{ $task->id }})">
                Pause
            </button>
        @endif

        @if($task->status === 'Paused')
            <button id="accept-btn-{{ $task->id }}" 
                class="accept-btn" 
                onclick="resumeTask({{ $task->id }})">
                Resume
            </button>
        @endif

        <button id="accept-btn-{{ $task->id }}" 
            class="accept-btn"
            onclick="completeTask({{ $task->id }})"
            @if($task->status === 'Pending') disabled @endif>
            Complete
        </button>
        
    @endif
</td>

            </tr>
            @endif
            @endforeach
        </tbody>
    </table>
</div>





<script>
    @foreach($tasks as $task)
        @if($task->status === 'In Progress' && $task->start_time)
            startTimer({{ $task->id }}, "{{ $task->start_time }}");
        @endif
    @endforeach
</script>

<script>
    document.querySelectorAll(".tab").forEach(tab => {
    tab.addEventListener("click", function () {
        document.querySelectorAll(".tab").forEach(t => t.classList.remove("active"));
        this.classList.add("active");
    });
});



function updateTaskStatus(taskId, currentStatus) {
    const newStatus = currentStatus === 'completed' ? 'pending' : 'completed';

    $.ajax({
        url: `/user/tasks/${taskId}/update`,
        type: 'PUT',
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        },
        contentType: 'application/json',
        data: JSON.stringify({ status: newStatus }),
        success: function(data) {
            alert(`Task updated to ${data.status}`);
            location.reload();
        },
        error: function(error) {
            console.error('Error updating task:', error);
        }
    });
}
function acceptTask(taskId) {
    $.ajax({
        url: `/user/tasks/${taskId}/accept`,
        type: 'PUT',
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        },
        success: function(data) {
            if (data.success) {
                alert('Task accepted successfully!');
                // location.reload();
                // Stop all other running timers and update buttons to "Resume"
                document.querySelectorAll("[id^=timer-]").forEach(timer => {
                    let otherTaskId = timer.id.split("-")[1];
                    if (otherTaskId !== taskId.toString() && timerIntervals[otherTaskId]) {
                        clearInterval(timerIntervals[otherTaskId]); // Stop other timers
                        delete timerIntervals[otherTaskId]; // Remove from tracking

                        let pausedTime = timer.getAttribute("data-total") || "0";
                        timer.innerText = `Paused at ${formatTime(parseInt(pausedTime))}`;

                        let otherButton = $(`#accept-btn-${otherTaskId}`);
                        otherButton.text("Resume").off('click').on('click', function() {  
                            resumeTask(otherTaskId);  // Resume paused task
                        });
                    }
                });

                // Start the accepted task timer
                let timerElement = $(`#timer-${taskId}`);
                let elapsedTime = parseInt(timerElement.attr("data-total")) || 0;
                
                timerElement.attr("data-status", "In Progress");
                timerElement.attr("data-start", Date.now());

                function updateTimer() {
                    elapsedTime += 1;
                    timerElement.text(formatTime(elapsedTime));
                    timerElement.attr("data-total", elapsedTime);
                }

                // Clear existing interval if any
                clearInterval(timerIntervals[taskId]);
                timerIntervals[taskId] = setInterval(updateTimer, 1000);

                // Change accept button to "Pause"
                let currentButton = $(`#accept-btn-${taskId}`);
                currentButton.text("Pause").off('click').on('click', function() {  
                    pauseTask(taskId);  // Pause the running task
                });
                $(`#complete-btn-${taskId}`).prop('disabled', false);
                // Enable next task in the list
                let buttons = $(".accept-btn").toArray();
                let currentIndex = buttons.indexOf(currentButton[0]);
                if (currentIndex !== -1 && currentIndex + 1 < buttons.length) {
                    $(buttons[currentIndex + 1]).prop("disabled", false);
                }
            } 
        },
        error: function(error) {
            console.error('Error:', error);
        }
    });
}

function pauseTask(taskId) {
    $.ajax({
        url: `/user/tasks/${taskId}/pause`,
        type: 'PUT',
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        },
        success: function(data) {
            if (data.success) {
                // alert('Task paused successfully!');
                clearInterval(timerIntervals[taskId]);
                delete timerIntervals[taskId];

                let timerElement = $(`#timer-${taskId}`);
                let pausedTime = timerElement.attr("data-total") || "0";
                timerElement.text(`Paused at ${formatTime(parseInt(pausedTime))}`);

                let button = $(`#accept-btn-${taskId}`);
                button.text("Resume").off('click').on('click', function() {  
                    resumeTask(taskId);  // Correctly calling resumeTask
                });
            } 
        },
        error: function(error) {
            console.error('Error:', error);
        }
    });
}

function resumeTask(taskId) {
    $.ajax({
        url: `/user/tasks/${taskId}/resume`,
        type: 'PUT',
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        },
        success: function(data) {
            if (data.success) {
                // Stop and update all other running timers before resuming the new task
                for (let key in timerIntervals) {
                    if (key !== taskId.toString()) {
                        clearInterval(timerIntervals[key]);
                        delete timerIntervals[key];

                        let otherTimerElement = $(`#timer-${key}`);
                        let pausedTime = otherTimerElement.attr("data-total") || "0";
                        otherTimerElement.text(`Paused at ${formatTime(parseInt(pausedTime))}`);

                        // Change other buttons to "Resume"
                        let otherButton = $(`#accept-btn-${key}`);
                        otherButton.text("Resume").off('click').on('click', function() {
                            resumeTask(key);
                        });
                    }
                }

                // Resume timer from last paused time
                const timerElement = $(`#timer-${taskId}`);
                let elapsed = parseInt(timerElement.attr("data-total")) || 0;

                function updateTimer() {
                    elapsed += 1;
                    timerElement.text(formatTime(elapsed));
                    timerElement.attr("data-total", elapsed);
                }

                // Start the timer again
                clearInterval(timerIntervals[taskId]);
                timerIntervals[taskId] = setInterval(updateTimer, 1000);

                // Change button to "Pause"
                let button = $(`#accept-btn-${taskId}`);
                button.text("Pause").off('click').on('click', function() { 
                    pauseTask(taskId); 
                });
            } 
        },
        error: function(error) {
            console.error('Error:', error);
        }
    });
}


function completeTask(taskId) {
    const taskElement = $(`#timer-${taskId}`);
    let taskStatus = taskElement.attr("data-status");

    if (taskStatus === "Pending") {
        alert("You must accept the task before completing it!");
        return;
    }

    $.ajax({
        url: `/user/tasks/${taskId}/complete`,
        type: 'PUT',
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        },
        success: function(data) {
            if (data.success) {
                alert('Task completed successfully!');

                // Stop the timer for this task
                clearInterval(timerIntervals[taskId]);
                delete timerIntervals[taskId];

                // Update the timer display with the total time
                let totalSeconds = parseInt(data.total_time) || 0;
    let formattedTime = formatTime(totalSeconds);

    const taskElement = $(`#timer-${taskId}`);
    taskElement.text(formattedTime);  // Update the UI with the correct time
    taskElement.attr("data-status", "Completed");

                // Remove action buttons (Accept, Pause, Resume, Complete)
                $(`#accept-btn-${taskId}, #complete-btn-${taskId}`).remove();

                // Enable the next pending "Accept" button if available
                let buttons = $(".accept-btn").toArray();
                let nextPendingButton = buttons.find(btn => $(btn).text() === "Accept");
                if (nextPendingButton) {
                    $(nextPendingButton).prop("disabled", false);
                }
            } else {
                alert('Error completing task');
            }
        },
        error: function(error) {
            console.error('Error:', error);
        }
    });
}

function formatTime(totalSeconds) {
    const hours = Math.floor(totalSeconds / 3600);
    const minutes = Math.floor((totalSeconds % 3600) / 60);
    const seconds = totalSeconds % 60;
    return `${hours}h ${minutes}m ${seconds}s`;
}
let timerIntervals = {}; // Ensure each task has its own interval

function startTimer(taskId, elapsedTime = 0) {
    const timerElement = document.getElementById(`timer-${taskId}`);
    if (!timerElement) return;

    let taskStatus = timerElement.getAttribute("data-status");
    let totalTime = parseInt(timerElement.getAttribute("data-total")) || 0;
    let startTime = timerElement.getAttribute("data-start");

    console.log(`Task ${taskId} - Status: ${taskStatus}, Total Time: ${totalTime}`);

    if (taskStatus === "Paused") {
        timerElement.innerText = "Timer Paused";
        return;
    }
    if (taskStatus === "Completed") {
        timerElement.innerText = formatTime(totalTime);
        return;
    }
    if (!startTime || startTime === "null") return;

    let elapsed = totalTime;
    
    // Clear existing interval before starting a new one
    if (timerIntervals[taskId]) {
        clearInterval(timerIntervals[taskId]); // Ensure only one interval per task
    }

    function updateTimer() {
        elapsed += 1;
        timerElement.innerText = formatTime(elapsed);
    }
    if (timerIntervals[taskId]) clearInterval(timerIntervals[taskId]);
    timerIntervals[taskId] = setInterval(updateTimer, 1000);
}

function fetchTask(status) {
        let userId = "{{ auth()->id() }}";
        let url = "{{ route('usertask', ['id' => auth()->id()]) }}";
        let queryParams = new URLSearchParams({ user_id: userId });

        if (status === 'pending') {
            queryParams.set("filter_status", "pending,in progress,paused");
        } else {
            queryParams.set("filter_status", status);
        }

        // Handle active tab switching
        document.querySelectorAll(".tab").forEach(tab => tab.classList.remove("active"));

        if (status === 'completed') {
            document.getElementById("completed-tasks").classList.add("active");
            localStorage.setItem("activeTab", "completed-tasks");
        } else {
            document.getElementById("total-tasks").classList.add("active");
            localStorage.setItem("activeTab", "total-tasks");
        }

        // Redirect to apply the filter
        window.location.href = `${url}?${queryParams.toString()}`;
    }

    // Restore the active tab on page reload
    document.addEventListener("DOMContentLoaded", function () {
        let activeTab = localStorage.getItem("activeTab") || "total-tasks"; // Default to pending

        document.querySelectorAll(".tab").forEach(tab => tab.classList.remove("active"));
        document.getElementById(activeTab).classList.add("active");
    });
    document.addEventListener("DOMContentLoaded", function () {
    document.querySelectorAll("[id^=timer-]").forEach(timer => {
        let taskId = timer.id.split("-")[1];
        let taskStatus = timer.getAttribute("data-status");

        if (taskStatus === "In Progress") {
            startTimer(taskId);
        }
    });
});
</script>
</body>
</html>