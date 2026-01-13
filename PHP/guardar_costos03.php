<?php
require("ABRIR_CON.php"); // Asegúrate de incluir la conexión a la base de datos

header('Content-Type: application/json');

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $alumnoId = $_POST["alumnoId"];
    $costoInscripcion = $_POST["costoInscripcion"];
    $costoMensualidad = $_POST["costoMensualidad"];
    $pagoUnico = $_POST["pagoUnico"];

    if (empty($alumnoId) || !is_numeric($costoInscripcion) || !is_numeric($costoMensualidad) || !is_numeric($pagoUnico)) {
        echo json_encode(["status" => "error", "message" => "Datos inválidos"]);
        exit;
    }

    $query = "UPDATE tbl_inscripciones SET Costo_Inscripcion = ?, Costo_Mensualidad = ?, Pago_Unico = ? WHERE id = ?";
    $stmt = $conexion->prepare($query);

    if (!$stmt) {
        echo json_encode(["status" => "error", "message" => "Error al preparar la consulta"]);
        exit;
    }

    $stmt->bind_param("dddi", $costoInscripcion, $costoMensualidad, $pagoUnico, $alumnoId);

    if ($stmt->execute()) {
        echo json_encode(["status" => "success", "message" => "Costos actualizados correctamente"]);
    } else {
        echo json_encode(["status" => "error", "message" => "Error al actualizar los costos"]);
    }

    $stmt->close();
    require("CERRAR_CON.php"); // Cierra la conexión
} else {
    echo json_encode(["status" => "error", "message" => "Método no permitido"]);
}
?>
