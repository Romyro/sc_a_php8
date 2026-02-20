<?php error_reporting(E_ALL);
ini_set('session.gc_maxlifetime', 14400);
session_set_cookie_params(14400); // 4 horas
session_start();
header('Content-Type: text/html; charset=UTF-8'); 
include("../../../../adodb/adodb.inc.php"); 
include('../../../../Connections/conex.php');
include('externo.inc.php');
$db = NewADOConnection("mysql"); 
$db-> Connect("$hostname", "$username", "$password", "$database") or die ("No es posible conectar!"); 
?>
<?php
foreach($_POST AS $clave => $valor) {
	${$clave} = utf8_decode($valor); //echo $clave." = ".$valor."\n";	
} //exit;
?>
<?php

if ($funcion == "mantieneFS"){ 
	
	$sale = "";
	
	$sql = "SELECT f.fallo, f.fecha, f.expediente, f.actor, f.magistrados, 
			f.competencia, f.tipo, f.libro, f.fojas, f.web, 
			s.sumario, s.materia, s.voces, s.texto, s.mantieneF, s.mantieneS 
			FROM sc_fallos AS f 
			LEFT JOIN sc_sumarios AS s ON f.fallo = s.fallo 
			WHERE f.fallo > 0 ";			
			if ( trim($m_expte) != "" ) { $sql.= "AND f.expediente LIKE '". trim($m_expte) ."%' "; }
			if ( trim($m_libro) != "000" && trim($m_fojas) != "" ) { 
				$sql.= "AND f.libro LIKE '%". trim($m_libro) ."' "; 
				$sql.= "AND f.fojas LIKE '". trim($m_fojas) ."' "; 
			}
	$res = $db->Execute($sql) or die("Error: $sql. " . $db->ErrorMsg());		
	$can = $res->RecordCount(); //echo "<br>".$sql."<br>".$can; exit;
	//$sale =  $can."@@";
	
	if ( $can == 0 ) { 	$sale.= '<div>Sin coincidencias</div>'; }
	
	if ( $can > 0 ) { $sale.= registros($db,$res,$can,$accion); } 
	
	echo utf8_encode($sale);	
	
			
}


if ( $funcion == "abmF" ){
	// $accion, $competencia $tipo $numero, $fecha, $caratula, $magistrados
	// $libro, $fojas, $ubicacion, $web, id_fallo ;		
	$sale = "";
	$ip = getRealIpAddr();
	$f = new DateTime($fecha);
	$fecha = $f->format("Ymd");
	$alta = date('YmdHis');
	$afe = 0;
		
	
	if ( $caratula != "" ) { $caratula = mb_strtoupper(trim($caratula)); }
	
	if ( $magistrados != "" ) {
		$magistrados = mb_strtoupper(trim($magistrados));
		$pos = strpos($magistrados,",");
		if( $pos !== false ) { $magistrados = str_replace(", ", " - ", $magistrados);}				
	}
	
	if ( $libro != "" ) { $libro = $tipo.$libro; }
	
	if ( $accion == "altaF" ) {
		$sql = "INSERT INTO cor_fallos (
				fecha, expediente, actor, magistrados, competencia, 
				tipo, libro, fojas, f_completo, 
				alta, ip 
				) ";
		$sql.= "VALUES (
				'$fecha', '$numero', '$caratula', '$magistrados', '$competencia', 
				'$tipo', '$libro', '$fojas', '$web', 
				'$alta', '$ip'
				)";	//echo $sql; exit;
		$res= $db->Execute($sql) or die("ERROR en: $sql." . $db->ErrorMsg());		
		$afe = $db->Affected_Rows();
		$sale = $afe."@@";
		if($afe==1){	
			//buscar fallo con id_fallo maximo
			$sql2 = "SELECT f.id AS fallo, f.falloensc, f.relacionados, f.fecha, 
					f.expediente, f.actor, f.magistrados, f.competencia, f.tipo, 
					f.libro, f.fojas, f.f_completo AS web, f.existefallo 
					FROM cor_fallos AS f ";
			$sql2.= "WHERE id = (SELECT MAX(id) FROM cor_fallos)
					AND f.alta = '".$alta."' "; //echo $sql2; exit;
			$res2 = $db->Execute($sql2) or die("Error en: $sql2. " . $db->ErrorMsg());	
			$can2 = $res2->RecordCount();
			$sale.= registros($db,$res2,$can2,"verF"); 
		}		
	} // $accion == "altaF"
	
	echo utf8_encode($sale);	
}

?>
