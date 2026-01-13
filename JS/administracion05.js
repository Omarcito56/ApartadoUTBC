$(document).ready(function(){
    
    reporteEstudiantes();
    reporteCursos();
    reporteProstectos();
    reporteCursoMasVendidoMes();
    reporteVentasMes();
    reporteVentasAnio();

});

function reporteEstudiantes(){
 
    $.ajax({
        url: "/PHP/administracion.php", 
        type: "POST",
        data: { funcion: "reporteEstudiantes"},
        dataType: "text",
        error: function(xhr, status, error) {
            console.log("Error en la petición:", xhr.status, error);
            bootbox.alert("¡Error! Petición al servidor no se ejecutó correctamente.");
        },
        success: function(respuesta) {
            //console.log("Respuesta del servidor:", respuesta); // Log para depuración

            if (respuesta.trim() !== "error") { // Comparar como string limpio
                $('#lbl_estudiantes').html(respuesta);
            } else {
                bootbox.alert("¡Error! Cosnulta de estudiantes registrados no se procesó.");
            }
        }
    });
    
}

function reporteCursos(){
    
    console.log("📌 Archivo JS 1 cargado correctamente");

 
    $.ajax({
        url: "/PHP/administracion.php", 
        type: "POST",
        data: { funcion: "reporteCursos"},
        dataType: "text",
        error: function(xhr, status, error) {
            console.error("Error en la petición:", xhr.status, error);
            bootbox.alert("¡Error! Petición al servidor no se ejecutó correctamente.");
        },
        success: function(respuesta) {
            //console.log("Respuesta del servidor:", respuesta); // Log para depuración

            if (respuesta.trim() !== "error") { // Comparar como string limpio
                $('#lbl_cursos').html(respuesta);
            } else {
                bootbox.alert("¡Error! Cosnulta de cursos registrados no se procesó.");
            }
        }
    });
    
}

function reporteProstectos(){
 
    $.ajax({
        url: "/PHP/administracion.php", 
        type: "POST",
        data: { funcion: "reporteProstectos"},
        dataType: "text",
        error: function(xhr, status, error) {
            console.error("Error en la petición:", xhr.status, error);
            bootbox.alert("¡Error! Petición al servidor no se ejecutó correctamente.");
        },
        success: function(respuesta) {
            //console.log("Respuesta del servidor:", respuesta); // Log para depuración

            if (respuesta.trim() !== "error") { // Comparar como string limpio
                $('#lbl_prospectos').html(respuesta);
            } else {
                bootbox.alert("¡Error! Cosnulta de ventas mensuales se procesó.");
            }
        }
    });
    
}

// function reporteVentasMes(){
 
//     $.ajax({
//         url: "/PHP/administracion.php", 
//         type: "POST",
//         data: { funcion: "reporteVentasMes"},
//         dataType: "text",
//         error: function(xhr, status, error) {
//             console.error("Error en la petición:", xhr.status, error);
//             bootbox.alert("¡Error! Petición al servidor no se ejecutó correctamente.");
//         },
//         success: function(respuesta) {
//             //console.log("Respuesta del servidor:", respuesta); // Log para depuración

//             if (respuesta.trim() !== "error") { // Comparar como string limpio
//                 $('#lbl_ventas').html("$" + respuesta);
//             } else {
//                 bootbox.alert("¡Error! Cosnulta de ventas mensuales se procesó.");
//             }
//         }
//     });
    
// }

// function reporteCursoMasVendidoMes(){
 
//     $.ajax({
//         url: "/PHP/administracion.php", 
//         type: "POST",
//         data: { funcion: "reporteCursoMasVendidoMes"},
//         dataType: "text",
//         error: function(xhr, status, error) {
//             console.error("Error en la petición:", xhr.status, error);
//             bootbox.alert("¡Error! Petición al servidor no se ejecutó correctamente.");
//         },
//         success: function(respuesta) {
//             //console.log("Respuesta del servidor:", respuesta); // Log para depuración

//             if (respuesta.trim() !== "0") { // Comparar como string limpio
//                 $('#cursoMasVendido').html(respuesta);
//             } else {
//                 bootbox.alert("¡Error! Cosnulta de curso más vendido no se proceso.");
//             }
//         }
//     });
    
// }

function reporteVentasMes(){
    
    console.log("📌 Archivo JS 2 cargado correctamente");

    console.log("✅ Función reporteVentasMes ejecutándose...");

    $.ajax({
        url: "/PHP/administracion02.php",
        type: "POST",
        data: { funcion: "reporteVentasMes" },
        dataType: "text",
        success: function(respuesta) {
            console.log("📌 Respuesta recibida del servidor:", respuesta);
            
            // Reemplaza comas por nada para parseFloat
            let monto = parseFloat(respuesta.trim().replace(/,/g, ''));
            if (!isNaN(monto)) {
                $('#lbl_ventas').html("$" + monto.toFixed(2));
            } else {
                console.error("❌ Error: la respuesta no es un número válido:", respuesta);
                $('#lbl_ventas').html("$0.00");
            }
        },
        error: function(xhr, status, error) {
            console.error("❌ Error en la petición AJAX:", error);
        }
    });
}

function reporteVentasAnio() {
    $.ajax({
        url: "/PHP/administracion02.php",
        type: "POST",
        data: { funcion: "reporteVentasAnio" },
        dataType: "text",
        success: function(respuesta) {
            let monto = parseFloat(respuesta.trim().replace(/,/g, ''));

            if (!isNaN(monto)) {
                $('#lbl_ventas_anuales').html("$" + monto.toFixed(2));
            } else {
                $('#lbl_ventas_anuales').html("$0.00");
            }
        },
        error: function(xhr, status, error) {
            console.error("❌ Error al obtener ventas del año:", error);
        }
    });
}



function reporteCursoMasVendidoMes(){
    $.ajax({
        url: "/PHP/administracion02.php", 
        type: "POST",
        data: { funcion: "reporteCursoMasVendidoMes"},
        dataType: "text",
        success: function(respuesta) {
            if (respuesta.trim() !== "0" && respuesta.trim() !== "") {
                $('#cursoMasVendido').html(respuesta);
            } else {
                $('#cursoMasVendido').html("No disponible");
            }
        }
    });
}
