<?php
require_once 'conexion.php';

if (!isset($_POST['id'])) {
    header("Location: index.php");
    exit;
}
$id = (int)$_POST['id'];

$sql = "SELECT * FROM aprendiz WHERE ID_APR = ?";
$stmt = mysqli_prepare($conex, $sql);
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$res = mysqli_stmt_get_result($stmt);
if (!$res || mysqli_num_rows($res) === 0) {
    echo "<p>No existe el registro con ID {$id}. <a href='index.php'>Volver</a></p>";
    exit;
}
$reg = mysqli_fetch_assoc($res);
mysqli_free_result($res);
?>
<!doctype html>
<html>
<head><meta charset="utf-8"><title>Editar aprendiz #<?= $id ?></title></head>
<body>
<h2>Editar aprendiz ID <?= $id ?></h2>
<form action="actualizar_texto.php" method="post">
  <input type="hidden" name="id" value="<?= $id ?>">
  Nombre:<br>
  <input type="text" name="nom" value="<?= htmlspecialchars($reg['NOM_APR']) ?>" required><br><br>
  Apellido:<br>
  <input type="text" name="ape" value="<?= htmlspecialchars($reg['APE_APR']) ?>" required><br><br>
  Tipo documento:<br>
  <input type="text" name="tdo" value="<?= htmlspecialchars($reg['TDO_APR']) ?>"><br><br>
  Documento:<br>
  <input type="text" name="ndo" value="<?= htmlspecialchars($reg['NDO_APR']) ?>"><br><br>
  Teléfono:<br>
  <input type="text" name="tel" value="<?= htmlspecialchars($reg['TEL_APR']) ?>"><br><br>

  <input type="submit" value="Actualizar Datos">
</form>

<p><a href="index.php">Volver al listado</a></p>
</body>
</html>
<?php
mysqli_close($conex);
?>
