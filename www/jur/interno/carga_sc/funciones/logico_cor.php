<?php
header('Content-Type: text/html; charset=UTF-8');
function logico_cor($db,$fallo,$sumario,$accion){
	$abm = 0;
	$ahora = date('YmdHis');
	$usuario = "";
	$nivel = "";	
	
	
	if ( isset($_SESSION['SC[usuario]']) &&  $_SESSION['SC[usuario]'] != "" ){ 
		$usuario = $_SESSION['SC[usuario]']; 
	} else {  
		//if ( isset($_COOKIE["SC"]["usuario"]) && $_COOKIE["SC"]["usuario"] != "" ) { 
//			$usuario = $_COOKIE["SC"]["usuario"]; 
//		}
		if ( isset($_COOKIE['sc_usuario'])) {
    		$datosCodificados = $_COOKIE['sc_usuario'];
    		$Datos = explode("|", base64_decode($datosCodificados)); // Decodifica y separa valores
    		$usuario = htmlspecialchars($Datos[0], ENT_QUOTES, 'UTF-8');
    		$nivel = htmlspecialchars($Datos[1], ENT_QUOTES, 'UTF-8');
		}
	}
	$ip = $_SESSION['SC[ip]'];
	
	
	switch($accion){
		case "altaFE": $tarea = "AS"; break; // alta en sc_fallos
		case "modificaF_sc": $tarea = "MS"; break; // modifica sc_fallos
		case "eliminaF_sc": $tarea = "BS"; break; // baja de sc_fallos
		case "altaF": $tarea = "AC"; break; // alta en cor_fallos
		case "modificaF": $tarea = "MC"; break; // modifica cor_fallos
		case "eliminaF": $tarea = "BC"; break; // baja de cor_fallos
		case "altaSE": $tarea = "AS"; break; // subido a base sc_sumarios;
		case "altaS": $tarea = "AC"; break; // alta en cor_sumarios
		case "modificaS": $tarea = "MC"; break; // modifica cor_sumarios
		case "eliminaS": $tarea = "BC"; break;	// baja en cor_sumarios	
		case "modificaS_sc": $tarea = "MS"; break; // modifica sc_sumarios
		case "eliminaS_sc": $tarea = "BS"; break; // modifica sc_sumarios
	} // switch
	
	
// Fallo	
	if ( $accion == "altaF" || $accion == "modificaF" || $accion == "eliminaF" || $accion == "altaFE" || $accion == "modificaF_sc" || $accion == "eliminaF_sc" ){				
		$sq = "SELECT f.id AS fallo, f.falloensc, f.fecha, f.expediente, f.actor, 
			   f.magistrados, f.sala, f.competencia, 
			   f.tipo, f.libro, f.fojas, web
			   FROM cor_fallos AS f 
			   WHERE f.id LIKE '".$fallo."' ";
		//$re = $db->Execute($sq) or die("Error en: $sq. " . $db->ErrorMsg());	
		//$ca = $re->RecordCount();		
	} // $accion == "altaF" || $accion == "modificaF" || $accion == "eliminaF" 
	
	
	
	
// Sumario	
	
	if ( $accion == "altaS" || $accion == "modificaS" || $accion == "eliminaS" || $accion == "altaSE" || $accion == "modificaS_sc" || $accion == "eliminaS_sc" ){
		$sq = "SELECT sumario, fallo, materia, voces, texto, sumensc, 
			   idem, idem_fecha, mantieneF, mantieneS, 
			   voto, adhiereV, disidente, adhiereD, minoria, adhiereM, 
			   ampliatorio, adhiereA, otrovoto, adhiereO 
			   FROM cor_sumarios AS s
			   WHERE s.sumario LIKE '".$sumario."' ";
		//$re = $db->Execute($sq) or die("Error en: $sq. " . $db->ErrorMsg());	
		//$ca = $re->RecordCount();	
		
	} // $accion == "altaS" || $accion == "modificaS" || $accion == "eliminaS"
	
	$re = $db->Execute($sq) or die("Error en: $sq. " . $db->ErrorMsg());	
	$ca = $re->RecordCount();	
	
	if ( $ca == 1 ){
		// corte_fallos
		$fallo = $falloensc = $fecha = $expediente = $actor = "";
		$magistrados = $sala = $competencia = $tipo = $libro = $fojas = $web = "";	
		
		if(isset($re->fields["fallo"])){$fallo = $re->fields["fallo"]; } 
		if(isset($re->fields["falloensc"])){$falloensc = $re->fields["falloensc"]; } 
		//if(isset($re->fields['fecha'])){$fecha = date("d/m/Y",strtotime($re->fields['fecha'])); };
		if(isset($re->fields['fecha'])){$fecha = $re->fields['fecha']; };
		if(isset($re->fields["expediente"])){$expediente = $re->fields["expediente"]; } 
		if(isset($re->fields["actor"])){$actor = $re->fields["actor"]; } 
		if(isset($re->fields["magistrados"])){$magistrados = $re->fields["magistrados"]; }		
		if(isset($re->fields["sala"])){$sala = $re->fields["sala"]; }  		
		if(isset($re->fields["competencia"])){$competencia = $re->fields["competencia"]; } 
		if(isset($re->fields["tipo"])){$tipo = $re->fields["tipo"]; } 
		if(isset($re->fields["libro"])){$libro = $re->fields["libro"]; } 
		if(isset($re->fields["fojas"])){$fojas = $re->fields["fojas"]; } 
		if(isset($re->fields["web"])){$web = $re->fields["web"]; }	
		
		// corte_sumarios 
		$sumario = $materia = $voces = $texto = $sumensc = $estado = "";
		$idem = $idem_fecha = $mantieneF = $mantieneS = "";
		$voto = $adhiereV = $disidente = $adhiereD = $minoria = $adhiereM = "";
		$ampliatorio = $adhiereA = $otrovoto = $adhiereO = "";
				
		if(isset($re->fields["sumario"])){$sumario = $re->fields["sumario"]; } 
		if(isset($re->fields["materia"])){$materia = $re->fields["materia"]; } 
		if(isset($re->fields["voces"])){$voces = $re->fields["voces"]; } 
		if(isset($re->fields["texto"])){$texto = $re->fields["texto"]; } 
		if(isset($re->fields["sumensc"])){$sumensc = $re->fields["sumensc"]; } 		
		if(isset($re->fields["estado"])){$estado = $re->fields["estado"]; } 
		if(isset($re->fields["idem"])){$idem = $re->fields["idem"]; }  
		if(isset($re->fields["idem_fecha"])){$idem_fecha = date("Ymd",strtotime($re->fields['idem_fecha'])); }  
		if(isset($re->fields["mantieneF"])){$mantieneF = $re->fields["mantieneF"]; } 
		if(isset($re->fields["mantieneS"])){$mantieneS = $re->fields["mantieneS"]; } 
		if(isset($re->fields["voto"])){$voto = $re->fields["voto"]; } 
		if(isset($re->fields["adhiereV"])){$adhiereV = $re->fields["adhiereV"]; } 
		if(isset($re->fields["disidente"])){$disidente = $re->fields["disidente"]; } 
		if(isset($re->fields["adhiereD"])){$adhiereD = $re->fields["adhiereD"]; } 
		if(isset($re->fields["minoria"])){$minoria = $re->fields["minoria"]; } 
		if(isset($re->fields["adhiereM"])){$adhiereM = $re->fields["adhiereM"]; } 
		if(isset($re->fields["ampliatorio"])){$ampliatorio = $re->fields["ampliatorio"]; } 
		if(isset($re->fields["adhiereA"])){$adhiereA = $re->fields["adhiereA"]; } 
		if(isset($re->fields["otrovoto"])){$otrovoto = $re->fields["otrovoto"]; } 
		if(isset($re->fields["adhiereO"])){$adhiereO = $re->fields["adhiereO"]; } 
		
		
		if ( $accion == "altaF" || $accion == "modificaF" || $accion == "eliminaF" || $accion == "altaFE" || $accion == "modificaF_sc" || $accion == "eliminaF_sc" ) {		
			$sq = "INSERT INTO cor_fallos_abm2 (
					fallo, falloensc, fecha, expediente, actor, magistrados, sala,
					competencia, tipo, libro, fojas, web, 
					alta, ip, usuario, tarea
					) ";
			$sq.= "VALUES (
					'$fallo', '$falloensc', '$fecha', '$expediente', '$actor', '$magistrados', '$sala',
					'$competencia', '$tipo', '$libro', '$fojas', '$web', 
					'$ahora', '$ip', '$usuario', '$tarea'
					)";	//echo $sq; exit;
			$re = $db->Execute($sq) or die("ERROR en: $sq." . $db->ErrorMsg());		
			$af = $db->Affected_Rows();
			$abm = $af;
			
			if ( $af == 1 ) { 
				if ( $accion == "altaF" || $accion == "modificaF" || $accion == "eliminaF" || $accion == "altaFE" ){
					$max_f = 0; 
					
					$sq_2 = "SELECT MAX(id_abm_f) AS max_f 
							 FROM cor_fallos_abm2 AS f
							 WHERE expediente LIKE '".$expediente."' 
							 AND tarea LIKE '".$tarea."' 
							 AND alta = '".$ahora."' ";
					$re_2 = $db->Execute($sq_2) or die("ERROR en: $sq_2." . $db->ErrorMsg());	
					$ca_2 = $re_2->RecordCount(); //echo $sq_2."<br>".$ca_2; exit;
					if ( $ca_2 == 1 ) {
						if(isset($re_2->fields["max_f"])){$max_f = $re_2->fields["max_f"]; } 
						$abm = $max_f; //echo $abm; exit;
					}
				} // $accion == "altaF"		
			} // $af == 1 		
		} // $accion == "altaF"
	
	// Sumario
		if ( $accion == "altaS" || $accion == "modificaS" || $accion == "eliminaS" || $accion == "altaSE"  || $accion == "modificaS_sc" || $accion == "eliminaS_sc" ){
			$sq = "INSERT INTO cor_sumarios_abm2 (
				   sumario,	fallo, materia, voces, texto, sumensc,
				   idem, idem_fecha, mantieneF, mantieneS, 
				   voto, adhiereV, disidente, adhiereD, minoria,
				   ampliatorio, adhiereA, otrovoto, adhiereO, 
				   alta, ip, usuario, tarea
				   ) ";
			$sq.= "VALUES (
				   '$sumario', '$fallo', '$materia', '$voces', '$texto', '$sumensc', 
				   '$idem', '$idem_fecha', '$mantieneF', '$mantieneS', 
				   '$voto', '$adhiereV', '$disidente', '$adhiereD', '$minoria', 
				   '$ampliatorio', '$adhiereA', '$otrovoto', '$adhiereO', 
				   '$ahora', '$ip', '$usuario', '$tarea'
			       )"; //return $sq; exit;
			$re = $db->Execute($sq) or die("ERROR en: $sq." . $db->ErrorMsg());		
			$af = $db->Affected_Rows();
			//$abm = $af;
			if ( $af == 1 ) {
				if ( $accion == "altaS" || $accion == "modificaS" || $accion == "eliminaS" || $accion == "altaSE" || $accion == "modificaS_sc"  ){
					$max_s = 0; 
					
					$sq_2 = "SELECT MAX(id_abm_s) AS max_s 
							 FROM cor_sumarios_abm2 AS s
							 WHERE sumario LIKE '".$sumario."' 
							 AND tarea LIKE '".$tarea."' 
							 AND alta = '".$ahora."' ";
					$re_2 = $db->Execute($sq_2) or die("ERROR en: $sq_2." . $db->ErrorMsg());	
					$ca_2 = $re_2->RecordCount(); //echo $sq_2."<br>".$ca_2; exit;
					if ( $ca_2 == 1 ) {
						if(isset($re_2->fields["max_s"])){$max_s = $re_2->fields["max_s"]; } 
						$abm = $max_s; //echo $abm; exit;
					}
				} // $accion == "altaS"		
			} // $af == 1 		
			
		} // $accion == "altaS" 
	
	
	} //  $ca == 1 
	
	
	return $abm;


}

function deshacer_logicoS_cor($db,$id_abm_s,$fallo,$sumario){
	$sq = "DELETE FROM cor_sumarios_abm2 
		   WHERE id_abm_s LIKE '".$id_abm_s."'
		   AND fallo LIKE '".$fallo."' 
		   AND sumario LIKE '".$sumario."' "; //echo $sql; exit;
	$re = $db->Execute($sq) or die("ERROR en: $sq." . $db->ErrorMsg());
	$af = $db->Affected_Rows();
	return $af;
}

function deshacer_logicoF_cor($db,$id_abm_f,$fallo){
	$sq = "DELETE FROM cor_fallos_abm2 
		   WHERE id_abm_f LIKE '".$id_abm_f."'
		   AND fallo LIKE '".$fallo."' "; //echo $sql; exit;
	$re = $db->Execute($sq) or die("ERROR en: $sq." . $db->ErrorMsg());
	$af = $db->Affected_Rows();
	return $af;
}


?>