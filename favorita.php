<?php
session_start();
header("Content-Type: application/json");

if (!isset($_SESSION["id"])) {
    echo json_encode([
        "estado" => "error",
        "mensaje" => "Debes iniciar sesión."
    ]);
    exit;
}

if (!isset($_POST["id"])) {
    echo json_encode([
        "estado" => "error",
        "mensaje" => "ID no recibido."
    ]);
    exit;
}

require_once "conexion.php";

$usuario = $_SESSION["id"];
$id = (int)$_POST["id"];

// Obtener estado actual
$sql = "SELECT favorita
        FROM recetas_guardadas
        WHERE id = ? AND usuario_id = ?";

$stmt = $conexion->prepare($sql);
$stmt->bind_param("ii", $id, $usuario);
$stmt->execute();

$resultado = $stmt->get_result();

if ($resultado->num_rows == 0) {
    echo json_encode([
        "estado" => "error",
        "mensaje" => "Receta no encontrada."
    ]);
    exit;
}

$fila = $resultado->fetch_assoc();

$nuevoEstado = ($fila["favorita"] == 1) ? 0 : 1;

// Actualizar
$sql = "UPDATE recetas_guardadas
        SET favorita = ?
        WHERE id = ? AND usuario_id = ?";

$stmt = $conexion->prepare($sql);
$stmt->bind_param("iii", $nuevoEstado, $id, $usuario);

if ($stmt->execute()) {

    echo json_encode([
        "estado" => "ok",
        "favorita" => $nuevoEstado
    ]);

} else {

    echo json_encode([
        "estado" => "error",
        "mensaje" => "No se pudo actualizar."
    ]);

}