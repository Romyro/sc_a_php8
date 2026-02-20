<?php
session_start();
error_reporting(E_ALL);
header('Content-Type: text/html; charset=UTF-8');
include('../../../adodb/adodb.inc.php');
include('../../../Connections/bibli.php');
include('buscador.inc.php');
$db = NewADOConnection("mysql"); 
$db-> Connect("$hostname", "$username", "$password", "$database","charset=UTF8") or die ("No es posible conectar!");
?>

<?php
foreach($_POST AS $clave => $valor){
	${$clave} = utf8_decode($valor); 
	//${$clave} = $valor; 	
	//echo $clave."=".$valor."<br>";	
} //exit;



if ($funcion == "listarVoces"){ 
	// $voz	
	$sale = "";
	$sql = "SELECT DISTINCT v.voz AS v
			FROM sc_voces AS v 
			WHERE ( 
				v.voz LIKE '% ". $voz."%' 		
				OR v.voz LIKE '".$voz."%' 
			)
			ORDER BY v.voz";
	
	$res = $db->Execute($sql) or die("Error: $sql. " . $db->ErrorMsg());		
	$can = $res->RecordCount(); //echo "<br>".$sql."<br>".$can; exit;
		
	if ( $can > 0 ) { $sale.= registros($db,$res,$can,"sc","listarVoces"); }
	else { $sale = "Sin Coincidencias"; }	
	echo utf8_encode($can."@@".$sale);	
}



?>