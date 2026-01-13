<?php
    if (headers_sent()) {
        die("Error: Ya se enviaron encabezados antes de este punto.");
    }

    require_once('fpdf182/fpdf.php');
    require_once('fpdi-2.0.0/src/autoload.php');
    
    use setasign\Fpdi\Fpdi;
    
    // Ruta donde se guardarán temporalmente los PDFs
    $tempDir = __DIR__ . '/temp_pdfs/';
    if (!is_dir($tempDir)) {
        mkdir($tempDir, 0777, true); // Crear el directorio si no existe
    }
    
    // Obtener los datos del POST
    $json = $_POST['datos'] ?? '{}';
    $inscripciones = json_decode($json, true);
    
    $pdfFiles = [];
    $contador = 1;

    foreach ($inscripciones as $index => $inscripcion) {
        // Crear un nuevo objeto FPDI
        $pdf = new FPDI();
        $pdf->AddPage();
    
        // Ruta de la plantilla PDF
        $templatePath = '/home/utbusinesscenter/assets.utbusinesscenter.com/MEDIA/FICHA_DE_INSCRIPCION.pdf';
        if (!file_exists($templatePath)) {
            die('La plantilla no se encuentra en: ' . $templatePath);
        }
    
        // Configurar la plantilla como fuente
        $pdf->setSourceFile($templatePath);
        $templateIndex = $pdf->importPage(1);
        $pdf->useTemplate($templateIndex);
    
        // Configurar el texto
        $pdf->SetFont('Arial', 'B', 12);
        $pdf->SetTextColor(0, 0, 0);
        switch($inscripcion['tipo_formacion']){
            case 'Taller':
                $pdf->SetXY(17.5, 67.5); // Ajusta las coordenadas según sea necesario
                $pdf->Cell(100, 10, 'x');
            break;
            case 'Curso':
                $pdf->SetXY(17.5, 62); // Ajusta las coordenadas según sea necesario
                $pdf->Cell(100, 10, 'x');
            break;
            case 'Diplomado':
                $pdf->SetXY(17.5, 74); // Ajusta las coordenadas según sea necesario
                $pdf->Cell(100, 10, 'x');
            break;
        }
        
        switch($inscripcion['turno_escolar']){
            case 'Sabatino':
                $pdf->SetXY(65.5, 62); // Ajusta las coordenadas según sea necesario
                $pdf->Cell(100, 10, 'x');
            break;
            case 'Dominical':
                $pdf->SetXY(65.5, 67.5); // Ajusta las coordenadas según sea necesario
                $pdf->Cell(100, 10, 'x');
            break;
            case 'Híbrido':
                $pdf->SetXY(65.5, 74); // Ajusta las coordenadas según sea necesario
                $pdf->Cell(100, 10, 'x');
            break;
        }
        
        switch($inscripcion['nivel_academico']){
            case 'Bachillerato':
                $pdf->SetXY(110.5, 62.5); // Ajusta las coordenadas según sea necesario
                $pdf->Cell(100, 10, 'x');
            break;
            case 'Licenciatura':
                $pdf->SetXY(110.5, 69); // Ajusta las coordenadas según sea necesario
                $pdf->Cell(100, 10, 'x');
            break;
            case 'Maestría':
                $pdf->SetXY(110.5, 74.5); // Ajusta las coordenadas según sea necesario
                $pdf->Cell(100, 10, 'x');
            break;
        }
        
        switch($inscripcion['origen_alumno']){
            case 'Alumno UT':
                $pdf->SetXY(155, 62.5); // Ajusta las coordenadas según sea necesario
                $pdf->Cell(100, 10, 'x');
                
                $pdf->SetXY(50, 101); // Ajusta las coordenadas según sea necesario
                $pdf->Cell(100, 10, utf8_decode($inscripcion['especialidad']));
                
                $pdf->SetXY(135, 101); // Ajusta las coordenadas según sea necesario
                $pdf->Cell(100, 10, utf8_decode($inscripcion['matricula']));
                
                $pdf->SetXY(98.7, 229.3); 
                $pdf->Cell(100, 10, 'x');
                
            break;
            case 'Egresado UT':
                $pdf->SetXY(155, 74.5); 
                $pdf->Cell(100, 10, 'x');
                
                $pdf->SetXY(50, 101); 
                $pdf->Cell(100, 10, utf8_decode($inscripcion['especialidad']));
                
                $pdf->SetXY(135, 101); 
                $pdf->Cell(100, 10, utf8_decode($inscripcion['matricula']));
                
                $pdf->SetXY(98.7, 234.5); 
                $pdf->Cell(100, 10, 'x');
            break;
             case 'Convenio':
                $pdf->SetXY(155, 68.5); // Ajusta las coordenadas según sea necesario
                $pdf->Cell(100, 10, 'x');
                
                $pdf->SetXY(98.7, 240); 
                $pdf->Cell(100, 10, 'x');
            break;
            case 'Persona Externa':
                $pdf->SetXY(155, 68.5); // Ajusta las coordenadas según sea necesario
                $pdf->Cell(100, 10, 'x');
                
                $pdf->SetXY(98.7, 224); 
                $pdf->Cell(100, 10, 'x');
            break;
        }
        
        if(strlen($inscripcion['curso'])>54){
            $pdf->SetFont('Arial', 'B', 7);
            
            $pdf->SetXY(56, 89); // Ajusta las coordenadas según sea necesario
            $pdf->Cell(80, 8, utf8_decode($inscripcion['curso']));
            
            $pdf->SetFont('Arial', 'B', 12);
        }
        else{
            $pdf->SetXY(56, 88.5); // Ajusta las coordenadas según sea necesario
            $pdf->Cell(80, 8, utf8_decode($inscripcion['curso']));
        }
        
        $pdf->SetFont('Arial', 'B', 11);
        
        $pdf->SetXY(47, 127); // Ajusta las coordenadas según sea necesario
        $pdf->Cell(100, 10, utf8_decode($inscripcion['apellidoP']));
        
        $pdf->SetXY(95, 127); // Ajusta las coordenadas según sea necesario
        $pdf->Cell(100, 10, utf8_decode($inscripcion['apellidoM']));
        
        $pdf->SetXY(143, 127); // Ajusta las coordenadas según sea necesario
        $pdf->Cell(100, 10, utf8_decode($inscripcion['nombre']));
        
        $pdf->SetFont('Arial', 'B', 12);
        
        if($inscripcion['genero'] === "Masculino"){
            $pdf->SetXY(28.6, 141.3); // Ajusta las coordenadas según sea necesario
            $pdf->Cell(100, 10, 'x');
        }else{
            $pdf->SetXY(38.2, 141.3); // Ajusta las coordenadas según sea necesario
            $pdf->Cell(100, 10, 'x');
        }
        
        $pdf->SetFont('Arial', 'B', 11);
        
        $fecha = explode('/', $inscripcion['fecha_nacimiento']);
        
        $pdf->SetXY(90, 141.3); // Ajusta las coordenadas según sea necesario
        $pdf->Cell(100, 10, $fecha[0]);
        
        $pdf->SetXY(99, 141.3); // Ajusta las coordenadas según sea necesario
        $pdf->Cell(100, 10, $fecha[1]);
        
        $pdf->SetFont('Arial', 'B', 9);
        
        $pdf->SetXY(108, 141.3); // Ajusta las coordenadas según sea necesario
        $pdf->Cell(100, 10, $fecha[2]);
        
        $pdf->SetFont('Arial', 'B', 11);
        
        $pdf->SetXY(155, 141.3); // Ajusta las coordenadas según sea necesario
        $pdf->Cell(100, 10, $inscripcion['celular']);
        
        if(strlen($inscripcion['ciudad_nacimiento'])>15){
            $pdf->SetFont('Arial', 'B', 8);
            $pdf->SetXY(47, 154.8); 
            $pdf->Cell(100, 10, utf8_decode($inscripcion['ciudad_nacimiento']));
        }else{
            $pdf->SetXY(47, 154.3); 
            $pdf->Cell(100, 10, utf8_decode($inscripcion['ciudad_nacimiento']));
        }
        
        if(strlen($inscripcion['estado_nacimiento'])>15){
            $pdf->SetFont('Arial', 'B', 8);
            $pdf->SetXY(95, 154.8); 
            $pdf->Cell(100, 10, utf8_decode($inscripcion['estado_nacimiento']));
        }else{
            $pdf->SetXY(95, 154.3); 
            $pdf->Cell(100, 10, utf8_decode($inscripcion['estado_nacimiento'])); 
        }
        
        $pdf->SetXY(143, 154.3); 
        $pdf->Cell(100, 10, utf8_decode($inscripcion['pais_nacimiento']));
        
        $pdf->SetFont('Arial', 'B', 7);
        
        $pdf->SetXY(44, 168.5); 
        $pdf->Cell(100, 10, utf8_decode($inscripcion['calle']));
    
        $pdf->SetFont('Arial', 'B', 11);
        
        $pdf->SetXY(94, 168); 
        $pdf->Cell(100, 10, $inscripcion['numero']);
        
        $pdf->SetFont('Arial', 'B', 7);
        
        $pdf->SetXY(115, 168.5); 
        $pdf->Cell(100, 10, utf8_decode($inscripcion['colonia']));
        
        $pdf->SetFont('Arial', 'B', 11);
        
        if(strlen($inscripcion['ciudad'])>15){
            $pdf->SetFont('Arial', 'B', 8);
            $pdf->SetXY(160, 168.5); 
            $pdf->Cell(100, 10, utf8_decode($inscripcion['ciudad']));
        }else{
            $pdf->SetXY(160, 168); 
            $pdf->Cell(100, 10, utf8_decode($inscripcion['ciudad']));
        }
        
        $pdf->SetXY(44, 181); 
        $pdf->Cell(100, 10, utf8_decode($inscripcion['correo']));
        
        if( $inscripcion['trabaja'] === "Si"){
            $pdf->SetXY(35.8, 194.5); 
            $pdf->Cell(100, 10, 'x');
        }else{
            $pdf->SetXY(48.8, 194.5); 
            $pdf->Cell(100, 10, 'x');
        }
        
        $pdf->SetXY(93, 194.5); 
        $pdf->Cell(100, 10, $inscripcion['nombre_empresa']);
        
        $pdf->SetXY(31, 224.5); 
        $pdf->Cell(100, 10, '$' . $inscripcion['costo_inscripcion']);
        
        $pdf->SetXY(33, 230.5); 
        $pdf->Cell(100, 10, '$' . $inscripcion['costo_mensualidad']);
        
        $pdf->SetXY(31, 238.5); 
        $pdf->Cell(100, 10, '$' . $inscripcion['pago_unico']);
    
        // Guardar el PDF en un archivo temporal
        $filename = $tempDir . "inscripcion_{$contador}.pdf";
        $pdf->Output('F', $filename); // Guardar en el sistema de archivos
        $pdfFiles[] = $filename; // Agregar el archivo a la lista
        
        $contador++;
    }

    // Crear el archivo ZIP
    $zipFilename = $tempDir . 'inscripciones-' . date('d-m-Y') . '.zip';
    $zip = new ZipArchive();
    if ($zip->open($zipFilename, ZipArchive::CREATE | ZipArchive::OVERWRITE) === TRUE) {
        foreach ($pdfFiles as $file) {
            $zip->addFile($file, basename($file)); // Agregar el archivo al ZIP
        }
        $zip->close();
    } else {
        die('Error al crear el archivo ZIP.');
    }
    
    // Descargar el archivo ZIP
    if (file_exists($zipFilename)) {
        header('Content-Type: application/zip');
        header('Content-Disposition: attachment; filename*='. basename($zipFilename));
        header('Content-Length: ' . filesize($zipFilename));
        readfile($zipFilename);
    
        // Limpiar archivos temporales
        foreach ($pdfFiles as $file) {
            unlink($file);
        }
        unlink($zipFilename); // Eliminar el ZIP después de la descarga
    } else {
        die('El archivo ZIP no se encontró.');
    }
    exit;
?>
