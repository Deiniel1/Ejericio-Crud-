<?php
require_once 'conexion.php';
if (!isset($_POST['id'])) {
    header("Location: index.php");
    exit;
}
$id = (int)$_POST['id'];

$sql = "SELECT FOT_APR, NOM_APR, APE_APR FROM aprendiz WHERE ID_APR = ?";
$stmt = mysqli_prepare($conex, $sql);
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$res = mysqli_stmt_get_result($stmt);
if (!$res || mysqli_num_rows($res) === 0) {
    echo "<p>No existe el registro. <a href='index.php'>Volver</a></p>";
    exit;
}
$reg = mysqli_fetch_assoc($res);
$foto = !empty($reg['FOT_APR']) ? $reg['FOT_APR'] : 'imagenes/default.jpg';
?>
<!doctype html>
<html>
<head><meta charset="utf-8"><title>Actualizar foto</title></head>
<body>
<h2>Actualizar foto de <?= htmlspecialchars($reg['NOM_APR'].' '.$reg['APE_APR']) ?></h2>
<p>Foto actual:</p>
<img src="<?= htmlspecialchars($foto) ?>" alt="foto" width="150" height="150"><br><br>

<form action="actualizar_foto.php" method="post" enctype="multipart/form-data">
  <input type="hidden" name="id" value="<?= $id ?>">
  Seleccione nueva foto (jpg, jpeg, png) máximo 2MB:<br>
  <input type="file" name="foto" accept=".jpg,.jpeg,.png" required><br><br>
  <input type="submit" value="Actualizar foto">
</form>
<p><a href="index.php">Volver al listado</a></p>
</body>
</html>
<?php
mysqli_close($conex);
?>
