<?php
// conexion.php - editar con tus credenciales
$DB_HOST = 'localhost';
$DB_USER = 'root';
$DB_PASS = '123456';
$DB_NAME = 'schema.sql';

$conex = mysqli_connect($DB_HOST, $DB_USER, $DB_PASS, $DB_NAME);
if (!$conex) {
    die("Error de conexión: " . mysqli_connect_error());
}
mysqli_set_charset($conex, "utf8mb4");
?>
