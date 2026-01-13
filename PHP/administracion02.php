<?php

    error_reporting(E_ALL);
    ini_set('display_errors', 1);

    header("Access-Control-Allow-Origin: *");

    $funcion = isset($_POST["funcion"]) ? $_POST["funcion"] : null;

    if (!$funcion) {
        die("No se recibió ninguna función.");
    }

    switch($funcion){
        
        case 'reporteEstudiantes':
			reporteEstudiantes();
		break;
		case 'reporteCursos':
			reporteCursos();
		break;
		case 'reporteProstectos':
			reporteProstectos();
		break;
		case 'reporteVentasMes':
			reporteVentasMes();
		break;
		case 'reporteCursoMasVendidoMes':
			reporteCursoMasVendidoMes();
		break;
		
		case 'reporteVentasAnio':
        reporteVentasAnio();
        break;

		
	}
	
	function reporteEstudiantes(){
	    
	    $curl = curl_init();

        curl_setopt_array($curl, [
            CURLOPT_URL => "https://www.academy.utbusinesscenter.com/admin/api/v2/users?role=user",
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING => "",
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_TIMEOUT => 30,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => "GET",
            CURLOPT_HTTPHEADER => [
                "Accept: application/json",
                "Authorization: Bearer swBhSqzfgK37x68oE86kZjn72JxZR33VpjtdfKFT",
                "Content-Type: application/json",
                "Lw-Client: 65e8b7aaf247a88e59076795"
            ],
        ]);
        
        $response = curl_exec($curl);
        $err = curl_error($curl);
        
        curl_close($curl);
        
        if ($err) {
            echo "cURL Error #:" . $err;
        } else {

            //decodificamos respuesta Json a un array
            $miArray = json_decode($response, true);
            //echo "prueba: " . print_r($miArray);
            
            // Verificar si la decodificación fue exitosa y el JSON contiene un array
            if (is_array($miArray)) {
                
                // Contar el número de registros en el array
                //$totalRegistros = count($miArray['data']);
                $totalRegistros = 0;
                
                //Obtenemos el total de paginas de registros
                $totalPaginas = $miArray['meta']['totalPages'];
                
                //verifica si hay mas de 1 pagina de registros en la base de datos
                if($totalPaginas>1){
                    
                    for($x=1;$x<=$totalPaginas;$x++){
                        
                       $curl = curl_init();

                        curl_setopt_array($curl, [
                            CURLOPT_URL => "https://www.academy.utbusinesscenter.com/admin/api/v2/users?role=user&page=" . $x,
                            CURLOPT_RETURNTRANSFER => true,
                            CURLOPT_ENCODING => "",
                            CURLOPT_MAXREDIRS => 10,
                            CURLOPT_TIMEOUT => 30,
                            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
                            CURLOPT_CUSTOMREQUEST => "GET",
                            CURLOPT_HTTPHEADER => [
                                "Accept: application/json",
                                "Authorization: Bearer swBhSqzfgK37x68oE86kZjn72JxZR33VpjtdfKFT",
                                "Content-Type: application/json",
                                "Lw-Client: 65e8b7aaf247a88e59076795"
                            ],
                        ]);
                        
                        $response2 = curl_exec($curl);
                        $err2 = curl_error($curl);
                        
                        curl_close($curl);
                        
                        if ($err) {
                            echo "cURL Error #:" . $err;
                        } else { 
                        
                            //decodificamos respuesta Json a un array
                            $miArray2 = json_decode($response2, true);
                            
                            // Contar el número de registros en el array
                            $totalRegistros2 = count($miArray2['data']);
                            $totalRegistros += $totalRegistros2;
                            
                            //echo "\nVuelta : " . $x . "; Conteo: " . $totalRegistros2 . "\n";
                        }
                
                    }
                }
                else{
                    $totalRegistros = count($miArray['data']);
                }
                
                echo $totalRegistros;
                
            } else {
                echo "El JSON no contiene un array o hubo un error en la decodificación.";
            }
        }
	}
	
	function reporteCursos(){
	    
	    $curl = curl_init();

        curl_setopt_array($curl, [
            CURLOPT_URL => "https://www.academy.utbusinesscenter.com/admin/api/v2/courses",
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING => "",
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_TIMEOUT => 30,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => "GET",
            CURLOPT_HTTPHEADER => [
                "Accept: application/json",
                "Authorization: Bearer swBhSqzfgK37x68oE86kZjn72JxZR33VpjtdfKFT",
                "Content-Type: application/json",
                "Lw-Client: 65e8b7aaf247a88e59076795"
            ],
        ]);
        
        $response = curl_exec($curl);
        $err = curl_error($curl);
        
        curl_close($curl);
        
        if ($err) {
            echo "cURL Error #:" . $err;
        } else {
            
            //decodificamos respuesta Json a un array
            $miArray = json_decode($response, true);
            //echo "prueba: " . print_r($miArray);
            
            // Verificar si la decodificación fue exitosa y el JSON contiene un array
            if (is_array($miArray)) {
                
                // Contar el número de registros en el array
                //$totalRegistros = count($miArray['data']);
                $totalRegistros = 0;
                
                //Obtenemos el total de paginas de registros
                $totalPaginas = $miArray['meta']['totalPages'];
                
                //verifica si hay mas de 1 pagina de registros en la base de datos
                if($totalPaginas>1){
                    
                    for($x=1;$x<=$totalPaginas;$x++){
                        
                       $curl = curl_init();

                        curl_setopt_array($curl, [
                            CURLOPT_URL => "https://www.academy.utbusinesscenter.com/admin/api/v2/courses?page=" . $x,
                            CURLOPT_RETURNTRANSFER => true,
                            CURLOPT_ENCODING => "",
                            CURLOPT_MAXREDIRS => 10,
                            CURLOPT_TIMEOUT => 30,
                            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
                            CURLOPT_CUSTOMREQUEST => "GET",
                            CURLOPT_HTTPHEADER => [
                                "Accept: application/json",
                                "Authorization: Bearer swBhSqzfgK37x68oE86kZjn72JxZR33VpjtdfKFT",
                                "Content-Type: application/json",
                                "Lw-Client: 65e8b7aaf247a88e59076795"
                            ],
                        ]);
                        
                        $response2 = curl_exec($curl);
                        $err2 = curl_error($curl);
                        
                        curl_close($curl);
                        
                        if ($err) {
                            echo "cURL Error #:" . $err;
                        } else { 
                        
                            //decodificamos respuesta Json a un array
                            $miArray2 = json_decode($response2, true);
                            
                            // Contar el número de registros en el array
                            $totalRegistros2 = count($miArray2['data']);
                            $totalRegistros += $totalRegistros2;
                            
                            //echo "\nVuelta : " . $x . "; Conteo: " . $totalRegistros2 . "\n";
                        }
                
                    }
                }
                else{
                    $totalRegistros = count($miArray['data']);
                }
                
                echo $totalRegistros;
                
            } else {
                echo "El JSON no contiene un array o hubo un error en la decodificación.";
            }
        }
	}
	
	function reporteProstectos(){
	    
	    require("ABRIR_CON.php");
    	
    	// Construir la consulta para imprimirla
        //$query = 'SELECT curso, COUNT(*) AS "conteo" FROM tbl_pagos_bc WHERE fecha_registro LIKE "%2024-10%" GROUP BY curso ORDER BY conteo DESC LIMIT 1;';
    
        // Imprimir la consulta
        //echo "Consulta SQL: $query<br>"; // Mostrar la consulta
        
        $campo = "Id";

        // Uso de consulta preparada para evitar inyecciones SQL
        $stmt = $conexion->prepare('SELECT COUNT(?) as "Prospectos" FROM tbl_prospectos');
        $stmt->bind_param("s", $campo); // 'ss' indica dos strings
        $stmt->execute();
        $result = $stmt->get_result();
        $res = $result->fetch_assoc();
        
        $prospectos = $res["Prospectos"];
    
        if (!$res) {
            //"!Atención¡ Consulta no posible."
            echo 'error';
        } else {
    
            echo $prospectos; // Indica éxito
        }
    
        // Cerrar la consulta y conexión
        $stmt->close();
        require("CERRAR_CON.php");
	    
	}
	
	function reporteVentasMes() {
    require("ABRIR_CON.php");

    // Obtener el primer y último día del mes actual
    $fecha_inicio = date('Y-m-01 00:00:00');
    $fecha_fin = date('Y-m-t 23:59:59');

    // Consulta SQL ajustada con filtro de estado APROBADA
    $stmt = $conexion->prepare('
        SELECT SUM(monto) AS total_ventas 
        FROM tbl_pagos_bc 
        WHERE STR_TO_DATE(fecha_registro, "%d/%m/%Y %H:%i:%s") 
        BETWEEN ? AND ? 
        AND Respuesta_Mensaje = "APROBADA"
    ');

    $stmt->bind_param("ss", $fecha_inicio, $fecha_fin);
    $stmt->execute();
    $result = $stmt->get_result();
    $res = $result->fetch_assoc();

    $ventas = $res["total_ventas"] ?? 0; // Evita valores nulos

    echo number_format($ventas, 2); // Formatear con 2 decimales

    $stmt->close();
    require("CERRAR_CON.php");
}





    
    function reporteCursoMasVendidoMes(){
    require("ABRIR_CON.php");

    // Fechas filtradas por mes actual
    $fecha_inicio = date('Y-m-01 00:00:00');
    $fecha_fin = date('Y-m-t 23:59:59');

    $stmt = $conexion->prepare('
        SELECT curso, COUNT(*) AS conteo 
        FROM tbl_pagos_bc 
        WHERE STR_TO_DATE(fecha_registro, "%d/%m/%Y %H:%i:%s") 
        BETWEEN ? AND ?
        AND Respuesta_Mensaje = "APROBADA"
        GROUP BY curso 
        ORDER BY conteo DESC 
        LIMIT 1
    ');

    $stmt->bind_param("ss", $fecha_inicio, $fecha_fin);
    $stmt->execute();
    $result = $stmt->get_result();
    $res = $result->fetch_assoc();

    if (!$res) {
        echo "No disponible";
        return;
    }

    $curso = $res["curso"];
    $ventas = $res["conteo"];

    // Obtener nombre del curso desde LearnWorlds
    $curl = curl_init();
    curl_setopt_array($curl, [
        CURLOPT_URL => "https://www.academy.utbusinesscenter.com/admin/api/v2/courses/" . $curso,
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_HTTPHEADER => [
            "Accept: application/json",
            "Authorization: Bearer swBhSqzfgK37x68oE86kZjn72JxZR33VpjtdfKFT",
            "Content-Type: application/json",
            "Lw-Client: 65e8b7aaf247a88e59076795"
        ],
    ]);

    $response = curl_exec($curl);
    $err = curl_error($curl);
    curl_close($curl);

    if ($err) {
        echo "Error al obtener curso";
        return;
    }

    $objeto_response = json_decode($response);
    $titulo = $objeto_response->title ?? "Curso no encontrado";

    echo "$titulo ($ventas ventas)";

    $stmt->close();
    require("CERRAR_CON.php");
}

function reporteVentasAnio() {
    require("ABRIR_CON.php");

    // Rango de fechas para el año actual
    $fecha_inicio = date('Y-01-01 00:00:00');
    $fecha_fin = date('Y-12-31 23:59:59');

    // Consulta para sumar solo los pagos APROBADOS
    $stmt = $conexion->prepare('
        SELECT SUM(monto) AS total_ventas 
        FROM tbl_pagos_bc 
        WHERE STR_TO_DATE(fecha_registro, "%d/%m/%Y %H:%i:%s") 
        BETWEEN ? AND ? 
        AND Respuesta_Mensaje = "APROBADA"
    ');

    $stmt->bind_param("ss", $fecha_inicio, $fecha_fin);
    $stmt->execute();
    $result = $stmt->get_result();
    $res = $result->fetch_assoc();

    $ventas = $res["total_ventas"] ?? 0;

    echo number_format($ventas, 2);

    $stmt->close();
    require("CERRAR_CON.php");
}





    
?>