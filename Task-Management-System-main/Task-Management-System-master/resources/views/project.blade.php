@extends('layout')

@section('title', 'Projects')

@section('header-title', 'Projects')

@section('content')
<script src="{{ asset('js/popup.js') }}"></script>
<link rel="stylesheet" href="{{ asset('css/users.css') }}">

        <header class="header">
            <div class="header-left">
                <h1>Create Project</h1>
            </div>
            <button class="add-button" onclick="openModal()" aria-label="Add Project">Add Project</button>
        </header>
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
.modal {
        display: none;
        position: fixed;
        z-index: 1000;
        left: 0;
        top: 0;
        width: 100%;
        height: 100%;
        overflow: auto;
        background-color: rgba(0,0,0,0.5);
    }

    .modal-content {
        background-color: #fff;
        margin: 10% auto;
        padding: 20px;
        border-radius: 10px;
        width: 400px;
        position: relative;
        animation: fadeIn 0.3s ease-in-out;
    }

    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(-20px); }
        to { opacity: 1; transform: translateY(0); }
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
.edit-btn, .delete-btn {
    margin: 0 5px;
    padding: 5px 10px;
    border: none;
    border-radius: 5px;
    cursor: pointer;
}
.edit-btn {
    background-color: #4caf50;
    color: white;
}
.delete-btn {
    background-color: #f44336;
    color: white;
}
.status {
    padding: 5px 10px;
    background-color: #28a745;
    color: white;
    border-radius: 5px;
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
        <!-- Table -->
        <table class="user-table">
            <thead>
                <tr>
                    <th>SL No</th>
                    <th>Project Name</th>
                    <th>Start Date</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody id="userList">
                <!-- Dynamic rows will be inserted here -->
            </tbody>
        </table>
    </main>
</div>

<!-- Popup for Success/Error Messages -->
<div id="popup-container">
    <div id="success-popup" class="popup success">
        <span class="close" onclick="closePopup('success-popup')">&times;</span>
        <p id="success-message">Success! Your action was completed.</p>
    </div>
    <div id="error-popup" class="popup error">
        <span class="close" onclick="closePopup('error-popup')">&times;</span>
        <p id="error-message">Error! Something went wrong.</p>
    </div>
</div>

<!-- Modal for Add/Edit Project -->
<div id="projectModal" class="modal" onclick="closeModal(event)">
    <div class="modal-content" onclick="event.stopPropagation()">
        <span class="modal-close" onclick="closeModal()">&times;</span>
        <div class="modal-header">
            <h2 id="modalTitle">Add Project</h2>
        </div>
        <div class="modal-body">
            <form id="projectForm">
                <input type="hidden" name="id" value="0" id="id">
                <input type="hidden" name="_token" value="{{ csrf_token() }}">

                <label for="project_name">Project Name</label>
                <input type="text" id="project_name" placeholder="Enter project name" required>

                <label for="start_date">Start Date</label>
                <input type="date" id="start_date" placeholder="Enter date" required>

                <label>Status</label>
            <select id="status" required>
                <option value="Planned">Planned</option>
                <option value="Ongoing">Ongoing</option>
                <option value="Completed">Completed</option>
            </select>

               
            </form>
        </div>
        <div class="modal-footer">
            <button id="saveButton" onclick="saveProject()">Save</button>
            <div id="loadingSpinner" style="display: none;">⏳ Please wait...</div>
        </div>
    </div>
</div>

@endsection

<script>
    document.addEventListener("DOMContentLoaded", function () {
    fetchProjects();
});

    function fetchProjects() {
    fetch('/project/data') // Changed from '/project' to '/project/data'
        .then(res => {
            if (!res.ok) {
                throw new Error("Network response was not ok");
            }
            return res.json();
        })
        .then(projects => {
            const table = document.getElementById('userList');
            table.innerHTML = '';
            projects.forEach(project => {
                addRowToTable(project);
            });
        })
        .catch(err => {
            console.error(err);
            showError("Failed to load projects.");
        });
}




// Open the modal
function openModal() {
    document.getElementById('projectModal').style.display = 'block';
    document.getElementById('modalTitle').innerText = 'Add Project';
    document.getElementById('projectForm').reset();
    document.getElementById('id').value = 0;
}

// Close modal when clicking outside or on close icon
function closeModal(event) {
    document.getElementById('projectModal').style.display = 'none';
}

// Close popup messages
function closePopup(id) {
    document.getElementById(id).style.display = 'none';
}

// Save project
function saveProject() {
    const id = document.getElementById('id').value;
    const project_name = document.getElementById('project_name').value;
    const start_date = document.getElementById('start_date').value;
    const status = document.getElementById('status').value;

    if (!project_name || !start_date || !status) {
        showError("All fields are required!");
        return;
    }

    document.getElementById('saveButton').disabled = true;
    document.getElementById('loadingSpinner').style.display = 'inline';

    const method = id == 0 ? 'POST' : 'PUT';
    const url = id == 0 ? '/project' : `/project/${id}`;

    fetch(url, {
        method: method,
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('input[name="_token"]').value,
        },
        body: JSON.stringify({
            project_name,
            start_date,
            status
        }),
    })
    .then(res => res.json())
    .then(data => {
        closeModal();
        showSuccess(data.message);
        document.getElementById('saveButton').disabled = false;
        document.getElementById('loadingSpinner').style.display = 'none';

        // Optional: Refresh table or add project row
    })
    .catch(err => {
        console.error(err);
        showError("Something went wrong.");
        document.getElementById('saveButton').disabled = false;
        document.getElementById('loadingSpinner').style.display = 'none';
    });
    fetchProjects(); 
}


// Add the new row to the table
function addRowToTable(project) {
    const table = document.getElementById('userList');
    const row = document.createElement('tr');

    row.innerHTML = `
        <td>${document.querySelectorAll('#userList tr').length + 1}</td>
        <td>${project.project_name}</td>
        <td>${project.start_date}</td>
        <td><span class="status">${project.status}</span></td>
        <td>
            <button class="edit-btn" onclick="editProject(${project.id})">Edit</button>
            <button class="delete-btn" onclick="deleteProject(${project.id})">Delete</button>
        </td>
    `;

    table.appendChild(row);
}



// Show success popup
function showSuccess(message) {
    const popup = document.getElementById('success-popup');
    document.getElementById('success-message').innerText = message;
    popup.style.display = 'block';
    setTimeout(() => popup.style.display = 'none', 4000);
}

function showError(message) {
    const popup = document.getElementById('error-popup');
    document.getElementById('error-message').innerText = message;
    popup.style.display = 'block';
    setTimeout(() => popup.style.display = 'none', 4000);
}


// Edit project (prefill form)
function editProject(id) {
    fetch(`/project/${id}`)
        .then(res => res.json())
        .then(project => {
            document.getElementById('id').value = project.id;
            document.getElementById('project_name').value = project.project_name;
            document.getElementById('start_date').value = project.start_date;
            document.getElementById('status').value = project.status;
            document.getElementById('modalTitle').innerText = 'Edit Project';
            document.getElementById('projectModal').style.display = 'block';
        })
        .catch(err => {
            console.error(err);
            showError("Failed to load project details.");
        });
}




// Delete project row
function deleteProject(id) {
    if (!confirm("Are you sure you want to delete this project?")) return;

    fetch(`/project/${id}`, {
        method: 'DELETE',
        headers: {
            'X-CSRF-TOKEN': document.querySelector('input[name="_token"]').value,
        },
    })
    .then(res => res.json())
    .then(data => {
        showSuccess(data.message);
        // Refresh or remove the row manually
        fetchProjects(); // optional full refresh
    })
    .catch(err => {
        console.error(err);
        showError("Failed to delete the project.");
    });
}



</script>
