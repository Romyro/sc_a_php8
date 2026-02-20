<?php include("../../adodb/adodb.inc.php"); ?>
<?php include("../../../Connections/conex.php"); ?>

<?php
$db = NewADOConnection("mysql"); 
$db-> Connect("$hostname", "$username", "$password", "$database") or die ("No es posible conectar!"); 
?>
<?php


if ($_GET[usuario] && $_GET[clave]){
	$usuario = $_GET[usuario];
	$clave = $_GET[clave];
		
	$query = "SELECT * FROM juris_usuarios WHERE usuario LIKE '".$usuario."'  AND clave LIKE '".$clave."'";
	//echo $query; exit;
	$result = $db->Execute($query);// or die("Error in query: $query. " . $db->ErrorMsg());
	if($result==true){
		$cant = $result->RecordCount();
		if($cant==1){echo '1';}
		else{echo '0';}
	}else{echo '2';}
	$db->Close();
}else{echo '2';}
?>
