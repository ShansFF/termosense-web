<?php
$conexion = new mysqli("localhost", "phpmyadmin", "rootroot", "temperatura23060571");

if ($conexion->connect_error) {
    die("Error de conexión");
}

$sql = "SELECT l.nombre, t.temperatura 
        FROM temperaturas t 
        JOIN lugares l ON l.id_lugar = t.id_lugar";

$resultado = $conexion->query($sql);

$lugares = [];
$temperaturas = [];

while ($fila = $resultado->fetch_assoc()) {
    $lugares[] = $fila["nombre"];
    $temperaturas[] = $fila["temperatura"];
}

echo json_encode([
    "lugares" => $lugares,
    "temperaturas" => $temperaturas
]);
?>