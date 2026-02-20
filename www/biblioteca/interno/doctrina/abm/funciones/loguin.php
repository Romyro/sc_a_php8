<?php
include("../../../adodb/adodb.inc.php"); 
include('../../../../../Connections/bibli.php');
header("Cache-Control: no-store, no-cache, must-revalidate"); 
$db = NewADOConnection("mysql"); 
$db-> Connect("$hostname", "$username", "$password", "$database") or die ("No es posible conectar!"); 
?>
<?php
foreach($_POST AS $clave => $vale) {
	//${$clave} = $vale;
	${$clave} = utf8_decode($vale);
	//echo $clave." = ".$vale."\n";
}
//exit;	
?>
<?php
if($funcion=="loguear"){
	$query = "SELECT * FROM bib_usuarios ";
	$query.= "WHERE usuario LIKE '".$usuario."' ";
	$query.= "AND clave LIKE '".$clave."' ";
	$result = $db->Execute($query) or die("Error:  $query. " . $db->ErrorMsg());
	$cant = $result->RecordCount(); //echo $cant;	
	if($cant==1){
		$nombre = $result->fields['nombre'];
		$permiso = $result->fields['permiso'];
		
		
		
		
	}//($cant==1)
		
}
?>