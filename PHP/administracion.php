<?php
    header("Access-Control-Allow-Origin: *");

    $funcion = $_POST["funcion"];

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
	
	function reporteVentasMes(){
	    
	    require("ABRIR_CON.php");
    	
    	// Construir la consulta para imprimirla
        //$query = 'SELECT curso, COUNT(*) AS "conteo" FROM tbl_pagos_bc WHERE fecha_registro LIKE "%2024-10%" GROUP BY curso ORDER BY conteo DESC LIMIT 1;';
    
        // Imprimir la consulta
        //echo "Consulta SQL: $query<br>"; // Mostrar la consulta
        
        //Obtiene el año y mes actual para el filtro
        $filtro = '%' . date('Y') . '-' . date('m') . '%';

        // Uso de consulta preparada para evitar inyecciones SQL
        $stmt = $conexion->prepare('SELECT SUM(monto) AS "ventas" FROM tbl_pagos_bc WHERE fecha_registro LIKE ?');
        $stmt->bind_param("s", $filtro); // 'ss' indica dos strings
        $stmt->execute();
        $result = $stmt->get_result();
        $res = $result->fetch_assoc();
        
        $ventas = $res["ventas"];
    
        if (!$res) {
            //"!Atención¡ Consulta no posible."
            echo 'error';
        } else {
    
            echo $ventas; // Indica éxito
        }
    
        // Cerrar la consulta y conexión
        $stmt->close();
        require("CERRAR_CON.php");
	    
	}
	
    function reporteCursoMasVendidoMes(){
	    
	    require("ABRIR_CON.php");
        
        //Obtiene el año y mes actual para el filtro
        $filtro = '%' . date('Y') . '-' . date('m') . '%';

        // Uso de consulta preparada para evitar inyecciones SQL
        $stmt = $conexion->prepare('SELECT curso, COUNT(*) AS "conteo" FROM tbl_pagos_bc WHERE fecha_registro LIKE ? GROUP BY curso ORDER BY conteo DESC LIMIT 1');
        $stmt->bind_param("s", $filtro); // 'ss' indica dos strings
        $stmt->execute();
        $result = $stmt->get_result();
        $res = $result->fetch_assoc();
        
        $curso = $res["curso"];
        
        //Consulta de informacion de curso a la API de LearnWorlds
        $curl = curl_init();

        curl_setopt_array($curl, [
            CURLOPT_URL => "https://www.academy.utbusinesscenter.com/admin/api/v2/courses/" . $curso,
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
            //echo "cURL Error #:" . $err;
            echo '0';
        } else {

            $objeto_response = json_decode($response);

            $titulo_curso = $objeto_response->title;
        }
    
        if (!$res) {
            //"!Atención¡ Consulta no posible."
            echo '0';
        } else {
    
            echo $titulo_curso; // Indica éxito
        }
    
        // Cerrar la consulta y conexión
        $stmt->close();
        require("CERRAR_CON.php");
	    
	}
?>