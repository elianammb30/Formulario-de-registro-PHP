<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
        <div class="contenedor">
        <form class="formulario" action="registrar.php" method="POST">
            
            <h2 class="titulo">Formulario de Registro</h2>

            <div class="grupo-campo">
                <label for="nombre">Nombre</label>
                <input type="text" id="nombre" name="nombre" class="campo" required>
            </div>

            <div class="grupo-campo">
                <label for="correo">Correo</label>
                <input type="email" id="correo" name="correo" class="campo" required>
            </div>

            <div class="grupo-campo">
                <label for="contrasena">Contraseña</label>
                <input type="password" id="contrasena" name="contrasena" class="campo" required>
            </div>

            <button type="submit" class="boton">Registrarse</button>

        </form>
    </div>
</body>
</html>