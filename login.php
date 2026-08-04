<?php
session_start();
include "conexion.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $correo = trim($_POST["correo"]);
    $contrasena = $_POST["contrasena"];

    $consulta = $conexion->prepare("
        SELECT id, nombre, contrasena
        FROM usuarios
        WHERE correo = ?
    ");

    $consulta->bind_param("s", $correo);
    $consulta->execute();

    $resultado = $consulta->get_result();

    if ($resultado->num_rows == 1) {

        $usuario = $resultado->fetch_assoc();

        if (password_verify($contrasena, $usuario["contrasena"])) {

            $_SESSION["id"] = $usuario["id"];
            $_SESSION["usuario"] = $usuario["nombre"];

            header("Location: principal.php");
            exit;

        } else {

            header("Location: index.php?error=1");
            exit;

        }

    } else {

        header("Location: index.php?error=1");
        exit;

    }

}
?>
