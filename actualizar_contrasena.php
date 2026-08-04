<?php
session_start();
include("conexion.php");

if (!isset($_SESSION["id"])) {
    header("Location: index.php");
    exit();
}

$id = $_SESSION["id"];

$actual = $_POST["actual"];
$nueva = $_POST["nueva"];
$confirmar = $_POST["confirmar"];

// Obtener la contraseña actual del usuario
$sql = "SELECT contrasena FROM usuarios WHERE id = ?";
$stmt = $conexion->prepare($sql);
$stmt->bind_param("i", $id);
$stmt->execute();
$usuario = $stmt->get_result()->fetch_assoc();

// Verificar la contraseña actual
if (!password_verify($actual, $usuario["contrasena"])) {
    header("Location: cambiar_contrasena.php?error=1");
    exit();
}

// Verificar que las nuevas contraseñas coincidan
if ($nueva != $confirmar) {
    header("Location: cambiar_contrasena.php?error=2");
    exit();
}

// Encriptar la nueva contraseña
$nuevaHash = password_hash($nueva, PASSWORD_DEFAULT);

// Actualizar la contraseña
$sql = "UPDATE usuarios SET contrasena = ? WHERE id = ?";
$stmt = $conexion->prepare($sql);
$stmt->bind_param("si", $nuevaHash, $id);

if ($stmt->execute()) {
    header("Location: perfil.php?actualizado=2");
    exit();
} else {
    header("Location: cambiar_contrasena.php?error=3");
    exit();
}
?>