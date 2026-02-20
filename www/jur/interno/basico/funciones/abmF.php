<?php error_reporting(E_ALL);
ini_set('session.gc_maxlifetime', 14400);
session_set_cookie_params(14400); // 4 horas
session_start();
header('Content-Type: text/html; charset=UTF-8'); 
include("../../../../adodb/adodb.inc.php"); 
include('../../../../Connections/conex.php');
include('abm.inc.php');
include('ip.php');
$db = NewADOConnection("mysql"); 
$db-> Connect("$hostname", "$username", "$password", "$database") or die ("No es posible conectar!"); 
?>
<?php
foreach($_POST AS $clave => $valor) {
	${$clave} = utf8_decode($valor); //echo $clave." = ".$valor."\n";	
}// exit;
?>
<?php

// FALLO

if ( $funcion == "abmF" ){
	// $accion, $numero, $fecha, $caratula, $magistrados, $web, $fallo
	
	$sale = "";
	$ip = getRealIpAddr();
	
	$alta = date('YmdHis');
	
	$afe = 0;
	$neo_fallo = "";	
	
	$usuario = $_SESSION['Base[usuario]']; //echo $usuario; exit;
			
	if ( $accion == "altaF" || $accion == "modificaF" ) {
		$f = new DateTime($fecha);
		$fecha = $f->format("Ymd");
		
		if ( $caratula != "" ) { $caratula = mb_strtoupper(trim($caratula)); }
	
		if ( $magistrados != "" ) {
			$magistrados = mb_strtoupper(trim($magistrados));
			$pos = strpos($magistrados,",");
			if( $pos !== false ) { $magistrados = str_replace(", ", " - ", $magistrados);}				
		}		
	}
		
	if ( $accion == "altaF" ) {
		$sql = "INSERT INTO cor_base_fallos (
				fecha, expediente, actor, magistrados, web, 
				alta, ip, usuario
				) ";
		$sql.= "VALUES (
				'$fecha', '$numero', '$caratula', '$magistrados', '$web', 
				'$alta', '$ip', '$usuario'
				)";	//echo $sql; exit;
		$res= $db->Execute($sql) or die("ERROR en: $sql." . $db->ErrorMsg());		
		$afe = $db->Affected_Rows();
		//$sale = $afe."@@";
		
		if($afe==1){	
			//buscar fallo con id_fallo maximo
			$sql2 = "SELECT f.fallo AS neo_fallo
					FROM cor_base_fallos AS f ";
			$sql2.= "WHERE fallo = (SELECT MAX(fallo) FROM cor_base_fallos)
					AND f.alta = '".$alta."' "; //echo $sql2; exit;
			$res2 = $db->Execute($sql2) or die("Error en: $sql2. " . $db->ErrorMsg());	
			$can2 = $res2->RecordCount();	
			if(isset($res2->fields["neo_fallo"])){$neo_fallo = $res2->fields["neo_fallo"]; } 			
		}		
		
	} // $accion == "altaF"
	
	
	if ( $accion == "modificaF" ){
			
		
		$sql = "UPDATE cor_base_fallos SET fecha = '$fecha', 
				expediente = '$numero', 
				actor = '$caratula', 
				magistrados = '$magistrados', 
				web = '$web', 
				ip = '$ip',
				usuario = '$usuario' 
				WHERE fallo LIKE '$fallo' ";
		$res = $db->Execute($sql) or die("ERROR en: $sql." . $db->ErrorMsg());		
		$afe = $db->Affected_Rows();	
					
	} //  $accion == "modificaF"
	
	
	
	if ( $accion == "eliminaF" ) {
		// Consultar si tiene sumarios asociados
			
		$sql = "SELECT COUNT(s.sumario) AS cS 
				FROM cor_base_fallos AS f 
				LEFT JOIN cor_base_sumarios AS s ON f.fallo = s.fallo 
				WHERE f.fallo LIKE '".$fallo."' ";
		$res = $db->Execute($sql) or die("ERROR en: $sql." . $db->ErrorMsg());		
		$can = $res->RecordCount();	
		$cS = ""; 
		if ( isset($res->fields["cS"]) ){ $cS = $res->fields["cS"]; } 
		
		if( $cS == 0 ) {
			$sql = "DELETE FROM cor_base_fallos WHERE fallo LIKE '".$fallo."' "; //echo $sql; exit;
			$res = $db->Execute($sql) or die("ERROR en: $sql." . $db->ErrorMsg());
			$afe = $db->Affected_Rows();
			//$sale = $afe."@@";
		} else { 
			$afe = $cS + 1; 
		}
		
	} // $accion == "eliminaF"
	
	$sale = $afe."@@".$neo_fallo;
	
	echo utf8_encode($sale);	
}


if ( $funcion == "editaF" ){
	// $accion, $fallo
	
	$sql = "SELECT f.fallo, f.fecha, f.expediente, f.actor, f.magistrados, f.web
			FROM cor_base_fallos AS f
			WHERE f.fallo LIKE '".$fallo."' ";		
	
	$res = $db->Execute($sql) or die("Error en: $sql. " . $db->ErrorMsg());	
	$can = $res->RecordCount();
	
	$sale = $can."@@";
	$sale.= registros($db,$res,$can,$accion);	
	echo utf8_encode($sale);
	
}




?>
