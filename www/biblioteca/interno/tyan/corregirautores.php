<?php require_once('../../../Connections/juris_carga.php'); ?>
<?php
mysql_select_db($database_juris_carga, $juris_carga);
$query_bEjemplares = "SELECT * FROM tyan_ejemplares ORDER BY tyan_ejemplares.id_ejemplar";
$bEjemplares = mysql_query($query_bEjemplares, $juris_carga) or die(mysql_error());
$row_bEjemplares = mysql_fetch_assoc($bEjemplares);
$totalRows_bEjemplares = mysql_num_rows($bEjemplares);
?>
<?php

for($i = 0; $i<= mysql_num_rows($bEjemplares) - 1; $i++){
    if (!mysql_data_seek($bEjemplares, $i)) {
        echo "Cannot seek to row $i: " . mysql_error() . "\n";
        continue;
    }

    if (!($row = mysql_fetch_assoc($bEjemplares))) {
        continue;
    }

    echo "i: ".$i."<br>Id_ejemplar: ".$row['id_ejemplar']."<br>Inventario: ".$row['inventario'].'<br>Título: '.$row['titulo'].'<br><br>Autor: '.$row['autor'].'<br><br>Ubicación: '.$row['ubicacion']. "<br /><br>\n";
	
	$id_ejemplar = $row['id_ejemplar'];
	
	$autor = str_replace('Romy','',$row['autor']);
	$autor = str_replace('ELUANI','',$autor);
	
	echo "Autor/es: ".$autor."<br>";
	//Actualizar Tabla
	$sql = "UPDATE tyan_ejemplares SET autor = '$autor' WHERE id_ejemplar = $id_ejemplar";
	echo"<br>sql: ".$sql."<br>";
	$result = mysql_query($sql, $juris_carga);
	if(!mysql_error()){echo "<br>ACTUALIZACION EXITOSA<br><hr><br>";}
	else{echo "ERROR AL ACTUALIZAR - ".mysql_errno().": ".mysql_error()."<br><hr><br>";}
}

?>
<?php
/*
for ($i = mysql_num_rows($bEjemplares) - 1; $i >= 0; $i--) {
    if (!mysql_data_seek($bEjemplares, $i)) {
        echo "Cannot seek to row $i: " . mysql_error() . "\n";
        continue;
    }

    if (!($row = mysql_fetch_assoc($bEjemplares))) {
        continue;
    }

    echo $row['id_ejemplar'].' - '.$row['inventario'].' - '.$row['titulo'].'<br>'.$row['autor'].'<br>'.$row['ubicacion']. "<br /><hr><br>\n";
}
*/
?>

<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN" "http://www.w3.org/TR/html4/loose.dtd">
<html>
<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<title>CORREGIR AUTORES</title>
</head>

<body>
<form name="form1" method="post" action="">

  <table width="100%"  border="0" cellspacing="0" cellpadding="0">
      <tr>
        <td>id_ejemplar:
        <input name="textfield" type="text" value="<?php echo $row_bEjemplares['id_ejemplar']; ?>"></td>
      </tr>
      <tr>
        <td>inventario:
        <input name="textfield" type="text" value="<?php echo $row_bEjemplares['inventario']; ?>"></td>
      </tr>
      <tr>
        <td>título:
        <input name="textfield" type="text" value="<?php echo $row_bEjemplares['titulo']; ?>"></td>
      </tr>
      <tr>
        <td>Autor:
        <textarea name="textarea" cols="70"><?php echo $row_bEjemplares['autor']; ?></textarea></td>
      </tr>
      <tr>
        <td>ubicacion:
        <input name="textfield" type="text" value="<?php echo $row_bEjemplares['ubicacion']; ?>"></td>
      </tr>
      <tr>
        <td>&nbsp;</td>
      </tr>
      <tr>
        <td>&nbsp;</td>
      </tr>
    </table>
</form>
</body>
</html>
<?php
mysql_free_result($bEjemplares);
?>
