<?php
session_start();
include("conexion.php");

if (!isset($_SESSION["id"])) {
    header("Location: index.php");
    exit();
}

$id = $_SESSION["id"];

$foto = $_FILES["foto"];

$nombreFoto = time() . "_" . basename($foto["name"]);
$rutaDestino = "uploads/perfiles/" . $nombreFoto;
if (move_uploaded_file($foto["tmp_name"], $rutaDestino)) {

$sql = "UPDATE usuarios SET foto = ? WHERE id = ?";

$stmt = mysqli_prepare($conexion, $sql);

mysqli_stmt_bind_param($stmt, "si", $nombreFoto, $id);

mysqli_stmt_execute($stmt);

header("Location: perfil.php");
exit();

} else {

    echo "Hubo un error al guardar la imagen.";

}