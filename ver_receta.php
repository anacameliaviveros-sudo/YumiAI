<?php
session_start();

if (!isset($_SESSION["id"])) {
    header("Location: index.php");
    exit;
}

require_once "conexion.php";

$id = $_GET["id"] ?? 0;
$usuario = $_SESSION["id"];

$sql = "SELECT * FROM recetas_guardadas
        WHERE id = ? AND usuario_id = ?";

$stmt = $conexion->prepare($sql);
$stmt->bind_param("ii", $id, $usuario);
$stmt->execute();

$resultado = $stmt->get_result();

if($resultado->num_rows == 0){

    die("Receta no encontrada.");

}

$receta = $resultado->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="es">

<head>

<meta charset="UTF-8">

<title><?= htmlspecialchars($receta["titulo"]) ?> | YumiAI</title>

<link rel="stylesheet" href="decoracion.css">
<link rel="stylesheet" href="ver_receta.css">

</head>

<body>

<div class="contenedor">

    <a href="mis_recetas.php" class="volver">
        ⬅ Volver
    </a>

    <div class="ver-receta">

        <h1>
            🍽 <?= htmlspecialchars($receta["titulo"]) ?>
        </h1>

        <p class="fecha">
            📅 <?= date("d/m/Y H:i", strtotime($receta["fecha"])) ?>
        </p>

        <div class="contenido-receta">

            <?= nl2br(htmlspecialchars($receta["receta"])) ?>

        </div>

    </div>

</div>

</body>
</html>