$(document).ready(function () {
    $('#tablaHistorico').DataTable({
        serverSide: true,
        ajax: '../../base_datos/ajax/data_historico.php',
        columns: [
            { data: 'mensaje_historico' },
            { data: 'fecha_historico' }
        ],
        "order": [[1, "desc"]], // Columna 4 (time_log), en orden descendente
        lengthMenu: [50, 75, 100],
        language: {
            url: 'https://cdn.datatables.net/plug-ins/1.11.5/i18n/es-MX.json',
        },
        orderCellsTop: true,
        fixedHeader: true
    });
});