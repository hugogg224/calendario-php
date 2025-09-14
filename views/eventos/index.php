<?php require __DIR__ . '/../layouts/header.php'; ?>

<h2>Calendario Escolar</h2>

<div id="calendar"></div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        let calendarEl = document.getElementById('calendar');

        let calendar = new FullCalendar.Calendar(calendarEl, {
            initialView: 'dayGridMonth',
            locale: 'es',
            headerToolbar: {
                left: 'prev,next today',
                center: 'title',
                right: 'dayGridMonth, timeGridWeek'
            },
            selectable: true,
            events: 'index.php?controller=evento&action=feed',

            //click en un día
            dateClick: function(info){
                <?php if (isset($_SESSION['usuario'])) : ?>
                    let fecha = info.dateStr;
                    if(confirm('¿Crear actividad para el ' + fecha + '?')){
                        window.location.href = 'index.php?controller=evento&action=create&date=' + fecha;
                    }
                    <?php else: ?>
                        alert('Debes iniciar sesión para crear actividades.');
                    <?php endif; ?>
                    },
            
            //click en un evento
            eventClick: function (info){
                let eventId = info.event.id;
                //abrir modal o ir a detalle
                window.location.href = 'index.php?controller=evento&action=detalle&id=' + eventId;
             console.log(info.event.id);
            }
           
        });
        calendar.render();
    });
</script>

<?php require __DIR__ . '/../layouts/footer.php'; ?>
