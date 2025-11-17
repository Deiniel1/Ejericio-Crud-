<?php
require_once 'conexion.php';
?>
<!doctype html>
<html>
<head><meta charset="utf-8"><title>Listado Aprendices</title></head>
<body>
<h2>Listado de aprendices</h2>
<p><a href="buscar.php">Buscar / Editar por ID</a></p>
<table border="1" cellpadding="6" cellspacing="0">
<tr>
  <th>ID</th><th>Nombre</th><th>Apellido</th><th>Tel</th><th>Foto</th><th>Acciones</th>
</tr>
<?php
$sql = "SELECT ID_APR, NOM_APR, APE_APR, TEL_APR, FOT_APR FROM aprendiz ORDER BY ID_APR DESC";
$res = mysqli_query($conex, $sql);
while ($row = mysqli_fetch_assoc($res)) {
    $id = (int)$row['ID_APR'];
    $foto = !empty($row['FOT_APR']) ? htmlspecialchars($row['FOT_APR']) : 'imagenes/default.jpg';
    echo "<tr>";
    echo "<td>{$id}</td>";
    echo "<td>".htmlspecialchars($row['NOM_APR'])."</td>";
    echo "<td>".htmlspecialchars($row['APE_APR'])."</td>";
    echo "<td>".htmlspecialchars($row['TEL_APR'])."</td>";
    echo "<td><img src=\"{$foto}\" alt=\"foto\" width=\"80\" height=\"80\"></td>";
    echo "<td>
            <form style='display:inline' method='post' action='editar.php'>
              <input type='hidden' name='id' value='{$id}'>
              <input type='submit' value='Editar'>
            </form>
            <form style='display:inline' method='post' action='form_foto.php'>
              <input type='hidden' name='id' value='{$id}'>
              <input type='submit' value='Actualizar foto'>
            </form>
          </td>";
    echo "</tr>";
}
mysqli_free_result($res);
mysqli_close($conex);
?>
</table>
</body>
</html>
