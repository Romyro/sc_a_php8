<?php //require_once('../../../../Connections/juris_carga.php'); ?>
<?php
/*mysql_select_db($database_juris_carga, $juris_carga);
$query_Recordset1 = "SELECT * FROM juris_usuarios WHERE juris_usuarios.usuario LIKE 'corte' AND juris_usuarios.clave='corte'";
$Recordset1 = mysql_query($query_Recordset1, $juris_carga) or die(mysql_error());
$row_Recordset1 = mysql_fetch_assoc($Recordset1);
$totalRows_Recordset1 = mysql_num_rows($Recordset1);
echo $totalRowx_Recorset1; mysql_free_result($Recordset1);exit;
*/
?>
<?php
require_once("../../adodb/adodb.inc.php"); 
require_once('../../../../Connections/conex.php');
header("Cache-Control: no-store, no-cache, must-revalidate"); 
$db = NewADOConnection("mysql"); 
$db-> Connect("$hostname", "$username", "$password", "$database") or die ("No es posible conectar!"); 
?>
<?php


if ($_GET[usuario] && $_GET[clave]){
	$usuario = $_GET[usuario];//echo $usuario."<br>";exit;
	$clave = $_GET[clave];
		
	$query = "SELECT * FROM juris_usuarios WHERE usuario LIKE '".$usuario."'  AND clave LIKE '".$clave."'"; //echo $query; exit;
	$result = $db->Execute($query);// or die("Error in query: $query. " . $db->ErrorMsg()); 
	//echo $result;
	//$c= $result->RecordCount; echo $c; exit;
	
	if($result==true){
		$cant = $result->RecordCount();
		if($cant==1){echo '1';}
		else{echo '0';}
	}else{echo '2';}
	$db->Close();
}else{echo '2';}


?>
