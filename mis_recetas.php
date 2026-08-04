<?php
session_start();

if (!isset($_SESSION["id"])) {
    header("Location: index.php");
    exit;
}

require_once "conexion.php";

$usuario = $_SESSION["id"];

$sql = "SELECT *
        FROM recetas_guardadas
        WHERE usuario_id = ?
        ORDER BY fecha DESC";

$stmt = $conexion->prepare($sql);
$stmt->bind_param("i", $usuario);
$stmt->execute();
$recetas = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="es">

<head>

<meta charset="UTF-8">

<title>Mis recetas | YumiAI</title>

<link rel="stylesheet" href="decoracion.css">

<link rel="stylesheet" href="mis_recetas.css">      
</head>

<body>

<div class="contenedor">

<h1 class="titulo-pagina">
📚 Mis recetas
</h1>

<a href="principal.php" class="volver">
← Volver
</a>

<div class="buscador">

<input
type="text"
id="buscar"
placeholder="🔎 Buscar receta...">

</div>

<div class="filtros">

<button
id="btnTodas"
class="filtro activo">

📚 Todas

</button>

<button
id="btnFavoritas"
class="filtro">

⭐ Favoritas

</button>

</div>

<?php if($recetas->num_rows>0){ ?>

<div class="grid-recetas">

<?php while($fila=$recetas->fetch_assoc()){ ?>

<div
class="tarjeta-receta"
data-favorita="<?= (int)$fila["favorita"] ?>">

<h2>
    <span>
        🍽 <?= htmlspecialchars($fila["titulo"]) ?>
    </span>

    <?php if($fila["favorita"] == 1){ ?>
        <span class="estrella-titulo">⭐</span>
    <?php } ?>
</h2>

<p class="fecha">

📅 <?= date("d/m/Y",strtotime($fila["fecha"])) ?>

🕒 <?= date("H:i",strtotime($fila["fecha"])) ?>

</p>

<p class="descripcion">

<?= htmlspecialchars(substr(strip_tags($fila["receta"]),0,120)) ?>...

</p>

<div class="acciones">

<button
class="btn-favorita <?= $fila["favorita"] == 1 ? "favorita" : "" ?>"
data-id="<?= $fila["id"] ?>">

<?= $fila["favorita"] == 1 ? "☆" : "★" ?>

</button>

<a
href="ver_receta.php?id=<?= $fila["id"] ?>"
class="btn-ver">

👁 Ver

</a>

<a
href="eliminar_receta.php?id=<?= $fila["id"] ?>"
class="btn-eliminar"
onclick="return confirm('¿Eliminar receta?')">

🗑 Eliminar

</a>

</div>

</div>

<?php } ?>

</div>

<?php } else { ?>

<div class="sin-recetas">

<h2>
🍳 No tienes recetas guardadas
</h2>

<p>

Genera una receta y guárdala para verla aquí.

</p>

</div>

<?php } ?>

</div>
<script>

const buscador = document.getElementById("buscar");
const btnTodas = document.getElementById("btnTodas");
const btnFavoritas = document.getElementById("btnFavoritas");

let mostrarSoloFavoritas = false;

function actualizarVista() {

    const texto = buscador.value.toLowerCase().trim();

    document.querySelectorAll(".tarjeta-receta").forEach(tarjeta => {

        const titulo = tarjeta.querySelector("h2").textContent.toLowerCase();
        const descripcion = tarjeta.querySelector(".descripcion").textContent.toLowerCase();

        const favorita = tarjeta.dataset.favorita === "1";

        const coincideBusqueda =
            titulo.includes(texto) ||
            descripcion.includes(texto);

        const mostrar =
            coincideBusqueda &&
            (!mostrarSoloFavoritas || favorita);

        tarjeta.style.display = mostrar ? "" : "none";

    });

}

// BUSCADOR
buscador.addEventListener("input", actualizarVista);

// BOTÓN TODAS
btnTodas.addEventListener("click", () => {

    mostrarSoloFavoritas = false;

    btnTodas.classList.add("activo");
    btnFavoritas.classList.remove("activo");

    actualizarVista();

});

// BOTÓN FAVORITAS
btnFavoritas.addEventListener("click", () => {

    mostrarSoloFavoritas = true;

    btnFavoritas.classList.add("activo");
    btnTodas.classList.remove("activo");

    actualizarVista();

});

// ESTRELLAS
document.querySelectorAll(".btn-favorita").forEach(boton => {

    boton.addEventListener("click", () => {

        const datos = new FormData();
        datos.append("id", boton.dataset.id);

        fetch("favorita.php", {
            method: "POST",
            body: datos
        })

        .then(res => res.json())

        .then(data => {

            if (data.estado !== "ok") {
                alert(data.mensaje);
                return;
            }

            const tarjeta = boton.closest(".tarjeta-receta");

            // Actualizar atributo HTML
            tarjeta.dataset.favorita = String(data.favorita);

            // Cambiar icono
            boton.textContent = data.favorita == 1 ? "☆" : "★";

        if(data.favorita == 1){
            boton.classList.add("favorita");
        }else{
        boton.classList.remove("favorita");
        }

            // Si estamos filtrando favoritas,
            // actualizar inmediatamente la vista
            actualizarVista();

        })

        .catch(error => {

            console.error(error);

        });

    });

});

// Estado inicial
actualizarVista();

</script>

</body>
</html>