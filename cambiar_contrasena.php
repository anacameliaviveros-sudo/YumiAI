<?php
session_start();

if (!isset($_SESSION["id"])) {
    header("Location: index.php");
    exit();
}

include("conexion.php");
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cambiar contraseña | YumiAI</title>

    <link rel="stylesheet" href="decoracion.css">
    <link rel="stylesheet" href="cambiar_contrasena.css">
</head>
<body>

<?php if(isset($_GET["error"]) && $_GET["error"] == 1): ?>
<div class="mensaje-error">
    ❌ La contraseña actual es incorrecta.
</div>
<?php endif; ?>

<?php if(isset($_GET["error"]) && $_GET["error"] == 2): ?>
<div class="mensaje-error">
    ❌ Las contraseñas nuevas no coinciden.
</div>
<?php endif; ?>

<div class="contenedor-perfil">

    <div class="tarjeta-perfil">

        <h1>🔒 Cambiar contraseña</h1>

        <form action="actualizar_contrasena.php" method="POST">

            <label>Contraseña actual</label>

            <input
                type="password"
                name="actual"
                required>

            <label>Nueva contraseña</label>

            <input
                type="password"
                name="nueva"
                required>

            <label>Confirmar nueva contraseña</label>

            <input
                type="password"
                name="confirmar"
                required>

            <div class="botones">

                <button class="btn-verde" type="submit">
                    💾 Guardar cambios
                </button>

                <a href="perfil.php" class="btn-gris">
                    ↩ Cancelar
                </a>

            </div>

        </form>

    </div>

</div>

</body>
</html>