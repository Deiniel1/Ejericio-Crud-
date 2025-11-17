<?php
require_once 'conexion.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !isset($_POST['id'])) {
    header("Location: index.php");
    exit;
}

$id = (int)$_POST['id'];
$nom = trim($_POST['nom'] ?? '');
$ape = trim($_POST['ape'] ?? '');
$tdo = trim($_POST['tdo'] ?? '');
$ndo = trim($_POST['ndo'] ?? '');
$tel = trim($_POST['tel'] ?? '');

// Validaciones básicas
if (empty($nom) || empty($ape)) {
    echo "El nombre y apellido son obligatorios. <a href='editar.php'>Volver</a>";
    exit;
}

// Prepared statement para update
$sql = "UPDATE aprendiz SET NOM_APR=?, APE_APR=?, TDO_APR=?, NDO_APR=?, TEL_APR=? WHERE ID_APR=?";
$stmt = mysqli_prepare($conex, $sql);
if (!$stmt) {
    die("Error prepare: " . mysqli_error($conex));
}
mysqli_stmt_bind_param($stmt, "sssssi", $nom, $ape, $tdo, $ndo, $tel, $id);
$ok = mysqli_stmt_execute($stmt);
mysqli_stmt_close($stmt);
mysqli_close($conex);

if ($ok) {
    echo "<p>Registro actualizado correctamente. <a href='index.php'>Volver al listado</a></p>";
} else {
    echo "<p>Error al actualizar: " . htmlspecialchars(mysqli_error($conex)) . "</p>";
}
?>
