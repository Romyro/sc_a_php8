<?php
/**
	................ VARIABLE DE INGRESO .........................
			$SID : sesion activa;
	..............................................................
**/
if ($SID) {
			session_id($SID);
			session_start();
			if ($_SESSION['LSID'] != $SID) {$error = 1;}
			}
if (!$SID || $error == 1) {exit;}

require("/dat/php/biblioteca.php");
require("/dat/php/bases.php");
$link=abrir("juris_carga");

/**
..................VARIABLES DE ENTRADA....................
$sobre	:	base sobre la que se borra (fallos,sumarios);
$fallo	:	Número del fallo a borrar;
$sumario:	Número del sumario a borrar;
..........................................................
**/
?><?php
if ($sobre=='oref') { // variables de ingreso: $sobre=oref; $id=id a borrar;$Fid=id del fallo
	$ref = mysql_query("DELETE from sc_r_fallos where id = '$id'",$link);
	echo "<br><br><br><br><br><br><font face='Arial, Helvetica, sans-serif' size='4'><b><center>REGISTRO BORRADO SATISFACTORIAMENTE</b></center></font>";
	echo "<script>";
	echo "location.href='../carga/modifica_oref.php?SID=$SID&id=$Fid';";
	echo "</script>";
	exit;
}
if ($sobre=='sumario') {
$nsumario = '';
	$sum = mysql_query("DELETE from sc_referencias where sumario = '$sumario'",$link);
	$sum = mysql_query("DELETE from sc_sumarios where sumario = '$sumario'",$link);
	$sum = mysql_query("SELECT * from sc_fallos where fallo='$fallo'",$link);
		$hay = mysql_fetch_array($sum);
		$arra = explode("-",$hay["relacionados"]);
		for ($i=0;$i<count($arra);$i++) {
			if ($arra[$i]!=$sumario) {
							if ($nsumario) {$nsumario .="-";}
							$nsumario .= $arra[$i];
							}
			} // for
	$sum = mysql_query("UPDATE sc_fallos set relacionados = '$nsumario' where fallo = '$fallo'");
print("
		<script>
		alert('REGISTRO BORRADO SATISFACTORIAMENTE');
		location.href='../carga/modifica_sumarios.php?SID=$SID&accion=$accion&nfallo=$fallo';
		</script>
		");
exit;
}
if ($sobre=='fallo') {
	$sum=mysql_query("SELECT sc_referencias.id from sc_sumarios,sc_referencias where sc_referencias.sumario = sc_sumarios.sumario and sc_sumarios.fallo ='$fallo'",$link);
	$total = mysql_num_rows($sum);
	for ($i=0;$i<$total;$i++) {
			$hay =mysql_fetch_array($sum);
			$reg = $hay["id"];
			$borra=mysql_query("DELETE FROM sc_referencias where id = '$reg'");
			}
	$borrar = mysql_query("DELETE from sc_sumarios where fallo ='$fallo'",$link);
	$borrar = mysql_query("DELETE from sc_fallos where fallo = '$fallo'",$link);
}
print("
		<script>
		alert('REGISTRO BORRADO SATISFACTORIAMENTE');
		parent.opener.parent.inferior.location.href='../carga/carga.php?SID=$SID';
		parent.window.close();
		</script>
		");
exit;
?>
<html>
<head>
<title>borrar registros</title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
</head>
<body bgcolor="#FFFFFF" text="#000000">
</body>
</html>
