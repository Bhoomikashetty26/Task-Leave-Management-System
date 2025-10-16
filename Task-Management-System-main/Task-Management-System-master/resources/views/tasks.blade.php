@extends('layout')
@section('title', 'tasks')
@section('header-title', 'tasks')
@section('content')
    <script src="{{ asset('js/popup.js') }}"></script>
</head>
<body>
<style>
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
.container {
    display: flex;
    min-height: 100vh;
}

.sidebar {
    width: 240px;
    position: fixed;
    height: 100vh;
    overflow-y: auto;
}

.main-content {
    margin-left: 240px; /* Same as sidebar width */
    flex: 1;
    padding: 20px;
    min-height: 100vh;
    overflow-x: hidden; /* Prevent horizontal scrolling */
}
/* Ensure proper stacking context */
.modal {
    position: fixed;
    z-index: 1000;
    background-color: rgba(0,0,0,0.5);
}

/* Fix for Quill editor overflow */
#taskDescriptionEditor {
    max-height: 200px;
    overflow-y: auto;
}



/* Responsive table */
.task-table {
    width: 100%;
    table-layout: fixed;
}

/* Ensure form elements don't overflow */
.search-container .form-control,
.search-container select {
    max-width: 100%;
    box-sizing: border-box;
}

/* Fix for mobile views */
@media (max-width: 768px) {
    .container {
        flex-direction: column;
    }
    
    .sidebar {
        position: relative;
        width: 100%;
        height: auto;
    }
    
    .main-content {
        margin-left: 0;
    }
    
    .task-controls-section {
        flex-direction: column;
    }
    
    .search-form {
        flex-direction: column;
    }
}
</style>

<div id="popup-container">
        <div id="success-popup" class="popup success">
            <span class="close" onclick="closePopup('success-popup')">&times;</span>
            <p id="success-message">Success! Your action was completed.</p> <!-- Custom message will be here -->
        </div>
        <div id="error-popup" class="popup error">
            <span class="close" onclick="closePopup('error-popup')">&times;</span>
            <p id="error-message">Error! Something went wrong.</p> <!-- Custom message will be here -->
        </div>
    </div>
    
            <div class="task-header">
                <h1>Today's Task</h1>
                <button class="add-task-button" id="add-new-task" onclick="openTaskModal()">Add New Task</button>
                 <a href="{{ url('/admin/tasks/export-csv') }}" title="Export All Tasks" style="margin-left: 15px;">
    <i class="fas fa-sign-out-alt" style="color: teal; font-size: 25px; cursor: pointer;"></i>
</a>
            </div>

            <!-- Task Tabs -->
            <div class="task-tabs">
            <div class="tab active" id="total-tasks" onclick="fetchTask()">Created (0)</div>
            <div class="tab active" id="completed-tasks" onclick="fetchTask('completed')">Completed (0)</div>
            <!-- <div class="tab">Filter By Priority <i class="fas fa-filter"></i></div> -->
             
            </div>
            <style>
                .task-tabs {
    display: flex;
    justify-content: center;
    margin: 20px 0;
    background: #f8f9fa;
    padding: 10px;
    border-radius: 8px;
    box-shadow: 0px 2px 4px rgba(0, 0, 0, 0.1);
}

.tab {
    padding: 12px 20px;
    margin: 0 10px;
    font-size: 16px;
    font-weight: 600;
    color: #0e746e;
    background: #ffffff;
    border-radius: 8px;
    cursor: pointer;
    transition: all 0.3s ease-in-out;
    box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
}

.tab.active {
    background: #0e746e;
    color: #ffffff;
}

.tab:hover {
    background: #075a54;
    color: #ffffff;
}
.task-tabs {
    display: flex;
    justify-content: center;
    align-items: center;
    margin: 20px 0;
    background: #f8f9fa;
    padding: 20px; /* Increased padding for more height */
    border-radius: 8px;
    box-shadow: 0px 2px 4px rgba(0, 0, 0, 0.1);
    min-height: 60px; /* Adjusted height */
}

.tab {
    padding: 15px 25px; /* Increased padding */
    margin: 0 10px;
    font-size: 16px;
    font-weight: 600;
    color: #0e746e;
    background: #ffffff;
    border-radius: 8px;
    cursor: pointer;
    transition: all 0.3s ease-in-out;
    box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
}

.tab.active {
    background: #0e746e;
    color: #ffffff;
}

.tab:hover {
    background: #075a54;
    color: #ffffff;
}

</style>
<div class="search-container">
    <form method="GET" action="{{ route('filter.index') }}" class="search-form">
        <input type="text" name="search" class="form-control" placeholder="Search by Title, Description" value="{{ request('search') }}">
        
        <select name="filter_status" class="form-control">
            <option value="">All Status</option>
            <option value="pending" {{ request('filter_status') == 'pending' ? 'selected' : '' }}>Pending</option>               
            <option value="completed" {{ request('filter_status') == 'completed' ? 'selected' : '' }}>Completed</option>
        </select>
        
        <select name="filter_priority" class="form-control">
            <option value="">All Priorities</option>
            <option value="High" {{ request('filter_priority') == 'High' ? 'selected' : '' }}>High</option>
            <option value="Medium" {{ request('filter_priority') == 'Medium' ? 'selected' : '' }}>Medium</option>
            <option value="Low" {{ request('filter_priority') == 'Low' ? 'selected' : '' }}>Low</option>
        </select>
        
        <button type="submit" class="btn btn-primary">Search</button>
        <button type="reset" class="btn btn-secondary">Clear</button>
    </form>

    <!-- Wrapper for Add New Task button to align properly -->
    
</div>
<div class="task-container">
    
<style>
    .search-container {
    display: flex;
    align-items: center;
    justify-content: space-between; /* Align elements properly */
    gap: 10px;
    width: 100%;
    flex-wrap: nowrap; /* Prevent wrapping to a new line */
}

/* Ensure form and button align in a single row */
.search-form {
    display: flex;
    gap: 10px;
    align-items: center;
    flex-wrap: nowrap; /* Prevents elements from breaking to a new line */
    flex-grow: 1; /* Allows it to take up available space */
}

.search-container .form-control {
    width: 180px; /* Reduce width slightly to fit everything */
    height: 38px;
    font-size: 14px;
}

/* Ensure search buttons are aligned */
.search-container .btn {
    height: 38px;
    font-size: 14px;
    padding: 8px 12px;
}

/* Move Add New Task button to the end */
.add-task-wrapper {
    margin-left: auto; /* Push to the right */
}

/* Ensure Add New Task button matches the height */
.add-task-button {
    height: 38px;
    padding: 8px 15px;
    white-space: nowrap; /* Prevents text from breaking */
}

/* Responsive Fix */
@media (max-width: 992px) {
    .search-container {
        flex-wrap: wrap;
        justify-content: flex-start;
    }

    .search-form {
        flex-wrap: wrap;
        width: 100%;
    }

    .add-task-wrapper {
        width: 100%;
        text-align: right;
        margin-top: 10px;
    }
}

    .btn-secondary {
    height: 20px;        /* Same height as other inputs */
    padding: 8px 12px;   /* Proper spacing */
    font-size: 14px;     /* Matching text size */
    background-color: white; /* Background color like input fields */
    color: #000;         /* Text color */
    border: 1px solid #ced4da; /* Light grey border */
    border-radius: 5px;  /* Rounded but rectangular shape */
    cursor: pointer;
    text-align: center;
}

.btn-secondary:hover {
    background-color: #f8f9fa; /* Light grey on hover */
    border-color: #adb5bd;
}

    .search-container {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 10px;
    width: 100%;
}

.search-form {
    display: flex;
    gap: 10px;
    flex-wrap: wrap;
}

.add-task-button {
    padding: 6px 12px;  /* Reduce padding */
    font-size: 14px;    /* Reduce text size */
    height: 38px;       /* Match input fields */
    width: auto;        /* Auto width */
    white-space: nowrap; /* Prevent breaking */
}

  

/* Make sure each section takes full width */
.task-section, .task-tabs, .search-container {
    display: flex;
    justify-content: space-between;
    align-items: center;
    width: 100%;
}

/* Task Section (Left) */
.task-section h2 {
    margin: 0;
    font-size: 18px;
}

.add-task-button {
    background-color: #008080;
    color: white;
    border: none;
    padding: 8px 15px;
    border-radius: 5px;
    cursor: pointer;
}

/* Tabs (Center) */
.task-tabs {
    justify-content: center;
    gap: 10px;
    
}

.task-tabs button {
    padding: 10px 15px;
    border: none;
    background-color: #008080;
    color: white;
    border-radius: 5px;
    cursor: pointer;
}
.task-tabs{
    justify-content: center;
    gap: 10px;
    background-color: transparent !important;


}
/* Search Bar (Right) */
.search-container {
    justify-content: flex-end;
}

.search-container form {
    display: flex;
    gap: 10px;
    align-items: center;
    flex-wrap: wrap;
}

.search-container .form-control {
    width: 200px;
    height: 40px;
    font-size: 14px;
}

.search-container .btn {
    height: 40px;
    font-size: 14px;
    padding: 8px 12px;
}

/* Responsive Design for Smaller Screens */
@media (max-width: 768px) {
    .task-container {
        flex-direction: column;
        align-items: stretch;
    }

    .task-section, .task-tabs, .search-container {
        flex-direction: column;
        align-items: center;
        text-align: center;
    }

    .task-tabs {
        width: 100%;
        justify-content: center;
    }

    .search-container {
        width: 100%;
    }

    .search-container form {
        flex-direction: column;
        width: 100%;
    }

    .search-container .form-control {
        width: 100%;
        max-width: none;
    }
}
.search-container {
    display: flex;
    justify-content: flex-end;
    align-items: center;
    width: 100%;
}

.search-container form {
    display: flex;
    gap: 10px;
    align-items: center;
    flex-wrap: wrap; /* Ensures responsiveness */
    justify-content: flex-end;
}

.search-container .form-control, 
.search-container select, 
.search-container button {
    height: 40px;
    font-size: 14px;
    padding: 8px 12px;
}

.search-container .form-control {
    width: 200px;
    max-width: 250px;
}

/* Make sure elements align properly in a single row */
.search-container select {
    min-width: 150px;
}

.search-container .btn {
    white-space: nowrap;
}

/* Responsive Design for Smaller Screens */
@media (max-width: 992px) {
    .search-container {
        justify-content: center;
        width: 100%;
    }

    .search-container form {
        flex-direction: column;
        align-items: center;
        width: 100%;
    }

    .search-container .form-control,
    .search-container select,
    .search-container button {
        width: 100%;
        max-width: 300px;
    }
}
.search-container {
    width: 100%;
    display: flex;
    align-items: center;
    gap: 10px; /* Space between elements */
}

.search-container form {
    display: flex;
    align-items: center;
    flex-wrap: wrap;
    gap: 10px;
}

.search-container input {
    flex: 2; /* Search input takes more space */
    min-width: 250px;
}

.search-container select,
.search-container button {
    flex: 1;
    min-width: 120px;
}

/* Align the clear button separately */
.clear-button {
    margin-left: auto;
}

/* Responsive Design */
@media (max-width: 768px) {
    .search-container {
        flex-direction: column;
        align-items: flex-start;
    }

    .clear-button {
        margin-left: 0;
    }
}
.search-container {
    width: 100%;
    display: flex;
    align-items: center;
    gap: 10px; /* Space between elements */
    justify-content: flex-start; /* Align everything to the left */
}

.search-container form {
    display: flex;
    align-items: center;
    gap: 10px;
}

.search-container input {
    flex: 2; /* Search input takes more space */
    min-width: 250px;
}

.search-container select,
.search-container button {
    flex: 1;
    min-width: 120px;
}

/* Adjusting the "Clear" button to stay at the end */
.clear-button {
    margin-left: 10px;
}

/* Responsive Design */
@media (max-width: 768px) {
    .search-container {
        flex-direction: column;
        align-items: flex-start;
    }

    .clear-button {
        margin-left: 0;
    }
}
.task-container {
    display: flex;
    align-items: center;
    justify-content: space-between; /* Push elements to both ends */
    gap: 10px; /* Adjust spacing */
}

.search-container {
    display: flex;
    align-items: center;
    gap: 10px; /* Adjust spacing */
}

.add-task-button {
    margin-left: auto; /* Push to the right */
    white-space: nowrap; /* Prevents wrapping */
    
}



.search-container .form-control,
.search-container select {
    background-color: white; /* Uniform white input fields */
    border: 1px solid #ced4da; /* Light gray border */
    color: black;
}

.search-container .btn {
    background-color: #008080; /* Teal buttons */
    color: white;
    border: none;
}

.search-container .btn:hover {
    background-color: #006666; /* Darker teal on hover */
}

</style>
<link rel="stylesheet" href="styles.css">

<!-- Add this after your search container -->

<style>
   
    /* Toggle Buttons */
    .view-toggle {
        text-align: center;
        margin-bottom: 20px;
    }

    .toggle-btn {
        padding: 10px 20px;
        font-size: 16px;
        border: none;
        background-color: #ddd;
        cursor: pointer;
        border-radius: 5px;
        margin: 0 5px;
        transition: 0.3s;
    }

    .toggle-btn.active {
        background-color: #008080;
        color: white;
    }

    /* View Containers */
    .view-container {
        width: 98%;
        margin: 0 auto;
        padding: 20px;
        border-radius: 10px;
        box-shadow: 0px 4px 6px rgba(0, 0, 0, 0.1);
        background: #fff;
        transition: all 0.3s ease-in-out;
    }

    /* Grid View */
    .grid-content {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
        gap: 15px;
        padding: 10px;
    }

    .grid-item {
        background: #f8f9fa;
        padding: 15px;
        text-align: center;
        font-size: 16px;
        font-weight: bold;
        border-radius: 8px;
        box-shadow: 2px 2px 10px rgba(0, 0, 0, 0.1);
        transition: transform 0.3s;
    }

    .grid-item:hover {
        transform: scale(1.05);
    }

    /* Table View */
    table {
        width: 100%;
        border-collapse: collapse;
        margin-top: 10px;
    }

    th, td {
        padding: 12px;
        text-align: left;
        border-bottom: 1px solid #ddd;
    }

    th {
        background-color: #008080;
        color: white;
    }

    tbody tr:hover {
        background-color: #f1f1f1;
    }

    /* Hide class */
    .hidden {
        display: none;
    }
    .quill-output a {
    color: #007bff;
    text-decoration: underline;
}


.quill-output img {
    max-width: 100px;
    height: auto;
    display: block;
    margin-top: 5px;
}


</style>
            <!-- Task Boxes Grid -->
            
            <script>
        // Fetch users from API and populate the table

        document.addEventListener("DOMContentLoaded", function() {
        fetchTask();  // Automatically fetch tasks when the page loads
    });
        $(document).ready(function () {
    displayMenuBasedOnRole();
    let role = localStorage.getItem('role');
    
    if (role === 'admin') {
        fetchTask();
        fetchStatistics();
        fetchAssignTo();
    } else {
        fetchTaskUser();
        fetchStatisticsUser();
    }
});


function displayMenuBasedOnRole() {
    let role = localStorage.getItem('role');
    $('#user_name').text(role);

    if (role === 'user') {
        $('#users-menu, #add-new-task').hide();
    }
}

        function fetchAssignTo() {
            $.ajax({
        url: '/api/admin/getAssignedToUsers',
        type: 'GET',
        headers: {
            'Authorization': `Bearer ${token}`
        },
        success: function (data) {
            let assignedToDropdown = $('#assigned_to');
            assignedToDropdown.html('<option value="">Select user</option>');

            $.each(data.data, function (index, user) {
                assignedToDropdown.append(`<option value="${user.id}">${user.name}</option>`);
            });
        },
        error: function (error) {
            console.error('Error fetching users:', error);
        }
    });
}
function fetchTask(status = 'all') {
    const token = localStorage.getItem('token');
    let url = '/api/admin/tasks'; 
    
    if (status === 'completed') {
        url += '?status=completed';
    }

    $.ajax({
        url: url,
        type: 'GET',
        headers: {
            'Authorization': `Bearer ${token}`
        },
        success: function (data) {
            console.log(data);

            let taskGrid = $('.task-grid');
            let taskTableBody = $('#taskTableBody');

            // Clear previous content
            taskGrid.empty();
            taskTableBody.empty();

            if (!data.data || data.data.length === 0) {
                taskGrid.html('<p>No tasks found.</p>');
                taskTableBody.html('<tr><td colspan="9">No tasks found.</td></tr>');
                return;
            }

            updateTaskCount(status, data.data.length);
            updateTabUI(status);

            $.each(data.data, function (index, task) {
                let createdAt = new Date(task.created_at).toLocaleDateString('en-US', {
                    weekday: 'long', year: 'numeric', month: 'short', day: 'numeric'
                });

                let priority = task.priority || 'Medium';
                let assignedTo = task.assigned_to ? `${task.assigned_to.name} (ID: ${task.assigned_to.id})` : "Not Assigned";
                let deadlineDate = task.end ? new Date(task.end).toLocaleDateString() : 'No Deadline';
                let deadlineTime = task.end ? calculateTargetTimeFromNow(new Date(task.end)) : 'N/A';
                let projectName = task.project_name || task.project?.project_name || 'N/A';

                function convertLinks(text) {
                    if (!text) return "No Description";
                    let cleanText = text.replace(/<[^>]*>/g, "");
                    cleanText = cleanText.replace(/\n/g, "<br>");
                    const urlRegex = /(https?:\/\/[^\s]+)/g;
                    return cleanText.replace(urlRegex, function (url) {
                        const displayUrl = url.length > 40 ? url.slice(0, 37) + "..." : url;
                        return `<a href="${url}" target="_blank" style="color: blue; text-decoration: underline; word-break: break-word; overflow-wrap: anywhere;">${displayUrl}</a>`;
                    });
                }

                let descriptionHTML = convertLinks(task.description);

                // ✅ Add Completed Info for Grid (only if completed)
                let completedMeta = '';
                if (task.status && task.status.toLowerCase() === 'completed') {
    const completedAt = task.completed_at ? new Date(task.completed_at).toLocaleString() : '-';
    const totalTime = formatTime(task.total_time);
    completedMeta = `
        <div class="task-meta">
            <span><i class="fas fa-check-circle"></i> Completed At: ${completedAt}</span><br>
            <span><i class="fas fa-hourglass-end"></i> Time Spent: ${totalTime}</span>
        </div>
    `;
}



                // ✅ Grid View (Card)
                let taskBox = `
                    <div class="task-box">
                        <h3>${task.title}</h3>
                        <p>Details: ${descriptionHTML}</p>
                        <p>Assigned To: ${assignedTo}</p>
                        <p>Project: ${projectName}</p>
                        <div class="task-meta">
                            <span><i class="fas fa-calendar-alt"></i> ${createdAt} | Deadline: ${deadlineDate} | Time: ${deadlineTime}</span>
                        </div>
                        ${completedMeta}
                        <div class="task-meta">
                            <span class="task-priority priority-${priority.toLowerCase()}">${priority}</span>
                            <span><i class="fas fa-edit" onclick="editModal(${task.id})" aria-label="Edit Task"></i></span>
                            ${localStorage.getItem('role') === 'admin' ? `
                            <span><i class="fas fa-trash" onclick="deleteTask(${task.id})" aria-label="Delete Task" style="color: red; cursor: pointer;"></i></span>` : ''}
                        </div>
                    </div>
                `;
                taskGrid.prepend(taskBox);

                // ✅ Table View (Tabular)
                let row = `
                    <tr>
                        <td>${task.title}</td>
                        <td>${descriptionHTML}</td>
                        <td>${assignedTo}</td>
                        <td>${projectName}</td>
                        <td><span class="priority-${priority.toLowerCase()}">${priority}</span></td>
                        <td>${createdAt}</td>
                        <td>${deadlineDate} | ${deadlineTime}</td>
                `;

                if (task.status && task.status.toLowerCase() === 'completed') {
    const completedAt = task.completed_at ? new Date(task.completed_at).toLocaleString() : '-';
    const totalTime = formatTime(task.total_time);
    row += `
        <td>${completedAt}</td>
        <td>${totalTime}</td>
    `;
} else {
    row += `
        <td>-</td>
        <td>-</td>
    `;
}



                row += `
                        <td>
                            <i class="fas fa-edit" onclick="editModal(${task.id})" aria-label="Edit Task"></i>
                            ${localStorage.getItem('role') === 'admin' ? 
                            `<i class="fas fa-trash" onclick="deleteTask(${task.id})" aria-label="Delete Task" style="color: red; cursor: pointer;"></i>` 
                            : ''}
                            
                        </td>
                    </tr>
                `;

                taskTableBody.prepend(row);
            });
        },
        error: function (error) {
            console.error('Error fetching tasks:', error);
        }
    });
}

// ✅ Utility function to format time (hh:mm:ss or fallback)
function formatTime(seconds) {
    if (!seconds || isNaN(seconds)) return '-';
    const hrs = Math.floor(seconds / 3600);
    const mins = Math.floor((seconds % 3600) / 60);
    const secs = seconds % 60;
    return `${hrs.toString().padStart(2, '0')}:${mins.toString().padStart(2, '0')}:${secs.toString().padStart(2, '0')}`;
}



// Function to update task count
function updateTaskCount(status, count) {
    if (status === 'completed') {
        $('#completed-tasks').text(`Completed (${count})`);
    } else {
        $('#total-tasks').text(`Created (${count})`);
    }
}
function updateTabUI(status) {
    if (status === 'completed') {
        $('#total-tasks').removeClass('active');
        $('#completed-tasks').addClass('active');
    } else {
        $('#total-tasks').addClass('active');
        $('#completed-tasks').removeClass('active');
    }
}
function exportTask(taskId) {
    window.open(`/tasks/${taskId}/export`, '_blank');
}
function calculateTargetTimeFromNow(deadlineDate) {
    const now = new Date();
    deadlineDate.setHours(0, 0, 0, 0);
    const today = new Date(now);
    today.setHours(0, 0, 0, 0);

    const WORK_START = { hour: 9, min: 30 };
    const WORK_END = { hour: 18, min: 30 };
    const WORK_MINUTES_PER_DAY = 8 * 60;

    function isWorkingDay(date) {
        const day = date.getDay();
        return day !== 0 && day !== 6;
    }

    let totalMinutes = 0;

    if (deadlineDate.getTime() === today.getTime()) {
        if (isWorkingDay(now)) {
            const endOfWork = new Date();
            endOfWork.setHours(WORK_END.hour, WORK_END.min, 0, 0);
            if (now < endOfWork) {
                totalMinutes += Math.floor((endOfWork - now) / (1000 * 60));
            }
        }
    } else if (deadlineDate > today) {
        const endOfToday = new Date(now);
        endOfToday.setHours(WORK_END.hour, WORK_END.min, 0, 0);
        if (isWorkingDay(now) && now < endOfToday) {
            totalMinutes += Math.floor((endOfToday - now) / (1000 * 60));
        }

        const temp = new Date(today);
        temp.setDate(temp.getDate() + 1);
        while (temp <= deadlineDate) {
            if (isWorkingDay(temp)) {
                totalMinutes += WORK_MINUTES_PER_DAY;
            }
            temp.setDate(temp.getDate() + 1);
        }
    }

    const hours = Math.floor(totalMinutes / 60);
    const minutes = totalMinutes % 60;
    return `${hours}h ${minutes}m`;
}

// Function to update task coun

function deleteTask(taskId) {
    if (!confirm("Are you sure you want to delete this task?")) {
        return;
    }

    let token = localStorage.getItem('token');
    let csrfToken = $('meta[name="csrf-token"]').attr('content');
    $.ajax({
        url: `/api/admin/tasks/${taskId}`,
        type: 'DELETE',
        headers: {
            'X-CSRF-TOKEN': csrfToken,
            'Authorization': `Bearer ${token}`
        },
        success: function (data) {
            alert("Task deleted successfully");
            fetchTask();
        },
        error: function (error) {
            console.error("Error deleting task:", error);
            alert("Failed to delete task!");
        }
    });
}


function fetchTaskUser() {
    let token = localStorage.getItem('token');
    let id = localStorage.getItem('u_id');

    $.ajax({
        url: `/api/user/getTaskUser/${id}`,
        type: 'GET',
        headers: {
            'Authorization': `Bearer ${token}`
        },
        success: function (data) {
            let taskGrid = $('.task-grid');
            taskGrid.empty();

            $.each(data.data, function (index, task) {
                let createdAt = new Date(task.created_at).toLocaleDateString('en-US', {
                    weekday: 'long', year: 'numeric', month: 'short', day: 'numeric'
                });

                let taskBox = `
                    <div class="task-box">
                        <h3>${task.title}</h3>
                      <div class="quill-output">Details: ${task.description}</div>
                        <p>Assigned To: ${task.assigned_to ? task.assigned_to.name : 'Not Assigned'}</p>
                        <div class="task-meta">
                            <span><i class="fas fa-calendar-alt"></i> ${createdAt}</span>
                            <span><i class="fas fa-user"></i> By ${task.created_by.name}</span>
                        </div>
                        <div class="task-meta">
                            <span class="task-priority">${task.priority}</span>
                            <span><i class="fas fa-edit" onclick="openEditModal(${task.id})"></i></span>
                        </div>
                    </div>
                `;
                taskGrid.prepend(taskBox);
            });
        },
        error: function (error) {
            console.error('Error fetching tasks:', error);
        }
    });
}

// function fetchStatisticsUser() {
//     let token = localStorage.getItem('token');
//     let id = localStorage.getItem('u_id');

//     $.ajax({
//         url: `/api/user/statistics/${id}`,
//         type: 'GET',
//         headers: {
//             'Authorization': `Bearer ${token}`
//         },
//         success: function (data) {
//             $('#total-users').text(`Total Users(${data.total_users})`);
//             $('#total-tasks').text(`Total Task(${data.total_tasks})`);
//             $('#completed-tasks').text(`Completed(${data.completed_tasks})`);
//         },
//         error: function (error) {
//             console.error('Error:', error);
//         }
//     });
// }
        // Open modal for adding a new user
        function openTaskModal(isEdit = false) {
            document.getElementById('taskModal').style.display = 'flex';
    
            if (!isEdit) { // Only reset the form when adding a new user
                document.getElementById('taskForm').reset();
                document.getElementById('taskModalTitle').innerText = 'Add Task';
                document.getElementById('saveTaskBtn').innerText = 'Save';
            }else{
            }
        }


        // Close modal
        function closeTaskModal(event) {
            if (event) event.preventDefault();
            document.getElementById('taskModal').style.display = 'none';
        }

        function saveUser(event) {
    event.preventDefault(); // Prevent default form submission
    document.getElementById('description').value = quill.root.innerHTML;
    const elv = document.getElementById('taskId');
    const id = elv.value;
    const url = id != 0 ? `/user/tasks/${id}` : '/admin/tasks';
    const method = id != 0 ? 'PUT' : 'POST';
    const csrfToken = document.querySelector('input[name="_token"]').value;

    const data = {
        title: document.getElementById('title').value,
        description: document.getElementById('description').value,
        created_by: localStorage.getItem('u_id'),
        priority: document.getElementById('priority').value,
        status: document.getElementById('status').value, // Don't forget the status
        role: localStorage.getItem('role'), // Send the role
        end: document.getElementById('end').value,// <-- Added deadline (end date)
        end_time: document.getElementById('end_time').value,
        project_name: document.getElementById('project_name').value
    };

    if (localStorage.getItem('role') === 'admin') {
        data.assigned_to = document.getElementById('assigned_to').value; // Include assigned_to for admin
    }

    fetch(url, {
        method: method,
        headers: {
            'Content-Type': 'application/json',
            'Authorization': `Bearer ${localStorage.getItem('token')}`,
            'X-CSRF-TOKEN': csrfToken
        },
        body: JSON.stringify(data)
    })
    .then(response => {
        if (!response.ok) throw new Error('Network response was not ok');
        const message = method === 'PUT' ? 'Task updated Successfully' : 'Task Added Successfully';
        showPopup('success-popup', message);
        setTimeout(function() {
            window.location.href = '/tasks'; 
        }, 1000);
        closeTaskModal(); // Close modal after saving
    })
    .catch(error => console.error('Error saving task:', error));
}

    function openEditModal(id) {
        fetch(`/api/user/getTaskById/${id}`)
        .then(response => response.json())
        .then(user => {
                    // Get the modal elements
                    const taskIdInput = document.getElementById('taskId');
                    const titleInput = document.getElementById('title');
                    const descriptionInput = document.getElementById('description');
                    const statusInput = document.getElementById('status');
                    const priorityInput = document.getElementById('priority');
                    const assignedToInput = document.getElementById('assigned_to');
                    const taskModalTitle = document.getElementById('taskModalTitle');
                    const saveTaskBtn = document.getElementById('saveTaskBtn');
                    
                    const ass_to = document.getElementById('ass_to');
                    const pri = document.getElementById('pri');
                    

                    const role = localStorage.getItem('role');

                    if (role === 'admin') {
                        // Admin view: Show all fields and allow editing
                        taskIdInput.value = user.data.id;
                        titleInput.value = user.data.title;
                        descriptionInput.value = user.data.description;
                        statusInput.value = user.data.status;
                        priorityInput.value = user.data.priority;
                        assignedToInput.value = user.data.assigned_to;

                        // Show all fields as editable for admin
                        titleInput.style.display = 'block';
                        titleInput.disabled = false;  // Allow editing
                        descriptionInput.style.display = 'block';
                        descriptionInput.disabled = false;  // Allow editing
                        statusInput.style.display = 'block';
                        statusInput.disabled = false;  // Allow editing
                        priorityInput.style.display = 'block';
                        priorityInput.disabled = false;  // Allow editing
                        assignedToInput.style.display = 'block';
                        assignedToInput.disabled = false;  // Allow editing

                        taskModalTitle.innerText = 'Edit Task';
                        saveTaskBtn.innerText = 'Update Task';
                    } else if (role === 'user') {
                        // User view: Show title and description as text, allow status change, hide priority and assigned_to
                        taskIdInput.value = user.data.id;
                        statusInput.value = user.data.status;

                        // Hide the 'assigned_to' and 'priority' fields for regular users
                        assignedToInput.style.display = 'none';
                        priorityInput.style.display = 'none';
                        ass_to.style.display = 'none';
                        pri.style.display = 'none';
                        // Hide the title and description input fields
                        titleInput.style.display = 'none';
                        descriptionInput.style.display = 'none';

                        // Remove any existing text fields (if they were added previously)
                        const existingTitleText = document.getElementById('titleText');
                        const existingDescriptionText = document.getElementById('descriptionText');
                        if (existingTitleText) existingTitleText.remove();
                        if (existingDescriptionText) existingDescriptionText.remove();

                        // Create and show static text for title and description
                        let titleText = document.createElement('p');
                        titleText.id = 'titleText';  // ID to remove later
                        titleText.innerText = `${user.data.title}`;
                        
                        let descriptionText = document.createElement('p');
                        descriptionText.id = 'descriptionText';  // ID to remove later
                        descriptionText.innerText = `${user.data.description}`;

                        // Append the text in place of the inputs
                        const form = document.getElementById('taskForm');
                        form.insertBefore(titleText, titleInput.nextSibling);
                        form.insertBefore(descriptionText, descriptionInput.nextSibling);

                        // Allow the user to update status only
                        statusInput.style.display = 'block';
                        statusInput.disabled = false;

                        taskModalTitle.innerText = 'View Task';
                        saveTaskBtn.innerText = 'Save Changes';
                    }

                    openTaskModal(true); // Open the modal
        })
        .catch(error => console.error('Error fetching user:', error));
    }
    
        function deleteUser(id) {
            if (confirm("Are you sure you want to delete this user?")) {
                const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

                fetch(`/admin/users/${id}`, {
                    method: 'DELETE',
                    headers: {
                        'Authorization': `Bearer ${localStorage.getItem('token')}`,
                        'X-CSRF-TOKEN': csrfToken // Add the CSRF token here
                    }
                })
                .then(response => {
                    if (!response.ok) throw new Error('Network response was not ok');
                    window.location.href = '/users';
                })
                .catch(error => console.error('Error deleting user:', error));
            }
        }

        function logout() {
            const token = localStorage.getItem('token');
    
            fetch('/api/logout', {
                method: 'POST',
                headers: {
                    'Authorization': `Bearer ${token}`,
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                },
            })
            .then(response => {
                if (response.ok) {
                    localStorage.removeItem('token');  // Clear the token from storage
                    window.location.href = '/login';   // Redirect to login page
                }
            })
            .catch(error => console.error('Logout failed:', error));
        }
        function toggleProfileMenu() {
    let menu = document.getElementById("profileMenu");
    menu.style.display = menu.style.display === "block" ? "none" : "block";
}
document.addEventListener("click", function(event) {
    let profileMenu = document.getElementById("profileMenu");
    let profileIcon = document.querySelector(".profile-icon");

    // Check if click is outside profile dropdown
    if (profileMenu.style.display === "block" && !profileIcon.contains(event.target) && !profileMenu.contains(event.target)) {
        profileMenu.style.display = "none";
    }
});

function editModal(taskId) {
    const token = localStorage.getItem('token'); 
    $.ajax({
        url: `/api/user/getTaskById/${taskId}`,
        type: 'GET',
        headers: {
            'Authorization': `Bearer ${token}`,  // Send token
            'Accept': 'application/json'
        },
        success: function (taskData) {
            console.log("Fetched Task Data:", taskData);

            // Ensure data exists
            if (!taskData.data) {
                console.error("Task data not found!");
                return;
            }

            let task = taskData.data; // Extract the actual task details
//             $('#titleText, #descriptionText').remove();

// // Show all input fields if they were hidden
// $('#title, #description').show().prop('disabled', false);
// $('#assigned_to, #priority, #status').show().prop('disabled', false);
            // Open the modal
            $('#taskModal').css('display', 'flex');
            $('#taskModalTitle').text('Edit Task');
            $('#saveTaskBtn').text('Update Task');

            // Assign values to form fields
            $('#taskId').val(task.id || '');
            $('#title').val(task.title || '');
            quill.root.innerHTML = task.description || '';
updateDescription(); // Also sync it to the hidden textarea
            $('#end_time').val(task.end_time || '');
            if (task.end) {
    const deadlineDate = new Date(task.end);
    const formattedDeadline = deadlineDate.toISOString().split('T')[0];
    $('#end').val(formattedDeadline); // This is your Deadline Date input
}

            // Populate status dropdown dynamically
            $('#status').html(`
                <option value="Pending" ${task.status === 'Pending' ? 'selected' : ''}>Pending</option>
                <option value="Completed" ${task.status === 'Completed' ? 'selected' : ''}>Completed</option>
            `).prop('disabled', false); // Allow status selection in Edit Task

            // Set assigned user
            $('#assigned_to').val(task.assigned_to || '');

            // Set priority
            $('#priority').val(task.priority || '');
            if (task.project_name) {
                $('#project_name').val(task.project_name || '');  // Assuming you have a select input or text input for project_name
            } else {
                $('#project_name').val('');  // Handle case where project name is not set
            }
        },
        error: function (error) {
            console.error('Error fetching task details:', error);
        }
    });
}



function openAddModal() {
    // Reset the modal form for new task
    document.getElementById('taskForm').reset();

    // Ensure hidden input for ID is empty (new task)
    document.getElementById('taskId').value = '';

    // Set default values for modal
    document.getElementById('taskModalTitle').innerText = 'Add New Task';
    document.getElementById('saveTaskBtn').innerText = 'Add Task';

    // Set the status to "Pending" without rewriting dropdown options
    const statusDropdown = document.getElementById('status');
    if (statusDropdown) {
 // Just set selected value
        statusDropdown.disabled = false;  // Allow selection (optional)
    }

    // Open modal
    document.getElementById('taskModal').style.display = 'flex';
}


</script>    

    </div>
    
<!-- Add this after your search container -->
<div class="view-toggle-buttons">
    <button id="gridViewBtn" class="toggle-btn active">Grid View</button>
    <button id="tableViewBtn" class="toggle-btn">Table View</button>
</div>

<!-- Wrap your existing task grid in a container -->
<div id="gridView" class="view-container">
    <div class="task-grid"></div>
</div>

<!-- Add the table view container (initially hidden) -->
<div id="tableView" class="view-container hidden">
    <div class="task-table-container">
        <table class="task-table">
            <thead>
                <tr>
                    <th>Title</th>
                    <th>Description</th>
                    <th>Assigned To</th>
                    <th>Project</th>
                    <th>Priority</th>
                    <th>Created Date</th>
                    <th>Deadline</th>
                    <th>Completed At</th>
                    <th>Time Spent</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody id="taskTableBody">
                
                <!-- Tasks will be populated here -->
                 
            </tbody>
        </table>
    </div>
</div>

<style>
    /* View Toggle Styles */
    .view-toggle-buttons {
        display: flex;
        justify-content: center;
        margin: 20px 0;
        gap: 10px;
    }
    
    .toggle-btn {
        padding: 8px 16px;
        background: #e0e0e0;
        border: none;
        border-radius: 4px;
        cursor: pointer;
        transition: all 0.3s ease;
    }
    
    .toggle-btn.active {
        background: #008080;
        color: white;
    }
    
    .view-container {
        margin-top: 15px;
    }
    
    .hidden {
        display: none;
    }
    
    /* Table Styles */
    .task-table-container {
        width: 100%;
        overflow-x: auto;
    }
    
    .task-table {
        width: 100%;
        border-collapse: collapse;
        background: #fff;
        border-radius: 8px;
        box-shadow: 0px 4px 10px rgba(0, 0, 0, 0.1);
    }
    
    .task-table th, .task-table td {
        padding: 12px;
        border: 1px solid #ddd;
        text-align: left;
        font-size: 14px;
    }
    
    .task-table th {
        background-color: #008080;
        font-weight: bold;
        text-transform: uppercase;
        color: white;
    }
    
    .task-table tr:hover {
        background-color: #f9f9f9;
    }
    
    /* Priority Colors */
    .priority-low { color: green; font-weight: bold; }
    .priority-medium { color: orange; font-weight: bold; }
    .priority-high { color: red; font-weight: bold; }
    
    /* Actions Icons */
    .task-table .fas {
        cursor: pointer;
        font-size: 16px;
        margin: 0 5px;
    }
    
    .task-table .fas.fa-edit {
        color: #008080;
    }
    
    .task-table .fas.fa-trash {
        color: red;
    }
</style>

<script>
    // View Toggle Functionality
    document.getElementById("gridViewBtn").addEventListener("click", function() {
        document.getElementById("gridView").classList.remove("hidden");
        document.getElementById("tableView").classList.add("hidden");
        this.classList.add("active");
        document.getElementById("tableViewBtn").classList.remove("active");
    });

    document.getElementById("tableViewBtn").addEventListener("click", function() {
        document.getElementById("tableView").classList.remove("hidden");
        document.getElementById("gridView").classList.add("hidden");
        this.classList.add("active");
        document.getElementById("gridViewBtn").classList.remove("active");
        fetchTaskForTable(); // Refresh table view when switching
    });

</script>
    <!-- Task Modal -->
    <div id="taskModal" class="modal" onclick="closeTaskModal(event)">
        <div class="modal-content" onclick="event.stopPropagation()">
            <span class="modal-close" onclick="closeTaskModal()">&times;</span>
            <div class="modal-header">
                <h2 id="taskModalTitle">Add Task</h2>
            </div>
            <div class="modal-body">
                <form id="taskForm">
                    <input type="hidden" name="taskId" value="0" id="taskId">
                    <input type="hidden" name="_token" value="{{ csrf_token() }}">

                    <label for="title">Title</label>
                    <input type="text" id="title" placeholder="Enter task title" required>
                    <link href="https://cdn.quilljs.com/1.3.6/quill.snow.css" rel="stylesheet">
                    <script src="https://cdn.quilljs.com/1.3.6/quill.min.js"></script>
                     <form id="taskForm">
        <label for="description">Description</label>
        <div id="taskDescriptionEditor" style="height: 150px;"></div>
       
        <!-- Hidden textarea to store Quill content -->
        <textarea id="description" name="description" hidden required></textarea>
    </form>
   
    <script>
        // Initialize Quill Editor
        var quill = new Quill('#taskDescriptionEditor', {
    theme: 'snow',
    modules: {
        toolbar: [
            ['bold', 'italic', 'underline'],
            [{ 'list': 'ordered' }, { 'list': 'bullet' }],
            ['link', 'image']
        ]
    }
});

// Function to update hidden textarea with full HTML content
function updateDescription() {
    document.querySelector("#description").value = quill.root.innerHTML; // Store rich HTML instead of plain text
}

// Listen for Quill content changes and update hidden input
quill.on('text-change', updateDescription);

// Ensure content is updated before form submission
document.querySelector("#taskForm").addEventListener("submit", function (event) {
    updateDescription(); // Update hidden textarea before submission
});
// Replace image handler to insert image from URL only
quill.getModule('toolbar').addHandler('image', () => {
    const input = document.createElement('input');
    input.setAttribute('type', 'file');
    input.setAttribute('accept', 'image/*');
    input.click();

    input.onchange = async () => {
        const file = input.files[0];
        if (file) {
            const formData = new FormData();
            formData.append('image', file);
            formData.append('_token', document.querySelector('meta[name="csrf-token"]').getAttribute('content'));

            try {
                const response = await fetch('/upload-image', {
                    method: 'POST',
                    body: formData
                });

                const result = await response.json();

                if (result.url) {
                    const range = quill.getSelection();
                    quill.insertEmbed(range.index, 'image', result.url);
                } else {
                    alert("Image upload failed");
                }
            } catch (err) {
                console.error(err);
                alert("Error uploading image");
            }
        }
    };
});



    </script>
                   

                   <label for="status">Status</label>
                    <select id="status" name="status" required>
                            <option value="Pending" selected>Pending</option>
                    </select>


                    <!--<select id="status" required>
                        <<option value="">Select status</option>
                        <option value="Pending" >Pending</option>
                        <option value="completed">Completed</option>
                    </select>-->

                        @php
                            $users = \App\Models\User::all();
                        @endphp

                        <label for="assigned_to">Assign To</label>
<select id="assigned_to" name="assigned_to" required>
    <option value="">Select user</option>
    @foreach($users as $user)
        @if($user->role !== 'admin')  {{-- Exclude admins --}}
            <option value="{{ $user->id }}">{{ $user->name }} ({{ $user->role }})</option>
        @endif
    @endforeach
</select>
<label for="project_name" style="margin-top: 10px;">Project</label>
<select id="project_name" name="project_name" required>
    <option value="">Select project</option>
    @isset($projects)
    @foreach($projects as $project)
        <option value="{{ $project->id }}">{{ $project->project_name }}</option>
    @endforeach
@endisset
</select>






                    <label for="priority" id="pri">Priority</label>
                    <select id="priority" required>
                        <option value="">Select priotity</option>
                        <option value="Low">Low</option>
                        <option value="Medium">Medium</option>
                        <option value="High">High</option>
                    </select>
                    <label for="end">Deadline Date</label>
<input type="date" id="end" name="end" required>

<label for="end_time">Deadline Time</label>
<input type="text" id="end_time" readonly>
                    <div class="modal-footer">
                        <button type="submit" onClick="saveUser(event)" id="saveTaskBtn">Save</button>
                    </div>
                </form>
            </div>
        </div>
        <script>
document.addEventListener('DOMContentLoaded', function () {
    const deadlineDateInput = document.getElementById('end');
    const targetTimeInput = document.getElementById('end_time');

    const WORK_START_HOUR = 9;
    const WORK_START_MIN = 30;
    const WORK_END_HOUR = 18;
    const WORK_END_MIN = 30;
    const WORK_HOURS_PER_DAY = 8;
    const WORK_MINUTES_PER_DAY = WORK_HOURS_PER_DAY * 60;

    function setMinDate() {
        const today = new Date();
        const formattedToday = today.toISOString().split('T')[0];
        deadlineDateInput.setAttribute('min', formattedToday);
    }

    function isWorkingDay(date) {
        const day = date.getDay();
        return day !== 0 && day !== 6; // Sunday (0), Saturday (6)
    }

    function updateTargetTime() {
        const now = new Date();
        const deadlineValue = deadlineDateInput.value;
        if (!deadlineValue) return;

        const deadlineDate = new Date(deadlineValue);
        deadlineDate.setHours(0, 0, 0, 0); // midnight for comparison
        const today = new Date(now);
        today.setHours(0, 0, 0, 0);

        let totalMinutes = 0;

        // Handle today's remaining working hours
        if (deadlineDate.getTime() === today.getTime()) {
            if (isWorkingDay(now)) {
                const endOfWork = new Date();
                endOfWork.setHours(WORK_END_HOUR, WORK_END_MIN, 0, 0);
                if (now < endOfWork) {
                    const minutesLeft = Math.floor((endOfWork - now) / (1000 * 60));
                    totalMinutes += minutesLeft;
                }
            }
        }

        // Future dates
        else if (deadlineDate > today) {
            // Add remaining work time today
            const endOfWorkToday = new Date(now);
            endOfWorkToday.setHours(WORK_END_HOUR, WORK_END_MIN, 0, 0);
            if (isWorkingDay(now) && now < endOfWorkToday) {
                const minutesLeftToday = Math.floor((endOfWorkToday - now) / (1000 * 60));
                totalMinutes += minutesLeftToday;
            }

            // Loop through each day from tomorrow to deadline
            const temp = new Date(today);
            temp.setDate(temp.getDate() + 1);
            while (temp <= deadlineDate) {
                if (isWorkingDay(temp)) {
                    totalMinutes += WORK_MINUTES_PER_DAY;
                }
                temp.setDate(temp.getDate() + 1);
            }
        }

        // Convert totalMinutes to HH:MM
        const hours = String(Math.floor(totalMinutes / 60)).padStart(2, '0');
        const minutes = String(totalMinutes % 60).padStart(2, '0');
        targetTimeInput.value = `${hours}:${minutes}`;
    }

    setMinDate();
    deadlineDateInput.addEventListener('change', updateTargetTime);
});


document.querySelector("#taskForm").addEventListener("submit", function (event) {
    // Prevent default form submission
    event.preventDefault();

    // Get the selected deadline date
    const selectedDate = new Date(document.getElementById('end').value);
    const today = new Date();
    today.setHours(0, 0, 0, 0); // Reset time to compare only the date part

    // Validate the deadline date
    if (selectedDate < today) {
        alert('The deadline date cannot be earlier than today.');
        return; // Stop form submission
    }

    // If validation passes, proceed with saving the task
    saveUser(event);
});

</script>
   @endsection

</body>
</html>