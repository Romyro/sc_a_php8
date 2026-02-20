<?php
include("../../adodb/adodb.inc.php"); 
include("../../conex.php");
include("php_basicas.php"); 
$db = NewADOConnection("mysql"); 
$db-> Connect("$hostname", "$username", "$password", "$database") or die ("No es posible conectar!"); 
?>
<?php
$ADODB_FETCH_MODE = ADODB_FETCH_ASSOC;
if($_GET[funcion]=="elimina"){
$grabado = 0;
$id = $_GET[id];
$tabla = $_GET[tabla];
$oculta = $_GET[oculta];
$motivo = $_GET[motivo];

if($oculta == 0){
	$query = "UPDATE ".$tabla."_fallos SET f_completo = '', existefallo = '' WHERE id = $id";
}else{
	if($oculta == 1){
		$query = "UPDATE ".$tabla."_fallos SET existefallo = '".$motivo."' WHERE id = $id";
	}
}
$result = $db->Execute($query) or die("Error in query: $query. " . $db->ErrorMsg()); 
$modificado = $db->Affected_Rows() ;
$db->Close(); 
echo $modificado."@".$oculta;
}
/*
$ADODB_FETCH_MODE = ADODB_FETCH_ASSOC;
$result = $db->Execute($query) or die("Error in query: $query. " . $db->ErrorMsg()); 
$db->Close(); 
$grabado = 1;
echo $grabado;
*/
?>