<?php session_start(); ?>
<?php 
include("../../adodb/adodb.inc.php"); 
include("../../../../Connections/conex.php");
include("php_basicas.php"); 
$db = NewADOConnection("mysql"); 
$db-> Connect("$hostname", "$username", "$password", "$database") or die ("No es posible conectar!"); 
?>
<?php
foreach($_POST as $clave => $valor){	
	$_POST[$clave] = trim($valor);
	//echo $clave."=".$_POST[$clave];
}

$ADODB_FETCH_MODE = ADODB_FETCH_ASSOC;

//buscar en la tabla fallos
if($bd=="SC"){
	$query = "SELECT * FROM sc_fallos WHERE sc_fallos.id LIKE '".$id."'";			
}else{
	if($bd=="CCI"){
		$query = "SELECT * FROM cc_fallos WHERE cc_fallos.id LIKE '".$id."'";			
	}else{
		if($bd=="JCI"){
			$query = "SELECT * FROM jci_fallos WHERE jci_fallos.id LIKE '".$id."'";					
		}else{
			//mensaje de error
		}
	}
}

$result = $db->Execute($query) or die("Error in query: $query. " . $db->ErrorMsg()); 
if($result->RecordCount()!=0){
	$texto = $result->fields['f_completo'];
	$texto = normalHtml($texto);
}else{$texto="ERROR No Existe El Texto Del Fallo";}
$db->Close();
echo $texto;
?>