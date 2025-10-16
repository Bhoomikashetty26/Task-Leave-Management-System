@extends('layout')

@section('title', 'Calendar')
@section('header-title', 'Calendar')

@section('content')
<style>
    /* Ensure modal stays centered */
.modal-content {
    position: relative;
    background: #fff;
    padding: 20px;
    border-radius: 10px;
    width: 400px;
    max-width: 90%;
    box-shadow: 0 4px 10px rgba(0, 0, 0, 0.2);
    text-align: center;
    animation: fadeIn 0.3s ease-in-out;
    z-index: 1001;
    overflow: hidden;
}

/* Ensure the delete button doesn't overlap */
.btn-group {
    display: flex;
    justify-content: space-between;
    gap: 10px;
    margin-top: 20px;
}

/* Buttons styling */
.btn-save, .btn-delete {
    flex: 1; /* Make both buttons equal width */
    padding: 5px 10px;
    border-radius: 10px;
    cursor: pointer;
    transition: 0.3s;
    text-align: center;
}
.btn-save {
    margin-top: 15px;
    padding: 15px 20px;
    border: none;
    background: #008080;
    color: white;
    cursor: pointer;
}
.btn-save {
    background: #008080;
    color: white;
    border: none;
}

.btn-save:hover {
    background: #008080;
}

.btn-delete {
    background: red;
    color: white;
    border: none;
}

.btn-delete:hover {
    background: darkred;
}

/* Ensure modal doesn't go off-screen */
@media (max-width: 500px) {
    .modal-content {
        width: 90%;
    }
}

/* Modal Background */
.modal {
    display: flex;
    justify-content: center;
    align-items: center;
    position: fixed;
    top: 0; left: 0;
    width: 100%; height: 100%;
    background: rgba(0, 0, 0, 0.5);
    z-index: 1000;
}

/* Modal Content Box */
.modal-content {
    background: #fff;
    padding: 20px;
    border-radius: 10px;
    width: 400px;
    box-shadow: 0 4px 10px rgba(0, 0, 0, 0.2);
    text-align: center;
    animation: fadeIn 0.3s ease-in-out;
}

/* Close Button */
.close {
    position: absolute;
    top: 15px; right: 15px;
    font-size: 20px;
    cursor: pointer;
}

/* Form Group */
.form-group {
    margin: 15px 0;
    text-align: left;
}

label {
    display: block;
    font-weight: bold;
    margin-bottom: 5px;
}

/* Input Fields */
input[type="text"], input[type="date"], input[type="color"] {
    width: 100%;
    padding: 8px;
    border: 1px solid #ccc;
    border-radius: 5px;
    font-size: 16px;
}

/* Button Group */
.btn-group {
    display: flex;
    justify-content: space-between;
    margin-top: 20px;
}

/* Buttons */
.btn-save {
    background: #008080;
    color: white;
    border: none;
    padding: 10px 15px;
    border-radius: 5px;
    cursor: pointer;
    transition: 0.3s;
}

.btn-save:hover {
    background: #008080;
}
.btn-delete {
    background: red;
    color: white;
    border: none;
    padding: 5px 10px;
    border-radius: 5px;
    cursor: pointer;
    transition: 0.3s;
}
.btn-delete {
    padding: 3px 8px; /* Further reduce vertical and horizontal padding */
}


.btn-delete:hover {
    background: darkred;
}
.btn-group {
    display: flex;
    justify-content: space-between;
    gap: 10px; /* Adjust spacing as needed */
    margin-top: 20px;
}
/* Delete Event Button */
.btn-delete {
    background: red;
    color: white;
    border: none;
    padding: 3px 8px; /* Reduced padding */
    font-size: 12px; /* Smaller font size */
    border-radius: 4px; /* Slightly smaller radius */
    cursor: pointer;
    transition: 0.3s;
    flex: 0 0 auto; /* Ensure fixed width */
}

/* Hover Effect */
.btn-delete:hover {
    background: darkred;
}

/* Fade-in Animation */
@keyframes fadeIn {
    from { opacity: 0; transform: scale(0.9); }
    to { opacity: 1; transform: scale(1); }
}
</style>
<style>
    /* Layout Styles */
    .dashboard-container {
        display: flex;
        height: 100vh;
        font-family: 'Poppins', sans-serif;
    }

    /* Sidebar */
    .sidebar {
        width: 250px;
        background: linear-gradient(135deg, #008080, #005c99);
        color: white;
        padding: 20px;
        min-height: 170vh;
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

    /* Main Content */
    .content-container {
        flex-grow: 1;
        padding: 30px;
        background: #f8f9fa;
    }

    .header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    background: linear-gradient(to right,#E6F7F8, #FFFFFF); /* Light gradient */
    padding: 15px 25px;
    border-radius: 12px;
    box-shadow: 0px 4px 10px rgba(0, 0, 0, 0.15); /* Slightly softer shadow */
    transition: all 0.3s ease-in-out; /* Smooth transition effect */
}

/* Add a subtle hover effect */
.header:hover {
    box-shadow: 0px 6px 12px rgba(0, 0, 0, 0.2);
}

/* Responsive design for smaller screens */
@media (max-width: 768px) {
    .header {
        flex-direction: column;
        text-align: center;
        padding: 10px 15px;
    }
}


    .btn-add-event {
        background:#008080;
        color: white;
        border: none;
        padding: 10px 15px;
        border-radius: 5px;
        cursor: pointer;
    }

    /* Event List & Calendar Layout */
    /* Event List & Calendar Layout */
.calendar-layout {
    display: flex;
    gap: 20px;
    margin-top: 20px;
}

/* Event List */
.event-list {
    width: 320px; /* Slightly increased width for better spacing */
    background: linear-gradient(to bottom, #FFFFFF, #E6F7F8); /* Soft gradient */
    padding: 20px;
    border-radius: 12px; /* Slightly more rounded */
    box-shadow: 0px 4px 10px rgba(0, 0, 0, 0.15); /* Softer shadow */
    transition: all 0.3s ease-in-out;
}

/* Add a hover effect for better interaction */
.event-list:hover {
    box-shadow: 0px 6px 12px rgba(0, 0, 0, 0.2);
    transform: translateY(-2px); /* Slight lift effect */
}

/* Responsive design */
@media (max-width: 768px) {
    .event-list {
        width: 100%; /* Full width on smaller screens */
        padding: 15px;
    }
}


.event-list h3 {
    margin-bottom: 15px;
}

#external-leaves {
    display: flex;
    flex-direction: column;
    gap: 10px;
}

.event-box {
    padding: 10px;
    border-radius: 5px;
    color: white;
    font-weight: bold;
    cursor: grab;
    text-align: center;
}

/* Upcoming Events */
.event-box:nth-child(1) { background: #18A4A3; } /* Teal - Core brand color */
.event-box:nth-child(2) { background: #4B3A88; } /* Deep Purple - Elegant */
.event-box:nth-child(3) { background: #66C5C0; }
.event-box:nth-child(4) { background: #4B3A88; }
 /* Light Teal - Soft contrast */

/* Calendar */
.calendar-wrapper {
    flex-grow: 1;
    background: linear-gradient(135deg, #D6F5F2, #F1F6FF);
    padding: 20px;
    border-radius: 10px;
    box-shadow: 0px 4px 8px rgba(0, 0, 0, 0.15);
}

/* Calendar Toolbar */
.fc-toolbar {
    background: transparent;
}

.fc-toolbar-title {
    color: #005c99;
}

/* Calendar Buttons */
.fc-button {
    background: rgba(0, 92, 153, 0.1) !important;
    color: #005c99 !important;
    border: none !important;
}

.fc-button:hover {
    background: rgba(0, 92, 153, 0.3) !important;
}

/* Calendar Grid Styling */
.fc-daygrid-day {
    background: rgba(255, 255, 255, 0.5);
    border-radius: 5px;
}

.fc-day-today {
    background: rgba(0, 92, 153, 0.2) !important;
    border-radius: 5px;
}

/* Calendar Text */
.fc-daygrid-day-number {
    color: #005c99 !important;
}

/* Event Styling */
.fc-event {
    border: none !important;
    color: white !important;
    background: #008080 !important;
    border-radius: 5px;
}

.fc-event-title {
    color: white !important;
}
.modal {
    display: none; /* Hidden by default */
    position: fixed;
    z-index: 9999; /* Ensure it appears above other elements */
    left: 0;
    top: 0;
    width: 100%;
    height: 100%;
    background-color: rgba(0, 0, 0, 0.4); /* Semi-transparent background */
}
.modal-content {
    position: relative;
    background: #fff;
    padding: 20px;
    border-radius: 10px;
    width: 400px;
    max-width: 90%; /* Adjust for responsiveness */
    box-shadow: 0 4px 10px rgba(0, 0, 0, 0.2);
    text-align: center;
    animation: fadeIn 0.3s ease-in-out;
    z-index: 1001;
    overflow: hidden;

    /* Center the modal content */
    position: absolute;
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%);
}
@media (max-width: 500px) {
    .modal-content {
        width: 90%;
    }
}
.btn-group {
    display: flex;
    justify-content: space-between;
    gap: 10px;
    margin-top: 20px;
    width: 100%; /* Ensure buttons fit within modal width */
}

.modal {
    display: none;
    position: fixed;
    z-index: 9999;
    left: 0;
    top: 0;
    width: 100%;
    height: 100%;
    background-color: rgba(0, 0, 0, 0.4);
}

.modal-content {
    position: absolute;
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%);
    background: #fff;
    padding: 20px;
    border-radius: 10px;
    width: 400px;
    max-width: 90%;
    box-shadow: 0 4px 10px rgba(0, 0, 0, 0.2);
    text-align: center;
    animation: fadeIn 0.3s ease-in-out;
    z-index: 1001;
    overflow: hidden;
}

@media (max-width: 500px) {
    .modal-content {
        width: 90%;
    }
}

.btn-group {
    display: flex;
    justify-content: space-between;
    gap: 10px;
    margin-top: 20px;
    width: 100%;
}
/ Sidebar /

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


<div class="dashboard-container">
<meta name="csrf-token" content="{{ csrf_token() }}">

<!-- Event Modal -->
<div id="event-modal" class="modal">
    <div class="modal-content">
        <span class="close">&times;</span>
        <h3>Add Leave</h3>
        <form id="event-form">
            <input type="hidden" id="event-id">

            <div class="form-group">
                <label for="event-title">Leave Title</label>
                <input type="text" id="event-title" required placeholder="Enter event title">
            </div>

            <div class="form-group">
                <label for="event-date">Leave Date</label>
                <input type="date" id="event-date" required>
            </div>

            <div class="form-group">
                <label for="event-color">Leave Color</label>
                <input type="color" id="event-color">
            </div>

            <div class="btn-group">
                <button type="submit" class="btn-save">Save Leave</button>
                <button id="delete-event-btn" class="btn-delete" style="display: none;">Delete Event</button>
            </div>
        </form>
    </div>
</div>



<script>
   document.addEventListener('DOMContentLoaded', function () {
    var calendarEl = document.getElementById('calendar');
    var addEventBtn = document.querySelector('.btn-add-event');
    var eventModal = document.getElementById('event-modal');
    var closeModal = document.querySelector('.close');
    var eventForm = document.getElementById('event-form');
    var idField = document.getElementById('event-id');
    var csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
    var deleteEventBtn = document.getElementById('delete-event-btn');
    // Initialize FullCalendar
    var calendar = new FullCalendar.Calendar(calendarEl, {
        initialView: 'dayGridMonth',
        editable: true,
        droppable: true,
        eventStartEditable: true,
        eventResizableFromStart: true,
        headerToolbar: {
            left: 'prev,next today',
            center: 'title',
            right: 'dayGridMonth,timeGridWeek,timeGridDay'
        },
        events: function(fetchInfo, successCallback, failureCallback) {
            fetch('/leaves')
                .then(response => response.json())
                .then(data => successCallback(data))
                .catch(error => failureCallback(error));
        },
        
        eventClick: function (info) {
            console.log("Clicked event:", info.event);

            var event = info.event;

            if (!event.id) {
                console.warn("Event has no ID. Reloading events...");
                loadEvents();  // Refresh events to ensure IDs are assigned
                return;
            }


            fetch(`/calendar/leave/${event.id}`)
                .then(response => response.json())
                .then(data => {
                    console.log("Fetched event data:", data);
                    document.getElementById('event-id').value = data.id;
                    document.getElementById('event-title').value = data.title;
                    document.getElementById('event-date').value = data.start;
                    document.getElementById('event-color').value = data.color || "#000000";


                    deleteEventBtn.style.display = 'block'; // Show delete button
                    deleteEventBtn.setAttribute('data-id', data.id);
                    eventModal.style.display = 'block';
                })
                .catch(error => console.error('Error fetching event:', error));
                
        },

        // ✅ Ensure dropped events are saved with an ID
        eventReceive: function (info) {
            console.log('Dropped Event:', info.event);

            let eventData = {
                title: info.event.title,
                start: info.event.startStr,
                color: info.event.backgroundColor || "#3788d8"
            };

            saveEventToDatabase(eventData, function (savedEvent) {
                if (savedEvent.id) {
                    info.event.setProp('id', savedEvent.id); // ✅ Assign new ID
                    console.log("Event ID set after save:", savedEvent.id);
                } else {
                    console.error("Failed to assign an ID to the dropped event.");
                }
            });
        }
    });

    calendar.render(); // ✅ Render the calendar

    // ✅ Load events initially
    loadEvents();

    // Open Modal for New Event
    addEventBtn.addEventListener('click', function () {
        eventForm.reset();
        idField.value = '';
        deleteEventBtn.style.display = 'none'; 
        eventModal.style.display = 'block';
    });

    // Close Modal
    closeModal.addEventListener('click', function () {
        eventModal.style.display = 'none';
    });

    // Handle Form Submission (Save or Update Event)
    eventForm.addEventListener('submit', function (e) {
        e.preventDefault();
        var id = idField.value;
        var title = document.getElementById('event-title').value;
        var date = document.getElementById('event-date').value;
        var color = document.getElementById('event-color').value || "#000000";

        if (title && date) {
            let eventData = { id: id, title: title, start: date, color: color };

            if (id) {
                updateEventInDatabase(eventData);
            } else {
                saveEventToDatabase(eventData, function(savedEvent) {
                    calendar.addEvent(savedEvent);
                });
            }

            eventForm.reset();
            idField.value = ''; 
            eventModal.style.display = 'none';
        }
    });

    // ✅ Save Event to Database & Reload Events
    function saveEventToDatabase(eventData, callback) {
        $.ajax({
        url: '/calendar/leave',
        method: 'POST',
        headers: { 'X-CSRF-TOKEN': csrfToken },
        contentType: 'application/json',
        data: JSON.stringify(eventData),
            success: function (data) {
            if (data.errors) {
                console.error("Validation Errors:", data.errors);
            } else {
                console.log('Event saved:', data);
                if (callback) callback(data);
                setTimeout(loadEvents, 500);
            }
        },
        error: function (xhr, status, error) {
            console.error('Error saving event:', error);
        }
    });
}

    // ✅ Update Event in Database & Reload Events
    function updateEventInDatabase(eventData) {
    $.ajax({
        url: `/calendar/leave/${eventData.id}`,
        method: 'PUT',
        headers: { 'X-CSRF-TOKEN': csrfToken },
        contentType: 'application/json',
        data: JSON.stringify(eventData),
        success: function (data) {
            if (data.errors) {
                console.error("Validation Errors:", data.errors);
            } else {
                console.log('Event updated:', data);
                loadEvents();
            }
        },
        error: function (xhr, status, error) {
            console.error('Error updating event:', error);
        }
    });
}

deleteEventBtn.addEventListener('click', function () {
    var eventId = this.getAttribute('data-id');

    if (eventId) {
        if (confirm("Are you sure you want to delete this event?")) {
            $.ajax({
                url: `/calendar/leave/${eventId}`,
                method: 'DELETE',
                headers: { 'X-CSRF-TOKEN': csrfToken },
                success: function (data) {
                    console.log("Event deleted:", data);
                    loadEvents();
                    eventModal.style.display = 'none';
                },
                error: function (xhr, status, error) {
                    console.error('Error deleting event:', error);
                }
            });
        }
    }
});

    // ✅ Fetch and reload all events
    function loadEvents() {
    $.ajax({
        url: '/leaves',
        method: 'GET',
        success: function (data) {
            calendar.removeAllEvents();
            calendar.addEventSource(data);
        },
        error: function (xhr, status, error) {
            console.error('Error loading leaves:', error);
        }
    });
}

    // Close modal when clicking outside
    window.onclick = function (event) {
        if (event.target === eventModal) {
            eventModal.style.display = 'none';
        }
    };

    // ✅ Make Upcoming Event List Clickable
    document.querySelectorAll('.event-box').forEach(box => {
        box.addEventListener('click', function () {
            eventModal.style.display = 'block';

            document.getElementById('event-id').value = ''; 
            document.getElementById('event-title').value = this.getAttribute('data-title');
            document.getElementById('event-color').value = this.getAttribute('data-bgcolor');
            document.getElementById('event-date').value = ''; 
        });
    });

    // ✅ Enable dragging of external events
    document.querySelectorAll('.event-box').forEach(box => {
        new FullCalendar.Draggable(box, {
            eventData: function () {
                return {
                    title: box.getAttribute('data-title'),
                    color: box.getAttribute('data-bgcolor')
                };
            }
        });
    });
});

</script>

    <!-- Main Content -->
    <div class="content-container">
        <div class="header">
            <h2>Calendar</h2>
           
        </div>

        <div class="calendar-layout">
            <!-- Left Section: Event List -->
            <div class="leave-list">
                <h3>Upcoming Leave</h3>
                <div id="external-leaves">
                    
                    <div class="event-box" data-title="curfew " data-bgcolor="#28a745">Curfew</div>
                    <div class="event-box" data-title="National Mourning" data-bgcolor="#ffc107">National Mourning</div>
                    <div class="event-box" data-title="Election day" data-bgcolor="#ffc107">Election day</div>
                    <button class="btn-add-event">+ Add Leave</button>
                </div>
            </div>

            <!-- Right Section: Calendar -->
            <div class="calendar-wrapper">
                <div id="calendar"></div>
            </div>
        </div>
    </div>
</div>


<script>
    
// Open Modal for New Event
addEventBtn.addEventListener('click', function () {
    eventForm.reset();
    idField.value = '';
    deleteEventBtn.style.display = 'none'; 
    eventModal.style.display = 'block';
});

// Close Modal
closeModal.addEventListener('click', function () {
    eventModal.style.display = 'none';
});

// Close modal when clicking outside
window.onclick = function(event) {
    if (event.target === eventModal) {
        eventModal.style.display = 'none';
    }
};
</script>


@endsection
