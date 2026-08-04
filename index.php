<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>YumiAI - Iniciar Sesión</title>

    <link rel="stylesheet" href="decoracion.css">
    <link rel="stylesheet" href="login.css">

</head>

<body class="login">

<div class="container">

    <h1>🥗 YumiAI</h1>

    <p>Inicia sesión para descubrir recetas con Inteligencia Artificial.</p>

    <form action="login.php" method="POST">

        <label>Correo electrónico</label>
        <input type="email" name="correo" required>

        <label>Contraseña</label>
        <input type="password" name="contrasena" required>

        <button type="submit">Iniciar sesión</button>

    </form>

    <div class="link">
        ¿No tienes una cuenta?
        <a href="registro.php">Regístrate aquí</a>
    </div>

</div>

</body>
</html>