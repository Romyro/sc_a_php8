<?php error_reporting(E_ALL);
include("../../biblioteca/adodb/adodb.inc.php"); 
include('../../Connections/bibli.php');
header("Cache-Control: no-store, no-cache, must-revalidate"); 
$db = NewADOConnection("mysql"); 
$db-> Connect("$hostname", "$username", "$password", "$database") or die ("No es posible conectar!"); 
?>

<?php
foreach($_POST AS $clave => $valor) {
	${$clave} = utf8_decode($valor);
	//echo $clave." = ".$valor."\n";
}
//exit;
?>
<?php

if($funcion=="verifica"){
	$can=0; $resp="";
	$query = "SELECT * FROM cam_usuarios WHERE usuario LIKE '".$usuario."' ";
	$query.= "AND clave LIKE '".$clave."' "; // echo $query; exit;
	//$query.= "AND permiso < 3"; //echo $query; exit;	
	$result = $db->Execute($query) or die("Error in query: $query. " . $db->ErrorMsg());
	$can = $result->RecordCount();
	$resp.= $can."@@";
	if($can>0){	
		//$id_usuario = $result->fields['id_usuario']; $resp.= $id_usuario."@@";
		//$usuario = $result->fields['usuario']; $resp.= $usuario."@@";
		//$clave = $result->fields['clave']; $resp.= $clave."@@";			
		$apenom = $result->fields['apenom']; $resp.= $apenom."@@";
		$tribunal = $result->fields['tribunal']; $resp.= $tribunal;
	}
	$db->Close();
	echo utf8_encode($resp);
}

?>
