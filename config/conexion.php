<?php

$servidor = "localhost";
$usuario = "root";
$contrasena = "josa1423";
$base_datos = "sistema_inventario";

$conexion = new mysqli(
    $servidor,
    $usuario,
    $contrasena,
    $base_datos
);

if ($conexion->connect_error) {
    die("Error de conexión: " . $conexion->connect_error);
}

?>