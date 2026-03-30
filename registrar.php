<?php
include("conexion.php");

$nombre = $_POST['nombre'];
$correo = $_POST['correo'];
$contrasena = $_POST['contrasena'];

$insertar = "INSERT INTO datos (nombre, correo, contrasena) 
VALUES ('$nombre', '$correo', '$contrasena')";

$resultado = mysqli_query($conexion, $insertar);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Resultado</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>

<div class="contenedor">
    <div class="formulario">

        <?php if($resultado){ ?>
            <h2 class="titulo">Registro exitoso</h2>
            <p class="titulo">Los datos se guardaron correctamente.</p>
        <?php } else { ?>
            <h2 class="titulo">Error</h2>
            <p class="titulo">No se pudo registrar.</p>
        <?php } ?>

        <a href="index.php">
            <button class="boton">Volver</button>
        </a>

    </div>
</div>

</body>
</html>