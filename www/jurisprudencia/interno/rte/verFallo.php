<?php require_once('../../../Connections/juris_carga.php'); ?>
<?php require_once('../funciones/php_basicas.php'); ?>
<?php
/*
mysql_select_db($database_juris_carga, $juris_carga);
$query_bFallo = "SELECT * FROM sc_fallos WHERE sc_fallos.id = $id";
$bFallo = mysql_query($query_bFallo, $juris_carga) or die(mysql_error());
$row_bFallo = mysql_fetch_assoc($bFallo);
$totalRows_bFallo = mysql_num_rows($bFallo);
*/
$id = $_GET[id];
$bd = $_GET[base];

if($bd=='sc'){$query_bFallo = "SELECT * FROM sc_fallos WHERE sc_fallos.id = $id";}	
else{
	if($bd=='cc'){$query_bFallo = "SELECT * FROM cc_fallos WHERE cc_fallos.id = $id";}		
}
mysql_select_db($database_juris_carga, $juris_carga);		
$bFallo = mysql_query($query_bFallo, $juris_carga) or die(mysql_error());
$row_bFallo = mysql_fetch_assoc($bFallo);
$totalRows_bFallo = mysql_num_rows($bFallo);	
mysql_free_result($bFallo);
echo normalHtml($row_bFallo['f_completo']);

?>
<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN" "http://www.w3.org/TR/html4/loose.dtd">
<html>
<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<title></title>
</head>

<body>

</body>
</html>
<?php

?>
