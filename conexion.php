<?php

$servidor = "localhost";
$usuario = "root";
$clave = "";
$baseDatos = "registro";

$conexion = mysqli_connect($servidor, $usuario, $clave, $baseDatos);

if(!$conexion){
    die("Conexión fallida: " . mysqli_connect_error());
}

?>