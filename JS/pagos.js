let paginaActual = 1;

function cargarPagos(pagina = 1) {
    const filtros = {
        fechaInicio: $('#fechaInicio').val(),
        fechaFin: $('#fechaFin').val(),
        estado: $('#estado').val(),
        pagina: pagina
    };

    $.ajax({
        url: 'PHP/consultar_pagos.php',
        method: 'POST',
        data: filtros,
        dataType: 'json',
        success: function(res) {
            $('#tablaPagos').empty();
            $('#paginacion').empty();

            if (res.data.length === 0) {
                $('#tablaPagos').append('<tr><td colspan="7">No se encontraron registros.</td></tr>');
                return;
            }

            res.data.forEach(function(pago) {
                $('#tablaPagos').append(`
                    <tr>
                        <td>${pago.id}</td>
                        <td>${pago.nombre}</td>
                        <td>${pago.email}</td>
                        <td>${pago.curso}</td>
                        <td>$${pago.monto}</td>
                        <td>${pago.Respuesta_Mensaje}</td>
                        <td>${pago.fecha}</td>
                    </tr>
                `);
            });

            for (let i = 1; i <= res.total_paginas; i++) {
                const active = i === res.pagina_actual ? 'active' : '';
                $('#paginacion').append(`
                    <li class="page-item ${active}">
                        <button class="page-link" onclick="cargarPagos(${i})">${i}</button>
                    </li>
                `);
            }
        },
        error: function() {
            alert('Error al obtener los datos');
        }
    });
}

$('#formFiltros').submit(function(e) {
    e.preventDefault();
    paginaActual = 1;
    cargarPagos(paginaActual);
});

$(document).ready(() => cargarPagos());
