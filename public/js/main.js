document.addEventListener("DOMContentLoaded", function(){
    //prueba visual del calendario
    let calendarEl = document.getElementById ("calendar");
    if (calendarEl){
        let calendar = new FullCalendar.Calendar(calendarEl, {
            initialView: "dayGridMonth",
            locale: "es"
        });
        calendar.render();
    }
});