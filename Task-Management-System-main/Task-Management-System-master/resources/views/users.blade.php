@extends('layout')

@section('title', 'Users')

@section('header-title', 'Users')

@section('content')
<script src="{{ asset('js/popup.js') }}"></script>
<link rel="stylesheet" href="{{ asset('css/users.css') }}">

        <header class="header">
            <div class="header-left">
                <h1>Create User</h1>
            </div>
            <button class="add-button" onclick="openModal()" aria-label="Add New User">Add New User</button>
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
        <!-- User Table -->
        <table class="user-table">
            <thead>
                <tr>
                    <th>SL No</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Employee ID</th>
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

<!-- Modal for Add/Edit User -->
<div id="userModal" class="modal" onclick="closeModal(event)">
    <div class="modal-content" onclick="event.stopPropagation()">
        <span class="modal-close" onclick="closeModal()">&times;</span>
        <div class="modal-header">
            <h2 id="modalTitle">Add User</h2>
        </div>
        <div class="modal-body">
            <form id="userForm">
                <input type="hidden" name="id" value="0" id="id">
                <input type="hidden" name="_token" value="{{ csrf_token() }}">

                <label for="name">Name</label>
                <input type="text" id="name" placeholder="Enter name" required>

                <label for="id">Employee ID</label>
                <input type="text" id="employee_id" placeholder="Enter employee ID" required>

                <label for="email">Email</label>
                <input type="email" id="email" placeholder="Enter email" required>

                <label for="password">Password</label>
                <input type="password" id="password" placeholder="Enter password" required>

                <!-- <label for="role">Role</label>
                <input type="text" id="role" name="role" value="User" readonly> -->

                    <!--<option value="admin">Admin</option>
                    <option value="user">User</option>-->
                </select>
            </form>
        </div>
        <div class="modal-footer">
            <button id="saveButton" onclick="saveUser()">Save</button>
            <div id="loadingSpinner" style="display: none;">⏳ Please wait...</div>
        </div>
    </div>
</div>

@endsection


<script>
    // Fetch users from API and populate the table
    document.addEventListener('DOMContentLoaded', function () {
        fetchUsers();
        displayMenuBasedOnRole();
    });
    function displayMenuBasedOnRole() {
    const role = localStorage.getItem('role');
    $('#user_name').text(localStorage.getItem('role'));

    if (role === 'user') {
        $('#users-menu').hide();
        fetchStatisticsUser();
    } else {
        fetchStatistics();
    }
}
        function fetchUsers() {
    const token = localStorage.getItem('token');

    $.ajax({
        url: '/api/admin/users',
        type: 'GET',
        headers: {
            'Authorization': `Bearer ${token}`
        },
        dataType: 'json',
        success: function(response) {
            if (response.status === 403) {
                window.location.href = '/dashboard'; 
                return;
            }

            const userList = $('#userList');
            userList.empty(); // Clear existing rows

            response.data.forEach((user, index) => {
                userList.append(`
                    <tr>
                        <td>${index + 1}</td>
                        <td>${user.name}</td>
                        <td>${user.email}</td>
                        <td>${user.employee_id}</td>
                        <td class="actions">
                            <i class="fas fa-edit" onclick="openEditModal(${user.id})" aria-label="Edit User"></i>
                            <i class="fas fa-trash" onclick="deleteUser(${user.id})" aria-label="Delete User"></i>
                           
                        </td>
                    </tr>
                `);
            });
        },
        error: function(xhr, status, error) {
            console.error('Error fetching users:', error);
        }
    });
}
// function sendEmail(name, employeeId, email, password) {
//     let subject = encodeURIComponent("Your Account Details");
//     let body = encodeURIComponent(
//         `Hello ${name},\n\n` +
//         `Here are your account details:\n\n` +
//         `Name: ${name}\n` +
//         `Employee ID: ${employeeId}\n` +
//         `Email: ${email}\n` +
//         `Password: ${password}\n\n` +
//         `You can log in here:\n` +
//         `https://taskmanager.websitescheckup.in/login\n\n` +
//         `Please keep this information safe.\n\n` +
//         `Best regards,\nYour Company`
//     );

//     let choice = confirm("Do you want to use Gmail? Click 'OK' to open Gmail, or 'Cancel' to return to the user page.");

// if (choice) {
//     // Open Gmail compose window
//     window.open(`https://mail.google.com/mail/?view=cm&fs=1&to=${email}&su=${subject}&body=${body}`, '_blank');
// } else {
//     // Redirect back to user page
//     window.location.href = '/users';  // Replace with your actual user page route if different
// }

// }


    // Open modal for adding a new user
    function openModal(isEdit = false) {
        $('#userModal').css('display', 'flex');


    if (!isEdit) { // Reset the form for a new user
        $('#userForm')[0].reset();
        $('#modalTitle').text('Add User');
        $('#saveButton').text('Save');
    }
}

    // Close modal
    function closeModal() {
    $('#userModal').hide();
}

    // Save user (add/edit)
    function saveUser() {
        $('#saveBtn').prop('disabled', true).text('Saving...');
        $('#loadingSpinner').show(); 
    let id = $('#id').val();
    let url = id !== "0" ? `/api/admin/users/${id}` : '/api/admin/users';
    let method = id !== "0" ? 'PUT' : 'POST';

    let name = $('#name').val();
    let email = $('#email').val();
    let password = $('#password').val();
    let employeeId = $('#employee_id').val();

    let data = {
        name: name,
        email: email,
        password: password,
        employee_id: employeeId
    };

    $.ajax({
        url: url,
        type: method,
        headers: {
            'Authorization': `Bearer ${localStorage.getItem('token')}`,
            'X-CSRF-TOKEN': $('input[name="_token"]').val()
        },
        contentType: 'application/json',
        data: JSON.stringify(data),
        success: function () {
            // Show success popup
            showPopup('success-popup', 'User Added Successfully');

            // ⬇️ Call email function here with the entered data
            // sendEmail(name, employeeId, email, password);

            setTimeout(() => {
                window.location.href = '/users';
            }, 1000);

            closeModal();
        },
        error: function (error) {
            console.error('Error saving user:', error);
            showPopup('error-popup', 'Error! Something went wrong.');
        }
    });
}


    // Open modal for editing a user
   function openEditModal(id) {
    const token = localStorage.getItem('token');  // Get token from local storage

    $.ajax({
        url: `/api/admin/users/${id}`,
        type: 'GET',
        headers: {
            'Authorization': `Bearer ${token}`,  // Pass token
            'Accept': 'application/json'
        },
        success: function (response) {
            let user = response.data;
            $('#id').val(user.id);
            $('#name').val(user.name);
            $('#email').val(user.email);
            $('#employee_id').val(user.employee_id);
            $('#modalTitle').text('Edit User');
            $('#saveButton').text('Update');
            openModal(true);
        },
        error: function (xhr) {
            console.error('Error fetching user:', xhr.responseText);
        }
    });
}


    // Delete user
    function deleteUser(id) {
    if (confirm("Are you sure you want to delete this user?")) {
        $.ajax({
            url: `/admin/users/${id}`,
            type: 'DELETE',
            headers: {
                'Authorization': `Bearer ${localStorage.getItem('token')}`,
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            success: function (response) {
                alert(response.message || "User deleted successfully!");
                fetchUsers(); // Refresh table after deletion
            },
            error: function (xhr) {
                console.error('Error deleting user:', xhr.responseText);
                alert("Error deleting user: " + xhr.responseText);
            }
        });
    }
}


    // Logout function
    function logout() {
    $.ajax({
        url: '/api/logout',
        type: 'POST',
        headers: {
            'Authorization': `Bearer ${localStorage.getItem('token')}`,
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        },
        success: function () {
            localStorage.removeItem('token');  // Clear token
            window.location.href = '/login';  // Redirect to login
        }
    });
}

    // Show success or error popup
    function showPopup(id, message) {
    $('#' + id).show();
    $('#' + id + '-message').text(message);
    setTimeout(() => $('#' + id).hide(), 3000);
}

// Close popup
function closePopup(id) {
    $('#' + id).hide();
}

// Toggle profile dropdown
function toggleProfileMenu() {
    let menu = $("#profileMenu");
    menu.toggle();
}

// Close dropdown when clicking outside
$(document).click(function (event) {
    let profileMenu = $("#profileMenu");
    let profileIcon = $(".profile-icon");

    if (profileMenu.is(":visible") && !profileIcon.is(event.target) && profileMenu.has(event.target).length === 0) {
        profileMenu.hide();
    }
});
   
</script>
