<?php error_reporting(E_ALL);
ini_set('session.gc_maxlifetime', 14400);
session_set_cookie_params(14400); // 4 horas
session_start();
header('Content-Type: text/html; charset=UTF-8'); 
include("../../../../adodb/adodb.inc.php"); 
include('../../../../Connections/conex.php');
include('abm.inc.php');
//include('logico.php');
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

if ( $funcion == "relacionados" ) {
	
	$sale = "";
	$msg = "";
	$modifica = $no_modifica = 0;
	
	$sql = "SELECT s.fallo, 
			GROUP_CONCAT(s.sumario ORDER BY sumario SEPARATOR '-') AS sumarios_concatenados
			FROM cor_base_sumarios AS s 
			GROUP BY fallo";
			
	$res = $db->Execute($sql) or die("ERROR en: $sql." . $db->ErrorMsg());		
	$can = $res->RecordCount();	
	
	while (!$res->EOF) {	
	
		$fallo = $sumarios_concatenados= "";
		
		if(isset($res->fields["fallo"])){$fallo = $res->fields["fallo"]; } 
		if(isset($res->fields["sumarios_concatenados"])){$sumarios_concatenados = $res->fields["sumarios_concatenados"]; } 
		
		$sql2 = "UPDATE cor_base_fallos 
				 SET relacionados = '$sumarios_concatenados' 
				 WHERE cor_base_fallos.fallo = ".$fallo; 
			
		$res2 = $db->Execute($sql2) or die("ERROR en: $sql2." . $db->ErrorMsg());		
		$afe2 = $db->Affected_Rows();		
		
		if ( $afe2 == 1 ) { $modifica++; }
		else {
			$no_modifica++;
			$msg.= "<br>ERROR: Fallo ".$fallo." relacionados ".$sumarios_concatenados."no modificado";
		}			
		
		$res->MoveNext();		
	} // while
	
	$sale.= "Fallos a modificar: ".$can."<br>";
	$sale.= "Relacionados modificados en cor_base_fallos: ".$modifica."<br>";
	$sale.= "Relacionados modificados: ".$no_modifica."<br>"; 
	$sale.= $msg;
	
	echo $sale; exit;
}



if ( $funcion == "crearSum" ) {
	$sale = "";
	$msg = "";
	$alta = $no_alta = 0;
	
	$sql = "SELECT f.fallo, f.f, 
			s.sumario, s.materia, s.voces, s.texto, 
			s.voto, s.adhiereV, s.disidente, s.adhiereD, 
			s.minoria, s.adhiereM, s.ampliatorio, s.adhiereA, 
			s.otrovoto, s.adhiereO 
			FROM cor_base_fallos AS f 
			LEFT JOIN sc_sumarios AS s ON f.f = s.fallo ";
			
	$res = $db->Execute($sql) or die("ERROR en: $sql." . $db->ErrorMsg());		
	$can = $res->RecordCount();	
	
	while (!$res->EOF) {		
		
		$fallo = $f = "";
		
		if(isset($res->fields["fallo"])){$fallo = $res->fields["fallo"]; } 
		if(isset($res->fields["f"])){$f = $res->fields["f"]; } 
			
		$sumario = $materia = $voces = $texto = "";
		$voto = $adhiereV = $disidente = $adhiereD = $minoria = $adhiereM = "";
		$ampliatorio = $adhiereA = $otrovoto = $adhiereO = "";
		
		
		if(isset($res->fields["sumario"])){$sumario = $res->fields["sumario"]; } 
		if(isset($res->fields["materia"])){$materia = $res->fields["materia"]; } 
		if(isset($res->fields["voces"])){$voces = $res->fields["voces"]; } 
		if(isset($res->fields["texto"])){$texto = $res->fields["texto"]; } 
		if(isset($res->fields["voto"])){$voto = $res->fields["voto"]; } 
		if(isset($res->fields["adhiereV"])){$adhiereV = $res->fields["adhiereV"]; } 
		if(isset($res->fields["disidente"])){$disidente = $res->fields["disidente"]; } 
		if(isset($res->fields["adhiereD"])){$adhiereD = $res->fields["adhiereD"]; } 
		if(isset($res->fields["minoria"])){$minoria = $res->fields["minoria"]; } 
		if(isset($res->fields["adhiereM"])){$adhiereM = $res->fields["adhiereM"]; } 
		if(isset($res->fields["ampliatorio"])){$ampliatorio = $res->fields["ampliatorio"]; } 
		if(isset($res->fields["adhiereA"])){$adhiereA = $res->fields["adhiereA"]; } 
		if(isset($res->fields["otrovoto"])){$otrovoto = $res->fields["otrovoto"]; } 
		if(isset($res->fields["adhiereO"])){$adhiereO = $res->fields["adhiereO"]; }
	
		$texto = str_replace("'", '"', $texto);
	
		$sql2 = "INSERT INTO cor_base_sumarios (
				materia, voces, texto, fallo, f, 
				voto, adhiereV, disidente, adhiereD, minoria,
				ampliatorio, adhiereA, otrovoto, adhiereO 
				) ";
		$sql2.= "VALUES (
				'$materia', '$voces', '$texto', '$fallo', '$f', 
				'$voto', '$adhiereV', '$disidente', '$adhiereD', '$minoria', 
				'$ampliatorio', '$adhiereA', '$otrovoto', '$adhiereO' 
				)";	//echo $sql; exit;
				
		$res2 = $db->Execute($sql2) or die("ERROR en: $sql2." . $db->ErrorMsg());		
		$afe2 = $db->Affected_Rows();		
		
		if ( $afe2 == 1 ) { $alta++; }
		else {
			$no_alta++;
			$msg.= "<br>ERROR: Fallo ".$fallo." Sumario ".$sumario;
		}		
		$res->MoveNext();		
	} // while
	
	$sale.= "Sumarios en sc_sumarios: ".$can."<br>";
	$sale.= "Alta en cor_base_sumarios: ".$alta."<br>";
	$sale.= "No subidos a cor_base_sumarios: ".$no_alta."<br>"; 
	$sale.= $msg;
	
	echo $sale; exit;
	
	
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
			$sql2 = "SELECT f.id AS neo_fallo
					FROM cor_base_fallos AS f ";
			$sql2.= "WHERE id = (SELECT MAX(id) FROM cor_base_fallos)
					AND f.alta = '".$alta."' "; //echo $sql2; exit;
			$res2 = $db->Execute($sql2) or die("Error en: $sql2. " . $db->ErrorMsg());	
			$can2 = $res2->RecordCount();	
			if(isset($res2->fields["neo_fallo"])){$neo_fallo = $res2->fields["neo_fallo"]; } 			
		}		
		
	} // $accion == "altaF"
	
	
	if ( $accion == "modificaF" ){
		
		logico($db,$fallo,$sumario=0,$accion);
		
		$sql = "UPDATE cor_base_fallos SET fecha = '$fecha', 
				expediente = '$numero', 
				actor = '$caratula', 
				magistrados = '$magistrados', 
				competencia = '$competencia',
				tipo = '$tipo', 
				libro = '$libro', 
				fojas = '$fojas', 
				f_completo = '$web', 
				usuario = '$usuario' 
				WHERE id LIKE '$fallo' ";
		$res = $db->Execute($sql) or die("ERROR en: $sql." . $db->ErrorMsg());		
		$afe = $db->Affected_Rows();	
					
	} //  $accion == "modificaF"
	
	
	
	if ( $accion == "eliminaF" ) {
		// Consultar si tiene sumarios asociados
		logico($db,$fallo,$sumario,$accion);
		
		$sql = "SELECT COUNT(s.sumario) AS cS 
				FROM cor_base_fallos AS f 
				LEFT JOIN cor_base_sumarios AS s ON f.id = s.fallo 
				WHERE f.id LIKE '".$fallo."' ";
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
/*
if ( $funcion == "abmS" ){
	
	$sale = "";
	$ip = getRealIpAddr();	
	$alta = date('YmdHis');
	$afe = 0;
	$neo_sumario = 0;
	$afe_relacionados = 0;
	$usuario = $_SESSION['Jur[usuario]'];
	
	
	if ( $accion == "altaS" || $accion == "modificaS" ) {
		$texto = str_replace("'", '"', $texto);	
	}
	
	
	if ( $accion == "altaS" ) {	
		
		$sql = "INSERT INTO cor_base_sumarios (
				materia, voces, texto, fallo, 
				mantieneF, mantieneS, 
				voto, adhiereV, disidente, adhiereD, minoria,
				ampliatorio, adhiereA, otrovoto, adhiereO,
				alta, ip, usuario 
				) ";
		$sql.= "VALUES (
				'$materia', '$voces', '$texto', '$fallo', 
				'$mantieneF', '$mantieneS', 
				'$voto', '$adhiereV', '$disidente', '$adhiereD', '$minoria', 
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
							 WHERE id LIKE '".$fallo."' ";
					$res3 = $db->Execute($sql3) or die("Error en: $sql3. " . $db->ErrorMsg());	
					$can3 = $res3->RecordCount();
					$relacionaS = "";
					if ( isset($res3->fields["relacionaS"]) ) { $relacionaS = $res3->fields["relacionaS"]; }	
					if ( $relacionaS == "" ) { $relacionaS = $neo_sumario; }
					else { $relacionaS.= "-".$neo_sumario; }					
					
					$sql3 = "UPDATE cor_base_fallos SET relacionados = '$relacionaS' 
							 WHERE cor_base_fallos.id LIKE '".$fallo."' "; //echo $sql3; exit;
					$res3 = $db->Execute($sql3) or die("Error en: $sql3. " . $db->ErrorMsg());	
					$afe_relacionados =  $db->Affected_Rows();					
				} // $neo_sumario > 0			
			} // $can2 == 1
			
			
		} // $afe == 1
		echo $afe."@@".$neo_sumario."@@".$afe_relacionados;
		exit;		
	} //  $accion == "altaS"
		
	
	if ( $accion == "modificaS" ) {
		//echo $accion."<br>";
		logico($db,$fallo,$sumario,$accion);
		
		//echo $accion."<br>"; exit;
		
		$sql = "UPDATE cor_base_sumarios SET materia = '$materia', 
				voces = '$voces', 
				texto = '$texto', 
				fallo = '$fallo', 		
				mantieneF = '$mantieneF', 
				mantieneS = '$mantieneS', 
				voto = '$voto', 
				adhiereV = '$adhiereV', 
				disidente = '$disidente',
				adhiereD = '$adhiereD', 
				minoria = '$minoria', 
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
		
		logico($db,$fallo,$sumario,$accion);
		
		$sql = "DELETE FROM cor_base_sumarios WHERE fallo LIKE '".$fallo."' 
				AND sumario LIKE '".$sumario."' "; //echo $sql; exit;
		$res = $db->Execute($sql) or die("ERROR en: $sql." . $db->ErrorMsg());
		$afe = $db->Affected_Rows();
		
		if ( $afe == 1 ){
			// Eliminar de cor_base_fallos.relacionados el  sumario
			$sql2 = "SELECT cor_base_fallos.relacionados AS relacionaS
					 FROM cor_base_fallos 
					 WHERE id LIKE '".$fallo."' ";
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
									 WHERE cor_base_fallos.id LIKE '".$fallo."' "; // echo $sql3; //exit;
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
		$sql = "SELECT s.sumario, s.materia, s.voces, s.texto, s.fallo, s.sumensc, s.estado, 
		s.mantieneF, s.mantieneS, 
		s.voto, s.adhiereV, s.disidente, s.adhiereD, s.minoria, 
		s.ampliatorio, s.adhiereA, s.otrovoto, s.adhiereO 
		FROM cor_base_sumarios AS s ";
		$sql.= "WHERE s.fallo LIKE '".$fallo."' ";
		$sql.= "AND s.sumario LIKE '".$sumario."' "; //echo $sql; exit;
		$res = $db->Execute($sql) or die("Error en: $sql. " . $db->ErrorMsg());	
		$can = $res->RecordCount();
		$sale = $can."@@";
		if ( $can == 1 ) { $sale.= registros($db,$res,$can,$accion); }
		echo utf8_encode($sale);
		exit;	
	} // $accion == "editaS"
	
	//$sale = $afe."@@".$neo_sumario;
	
	
}
*/
?>
