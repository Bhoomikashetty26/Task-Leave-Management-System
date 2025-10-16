// document.addEventListener('DOMContentLoaded', function () {
//     displayMenuBasedOnRole();
//     fetchNotifications(); // Fetch notifications on page load
//     setInterval(fetchNotifications, 30000); // Auto-refresh notifications every 30s

//     const role = localStorage.getItem('role');
//     if (role === 'admin') {
//         fetchTask();
//         fetchStatistics();
//         fetchAssignTo();
//     } else {
//         fetchTaskUser();
//         fetchStatisticsUser();
//     }
// });

// // Function to display menu based on user role
// function displayMenuBasedOnRole() {
//     const role = localStorage.getItem('role');
//     document.getElementById('user_name').textContent = role;

//     if (role === 'user') {
//         const usersMenu = document.getElementById('users-menu');
//         const addTaskBtn = document.getElementById('add-new-task');

//         if (usersMenu) usersMenu.style.display = 'none';
//         if (addTaskBtn) addTaskBtn.style.display = 'none';
//     }
// }

// // Function to fetch assigned users
// function fetchAssignTo() {
//     const token = localStorage.getItem('token');

//     fetch('http://127.0.0.1:8000/api/admin/getAssignedToUsers', {
//         method: 'GET',
//         headers: {
//             'Content-Type': 'application/json',
//             'Authorization': `Bearer ${token}`
//         },
//     })
//     .then(response => response.json())
//     .then(data => {
//         const assignedToDropdown = document.getElementById('assigned_to');
//         assignedToDropdown.innerHTML = '<option value="">Select user</option>';

//         data.data.forEach(user => {
//             const option = document.createElement('option');
//             option.value = user.id;
//             option.textContent = user.name;
//             assignedToDropdown.appendChild(option);
//         });
//     })
//     .catch(error => console.error('Error fetching users:', error));
// }

// // Function to fetch tasks
// function fetchTask(status = 'all') {
//     const token = localStorage.getItem('token');
//     let url = 'http://127.0.0.1:8000/api/admin/tasks';
//     if (status === 'completed') url += '?status=completed';

//     fetch(url, {
//         method: 'GET',
//         headers: {
//             'Content-Type': 'application/json',
//             'Authorization': `Bearer ${token}`
//         },
//     })
//     .then(response => response.json())
//     .then(data => {
//         const taskGrid = document.querySelector('.task-grid');
//         taskGrid.innerHTML = '';

//         if (data.data.length === 0) {
//             taskGrid.innerHTML = '<p>No tasks found.</p>';
//         }

//         data.data.forEach(task => {
//             const taskBox = document.createElement('div');
//             taskBox.classList.add('task-box');

//             const createdAt = new Date(task.created_at);
//             const formattedDate = createdAt.toLocaleDateString('en-US', { weekday: 'long', year: 'numeric', month: 'short', day: 'numeric' });

//             const priority = task.priority || 'Medium';
//             const createdBy = task.created_by ? task.created_by.name : 'Unknown';

//             taskBox.innerHTML = `
//                 <h3>${task.title}</h3>
//                 <p>Details: ${task.description}</p>
//                 <div class="task-meta">
//                     <span><i class="fas fa-calendar-alt"></i> ${formattedDate}</span>
//                     <span><i class="fas fa-user"></i> By ${createdBy}</span>
//                 </div>
//                 <div class="task-meta">
//                     <span class="task-priority priority-${priority.toLowerCase()}">${priority}</span>
//                     <span><i class="fas fa-edit" onclick="openEditModal(${task.id})"></i></span>
//                 </div>
//             `;

//             taskGrid.appendChild(taskBox);
//         });
//     })
//     .catch(error => console.error('Error fetching tasks:', error));
// }

// // Function to send notifications
// function sendNotification(userId, message) {
//     const token = localStorage.getItem('token');

//     fetch('http://127.0.0.1:8000/api/notifications', {
//         method: 'POST',
//         headers: {
//             'Content-Type': 'application/json',
//             'Authorization': `Bearer ${token}`
//         },
//         body: JSON.stringify({ user_id: userId, message })
//     })
//     .catch(error => console.error('Error sending notification:', error));
// }

// // Function to fetch notifications
// function fetchNotifications() {
//     const token = localStorage.getItem('token');

//     fetch('http://127.0.0.1:8000/api/notifications', {
//         method: 'GET',
//         headers: {
//             'Content-Type': 'application/json',
//             'Authorization': `Bearer ${token}`
//         },
//     })
//     .then(response => response.json())
//     .then(data => {
//         const notificationList = document.getElementById('notification-items');
//         const notificationCount = document.getElementById('notification-count');

//         notificationList.innerHTML = '';
//         notificationCount.textContent = data.length;

//         if (data.length === 0) {
//             notificationList.innerHTML = '<li>No new notifications</li>';
//         } else {
//             data.forEach(notification => {
//                 const listItem = document.createElement('li');
//                 listItem.textContent = notification.message;
//                 notificationList.appendChild(listItem);
//             });
//         }
//     })
//     .catch(error => console.error('Error fetching notifications:', error));
// }

// // Function to trigger notifications when a task is assigned
// function assignTask() {
//     const assignedTo = document.getElementById('assigned_to').value;
//     const taskTitle = document.getElementById('task-title').value;
//     const token = localStorage.getItem('token');

//     fetch('http://127.0.0.1:8000/api/admin/tasks', {
//         method: 'POST',
//         headers: {
//             'Content-Type': 'application/json',
//             'Authorization': `Bearer ${token}`
//         },
//         body: JSON.stringify({ title: taskTitle, assigned_to: assignedTo })
//     })
//     .then(response => response.json())
//     .then(() => {
//         fetchTask();
//         sendNotification(assignedTo, `You have been assigned a new task: ${taskTitle}`);
//     })
//     .catch(error => console.error('Error assigning task:', error));
// }

// // Function to update task status and notify the admin
// function updateTaskStatus(taskId, currentStatus, assignedBy) {
//     const newStatus = currentStatus === 'pending' ? 'completed' : 'pending';
//     const token = localStorage.getItem('token');

//     fetch(`http://127.0.0.1:8000/api/admin/tasks/${taskId}/status`, {
//         method: 'PUT',
//         headers: {
//             'Content-Type': 'application/json',
//             'Authorization': `Bearer ${token}`
//         },
//         body: JSON.stringify({ status: newStatus })
//     })
//     .then(() => {
//         fetchTask();
//         sendNotification(assignedBy, `Task ID ${taskId} has been marked as ${newStatus}`);
//     })
//     .catch(error => console.error('Error updating task status:', error));
// }

// // Function to toggle notification dropdown
// function toggleNotifications() {
//     document.getElementById('notification-list').classList.toggle('hidden');
// }