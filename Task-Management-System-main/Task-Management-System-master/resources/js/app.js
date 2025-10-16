document.addEventListener('DOMContentLoaded', function () {
    var calendarEl = document.getElementById('calendar');

    var calendar = new FullCalendar.Calendar(calendarEl, {
        initialView: 'dayGridMonth',
        editable: true,
        selectable: true,
        headerToolbar: {
            left: 'prev,next today',
            center: 'title',
            right: 'dayGridMonth,timeGridWeek,timeGridDay'
        },
        events: [] // Start with an empty event list (Frontend Only)
    });

    calendar.render();

    // ✅ Handle "+ Add Event" Button Click
    document.querySelector(".btn-add-event").addEventListener("click", function () {
        let title = prompt("Enter Event Title:");
        let date = prompt("Enter Event Date (YYYY-MM-DD):");

        if (title && date) {
            let newEvent = { title: title, start: date, allDay: true };
            calendar.addEvent(newEvent);
        }
    });
});
