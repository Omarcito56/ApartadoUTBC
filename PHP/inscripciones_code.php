<?php
    header('Content-Type: application/json; charset=utf-8');

    error_reporting(E_ALL);
    ini_set('display_errors', 1);
    
    try {
        // Validar que se reciba una función válida
        if (!isset($_POST['funcion'])) {
            echo json_encode([
                'status' => 'error',
                'message' => 'Función no especificada.',
            ]);
            exit;
        }
    
        // Incluir archivo para abrir conexión
        require("ABRIR_CON.php");
    
        // Verificar que la conexión esté establecida
        if (!$conexion || $conexion->connect_error) {
            throw new Exception('Error de conexión a la base de datos.');
        }
    
        switch($_POST['funcion']){
            case 'consultar':
                cargarInscripciones($conexion);
            break;
            case 'cargarCiudades':
                cargarCiudades($conexion);
            break;
            case 'cargarCursos':
                cargarCursos($conexion);
            break;
        }
    
        
    } catch (Exception $e) {
        // Manejo de errores
        echo json_encode([
            'status' => 'error',
            'message' => 'Error en el servidor: ' . $e->getMessage(),
        ]);
        exit;
    }
    
    function cargarInscripciones($conexion)
    {
        try {
            // Ejecutar la consulta
            $stmt = $conexion->prepare('SELECT * FROM tbl_inscripciones');
            $stmt->execute();
            $result = $stmt->get_result();
    
            // Verificar si hay resultados
            if ($result->num_rows === 0) {
                echo json_encode([
                    'status' => 'error',
                    'message' => 'No se encontraron inscripciones.',
                ]);
                return;
            }
    
            // Incluir archivo para cerrar conexión
            require("CERRAR_CON.php");
            
            // Procesar los resultados
            $inscripciones = [];
            while ($row = $result->fetch_assoc()) {
                $inscripciones[] = [
                    'id' => $row['Id'],
                    'tipo_formacion' => $row['Tipo_Formacion'],
                    'turno_escolar' => $row['Turno_Escolar'],
                    'origen_alumno' => $row['Origen_Alumno'],
                    'nivel_academico' => $row['Nivel_Academico'],
                    'matricula' => $row['Matricula'],
                    'especialidad' => $row['Especialidad'],
                    'curso' => $row['Curso'],
                    'nombre' => $row['Nombre'],
                    'apellidoP' => $row['Apellido_Paterno'],
                    'apellidoM' => $row['Apellido_Materno'],
                    'genero' => $row['Genero'],
                    'fecha_nacimiento' => $row['Fecha_Nacimiento'],
                    'pais_nacimiento' => $row['Pais_Nacimiento'],
                    'estado_nacimiento' => $row['Estado_Nacimiento'],
                    'ciudad_nacimiento' => $row['Ciudad_Nacimiento'],
                    'calle' => $row['Calle'],
                    'numero' => $row['Numero'],
                    'colonia' => $row['Colonia'],
                    'ciudad' => $row['Ciudad'],
                    'celular' => $row['Celular'],
                    'correo' => $row['Correo'],
                    'trabaja' => $row['Trabaja'],
                    'nombre_empresa' => $row['Nombre_Empresa'],
                    'costo_inscripcion' => $row['Costo_Inscripcion'],
                    'costo_mensualidad' => $row['Costo_Mensualidad'],
                    'pago_unico' => $row['Pago_Unico']
                ];
            }
    
            // Respuesta exitosa
            echo json_encode([
                'status' => 'success',
                'data' => $inscripciones,
            ]);
        } catch (Exception $e) {
            // Manejo de errores en la consulta
            echo json_encode([
                'status' => 'error',
                'message' => 'Error al cargar inscripciones: ' . $e->getMessage(),
            ]);
        }
    }
    
    function cargarCiudades($conexion){
        try {
            // Verifica que la conexión esté disponible (si es necesario)
            if (!$conexion) {
                echo json_encode([
                    'status' => 'error',
                    'message' => 'Error de conexión a la base de datos.',
                ]);
                return;
            }
            
            // Preparar la consulta
            $stmt = $conexion->prepare('SELECT DISTINCT Ciudad FROM tbl_inscripciones');
            if (!$stmt) {
                echo json_encode([
                    'status' => 'error',
                    'message' => 'Error al preparar la consulta.',
                ]);
                return;
            }
    
            // Ejecutar la consulta
            if (!$stmt->execute()) {
                echo json_encode([
                    'status' => 'error',
                    'message' => 'Error al ejecutar la consulta.',
                ]);
                return;
            }
    
            $result = $stmt->get_result();
    
            // Verificar si hay resultados
            if ($result->num_rows === 0) {
                echo json_encode([
                    'status' => 'error',
                    'message' => 'No se encontraron las ciudades.',
                ]);
                return;
            }
    
            // Procesar los resultados
            $ciudades = [];
            while ($row = $result->fetch_assoc()) {
                $ciudades[] = [
                    'ciudad' => $row['Ciudad']
                ];
            }
    
            // Cerrar la consulta
            $stmt->close();
            
            // Cerrar la conexión (asegurate de que este archivo exista)
            require("CERRAR_CON.php");
    
            // Codificar la respuesta como JSON
            echo json_encode([
                'status' => 'success',
                'data' => $ciudades,
            ]);
    
        } catch (Exception $e) {
            // Manejo de errores
            echo json_encode([
                'status' => 'error',
                'message' => 'Error al cargar las ciudades: ' . $e->getMessage(),
            ]);
        }
    }

    function cargarCursos($conexion){
        try {
            // Verifica que la conexión esté disponible (si es necesario)
            if (!$conexion) {
                echo json_encode([
                    'status' => 'error',
                    'message' => 'Error de conexión a la base de datos.',
                ]);
                return;
            }
            
            // Preparar la consulta
            $stmt = $conexion->prepare('SELECT Nombre FROM tbl_cursos');
            if (!$stmt) {
                echo json_encode([
                    'status' => 'error',
                    'message' => 'Error al preparar la consulta.',
                ]);
                return;
            }
    
            // Ejecutar la consulta
            if (!$stmt->execute()) {
                echo json_encode([
                    'status' => 'error',
                    'message' => 'Error al ejecutar la consulta.',
                ]);
                return;
            }
    
            $result = $stmt->get_result();
    
            // Verificar si hay resultados
            if ($result->num_rows === 0) {
                echo json_encode([
                    'status' => 'error',
                    'message' => 'No se encontraron las ciudades.',
                ]);
                return;
            }
    
            // Procesar los resultados
            $cursos = [];
            while ($row = $result->fetch_assoc()) {
                $cursos[] = [
                    'nombre' => $row['Nombre']
                ];
            }
    
            // Cerrar la consulta
            $stmt->close();
            
            // Cerrar la conexión (asegurate de que este archivo exista)
            require("CERRAR_CON.php");
    
            // Codificar la respuesta como JSON
            echo json_encode([
                'status' => 'success',
                'data' => $cursos,
            ]);
    
        } catch (Exception $e) {
            // Manejo de errores
            echo json_encode([
                'status' => 'error',
                'message' => 'Error al cargar las ciudades: ' . $e->getMessage(),
            ]);
        }
    }
    
?>
