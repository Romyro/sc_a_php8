<?php error_reporting(E_ALL);
header('Content-Type: text/html; charset=UTF-8'); 
include("../../../../adodb/adodb.inc.php"); 
include('../../../../Connections/conex.php');
include('registros.inc.php');
$db = NewADOConnection("mysql"); 
$db-> Connect("$hostname", "$username", "$password", "$database") or die ("No es posible conectar!"); 
?>
<?php
foreach($_POST AS $clave => $valor) {
	${$clave} = utf8_decode($valor); //echo $clave." = ".$valor."\n";	
} //exit;


/*
if ( $funcion == "listarMaterias" ) {
	
	$sale = "";
	
	$sql = "SELECT s.materia, COUNT(s.sumario) AS cS 
			FROM cor_sumarios AS s 
			INNER JOIN cor_fallos AS f ON f.id = s.fallo 
			WHERE s.sumario > 0 ";
	$sql.=  restrictores($juez,$tipoVoto,$materia,$voces,$fecha,$causa,$libro,$fojas,$libre,$compet);
	$sql.= "GROUP BY s.materia 
			ORDER BY s.materia ASC "; 	
	$res = $db->Execute($sql) or die("Error: $sql. " . $db->ErrorMsg());		
	$can = $res->RecordCount(); //echo "<br>".$sql."<br>".$can; exit; 	
	$sale = $can."@@";
	if ( $can > 0 ) { 
		$sale.= registros ($db, $res, $can, "listarMaterias"); 
	}
	echo utf8_encode($sale);
	exit;
	
}
*/

if ($funcion == "listarVoces"){ 
	// $voz	
	$sale = "";
	$sql = "SELECT DISTINCT v.voz AS vozTesauro
			FROM cor_voces AS v 
			WHERE (
				v.voz LIKE '%".$voz."%' 				
			)
			ORDER BY v.voz";
	
	$res = $db->Execute($sql) or die("Error: $sql. " . $db->ErrorMsg());		
	$can = $res->RecordCount(); //echo "<br>".$sql."<br>".$can; exit;
		
	if ( $can > 0 ) { 
		//$sale.= '<div id="esTesauro">';
		$sale.= registros($db,$res,$can,"listarVoces");
		//$sale.= '</div>'; 
	} else { $sale = "Sin Coincidencias"; }	
	echo utf8_encode($can."@@".$sale);	
}
?>
