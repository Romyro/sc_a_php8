<?php error_reporting(E_ALL);
/*ini_set('session.gc_maxlifetime', 14400);
session_set_cookie_params(14400); // 4 horas
session_start();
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
?>
<?php

if ( $funcion == "buscar_mini" ) {
	//  $fecha, $numero, $caratula
	
	$sale = "";	
	$C = array();
	
	if ( $fecha != "" ) { $fecha = str_replace("-", "", $fecha); } 
	
	$pos = strpos($numero,"/");
	if( $pos !== false ) { 
		$Num = explode("/",$numero);
		$numero = $Num[0];
	}	
	
	$caratula = trim($caratula);
	if ( $caratula != "" ){
		$pos = strpos($caratula," ");
		if( $pos !== false ) { $C = explode(" ",$caratula); }
		else { array_push($C,$caratula); }
	}
	
	$sql = "SELECT f.id AS fallo, f.fecha, f.expediente, f.actor, f.competencia, f.tipo, f.usuario AS usuarioF,  
			COUNT(s.sumario) AS cS, COUNT(s.sumensc) AS cS_subidos, 
			(COUNT(s.sumario) - COUNT(s.sumensc)) AS cS_diferencia 
			FROM cor_fallos AS f 
			LEFT JOIN cor_sumarios AS s ON f.id = s.fallo 
			WHERE f.expediente NOT LIKE '' ";
			if ( $fecha != "" ) { $sql.= "AND f.fecha = '".$fecha."' "; }
			if ( $numero != "" ) { $sql.= "AND f.expediente LIKE '".$numero."%' "; }
			for ( $i = 0; $i < count($C); $i++ ) {
				$sql.= "AND f.actor LIKE '%".$C[$i]."%' ";
			}
	$sql.= "GROUP BY f.id ";
	$sql.= "ORDER BY f.fecha DESC ";	
	$res = $db->Execute($sql) or die("Error: $sql. " . $db->ErrorMsg());
	$can = $res->RecordCount();	//echo "<br>sql: $sql <br>can $can <br>";
	
	$sale = $can."@@";
	
	if ( $can == 0 || $can > 1 ) {
		$sale.= '<div class="cantidad">Coincidencias: '.$can.'</div>';
		if ( $can > 1 ) {
			$sale.= '<table id="tabla-listado">';
				$sale.= '<thead>'; 
					$sale.= encabezado("buscar_mini");
				$sale.= '</thead>';
				$sale.= '<tbody>';
					$sale.= registros($db,$res,$can,"buscar_mini"); 
				$sale.= '</tbody>';
			$sale.= '</table>';
				
		} // $can > 1
	}
	
	if ( $can == 1 ) {
		$fallo = 0;
		if(isset($res->fields["fallo"])){$fallo = $res->fields["fallo"]; } 
		$sale.= $fallo;
	}
	
	echo utf8_encode($sale);
}
*/



?>
