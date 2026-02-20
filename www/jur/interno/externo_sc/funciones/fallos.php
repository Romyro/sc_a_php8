<?php error_reporting(E_ALL);
ini_set('session.gc_maxlifetime', 14400);
session_set_cookie_params(14400); // 4 horas
session_start();
header('Content-Type: text/html; charset=UTF-8'); 
include("../../../../adodb/adodb.inc.php"); 
include('../../../../Connections/conex.php');
include('registros.inc.php');
include('logico_sc.php');
include('../../carga_sc/funciones/logico_cor.php');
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

if ( $funcion == "editaF" ){
	// $accion, $fallo
	
	$sql = "SELECT sf.fallo, sf.relacionados, sf.fecha, sf.expediente, sf.actor, 
			sf.magistrados, sf.competencia, sf.instancia, sf.sala, 
			sf.tipo, sf.libro, sf.fojas, sf.web,
			cf.id AS cor_id , cf.falloensc   
			FROM sc_fallos AS sf
			LEFT JOIN cor_fallos AS cf ON sf.fallo = cf.falloensc 		
			WHERE sf.fallo LIKE '".$fallo."' ";		
	
	$res = $db->Execute($sql) or die("Error en: $sql. " . $db->ErrorMsg());	
	$can = $res->RecordCount(); //echo "sql:<br>$sql.<br>can: $can<br>"; exit;
	
	$sale = $can."@@";
	$sale.= registros($db,$res,$can,$accion);	
	echo utf8_encode($sale);
	
}



if ( $funcion == "abmF" ){
	// $accion, $competencia $tipo $numero, $fecha, $caratula, $magistrados
	// $libro, $fojas, $ubicacion, $web, id_fallo ;		
	$sale = "";
	$ip = getRealIpAddr();
	
	$alta = date('YmdHis');
	
	$afe = 0; // modifica sc_fallos
	$afe2 = 0; // modifica cor_fallos
	
	$neo_fallo = "";
	
	$usuario = $nivel = "";
	if ( isset($_SESSION['SC[usuario]']) &&  $_SESSION['SC[usuario]'] != "" ){ 
		$usuario = $_SESSION['SC[usuario]']; 
	} else {  
		//if ( isset($_COOKIE["SC"]["usuario"]) && $_COOKIE["SC"]["usuario"] != "" ) { $usuario = $_COOKIE["SC"]["usuario"]; }
		if ( isset($_COOKIE['sc_usuario'])) {
    		$datosCodificados = $_COOKIE['sc_usuario'];
    		$Datos = explode("|", base64_decode($datosCodificados)); // Decodifica y separa valores
    		$usuario = htmlspecialchars($Datos[0], ENT_QUOTES, 'UTF-8');
    		$nivel = htmlspecialchars($Datos[1], ENT_QUOTES, 'UTF-8');
		}
	}
	
	//echo $usuario; exit;	
	
	if ( $accion == "modificaF" ) {
		$f = new DateTime($fecha);
		$fecha = $f->format("Ymd");
		
		if ( $caratula != "" ) { $caratula = mb_strtoupper(trim($caratula)); }
	
		if ( $magistrados != "" ) {
			$magistrados = mb_strtoupper(trim($magistrados));
			$pos = strpos($magistrados,",");
			if( $pos !== false ) { $magistrados = str_replace(", ", " - ", $magistrados);}				
		}
	
		if ( $libro != "" ) { 
			if ( $tipo == "A" ){ $libro = "A".$libro; }
			else{ $libro = "S".$libro; }
		}
	}
	
	if ( $accion == "modificaF" ){
		
		$logico = logico_sc($db,$fallo,$sumario=0,$accion);		
		
		$sql = "UPDATE sc_fallos SET fecha = '$fecha', 
				expediente = '$numero', 
				actor = '$caratula', 
				magistrados = '$magistrados', 
				competencia = '$competencia',
				tipo = '$tipo', 
				libro = '$libro', 
				fojas = '$fojas', 
				web = '$web'
				WHERE fallo LIKE '$fallo' ";
		$res = $db->Execute($sql) or die("ERROR en: $sql." . $db->ErrorMsg());		
		$afe = $db->Affected_Rows();
		
		$sale = $afe."@@";
		
		if ( $afe == 0){
			$logico = deshacer_logicoF_sc($db,$logico,$fallo);
		}
		
		if ( $afe == 1 ){
			// MODIFICAR cor_fallo
			$sql2 = "UPDATE cor_fallos SET fecha = '$fecha', 
					 expediente = '$numero', 
					 actor = '$caratula', 
					 magistrados = '$magistrados', 
					 competencia = '$competencia', 
					 tipo = '$tipo', 
					 libro = '$libro', 
					 fojas = '$fojas', 
					 web = '$web' 
					 WHERE id LIKE '$cor_fallo' ";
			$res2 = $db->Execute($sql2) or die("ERROR en: $sql2." . $db->ErrorMsg());		
			$afe2 = $db->Affected_Rows();	
			
			if ( $afe2 == 1 ){
				$logico_c = logico_cor($db,$cor_fallo,$sumario=0,"modificaF_sc");
			}
		}
		$sale.= $afe2."@@";
			
		
		echo $sale; exit;			
	} //  $accion == "modificaF"
	
	
	
	if ( $accion == "eliminaF" ) {
		
		
		// Consultar si tiene sumarios asociados
		
		$sql = "SELECT COUNT(s.sumario) AS cS 
				FROM sc_fallos AS f 
				LEFT JOIN sc_sumarios AS s ON f.fallo = s.fallo 
				WHERE f.fallo LIKE '".$fallo."' ";
		$res = $db->Execute($sql) or die("ERROR en: $sql." . $db->ErrorMsg());		
		$can = $res->RecordCount();	
		$cS = ""; 
		if ( isset($res->fields["cS"]) ){ $cS = $res->fields["cS"]; } 
				
		//echo $sql; exit;
		if( $cS == 0 ) {
			$logico = logico_sc($db,$fallo,$sumario=0,$accion);
			
			$sql = "DELETE FROM sc_fallos WHERE fallo LIKE '".$fallo."' "; //echo $sql; exit;
			$res = $db->Execute($sql) or die("ERROR en: $sql." . $db->ErrorMsg());
			$afe = $db->Affected_Rows();
			$sale = $afe."@@";
			if ( $afe != 1){
				$logico = deshacer_logicoF($db,$logico,$fallo);
			}
			
			if ( $afe == 1 ) { 
				// ELIMINAR de cor_fallos
				$logico_c = logico_cor($db,$cor_fallo,$sumario=0,"eliminaF_sc");
				
				$sql2 = "SELECT COUNT(cs.sumario) AS cS_cor_sumarios 
						 FROM cor_fallos AS cf 
						 LEFT JOIN cor_sumarios AS cs ON cf.id = cs.fallo 
						 WHERE cf.id LIKE '".$cor_fallo."' ";
				$res2 = $db->Execute($sql2) or die("ERROR en: $sql2." . $db->ErrorMsg());		
				$can2 = $res2->RecordCount();	
				$cS_cor_sumarios = ""; 
				if ( isset($res2->fields["cS_cor_sumarios"]) ){ $cS_cor_sumarios = $res2->fields["cS_cor_sumarios"]; } 
				
				if( $cS_cor_sumarios == 0 ) {
					$sql2 = "DELETE FROM cor_fallos WHERE id LIKE '".$cor_fallo."' "; //echo $sql2; exit;
					$res2 = $db->Execute($sql3) or die("ERROR en: $sql3." . $db->ErrorMsg());
					$afe2 = $db->Affected_Rows();
				} else {
					$sql2 = 'UPDATE cor_fallos SET falloensc = "" 
							 WHERE id = '.$cor_fallo;
					$res2 = $db->Execute($sql2) or die("ERROR en: $sql2." . $db->ErrorMsg());
					$afe2 = $db->Affected_Rows();
						
				}// cS_cor_sumarios == 0*/
				
			}	
						
		} else { $afe = $cS + 1; }
		
		$sale = $afe."@@".$afe2;
		echo utf8_encode($sale);
	} // $accion == "eliminaF"
	
	//$sale = $afe."@@".$neo_fallo;
	
	//echo utf8_encode($sale);	
}



?>
