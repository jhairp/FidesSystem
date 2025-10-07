@extends('layouts.app')

@section('content')
<div class="container">
@if(session('error'))
    <div class="alert alert-danger">
        {{ session('error') }}
    </div>
@endif

@if(session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
@endif
@php
    $user = auth()->user();
@endphp
    @if($user->id_rol_1 != 9)
        <div class="mb-3">
            <a href="{{ route('eventos.reporte') }}" class="btn btn-primary">📄 Sacar Reporte</a>
        </div>
    @endif
    
    <div id="calendar"></div>
</div>

<link href='https://cdn.jsdelivr.net/npm/fullcalendar@6.1.8/main.min.css' rel='stylesheet' />
<script src='https://cdn.jsdelivr.net/npm/fullcalendar@6.1.8/main.min.js'></script>

<script>
    document.addEventListener('DOMContentLoaded', function () {
    const calendar = new FullCalendar.Calendar(document.getElementById('calendar'), {
        height: 'auto',
        contentHeight: 'auto',
        initialView: window.innerWidth < 768 ? 'timeGridDay' : 'timeGridWeek',
        selectable: true,
        editable: false, // evita mover eventos si no se desea
        locale: 'es',
        headerToolbar: {
            left: 'prev,next',
            center: 'title',
            right: 'dayGridMonth,timeGridWeek,timeGridDay'
        },
        buttonText: {
            today: 'Hoy',
            month: 'Mes',
            week: 'Semana',
            day: 'Día'
        },
        slotMinTime: "06:00:00",
        slotMaxTime: "21:30:00",
        allDaySlot: false,
        nowIndicator: true,

        select: function (info) {
            const now = new Date();
            const selected = new Date(info.startStr);

            // Comparamos solo fechas (sin horas)
            now.setHours(0, 0, 0, 0);
            selected.setHours(0, 0, 0, 0);

            if (selected < now) {
                alert("No puedes crear eventos en fechas pasadas.");
                return;
            }

            const fecha = info.startStr.split("T")[0];
            const hora = info.startStr.split("T")[1] ? info.startStr.split("T")[1].substring(0, 5) : '09:00';

            const url = "{{ route('eventos.create') }}" + "?fecha=" + fecha + "&hora=" + hora;
            window.location.href = url;
        },

        events: @json($eventosParaCalendario),

        // 🔧 Esto es importante para permitir clicks en dayGridMonth
        dateClick: function (info) {
            if (calendar.view.type === 'dayGridMonth') {
                const now = new Date();
                const clicked = new Date(info.dateStr);
                now.setHours(0, 0, 0, 0);
                clicked.setHours(0, 0, 0, 0);

                if (clicked < now) {
                    alert("No puedes crear eventos en fechas pasadas.");
                    return;
                }

                // Redirigir al crear evento
                const url = "{{ route('eventos.create') }}" + "?fecha=" + info.dateStr + "&hora=09:00";
                window.location.href = url;
            }
        }
    });

    calendar.render();
});

</script>
<style>
    /* Estilo general del contenedor */
#calendar {
    min-height: 80vh;
    max-width: 100%;
    overflow-x: auto;
    margin-bottom: 2rem;
}

/* Ajustes responsivos para móviles */
@media (max-width: 768px) {

    /* 🧭 Toolbar responsiva */
    .fc-toolbar.fc-header-toolbar {
        flex-direction: column;
        align-items: stretch;
        gap: 5px;
    }

    .fc .fc-toolbar-title {
        font-size: 1.1rem;
        text-align: center;
    }

    .fc .fc-button-group {
        flex-wrap: wrap;
        justify-content: center;
    }

    /* 🔠 Cabeceras y números más pequeños */
    .fc .fc-col-header-cell-cushion,
    .fc .fc-daygrid-day-number {
        font-size: 11px;
    }

    /* 🧱 Altura mínima en las celdas mensuales */
    .fc .fc-daygrid-day-frame {
        min-height: 60px;
    }

    /* 🚫 OCULTAR títulos de eventos en MES y SEMANA */
    .fc-daygrid-event .fc-event-title,
    .fc-timeGridWeek-view .fc-event-title {
        display: none !important;
    }

    /* ✅ MOSTRAR título en la vista DÍA */
    .fc-timeGridDay-view .fc-event-title {
        display: block !important;
        font-size: 12px;
        font-weight: bold;
        white-space: normal;
    }

    /* ⏰ Ajustar visualización de hora en DÍA */
    .fc-timeGridDay-view .fc-event-time {
        display: inline;
        font-weight: normal;
    }

    /* 🔵 Mostrar hora en semana y mes */
    .fc-daygrid-event .fc-event-time,
    .fc-timeGridWeek-view .fc-event-time {
        font-size: 10px;
        font-weight: bold;
        display: block !important;
    }

    /* 🎯 Ajustar punto y espaciado en eventos */
    .fc-daygrid-event-dot {
        margin-right: 0 !important;
    }

    .fc-daygrid-event {
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
        padding-right: 2px;
    }
}

</style>

@endsection
