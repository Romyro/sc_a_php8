<?php
error_reporting(E_ALL);
header('Content-Type: text/html; charset=UTF-8');
include('../../../adodb/adodb.inc.php');
include('../../../Connections/bibli.php');
$db = NewADOConnection("mysql"); 
$db-> Connect("$hostname", "$username", "$password", "$database","charset=UTF8") or die ("No es posible conectar!");
?>

<?php
foreach($_POST AS $clave => $valor){
	${$clave} = utf8_decode($valor); 
	//${$clave} = $valor; 	
	//echo $clave."=".$valor."<br>";	
} //exit;

if ( $funcion == "soloFal" ){
	// $tabla, $fallo		
	$f_completo = "";
		
	$sql = "SELECT f.f_completo ";						
	switch (strtoupper($tabla)){
		case "SC": $sql.= "FROM sc_fallos AS f "; break;			
		case "JC": $sql = ""; break;		
		default:
			$sql.= "FROM cc_fallos AS f ";	
			break;
	} // switch
	
	$sql.= "WHERE f.fallo  LIKE '".$fallo."' "; 
	$res = $db->Execute($sql) or die("Error: $sql. " . $db->ErrorMsg());		
	$can = $res->RecordCount(); 		
	if ( $can > 0 ) {		
		if ( isset($res->fields['f_completo']) ){ $f_completo = $res->fields['f_completo']; }			
	}	
	echo utf8_encode($f_completo);
}
?>