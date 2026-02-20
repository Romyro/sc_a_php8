<?php error_reporting(E_ALL);
ini_set('session.gc_maxlifetime', 14400);
session_set_cookie_params(14400); // 4 horas
session_start();
header('Content-Type: text/html; charset=UTF-8'); 
include("../../../../adodb/adodb.inc.php"); 
include('../../../../Connections/conex.php');
include('registros.inc.php');
include('logico_cor.php');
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
	
	$sql = "SELECT f.id AS fallo, f.falloensc, f.relacionados, f.fecha, 
			f.expediente, f.actor, f.magistrados, f.competencia, f.tipo, 
			f.libro, f.fojas, f.f_completo, f.web AS web, f.usuario AS usuarioF  
			FROM cor_fallos AS f
			WHERE f.id LIKE '".$fallo."' ";			
	//echo $sql; exit;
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
	
	$afe = 0;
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
	
	if ( $accion == "altaF" || $accion == "modificaF" ) {
		$f = new DateTime($fecha);
		$fecha = $f->format("Ymd");
		
		if ( $caratula != "" ) { $caratula = mb_strtoupper(trim($caratula)); }
	
		if ( $magistrados != "" ) {
			$magistrados = mb_strtoupper(trim($magistrados));
			$pos = strpos($magistrados,",");
			if( $pos !== false ) { $magistrados = str_replace(", ", " - ", $magistrados);}				
		}
	
		if ( $libro != "" ) { $libro = $tipo.$libro; }
	}
	
	
	if ( $accion == "altaF" ) {
		$sql = "INSERT INTO cor_fallos (
				fecha, expediente, actor, magistrados, competencia, 
				tipo, libro, fojas, f_completo, web, 
				alta, ip, usuario
				) ";
		$sql.= "VALUES (
				'$fecha', '$numero', '$caratula', '$magistrados', '$competencia', 
				'$tipo', '$libro', '$fojas', '$web', '$web', 
				'$alta', '$ip', '$usuario'
				)";	//echo $sql; exit;
		$res= $db->Execute($sql) or die("ERROR en: $sql." . $db->ErrorMsg());		
		$afe = $db->Affected_Rows();
		//$sale = $afe."@@";
		
		if($afe==1){	
			//buscar fallo con id_fallo maximo
			$sql2 = "SELECT f.id AS neo_fallo
					FROM cor_fallos AS f ";
			$sql2.= "WHERE id = (SELECT MAX(id) FROM cor_fallos)
					AND f.alta = '".$alta."' "; //echo $sql2; exit;
			$res2 = $db->Execute($sql2) or die("Error en: $sql2. " . $db->ErrorMsg());	
			$can2 = $res2->RecordCount();			
			//$sale.= registros($db,$res2,$can2,"verF"); 
			if(isset($res2->fields["neo_fallo"])){$neo_fallo = $res2->fields["neo_fallo"]; } 
			//echo $neo_fallo; exit;	
			
			if ( $neo_fallo > 0 ) { $logico = logico_cor($db,$neo_fallo,$sumario=0,$accion);}
					
		}		
		
	} // $accion == "altaF"
	
	
	if ( $accion == "modificaF" ){
		
		$logico = logico_cor($db,$fallo,$sumario=0,$accion);		
		
		$sql = "UPDATE cor_fallos SET fecha = '$fecha', 
				expediente = '$numero', 
				actor = '$caratula', 
				magistrados = '$magistrados', 
				competencia = '$competencia',
				tipo = '$tipo', 
				libro = '$libro', 
				fojas = '$fojas', 
				web = '$web'
				WHERE id LIKE '$fallo' ";
		$res = $db->Execute($sql) or die("ERROR en: $sql." . $db->ErrorMsg());		
		$afe = $db->Affected_Rows();	
		if ( $afe != 1){
			$logico_cor = deshacer_logicoF_cor($db,$logico,$fallo);
		}			
	} //  $accion == "modificaF"
	
	
	
	if ( $accion == "eliminaF" ) {
		
		
		// Consultar si tiene sumarios asociados
		
		$sql = "SELECT COUNT(s.sumario) AS cS 
				FROM cor_fallos AS f 
				LEFT JOIN cor_sumarios AS s ON f.id = s.fallo 
				WHERE f.id LIKE '".$fallo."' ";
		$res = $db->Execute($sql) or die("ERROR en: $sql." . $db->ErrorMsg());		
		$can = $res->RecordCount();	
		$cS = ""; 
		if ( isset($res->fields["cS"]) ){ $cS = $res->fields["cS"]; } 
		//echo $sql; exit;
		if( $cS == 0 ) {
			$logico = logico_cor($db,$fallo,$sumario=0,$accion);
			
			$sql = "DELETE FROM cor_fallos WHERE id LIKE '".$fallo."' "; //echo $sql; exit;
			$res = $db->Execute($sql) or die("ERROR en: $sql." . $db->ErrorMsg());
			$afe = $db->Affected_Rows();
			//$sale = $afe."@@";
			
			if ( $afe != 1){
				$logico = deshacer_logicoF_cor($db,$logico,$fallo);
			}			
		} else { $afe = $cS + 1; }
		
	} // $accion == "eliminaF"
	
	$sale = $afe."@@".$neo_fallo;
	
	echo utf8_encode($sale);	
}



?>
