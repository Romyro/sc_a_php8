<?php
include("../../adodb/adodb.inc.php"); 
include('../../Connections/conex.php');
//session_start();
$db = NewADOConnection("mysql"); 
$db-> Connect("$hostname", "$username", "$password", "$database") or die ("No es posible conectar!"); 
$id = ""; $texto =""; $total=0;
$id = $_GET[id]; 
$numero = "";
$numero = $_GET[numero];
if(id!=""){
	$sql = "SELECT texto FROM acres_textos WHERE acres_id LIKE '".$id."'";
	$result = $db->Execute($sql) or die("Error en consulta: $sql. " . $db->ErrorMsg());
	$total = $result->RecordCount(); 
	if($total==0){$texto = "ERROR no se encontró el texto en la tabla acres_texto"; }
	else{$texto =  $result->fields['texto']; }
}else{$texto="ERROR al leer id"; }

?>


<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN"
"http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml" lang="en" xml:lang="en">
<head>
	<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
	<meta http-equiv="Expires" content="Mon, 01 Jan 1990 00:00:01 GMT">
	<title>ACORDADAS | CONSULTAR</title>
	<link href="css/estilo.css" rel="stylesheet" type="text/css" media="screen" />

<style>
*{margin:0; padding:0; font-family: Arial, sans-serif;}
body{background-color:#FFFFFF;}
</style>


</head>
<body>
<div id="contenedor">
	<?php echo $texto; ?>
</div>
</body>
</html>