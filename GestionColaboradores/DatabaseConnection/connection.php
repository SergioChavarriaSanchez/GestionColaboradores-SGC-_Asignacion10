<?php

//Datos de conexión
$host = "localhost";
$dbname = "sistema_nomina";
$user = "root";
$password = "admin$1234";

//Crear conexión con PDO
try {
    $conexion = new PDO("mysql:host=$host;dbname=$dbname", $user, $password);
    $conexion->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    echo "Error de conexión: " . $e->getMessage();
}
?>