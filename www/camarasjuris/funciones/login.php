<?php error_reporting(E_ALL);
include("../../biblioteca/adodb/adodb.inc.php"); 
include('../../Connections/bibli.php');
header("Cache-Control: no-store, no-cache, must-revalidate"); 
$db = NewADOConnection("mysql"); 
$db-> Connect("$hostname", "$username", "$password", "$database") or die ("No es posible conectar!"); 
?>

<?php
if($_GET['usuario'] && $_GET['clave']){
	$usuario = $_GET[usuario];
	$clave = $_GET[clave];
		
	$query = "SELECT * FROM cam_usuarios WHERE usuario LIKE '".$usuario."' ";
	$query.= "AND clave LIKE '".$clave."' ";
	//$query.= "AND permiso < 3"; //echo $query; exit;	
	$result = $db->Execute($query) or die("Error in query: $query. " . $db->ErrorMsg());
	$can = $result->RecordCount();
	echo $can;
	$db->Close();
}else{echo '2';}
?>
