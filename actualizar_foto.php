<?php
require_once 'conexion.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !isset($_POST['id'])) {
    header("Location: index.php");
    exit;
}
$id = (int)$_POST['id'];

// carpeta donde guardamos fotos
$uploadDir = __DIR__ . '/imagenes/';
$webDir = 'imagenes/'; // ruta relativa para almacenar en DB

// crear carpeta si no existe
if (!is_dir($uploadDir)) {
    mkdir($uploadDir, 0755, true);
}

if (!isset($_FILES['foto']) || $_FILES['foto']['error'] !== UPLOAD_ERR_OK) {
    die("Error en la subida de archivo. <a href='index.php'>Volver</a>");
}

// validaciones
$file = $_FILES['foto'];
$maxSize = 2 * 1024 * 1024; // 2MB
if ($file['size'] > $maxSize) {
    die("Archivo muy grande. Máx 2MB. <a href='index.php'>Volver</a>");
}

$allowed = ['jpg','jpeg','png'];
$ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
if (!in_array($ext, $allowed)) {
    die("Extensión no permitida. Solo jpg, jpeg, png. <a href='index.php'>Volver</a>");
}

// opcional: comprobar MIME type
$finfo = finfo_open(FILEINFO_MIME_TYPE);
$mime = finfo_file($finfo, $file['tmp_name']);
finfo_close($finfo);
$allowed_mimes = ['image/jpeg','image/png'];
if (!in_array($mime, $allowed_mimes)) {
    die("Tipo de archivo inválido. <a href='index.php'>Volver</a>");
}

// generar nombre único
$nombreNuevo = uniqid('fot_') . '.' . $ext;
$rutaServidor = $uploadDir . $nombreNuevo;
$rutaDB = $webDir . $nombreNuevo;

// Antes de mover, obtener nombre de foto vieja para borrarla luego
$stmt = mysqli_prepare($conex, "SELECT FOT_APR FROM aprendiz WHERE ID_APR = ?");
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$res = mysqli_stmt_get_result($stmt);
$old = null;
if ($res && mysqli_num_rows($res) > 0) {
    $row = mysqli_fetch_assoc($res);
    $old = $row['FOT_APR'];
}
mysqli_stmt_close($stmt);

// mover archivo
if (!move_uploaded_file($file['tmp_name'], $rutaServidor)) {
    die("No se pudo guardar la imagen. <a href='index.php'>Volver</a>");
}

// actualizar DB con prepared statement
$sql = "UPDATE aprendiz SET FOT_APR = ? WHERE ID_APR = ?";
$stmt2 = mysqli_prepare($conex, $sql);
mysqli_stmt_bind_param($stmt2, "si", $rutaDB, $id);
$ok = mysqli_stmt_execute($stmt2);
mysqli_stmt_close($stmt2);
mysqli_close($conex);

if ($ok) {
    // borrar archivo viejo si existe y no es default
    if (!empty($old) && file_exists(__DIR__.'/'.$old) && strpos($old, 'default') === false) {
        @unlink(__DIR__.'/'.$old);
    }
    echo "<p>Foto actualizada correctamente. <a href='index.php'>Volver al listado</a></p>";
} else {
    // en caso de fallo, borrar la nueva subida para no dejar basura
    @unlink($rutaServidor);
    echo "<p>Error al actualizar la BD. <a href='index.php'>Volver</a></p>";
}
?>
