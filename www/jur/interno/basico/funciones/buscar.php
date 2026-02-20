<?php error_reporting(E_ALL);
ini_set('session.gc_maxlifetime', 14400);
session_set_cookie_params(14400); // 4 horas
session_start();
header('Content-Type: text/html; charset=UTF-8'); 
include("../../../../adodb/adodb.inc.php"); 
include('../../../../Connections/conex.php');
include('abm.inc.php');
$db = NewADOConnection("mysql"); 
$db-> Connect("$hostname", "$username", "$password", "$database") or die ("No es posible conectar!"); 
?>
<?php
foreach($_POST AS $clave => $valor) {
	${$clave} = utf8_decode($valor); //echo $clave." = ".$valor."\n";	
} //exit;
?>
<?php
if ( $funcion == "verFS" ) {
	// fallo, sumario, accion
	$sale = "";
	
	$sql = "SELECT f.fallo, f.fecha, f.expediente, f.actor, 
			f.magistrados, f.web, f.alta, f.ip, f.usuario 
			FROM cor_base_fallos AS f 
			WHERE f.fallo LIKE '".$fallo."' ";				
		
	$res = $db->Execute($sql) or die("Error: $sql. " . $db->ErrorMsg());		
	$can = $res->RecordCount(); //echo "<br>".$sql."<br>".$can; exit;
		
	if ( $can == 1 ) { 
		$sale.= registros($db,$res,$can,"verF"); 
		$sale.= "@@";
		$sql2 = "SELECT s.fallo, s.sumario, s.materia, s.voces, s.texto, 
				s.voto, s.adhiereV, s.disidente, s.adhiereD, 
				s.minoria, s.adhiereM, s.ampliatorio, s.adhiereA, 
				s.otrovoto, s.adhiereO 
				FROM cor_base_sumarios AS s 
				WHERE s.fallo LIKE '".$fallo."' 
				ORDER BY s.sumario ASC ";
		$res2 = $db->Execute($sql2) or die("Error: $sql2. " . $db->ErrorMsg());		
		$can2 = $res2->RecordCount(); //echo "<br>".$sql2."<br>".$can2; exit;	
		if( $can2 > 0 ){
			$sale.= '<div class="can_sumarios">Sumarios: '.$can2.'</div>';
			$sale.= registros($db,$res2,$can2,"verS"); 				
		}			
	} 
	
	
	echo utf8_encode($sale);
	
}

if ( $funcion == "buscar" ) {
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
	
	$sql = "SELECT f.fallo, f.fecha, f.expediente, f.actor, 
			COUNT(s.sumario) AS cS
			FROM cor_base_fallos AS f 
			LEFT JOIN cor_base_sumarios AS s ON f.fallo = s.fallo 
			WHERE f.expediente NOT LIKE '' ";
			if ( $fecha != "" ) { $sql.= "AND f.fecha = '".$fecha."' "; }
			if ( $numero != "" ) { $sql.= "AND f.expediente LIKE '".$numero."%' "; }
			for ( $i = 0; $i < count($C); $i++ ) {
				$sql.= "AND f.actor LIKE '%".$C[$i]."%' ";
			}
	$sql.= "GROUP BY f.fallo ";	
	$res = $db->Execute($sql) or die("Error: $sql. " . $db->ErrorMsg());
	$can = $res->RecordCount();	//echo "<br>sql: $sql <br>can $can <br>";
	$sale = $can."@@";
	
	if ( $can == 1 ) {
		$fallo = 0;
		if(isset($res->fields["fallo"])){$fallo = $res->fields["fallo"]; } 
		$sale.= $fallo;
	}
	
	if ( $can > 1 ) { $sale.= registros($db,$res,$can,"yearListar"); }
	
	echo utf8_encode($sale);
}


if ( $funcion == "buscarAntes" ) {
	// $numero, $fecha, $accion
	// $accion: antesNumero, antesFecha
	
	$sale = "";		
	
	$pos = strpos($numero,"/");
	if( $pos !== false ) { 
		$Num = explode("/",$numero);
		$numero = $Num[0];
	}	
	
	if ( $fecha != "" ) { $fecha = str_replace("-", "", $fecha); } 

	
	$sql = "SELECT f.fallo AS fallo, f.fecha, f.expediente, f.actor 
			FROM cor_base_fallos AS f
			WHERE (f.expediente LIKE '".$numero."' OR f.expediente LIKE '".$numero."/%' ) ";
			if ( $fecha != "" ){ $sql.= "AND f.fecha = '".$fecha."' ";	}
	$sql.= "ORDER BY f.fecha ASC ";
	//$sql.= "LIMIT 1 ";		
	
	
	
	
	$res = $db->Execute($sql) or die("Error: $sql. " . $db->ErrorMsg());
	$can = $res->RecordCount();	
	
	$sale = $can."@@"; 
	
	if ( $can > 0 ){
		$sale.= registros($db,$res,$can,$accion);
	}
	
	// $sale devuelve: $can."@@".$fallo."@@".$actor."@@".$enlaces
	// si $can == 1 : $can."@@".$fallo."@@".$actor."@@".""
	// si $can > 1 : $can."@@".""."@@".""."@@".$enlaces
	 
	echo utf8_encode($sale);

}



?>
