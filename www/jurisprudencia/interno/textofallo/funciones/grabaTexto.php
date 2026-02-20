<?php
include("../../adodb/adodb.inc.php"); 
include("../../conex.php");
include("php_basicas.php"); 
$db = NewADOConnection("mysql"); 
$db-> Connect("$hostname", "$username", "$password", "$database") or die ("No es posible conectar!"); 
?>
<?php
$grabado = false;
foreach($_POST as $clave => $valor){	
	$_POST[$clave] = trim($valor);
	//echo $clave."=".$_POST[$clave]."\n";	
}
$texto = utf8_decode($texto);
$queryGraba = "UPDATE ".$tabla."_fallos SET f_completo = '$texto',
                                            existefallo = 's'
			   WHERE id = $id";	
//echo $queryGraba;
$ADODB_FETCH_MODE = ADODB_FETCH_ASSOC;
$resultFallo = $db->Execute($queryGraba) or die("Error in query: $query. " . $db->ErrorMsg()); 
$db->Close(); 
$grabado = "1";
echo $grabado;
?>