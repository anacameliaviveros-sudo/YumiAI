<?php
session_start();

if (!isset($_SESSION["id"])) {
    header("Location: index.php");
    exit;
}

require_once "conexion.php";

$id = $_GET["id"] ?? 0;
$usuario = $_SESSION["id"];

// Si confirmó la eliminación
if (isset($_POST["confirmar"])) {

    $sql = "DELETE FROM recetas_guardadas
            WHERE id = ? AND usuario_id = ?";

    $stmt = $conexion->prepare($sql);
    $stmt->bind_param("ii", $id, $usuario);

    if ($stmt->execute()) {
        header("Location: mis_recetas.php");
        exit;
    }

    die("Error al eliminar la receta.");
}

// Obtener la receta para mostrar el título
$sql = "SELECT titulo
        FROM recetas_guardadas
        WHERE id = ? AND usuario_id = ?";

$stmt = $conexion->prepare($sql);
$stmt->bind_param("ii", $id, $usuario);
$stmt->execute();

$resultado = $stmt->get_result();

if ($resultado->num_rows == 0) {
    die("Receta no encontrada.");
}

$receta = $resultado->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="es">
<head>

<meta charset="UTF-8">
<title>Eliminar receta | YumiAI</title>

<link rel="stylesheet" href="decoracion.css">
<link rel="stylesheet" href="eliminar_receta.css">

</head>
<body>

<div class="confirmacion">

    <h1>🗑 Eliminar receta</h1>

    <p>
        ¿Deseas eliminar la receta
        <strong><?= htmlspecialchars($receta["titulo"]) ?></strong>?
    </p>

    <p>Esta acción no se puede deshacer.</p>

    <form method="POST">

        <button type="submit" name="confirmar" class="btn-eliminar">
            🗑 Sí, eliminar
        </button>

        <a href="mis_recetas.php" class="btn-cancelar">
            Cancelar
        </a>

    </form>

</div>

</body>
</html>