<?php
include("../../adodb/adodb.inc.php"); 
include('../../../../Connections/conex.php');
header("Cache-Control: no-store, no-cache, must-revalidate"); 
$db = NewADOConnection("mysql"); 
$db-> Connect("$hostname", "$username", "$password", "$database") or die ("No es posible conectar!"); 
?>
<?php //include("../../adodb/adodb.inc.php"); //casa?>
<?php //include('conex.php'); //casa ?>
<?php


if ($_GET[usuario] && $_GET[clave]){
	$usuario = $_GET[usuario];
	$clave = $_GET[clave];
		
	$query = "SELECT * FROM bib_usuarios WHERE usuario LIKE '".$usuario."' ";
	$query.= "AND clave LIKE '".$clave."' ";
	$query.= "AND permiso < 3"; //echo $query; exit;
	
	$result = $db->Execute($query) or die("Error in query: $query. " . $db->ErrorMsg());
	$can = $result->RecordCount();
	echo $can;
	/*if($result==true){
		$cant = $result->RecordCount();
		echo $cant; exit;
		if($cant==1){echo '1';}
		else{echo '0';}
	}else{echo '2';}*/
	$db->Close();
}else{echo '2';}
?>
