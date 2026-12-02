document.addEventListener('DOMContentLoaded', () => {
    const el = document.getElementById('calendario');
    if (!el) return;

    const pad = (n) => String(n).padStart(2, '0');
    const fmt = (d) => `${d.getFullYear()}-${pad(d.getMonth() + 1)}-${pad(d.getDate())}`;
    const hoy = new Date();
    hoy.setHours(0, 0, 0, 0);

    const calendar = new FullCalendar.Calendar(el, {
        initialView: 'dayGridMonth',
        locale: 'es',
        selectable: true,
        selectAllow: (sel) => sel.start >= hoy,      // no deja elegir días pasados
        select: (info) => {
            // FullCalendar devuelve el "end" EXCLUSIVO: hay que restarle un día
            const fin = new Date(info.end);
            fin.setDate(fin.getDate() - 1);
            document.getElementById('fecha_retiro').value = fmt(info.start);
            document.getElementById('fecha_devolucion').value = fmt(fin);
        },
        events: 'actions/eventos_json.php'
    });
    calendar.render();
});