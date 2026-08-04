<link rel="stylesheet" href="decoracion.css">
<link rel="stylesheet" href="foto.css">
</head>

<body>
    

<div class="contenedor-foto">

    <div class="tarjeta-foto">  

    <div class="avatar-preview">
    <class="foto-perfil">
</div>

    <h1>📷 Cambiar foto de perfil</h1>
    <p class="descripcion-foto">
    Selecciona una nueva imagen para actualizar tu foto de perfil.
</p>

    <form action="actualizar_foto.php" method="POST" enctype="multipart/form-data">

        <label for="foto" class="label-file">
            📁 Seleccionar imagen
        </label>

        <input
            type="file"
            id="foto"
            name="foto"
            accept="image/*"
            required>

        <span id="nombreArchivo">
            Ningún archivo seleccionado
        </span>

        <button type="submit">
            💾 Guardar foto
        </button> 
        <a href="perfil.php" class="btn-volver">
    ← Volver al perfil
        </a>
     </form>

    </div>

</div>

<script>

const foto = document.getElementById("foto");
const nombre = document.getElementById("nombreArchivo");

if (foto && nombre) {

    foto.addEventListener("change", function () {

        if (foto.files.length > 0) {
            nombre.textContent = foto.files[0].name;
        } else {
            nombre.textContent = "Ningún archivo seleccionado";
        }

    });

}

</script>

</body>
</html>