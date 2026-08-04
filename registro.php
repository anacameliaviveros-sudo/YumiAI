<?php
include "conexion.php";

$mensaje = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $nombre = trim($_POST["nombre"]);
    $correo = trim($_POST["correo"]);
    $contrasena = $_POST["contrasena"];
    $confirmar = $_POST["confirmar"];
    $restriccion = $_POST["restriccion"];
    $objetivo = $_POST["objetivo"];

    if ($contrasena != $confirmar) {

        $mensaje = "❌ Las contraseñas no coinciden.";

    } else {

        $consulta = $conexion->prepare("SELECT id FROM usuarios WHERE correo = ?");
        $consulta->bind_param("s", $correo);
        $consulta->execute();
        $resultado = $consulta->get_result();

        if ($resultado->num_rows > 0) {

            $mensaje = "❌ Ese correo ya está registrado.";

        } else {

            $claveSegura = password_hash($contrasena, PASSWORD_DEFAULT);

            $insertar = $conexion->prepare("INSERT INTO usuarios(nombre, correo, contrasena, restriccion, objetivo) VALUES (?, ?, ?, ?, ?)");

            $insertar->bind_param(
                "sssss",
                $nombre,
                $correo,
                $claveSegura,
                $restriccion,
                $objetivo
            );

            if ($insertar->execute()) {

                header("Location: index.php");
                exit;

            } else {

                $mensaje = "❌ Ocurrió un error al registrar el usuario.";

            }

            $insertar->close();

        }

        $consulta->close();

    }

}
?>

<!DOCTYPE html>
<html lang="es">

<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Registro | YumiAI</title>

<link rel="stylesheet" href="decoracion.css">
<link rel="stylesheet" href="login.css">

</head>

<body class="login">

<div class="container">

<h1>🥗 Crear cuenta</h1>

<p>Regístrate para comenzar a utilizar YumiAI.</p>

<?php
if($mensaje != ""){
    echo "<div class='mensaje'>$mensaje</div>";
}
?>

<form method="POST">

<label>Nombre</label>
<input type="text" name="nombre" required>

<label>Correo electrónico</label>
<input type="email" name="correo" required>

<label>Contraseña</label>
<input type="password" name="contrasena" required>

<label>Confirmar contraseña</label>
<input type="password" name="confirmar" required>

<label>Restricción alimentaria</label>

<select name="restriccion">

<option>Ninguna</option>

<option>Celiaco</option>

<option>Diabetico</option>

<option>Intolerante a la lactosa</option>

<option>Vegetariano</option>

<option>Vegano</option>

</select>

<label>Objetivo</label>

<select name="objetivo">

<option>Mantener</option>

<option>Deficit</option>

<option>Aumentar masa muscular</option>

</select>

<button type="submit">Crear cuenta</button>

</form>

<p>
¿Ya tienes cuenta?
<a href="index.php">Inicia sesión</a>
</p>

</div>

</body>

</html>