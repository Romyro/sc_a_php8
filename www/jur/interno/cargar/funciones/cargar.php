<?php error_reporting(E_ALL);
ini_set('session.gc_maxlifetime', 14400);
session_set_cookie_params(14400); // 4 horas
session_start();
header('Content-Type: text/html; charset=UTF-8'); 
include("../../../../adodb/adodb.inc.php"); 
include('../../../../Connections/conex.php');
include('cargar.inc.php');
include('logico.php');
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


if ( $funcion == "verFS" ) {
	
	$sale = "";
	
	if ( $accion == "verFS" ){
		$sql = "SELECT f.id AS fallo, f.falloensc, f.relacionados, f.fecha, 
				f.expediente, f.actor, f.magistrados, f.competencia, f.tipo, 
				f.libro, f.fojas, f.f_completo AS web, f.existefallo 
				FROM cor_fallos AS f
				WHERE f.id LIKE '".$fallo."' ";				
	} // $accion == "verFS"
	
	
	$res = $db->Execute($sql) or die("Error: $sql. " . $db->ErrorMsg());		
	$can = $res->RecordCount(); //echo "<br>".$sql."<br>".$can; exit;
	
	if ( $accion == "verFS" ){
		if ( $can == 1 ) { 
			$sale.= registros($db,$res,$can,"verF"); 
			$sale.= "@@";
			$sql2 = "SELECT s.fallo, s.sumario, s.materia, s.voces, s.texto, s.sumensc, 
				    s.idem, s.idem_fecha, s.mantieneF, s.mantieneS  
					FROM cor_sumarios AS s 
					WHERE s.fallo LIKE '".$fallo."' 
					ORDER BY s.sumario ASC ";
			$res2 = $db->Execute($sql2) or die("Error: $sql2. " . $db->ErrorMsg());		
			$can2 = $res2->RecordCount(); //echo "<br>".$sql2."<br>".$can2; exit;	
			if( $can2 > 0 ){
				$sale.= '<div >Sumarios: '.$can2.'</div>';
				$sale.= registros($db,$res2,$can2,"verS"); 				
			}			
		} 
	}
	
	echo utf8_encode($sale);	
}


if ( $funcion == "editaF" ){
	// $accion, $fallo
	
	$sql = "SELECT f.id AS fallo, f.falloensc, f.relacionados, f.fecha, 
			f.expediente, f.actor, f.magistrados, f.competencia, f.tipo, 
			f.libro, f.fojas, f.f_completo AS web, f.existefallo 
			FROM cor_fallos AS f
			WHERE f.id LIKE '".$fallo."' ";		
	
	$res = $db->Execute($sql) or die("Error en: $sql. " . $db->ErrorMsg());	
	$can = $res->RecordCount();
	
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
	
	
	$usuario = $_SESSION['Jur[usuario]']; //echo $usuario; exit;
		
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
				tipo, libro, fojas, f_completo, 
				alta, ip, usuario
				) ";
		$sql.= "VALUES (
				'$fecha', '$numero', '$caratula', '$magistrados', '$competencia', 
				'$tipo', '$libro', '$fojas', '$web', 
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
		}		
		
	} // $accion == "altaF"
	
	
	if ( $accion == "modificaF" ){
		
		logico($db,$fallo,$sumario=0,$accion);
		
		$sql = "UPDATE cor_fallos SET fecha = '$fecha', 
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
	
	/*
	if ( $accion == "editaF" ){		
		$sql = "SELECT f.id AS fallo, f.falloensc, f.relacionados, f.fecha, 
				f.expediente, f.actor, f.magistrados, f.competencia, f.tipo, 
				f.libro, f.fojas, f.f_completo AS web, f.existefallo 
				FROM cor_fallos AS f
				WHERE f.id LIKE '".$fallo."' ";		
		$res = $db->Execute($sql) or die("Error en: $sql. " . $db->ErrorMsg());	
		$can = $res->RecordCount();
		$sale = $can."@@";
		$sale.= registros($db,$res,$can,$accion);
	} // $accion == "editaF"
	
	*/
	
	if ( $accion == "eliminaF" ) {
		// Consultar si tiene sumarios asociados
		logico($db,$fallo,"",$accion);
		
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
			$sql = "DELETE FROM cor_fallos WHERE id LIKE '".$fallo."' "; //echo $sql; exit;
			$res = $db->Execute($sql) or die("ERROR en: $sql." . $db->ErrorMsg());
			$afe = $db->Affected_Rows();
			//$sale = $afe."@@";
		} else { $afe = $cS + 1; }
		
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
	$usuario = $_SESSION['Jur[usuario]'];
	
	
	if ( $accion == "altaS" || $accion == "modificaS" ) {
		$texto = str_replace("'", '"', $texto);	
	}
	
	
	if ( $accion == "altaS" ) {	
		
		$sql = "INSERT INTO cor_sumarios (
				materia, voces, texto, fallo, idem, idem_fecha,
				mantieneF, mantieneS, 
				voto, adhiereV, disidente, adhiereD, minoria,
				ampliatorio, adhiereA, otrovoto, adhiereO,
				alta, ip, usuario 
				) ";
		$sql.= "VALUES (
				'$materia', '$voces', '$texto', '$fallo', '$textoIdem', 'fechaIdem', 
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
					 FROM cor_sumarios AS s ";
			$sql2.= "WHERE s.sumario = (SELECT MAX(sumario) FROM cor_sumarios) 
					 AND s.alta = '".$alta."' "; //echo $sql2; exit;
			$res2 = $db->Execute($sql2) or die("Error en: $sql2. " . $db->ErrorMsg());	
			$can2 = $res2->RecordCount();				
			
			if ( $can2 == 1 ){
				if ( isset($res2->fields["neo_sumario"]) ) { $neo_sumario = $res2->fields["neo_sumario"]; }	
				
				if ( $neo_sumario > 0 ){
					// Cargar en cor_fallos.relacionados el nuevo sumario						
					$sql3 = "SELECT cor_fallos.relacionados AS relacionaS 
							 FROM cor_fallos 
							 WHERE id LIKE '".$fallo."' ";
					$res3 = $db->Execute($sql3) or die("Error en: $sql3. " . $db->ErrorMsg());	
					$can3 = $res3->RecordCount();
					$relacionaS = "";
					if ( isset($res3->fields["relacionaS"]) ) { $relacionaS = $res3->fields["relacionaS"]; }	
					if ( $relacionaS == "" ) { $relacionaS = $neo_sumario; }
					else { $relacionaS.= "-".$neo_sumario; }					
					
					$sql3 = "UPDATE cor_fallos SET relacionados = '$relacionaS' 
							 WHERE cor_fallos.id LIKE '".$fallo."' "; //echo $sql3; exit;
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
		
		$sql = "UPDATE cor_sumarios SET materia = '$materia', 
				voces = '$voces', 
				texto = '$texto', 
				fallo = '$fallo', 
				idem = '$textoIdem',
				idem_fecha = '$fechaIdem', 		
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
		
		$sql = "DELETE FROM cor_sumarios WHERE fallo LIKE '".$fallo."' 
				AND sumario LIKE '".$sumario."' "; //echo $sql; exit;
		$res = $db->Execute($sql) or die("ERROR en: $sql." . $db->ErrorMsg());
		$afe = $db->Affected_Rows();
		
		
		if ( $afe == 1 ){
			// Eliminar de cor_fallos.relacionados el  sumario
			$sql2 = "SELECT cor_fallos.relacionados AS relacionaS
					 FROM cor_fallos 
					 WHERE id LIKE '".$fallo."' ";
			$res2 = $db->Execute($sql2) or die("Error en: $sql2. " . $db->ErrorMsg());	
			$can2 = $res2->RecordCount();
			if ( $can2 == 1 ) {
				$relacionaS = "";
				if ( isset($res2->fields["relacionaS"]) ) { $relacionaS = $res2->fields["relacionaS"]; }
				//echo $relacionaS."<br>";
				
				if ( $relacionaS != "" ) { 
					$R = array();
					$pos = strpos($relacionaS,"-");
					if ( $pos !== false ) { 			
						$R = explode("-", $relacionaS); 
					} else { 
						array_push($R, $relacionaS);
					}
										
					if (($key = array_search($sumario, $R)) !== false) { unset($R[$key]); }
    				
					$neoRelacionaS = implode("-", $R); //echo $neoRelacionaS; exit;
					$sql3 = "UPDATE cor_fallos SET relacionados = '$neoRelacionaS' 
							 WHERE cor_fallos.id LIKE '".$fallo."' ";  //echo $sql3; exit;
					$res3 = $db->Execute($sql3) or die("Error en: $sql3. " . $db->ErrorMsg());
					$afe_relacionados =  $db->Affected_Rows();	
											
				} // $relacionaS != ""				
			} // $can2 == 1			
		} //  $afe == 1
		
		echo $afe."@@".$afe_relacionados;
		exit;			
	} //$accion == "eliminaS"
	
	
	
		
	
	
	
	
	
	if ( $accion == "editaS" ) {
		$sql = "SELECT s.sumario, s.materia, s.voces, s.texto, s.fallo, s.sumensc, s.estado, 
		s.idem, s.idem_fecha, s.mantieneF, s.mantieneS, 
		s.voto, s.adhiereV, s.disidente, s.adhiereD, s.minoria, 
		s.ampliatorio, s.adhiereA, s.otrovoto, s.adhiereO 
		FROM cor_sumarios AS s ";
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
?>
