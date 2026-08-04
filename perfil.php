<?php
session_start();

if (!isset($_SESSION["id"])) {
    header("Location: index.php");
    exit();
}

include("conexion.php");

$idUsuario = $_SESSION["id"];

$sql = "SELECT * FROM usuarios WHERE id = ?";
$stmt = $conexion->prepare($sql);
$stmt->bind_param("i", $idUsuario);
$stmt->execute();

$resultado = $stmt->get_result();
$usuario = $resultado->fetch_assoc();
?>
<?php
$sqlRecetas = "SELECT COUNT(*) AS total FROM recetas_guardadas WHERE usuario_id = ?";
$stmtRecetas = $conexion->prepare($sqlRecetas);
$stmtRecetas->bind_param("i", $idUsuario);
$stmtRecetas->execute();

$totalRecetas = $stmtRecetas->get_result()->fetch_assoc()["total"];
?>  
<?php
$sqlFavoritas = "SELECT COUNT(*) AS total FROM recetas_guardadas
                 WHERE usuario_id = ? AND favorita = 1";

$stmtFavoritas = $conexion->prepare($sqlFavoritas);
$stmtFavoritas->bind_param("i", $idUsuario);
$stmtFavoritas->execute();

$totalFavoritas = $stmtFavoritas->get_result()->fetch_assoc()["total"];
?>
<?php if(isset($_GET["actualizado"])): ?>

<div class="mensaje-exito">
    ✅ Perfil actualizado correctamente.
</div>

<?php endif; ?>
<?php if(isset($_GET["actualizado"]) && $_GET["actualizado"] == 2): ?>

<div class="mensaje-exito">
    ✅ Contraseña actualizada correctamente.
</div>

<?php endif; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Mi Perfil | YumiAI</title>

<link rel="stylesheet" href="decoracion.css">
<link rel="stylesheet" href="foto.css">
<link rel="stylesheet" href="perfil.css">
</head>
<body>
    <div class="contenedor-perfil">

    <div class="tarjeta-perfil">

    <div class="perfil-card">

    <a href="principal.php" class="volver-arriba">← Inicio</a>

    <a href="subir_foto.php" class="avatar">
    
<?php if(!empty($usuario["foto"])): ?>

    <img src="uploads/perfiles/<?= htmlspecialchars($usuario["foto"]) ?>"
         alt="Foto de perfil"
         class="foto-perfil">

<?php else: ?>

    👤

<?php endif; ?>

</a>

        <p class="subtitulo">
            Tu rincón en YumiAI
        </p>
        

        <div class="linea"></div>

        <div class="dato">
            <span>📧 Correo</span>
            <strong><?= htmlspecialchars($usuario["correo"]) ?></strong>
        </div>

        <div class="dato">
            <span>🥗 Restricción</span>
            <strong><?= htmlspecialchars($usuario["restriccion"]) ?></strong>
        </div>

        <div class="dato">
            <span>🎯 Objetivo</span>
            <strong><?= htmlspecialchars($usuario["objetivo"]) ?></strong>
        </div>

        <div class="dato">
            <span>📅 Miembro desde</span>
            <strong><?= date("d/m/Y", strtotime($usuario["fecha_registro"])) ?></strong>
        </div>

        <div class="linea"></div>

        <div class="estadisticas">

            <div class="estadistica">
                <h2><?= $totalRecetas ?></h2>
                <p>📖 Recetas</p>
            </div>

            <div class="estadistica">
                <h2><?= $totalFavoritas ?></h2>
                <p>⭐ Favoritas</p>
            </div>

        </div>

        <div class="botones">

            <a href="editar_perfil.php" class="btn-verde">
            ✏ Editar perfil
            </a>
            <a href="cambiar_contrasena.php" class="btn-gris">
            🔒 Cambiar contraseña
            </a>

        </div>
    
    </div>

</div>
</body>
</html>