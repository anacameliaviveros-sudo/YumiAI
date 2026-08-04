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

$usuario = $stmt->get_result()->fetch_assoc();
?>
<!DOCTYPE html>
<html lang="es">

<head>

<meta charset="UTF-8">

<meta name="viewport"
content="width=device-width, initial-scale=1.0">

<title>Editar perfil | YumiAI</title>

<link rel="stylesheet" href="decoracion.css">
<link rel="stylesheet" href="editar_perfil.css">

</head>

<body>

<div class="contenedor-editar">

<div class="tarjeta-editar">

<form action="actualizar_perfil.php" method="POST">

    <label>👤 Nombre</label>

    <input
        type="text"
        name="nombre"
        value="<?= htmlspecialchars($usuario["nombre"]) ?>"
        required>

    <label>🥗 Restricción</label>

    <select name="restriccion">

        <option value="Ninguna" <?= $usuario["restriccion"]=="Ninguna"?"selected":"" ?>>Ninguna</option>

        <option value="Celiaco" <?= $usuario["restriccion"]=="Celiaco"?"selected":"" ?>>Celiaco</option>

        <option value="Diabetico" <?= $usuario["restriccion"]=="Diabetico"?"selected":"" ?>>Diabetico</option>

        <option value="Intolerante a la lactosa" <?= $usuario["restriccion"]=="Intolerante a la lactosa"?"selected":"" ?>>Intolerante a la lactosa</option>

    </select>

    <label>🎯 Objetivo</label>

    <select name="objetivo">

        <option value="Mantener" <?= $usuario["objetivo"]=="Mantener"?"selected":"" ?>>Mantener</option>

        <option value="Deficit" <?= $usuario["objetivo"]=="Deficit"?"selected":"" ?>>Déficit</option>

        <option value="Aumentar masa muscular" <?= $usuario["objetivo"]=="Aumentar masa muscular"?"selected":"" ?>>Aumentar masa muscular</option>

    </select>

    <button class="btn-verde">
        💾 Guardar cambios
    </button>

</form>
</div>

</div>

</body>

</html>