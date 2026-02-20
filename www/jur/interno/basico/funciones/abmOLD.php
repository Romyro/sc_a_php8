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



if ( $funcion == "abmF" ){
	// $accion, $numero, $fecha, $caratula, $magistrados
	// $web, $fallo ;		
	$sale = "";
	$ip = getRealIpAddr();
	
	$alta = date('YmdHis');
	
	$afe = 0;
	$neo_fallo = "";	
	
	//$usuario = $_SESSION['Jur[usuario]']; //echo $usuario; exit;
	$usuario = "";
		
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
			$sql = "DELETE FROM cor_base_fallos WHERE id LIKE '".$fallo."' "; //echo $sql; exit;
			$res = $db->Execute($sql) or die("ERROR en: $sql." . $db->ErrorMsg());
			$afe = $db->Affected_Rows();
			//$sale = $afe."@@";
		} else { $afe = $cS; }
		
	} // $accion == "eliminaF"
	
	$sale = $afe."@@".$neo_fallo;
	
	echo utf8_encode($sale);	
}



// SUMARIOS

if ( $funcion == "abmS" ){
	
	$sale = "";
	$ip = getRealIpAddr();	
	$alta = date('YmdHis');
	$afe = 0;
	$neo_sumario = 0;
	$afe_relacionados = 0;
//	$usuario = $_SESSION['Jur[usuario]'];
	$usuario = "";
	
	// Reemplazar comillas simples
	if ( $accion == "altaS" || $accion == "modificaS" ) {
		$texto = str_replace("'", '"', $texto);	
	}
	
	
	if ( $accion == "altaS" ) {	
		
		$sql = "INSERT INTO cor_base_sumarios (
				materia, voces, texto, fallo,
				voto, adhiereV, disidente, adhiereD, 
				ampliatorio, adhiereA, otrovoto, adhiereO,
				alta, ip, usuario 
				) ";
		$sql.= "VALUES (
				'$materia', '$voces', '$texto', '$fallo', 
				'$voto', '$adhiereV', '$disidente', '$adhiereD',  
				'$ampliatorio', '$adhiereA', '$otrovoto', '$adhiereO', 
				'$alta', '$ip', '$usuario' 
				)";	//echo $sql; exit;
				
		$res= $db->Execute($sql) or die("ERROR en: $sql." . $db->ErrorMsg());		
		$afe = $db->Affected_Rows();
		
		if( $afe == 1 ) {
			// Buscar sumario grabado con sumario maximo 
			$sql2 = "SELECT s.sumario AS neo_sumario
					 FROM cor_base_sumarios AS s ";
			$sql2.= "WHERE s.sumario = (SELECT MAX(sumario) FROM cor_base_sumarios) 
					 AND s.alta = '".$alta."' "; //echo $sql2; exit;
			$res2 = $db->Execute($sql2) or die("Error en: $sql2. " . $db->ErrorMsg());	
			$can2 = $res2->RecordCount();				
			
			if ( $can2 == 1 ){
				if ( isset($res2->fields["neo_sumario"]) ) { $neo_sumario = $res2->fields["neo_sumario"]; }	
				
				if ( $neo_sumario > 0 ){
					// Cargar en cor_base_fallos.relacionados el nuevo sumario						
					$sql3 = "SELECT cor_base_fallos.relacionados AS relacionaS 
							 FROM cor_base_fallos 
							 WHERE fallo LIKE '".$fallo."' ";
					$res3 = $db->Execute($sql3) or die("Error en: $sql3. " . $db->ErrorMsg());	
					$can3 = $res3->RecordCount();
					$relacionaS = "";
					if ( isset($res3->fields["relacionaS"]) ) { $relacionaS = $res3->fields["relacionaS"]; }	
					if ( $relacionaS == "" ) { $relacionaS = $neo_sumario; }
					else { $relacionaS.= "-".$neo_sumario; }					
					
					$sql3 = "UPDATE cor_base_fallos SET relacionados = '$relacionaS' 
							 WHERE cor_base_fallos.fallo LIKE '".$fallo."' "; //echo $sql3; exit;
					$res3 = $db->Execute($sql3) or die("Error en: $sql3. " . $db->ErrorMsg());	
					$afe_relacionados =  $db->Affected_Rows();					
				} // $neo_sumario > 0			
			} // $can2 == 1			
		} // $afe == 1
		echo $afe."@@".$neo_sumario."@@".$afe_relacionados;
		exit;		
	} //  $accion == "altaS"
		
	
	if ( $accion == "modificaS" ) {		
		
		$sql = "UPDATE cor_base_sumarios SET materia = '$materia', 
				voces = '$voces', 
				texto = '$texto', 
				fallo = '$fallo', 
				voto = '$voto', 
				adhiereV = '$adhiereV', 
				disidente = '$disidente',
				adhiereD = '$adhiereD', 
				ampliatorio = '$ampliatorio',
				adhiereA = '$adhiereA',
				otrovoto = '$otrovoto',
				adhiereO = '$adhiereO',
				usuario = '$usuario' 
				WHERE sumario LIKE '".$sumario."' ";				
		//echo $sql; exit;
		$res = $db->Execute($sql) or die("Error en: $sql. " . $db->ErrorMsg());	
		$afe = $db->Affected_Rows();
		//$sale = $afe;
		echo $afe."@@"; exit;
	} // $accion == "modificaS"
	
	
		
	if ( $accion == "eliminaS" ) {
					
		$sql = "DELETE FROM cor_base_sumarios WHERE fallo LIKE '".$fallo."' 
				AND sumario LIKE '".$sumario."' "; //echo $sql; exit;
		$res = $db->Execute($sql) or die("ERROR en: $sql." . $db->ErrorMsg());
		$afe = $db->Affected_Rows();
		
		if ( $afe == 1 ){
			// Eliminar de cor_base_fallos.relacionados el sumario
			$sql2 = "SELECT f.relacionados AS relacionaS
					 FROM cor_base_fallos AS f
					 WHERE f.fallo LIKE '".$fallo."' ";
			$res2 = $db->Execute($sql2) or die("Error en: $sql2. " . $db->ErrorMsg());	
			$can2 = $res2->RecordCount();
			if ( $can2 == 1 ) {
				$relacionaS = "";
				if ( isset($res2->fields["relacionaS"]) ) { $relacionaS = $res2->fields["relacionaS"]; }
				
				if ( $relacionaS != "" ) {
					$pos = strpos($relacionaS,"-");
					if ( $pos !== false ) { 				
						$R = explode("-", $relacionaS); 
					} else { 
						array_push($R, $relacionaS);
					}
					// Encontrar la posición del sumario a eliminar
					$pos = array_search($sumario, $R);
					// Si se encontró, eliminarlo
					if ($pos !== false) {
    					unset($R[$pos]);
						$neoRelacionaS = implode("-", $R);	
						if ( $neoRelacionaS != "" ) {
							$sql3 = "UPDATE cor_base_fallos SET relacionados = '$neoRelacionaS' 
									 WHERE cor_base_fallos.fallo LIKE '".$fallo."' "; // echo $sql3; //exit;
							$res3 = $db->Execute($sql3) or die("Error en: $sql3. " . $db->ErrorMsg());
							$afe_relacionados =  $db->Affected_Rows();	
						}												
					}					
				} // $relacionaS != ""
			} // $can2 == 1			
		} //  $afe == 1
		
		echo $afe."@@".$afe_relacionados;
		exit;			
	} //$accion == "eliminaS"
	
	
	if ( $accion == "editaS" ) {
		$sql = "SELECT s.sumario, s.materia, s.voces, s.texto, s.fallo, 
				s.voto, s.adhiereV, s.disidente, s.adhiereD, 
				s.ampliatorio, s.adhiereA, s.otrovoto, s.adhiereO 
				FROM cor_base_sumarios AS s 
				WHERE s.fallo LIKE '".$fallo."' 
				AND s.sumario LIKE '".$sumario."' "; //echo $sql; exit;
		$res = $db->Execute($sql) or die("Error en: $sql. " . $db->ErrorMsg());	
		$can = $res->RecordCount();
		$sale = $can."@@";
		if ( $can == 1 ) { $sale.= registros($db,$res,$can,$accion); }
		echo utf8_encode($sale);
		exit;	
	} // $accion == "editaS"
	
	//$sale = $afe."@@".$neo_sumario;
	
	
}



?>
