<?php
session_start();

if (!isset($_SESSION["usuario"])) {
    header("Location: index.php");
    exit;
}

include("conexion.php");

$idUsuario = $_SESSION["id"];

// Contar recetas
$sqlContador = "SELECT COUNT(*) AS total
                FROM recetas_guardadas
                WHERE usuario_id = ?";

$stmt = $conexion->prepare($sqlContador);
$stmt->bind_param("i", $idUsuario);
$stmt->execute();

$resultado = $stmt->get_result();
$totalRecetas = $resultado->fetch_assoc()["total"];

// Contar favoritas
$sqlFavoritas = "SELECT COUNT(*) AS total
                 FROM recetas_guardadas
                 WHERE usuario_id = ? AND favorita = 1";

$stmtFav = $conexion->prepare($sqlFavoritas);
$stmtFav->bind_param("i", $idUsuario);
$stmtFav->execute();

$resultadoFav = $stmtFav->get_result();
$totalFavoritas = $resultadoFav->fetch_assoc()["total"];
?>

<!DOCTYPE html>
<html lang="es">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>YumiAI</title>

    <link rel="stylesheet" href="decoracion.css">
    <link rel="stylesheet" href="principal.css">

    <script src="script.js" defer></script>

</head>

<body>

<div id="toast" class="toast"></div>

<header class="header-principal">

    <div class="logo">

        <div class="logo-icono">
            🥗
        </div>

        <div class="logo-info">

            <h2>YumiAI</h2>

            <span>
                Tu asistente inteligente de cocina
            </span>

        </div>

    </div>

    <nav class="menu-principal">

        <a href="perfil.php"
           class="btn-header">

            👤 Mi perfil

        </a>

        <a href="mis_recetas.php"
           class="btn-header">

            📚 Mis recetas

        </a>

        <a href="logout.php"
           class="btn-header cerrar">

            🚪 Cerrar sesión

        </a>

    </nav>

</header>

<main class="principal">
<section class="hero">

    <div class="hero-texto">

        <span class="saludo">
            👋 ¡Hola, <?php echo htmlspecialchars($_SESSION["usuario"]); ?>!
        </span>

        <h1>
            Bienvenido a <span>YumiAI</span>
        </h1>

        <p>
            Analiza los ingredientes que tienes en casa y descubre recetas
            deliciosas, rápidas y personalizadas con ayuda de inteligencia
            artificial.
        </p>

    </div>

        <div class="hero-imagen">

    <img src="img/ensalada.png">
</div>

</section>


<section class="estadisticas">

    <div class="card-estadistica">

        <div class="icono-estadistica">
            📚
        </div>

        <div>

            <h2>
                <?php echo $totalRecetas; ?>
            </h2>

            <span>
                Recetas guardadas
            </span>

        </div>

    </div>


    <div class="card-estadistica">

        <div class="icono-estadistica">
            ⭐
        </div>

        <div>

            <h2>
                <?php echo $totalFavoritas; ?>
            </h2>

            <span>
                Favoritas
            </span>

        </div>

    </div>

</section>
<section class="analizador">

    <div class="analizador-header">

        <span class="emoji">
            📷
        </span>

        <div>

            <h2>
                Analizar ingredientes
            </h2>

            <p>
                Sube una fotografía de tu refrigerador, despensa o ingredientes y cuéntale a YumiAI qué tipo de receta te gustaría preparar.
            </p>

        </div>

    </div>

    <form action="consulta.php"
          method="POST"
          enctype="multipart/form-data"
          class="form-ia">

        <div class="drop-zone" id="dropZone">

            <div id="contenidoDrop">

                <span class="icono">
                    📷
                </span>

                <h3>
                    Arrastra una imagen aquí
                </h3>

                <p>
                    o haz clic para seleccionarla
                </p>

                <small>
                    JPG · PNG · WEBP
                </small>

            </div>

            <input
                type="file"
                id="imagen"
                name="imagen"
                accept="image/*"
                required>

        </div>

        <div class="campo">

            <label for="consulta">

                💬 ¿Qué deseas cocinar?

            </label>

            <textarea
                id="consulta"
                name="consulta"
                placeholder="Ejemplo: Quiero una cena saludable, rápida y sin gluten."
                required></textarea>

        </div>

        <button type="submit" class="btn-ia">

            🤖 Analizar ingredientes

        </button>

    </form>

</section>
<section class="resultado-section">

    <div class="resultado-header">

        <span class="emoji">
            🍝
        </span>

        <div>

            <h2>
                Resultado
            </h2>

            <p>
                Aquí aparecerán las recetas generadas por YumiAI.
            </p>

        </div>

    </div>

    <div class="resultado-card">

<output id="salida">

    <div class="resultado-vacio">

        <h3>🤖 YumiAI</h3>

        <p>
            ¡Hola! 👋

            Estoy listo para ayudarte a cocinar.

            Sube una imagen de tus ingredientes o escribe qué deseas preparar.

            Cuando generes una receta, aparecerá aquí.
        </p>

    </div>

</output>

    </div>

</section>

</main>

<footer>

    <p>
        🥗 <strong>YumiAI</strong> © 2026
    </p>

    <span>
        Tu asistente inteligente de cocina.
    </span>

</footer>

</body>
</html>