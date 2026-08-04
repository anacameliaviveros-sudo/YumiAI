<?php

session_start();
include("conexion.php");

$id = $_SESSION["id"];

$nombre = trim($_POST["nombre"]);
$restriccion = $_POST["restriccion"];
$objetivo = $_POST["objetivo"];

$sql = "UPDATE usuarios
SET nombre=?,
restriccion=?,
objetivo=?
WHERE id=?";

$stmt = $conexion->prepare($sql);

$stmt->bind_param(
    "sssi",
    $nombre,
    $restriccion,
    $objetivo,
    $id
);

$stmt->execute();

header("Location: perfil.php?actualizado=1");
exit();