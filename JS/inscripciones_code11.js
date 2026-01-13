$(document).ready(function () {
    
    cargarInscripciones();
    cargarCiudades();
    cargarCursos();
    
    
    
    
     // Filtrar por búsqueda en tiempo real
    $("#busqueda").on("keyup", function () {
        let valor = $(this).val().toLowerCase();
        $("#tabla tbody tr").filter(function () {
            $(this).toggle($(this).text().toLowerCase().indexOf(valor) > -1);
        });
        paginarTabla(); // Reiniciar paginación después de filtrar
    });

    // Filtrar por ciudad
    $("#select_ciudad").on("change", function () {
        let ciudad = $(this).val().toLowerCase();
        $("#tabla tbody tr").filter(function () {
            $(this).toggle(ciudad === "" || $(this).find("td:eq(4)").text().toLowerCase().indexOf(ciudad) > -1);
        });
        paginarTabla();
    });

    // Filtrar por curso
    $("#select_curso").on("change", function () {
        let curso = $(this).val().toLowerCase();
        $("#tabla tbody tr").filter(function () {
            $(this).toggle(curso === "" || $(this).find("td:eq(7)").text().toLowerCase().indexOf(curso) > -1);
        });
        paginarTabla();
    });

    // Paginación
    paginarTabla();
    
    
    $('#btn_pdf').on('click', function(){
        
        var arrayInscripciones = [];

        // Recorrer todas las filas de la tabla con un checkbox marcado
        $("#tabla input[type='checkbox']:checked").each(function() {
            // Obtener el ID de la fila correspondiente
            var idInscripcion = $(this).val();
            
            // Crear un objeto con los valores de esa fila
            var inscripcionData = {
                id: idInscripcion,
                tipo_formacion: $("#INS-" + idInscripcion + "-1").val(),
                turno_escolar: $("#INS-" + idInscripcion + "-3").val(),
                origen_alumno: $("#INS-" + idInscripcion + "-4").val(),
                nivel_academico: $("#INS-" + idInscripcion + "-5").val(),
                matricula: $("#INS-" + idInscripcion + "-6").val(),
                especialidad: $("#INS-" + idInscripcion + "-7").val(),
                nombre: $("#INS-" + idInscripcion + "-9").text(),
                apellidoP: $("#INS-" + idInscripcion + "-10").text(),
                apellidoM: $("#INS-" + idInscripcion + "-11").text(),
                genero: $("#INS-" + idInscripcion + "-12").val(),
                fecha_nacimiento: $("#INS-" + idInscripcion + "-14").val(),
                pais_nacimiento: $("#INS-" + idInscripcion + "-15").val(),
                estado_nacimiento: $("#INS-" + idInscripcion + "-16").val(),
                ciudad_nacimiento: $("#INS-" + idInscripcion + "-17").val(),
                calle: $("#INS-" + idInscripcion + "-19").val(),
                numero: $("#INS-" + idInscripcion + "-20").val(),
                colonia: $("#INS-" + idInscripcion + "-21").val(),
                ciudad: $("#INS-" + idInscripcion + "-22").text(),
                celular: $("#INS-" + idInscripcion + "-23").text(),
                correo: $("#INS-" + idInscripcion + "-25").text(),
                curso: $("#INS-" + idInscripcion + "-8").text(),
                trabaja: $("#INS-" + idInscripcion + "-26").val(),
                nombre_empresa: $("#INS-" + idInscripcion + "-27").val(),
                costo_inscripcion: $("#INS-" + idInscripcion + "-35").val(),
                costo_mensualidad: $("#INS-" + idInscripcion + "-36").val(),
                pago_unico: $("#INS-" + idInscripcion + "-37").val()
            };

            // Agregar el objeto al array de inscripciones seleccionadas
            arrayInscripciones.push(inscripcionData);
        });

       
    
        
        generarPDF(arrayInscripciones);        
    });




  $(document).on("submit", "#formCostos", function (event) {
    event.preventDefault(); // Evita que el formulario se envíe de forma tradicional

    let alumnoId = $("#alumnoId").val();
    let costoInscripcion = $("#costoInscripcion").val();
    let costoMensualidad = $("#costoMensualidad").val();
    let pagoUnico = $("#pagoUnico").val();

    // Verifica que los valores no estén vacíos
    if (!alumnoId || !costoInscripcion || !costoMensualidad || !pagoUnico) {
        console.error("Faltan datos por ingresar.");
        bootbox.alert("Por favor, completa todos los campos.");
        return;
    }

    console.log("Guardando valores desde la modal...");
    console.log("Alumno ID:", alumnoId);
    console.log("Costo Inscripción:", costoInscripcion);
    console.log("Costo Mensualidad:", costoMensualidad);
    console.log("Pago Único:", pagoUnico);

    // Enviar los datos al servidor
    $.ajax({
        url: "https://assets.utbusinesscenter.com/PHP/guardar_costos03.php",
        type: "POST",
        data: {
            alumnoId: alumnoId,
            costoInscripcion: costoInscripcion,
            costoMensualidad: costoMensualidad,
            pagoUnico: pagoUnico
        },
        dataType: "json",
        success: function (response) {
            console.log("Respuesta del servidor:", response);
            if (response.status === "success") {
                bootbox.alert("¡Costos actualizados correctamente!", function(){
                    $("#modalCostos").modal("hide"); // Cierra el modal
                    location.reload(); // 🔄 Recarga toda la página
                });
            } else {
                bootbox.alert("Error al guardar: " + response.message);
            }
        },
        error: function (xhr, status, error) {
            console.error("Error en la petición AJAX:", xhr.responseText);
            bootbox.alert("Error en la petición al servidor.");
        }
    });
});


    

    $(document).on("click", ".btn-costos", function () {
        let alumnoId = $(this).data("id");
        console.log("ID del alumno:", alumnoId);
    
        if (!alumnoId) {
            console.error("Error: No se encontró el ID del alumno.");
            return;
        }
    
        let inscripcion = $("#INS-" + alumnoId + "-35").val() || "";
        let mensualidad = $("#INS-" + alumnoId + "-36").val() || "";
        let pago = $("#INS-" + alumnoId + "-37").val() || "";
    
        console.log("Valores encontrados:");
        console.log("Costo Inscripción:", inscripcion);
        console.log("Costo Mensualidad:", mensualidad);
        console.log("Pago Único:", pago);
    
        // Asignar valores a los campos del modal
        $("#alumnoId").val(alumnoId);
        $("#costoInscripcion").val(inscripcion);
        $("#costoMensualidad").val(mensualidad);
        $("#pagoUnico").val(pago);
    
        // FORZAR QUE EL MODAL SE ABRA
        let modal = new bootstrap.Modal(document.getElementById('modalCostos'));
        modal.show();
    });
    

});



// Función para paginar la tabla
function paginarTabla() {
    let filasPorPagina = 10;
    let tabla = $("#tabla");
    let filas = tabla.find("tbody tr:visible"); // Solo las filas visibles después del filtro
    let totalPaginas = Math.ceil(filas.length / filasPorPagina);

    $("#paginacion").html(""); // Limpiar paginación anterior

    // Si hay más de una página, generar los botones de paginación
    if (totalPaginas > 1) {
        for (let i = 1; i <= totalPaginas; i++) {
            $("#paginacion").append(`<button class='btn btn-sm btn-secondary m-1 pag-btn' data-page='${i}'>${i}</button>`);
        }
    }

    // Mostrar solo las primeras filas
    filas.hide().slice(0, filasPorPagina).show();

    // Manejar evento de paginación
    $(".pag-btn").on("click", function () {
        let page = $(this).data("page") - 1;
        let start = page * filasPorPagina;
        let end = start + filasPorPagina;

        filas.hide().slice(start, end).show();
    });
}


function cargarInscripciones() {
    
    $.ajax({
        url: "/PHP/inscripciones_code.php", // URL del API PHP
        type: "POST",
        data: { funcion: "consultar" }, // Cambiado el valor de 'funcion' a 'consultar'
        dataType: "json", // Esperamos una respuesta en formato JSON
        error: function (xhr, status, error) {
            console.error("Error en la petición:", xhr.status, error);
            bootbox.alert("¡Error! La petición al servidor no se ejecutó correctamente.");
        },
        success: function (respuesta) {
            // Validar estructura de la respuesta
            if (respuesta.status === "success" && Array.isArray(respuesta.data)) {
                renderizarTabla(respuesta.data); // Pasar los datos para renderizar la tabla
            } else {
                const mensajeError = respuesta.message || "No se encontraron inscripciones.";
                bootbox.alert("¡Error! " + mensajeError);
            }
        }
    });
}


function renderizarTabla(inscripciones) {
    
    let tablaHTML = `
        <table id="tabla" class="table table-hover table-bordered" style="width:100%">
            <thead>
                <tr>
                    <th><i class="fas fa-check-square"></i></th>
                    <th>Nombre</th>
                    <th>Apellido Paterno</th>
                    <th>Apellido Materno</th>
                    <th>Ciudad</th>
                    <th>Celular</th>
                    <th>Correo</th>
                    <th>Curso</th>
                    <th><i class="fas fa-calendar-times"></i></th>
                </tr>
            </thead>
            <tbody id="tablaInscripciones">
                ${inscripciones
                    .map((inscripcion) => generarFila(inscripcion))
                    .join("")}
            </tbody>
        </table>
    `;

    $("#div_tabla").html(tablaHTML); // Inserta la tabla en el contenedor

    paginarTabla(); // 🟢 Aplicar la paginación desde el inicio
}


function generarFila(inscripcion) {
    const {
        id,
        tipo_formacion,
        turno_escolar,
        origen_alumno,
        nivel_academico,
        matricula,
        especialidad,
        curso,
        nombre,
        apellidoP,
        apellidoM,
        genero,
        fecha_nacimiento,
        pais_nacimiento,
        estado_nacimiento,
        ciudad_nacimiento,
        calle,
        numero,
        colonia,
        ciudad,
        celular,
        correo,
        trabaja,
        nombre_empresa,
        costo_inscripcion,
        costo_mensualidad,
        pago_unico
    } = inscripcion;

    return `
        <tr id="INS${id}" data-id="${id}">
            <td><center><input type="checkbox" name="seleccion_${id}" value="${id}"></center></td>
            <input type="hidden" id="INS-${id}-1" value="${tipo_formacion}">
            <input type="hidden" id="INS-${id}-2" value="${id}">
            <input type="hidden" id="INS-${id}-3" value="${turno_escolar}">
            <input type="hidden" id="INS-${id}-4" value="${origen_alumno}">
            <input type="hidden" id="INS-${id}-5" value="${nivel_academico}">
            <input type="hidden" id="INS-${id}-6" value="${matricula}">
            <input type="hidden" id="INS-${id}-7" value="${especialidad}">
            <td id="INS-${id}-9"><center>${nombre}</center></td>
            <td id="INS-${id}-10"><center>${apellidoP}</center></td>
            <td id="INS-${id}-11"><center>${apellidoM}</center></td>
            <input type="hidden" id="INS-${id}-12" value="${genero}">
            <input type="hidden" id="INS-${id}-14" value="${fecha_nacimiento}">
            <input type="hidden" id="INS-${id}-15" value="${pais_nacimiento}">
            <input type="hidden" id="INS-${id}-16" value="${estado_nacimiento}">
            <input type="hidden" id="INS-${id}-17" value="${ciudad_nacimiento}">
            <input type="hidden" id="INS-${id}-19" value="${calle}">
            <input type="hidden" id="INS-${id}-20" value="${numero}">
            <input type="hidden" id="INS-${id}-21" value="${colonia}">
            <td id="INS-${id}-22"><center>${ciudad}</center></td>
            <td id="INS-${id}-23"><center>${celular}</center></td>
            <td id="INS-${id}-25"><center>${correo}</center></td>
            <td id="INS-${id}-8"><center>${curso}</center></td>
            <input type="hidden" id="INS-${id}-26" value="${trabaja}">
            <input type="hidden" id="INS-${id}-27" value="${nombre_empresa}">
            <input type="hidden" id="INS-${id}-35" value="${costo_inscripcion}">
            <input type="hidden" id="INS-${id}-36" value="${costo_mensualidad}">
            <input type="hidden" id="INS-${id}-37" value="${pago_unico}">

            <td id="INS-${id}-9">
    <center>
        <button type="button" class="btn btn-info btn-costos" data-id="${id}">
            <i class="fa-solid fa-hand-holding-dollar fa-2x" style="color: white;"></i>
        </button>
        <button type="button" class="btn btn-danger">
            <i class="fa-solid fa-trash fa-2x" style="color: white;"></i>
        </button>
    </center>
</td>

            
        </tr>
    `;
}

function generarPDF(arrayInscripciones) {
    // Verificar que el array no esté vacío
    if (!Array.isArray(arrayInscripciones) || arrayInscripciones.length === 0) {
        bootbox.alert("¡Error! No hay datos seleccionados para generar el PDF.");
        return;
    }

    // Convertimos el array a JSON
    var arrayJson = JSON.stringify(arrayInscripciones);

    // Realizamos la petición AJAX usando fetch
    $.ajax({
        url: "/PHP/generarPDF.php", // URL del script PHP
        type: "POST",
        data: { funcion: "generarPDF", datos: arrayJson },
        xhrFields: {
            responseType: 'blob', // Recibir el archivo como Blob
        },
        beforeSend: function () {
            console.log("Enviando datos al servidor...");
        },
        error: function (xhr, status, error) {
            console.error("Error en la petición:", xhr.status, error);
            bootbox.alert("¡Error! La petición al servidor no se ejecutó correctamente.");
        },
        success: function (blob, status, xhr) {
            // Obtener el nombre del archivo del encabezado Content-Disposition
            const disposition = xhr.getResponseHeader('Content-Disposition');
            let filename = 'archivo.zip'; // Nombre predeterminado
            if (disposition && disposition.indexOf('attachment') !== -1) {
                const matches = /filename[^;=\n]*=((['"]).*?\2|[^;\n]*)/.exec(disposition);
                if (matches && matches[1]) {
                    filename = matches[1].replace(/['"]/g, ''); // Eliminar comillas
                }
            }

            // Crear un enlace temporal para descargar el archivo
            const url = window.URL.createObjectURL(blob);
            const a = document.createElement('a');
            a.style.display = 'none';
            a.href = url;
            a.download = filename; // Usar el nombre del archivo obtenido
            document.body.appendChild(a);
            a.click();
            document.body.removeChild(a);
            window.URL.revokeObjectURL(url); // Limpiar la URL generada
            console.log("Archivo generado correctamente y descargado.");
        },
        complete: function () {
            console.log("Petición AJAX completada.");
        },
    });
}

function cargarCiudades(){
    
    $.ajax({
        url: "/PHP/inscripciones_code.php", // URL del script PHP
        type: "POST",
        data: { funcion: "cargarCiudades" }, // Datos enviados al servidor
        dataType: 'json', // Esperamos una respuesta en formato JSON
        beforeSend: function () {
            console.log("Enviando datos al servidor...");
        },
        error: function (xhr, status, error) {
            console.error("Error en la petición:", xhr.status, error);
            console.error("Respuesta del servidor:", xhr.responseText);
            bootbox.alert("¡Error! La petición al servidor no se ejecutó correctamente.");
        },
        success: function (response, status, xhr) {
            // 'response' es el JSON recibido del servidor
            if (response.status === 'success') {
                //console.log("Ciudades cargadas correctamente:", response.data);
                //Recorrer el array de ciudades y añadirlas a un select
                const ciudades = response.data; // Suponiendo que el JSON contiene un array 'data' con las ciudades
                ciudades.forEach(ciudad => {
                    $('#select_ciudad').append(new Option(ciudad.ciudad, ciudad.ciudad));
                });
            } else {
                bootbox.alert("¡Error al cargar las ciudades!");
            }
        },
        complete: function () {
            console.log("Petición AJAX completada.");
        },
    });

}

function cargarCursos(){
    
    $.ajax({
        url: "/PHP/inscripciones_code.php", // URL del script PHP
        type: "POST",
        data: { funcion: "cargarCursos" }, // Datos enviados al servidor
        dataType: 'json', // Esperamos una respuesta en formato JSON
        beforeSend: function () {
            console.log("Enviando datos al servidor...");
        },
        error: function (xhr, status, error) {
            console.error("Error en la petición:", xhr.status, error);
            console.error("Respuesta del servidor:", xhr.responseText);
            bootbox.alert("¡Error! La petición al servidor no se ejecutó correctamente.");
        },
        success: function (response, status, xhr) {
            if (response.status === 'success') {
                //console.log("Cursos cargadas correctamente:", response.data);
                //Recorrer el array de ciudades y añadirlas a un select
                const cursos = response.data; // Suponiendo que el JSON contiene un array 'data' con las ciudades
                cursos.forEach(curso => {
                    $('#select_curso').append(new Option(curso.nombre, curso.nombre));
                });
            } else {
                bootbox.alert("¡Error al cargar los cursos!");
            }
        },
        complete: function () {
            console.log("Petición AJAX completada.");
        },
    });

}


