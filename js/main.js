document.addEventListener('DOMContentLoaded', () => {
    const links = document.querySelectorAll('.nav-links a');
    links.forEach(link => {
        if (link.href === window.location.href) link.classList.add('active');
    });
});

function filtrarHorarios() {
    const q = document.getElementById('buscarRuta')?.value.toLowerCase();
    if (!q) return;
    const rows = document.querySelectorAll('#tablaHorarios tbody tr');
    rows.forEach(row => {
        row.style.display = row.textContent.toLowerCase().includes(q) ? '' : 'none';
    });
}
