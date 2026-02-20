<?php
header('Content-Type: text/html; charset=UTF-8');
function logico_sc($db,$fallo,$sumario,$accion){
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
		case "modificaF": $tarea = "MS"; break; // modifica sc_fallos
		case "eliminaF": $tarea = "BS"; break; // elimina sc_fallos
		case "modificaS": $tarea = "MS"; break; // modifica sc_sumarios
		case "eliminaS": $tarea = "BS"; break;	// elimina sc_sumarios	
	} // switch
	
	
// Fallo	
	if ( $accion == "modificaF" || $accion == "eliminaF" ){				
		$sq = "SELECT f.fallo, f.fecha, f.expediente, f.actor, 
			   f.magistrados, f.instancia, f.sala, f.competencia, 
			   f.tipo, f.libro, f.fojas, web
			   FROM sc_fallos AS f 
			   WHERE f.fallo LIKE '".$fallo."' "; 
		$re = $db->Execute($sq) or die("Error en: $sq. " . $db->ErrorMsg());	
		$ca = $re->RecordCount();		//echo $sq."<br>".$ca."<br>"; exit;
	} // $accion == "modificaF" || $accion == "eliminaF" 
	
	
	
	
// Sumario	
	
	if ( $accion == "modificaS" || $accion == "eliminaS" ){
		$sq = "SELECT ss.sumario, ss.fallo, ss.materia, ss.voces, ss.texto, 
			   ss.idem, ss.idem_fecha, ss.mantieneF, ss.mantieneS, 
			   ss.voto, ss.adhiereV, ss.disidente, ss.adhiereD, ss.minoria, ss.adhiereM, 
			   ss.ampliatorio, ss.adhiereA, ss.otrovoto, ss.adhiereO 
			   FROM sc_sumarios AS ss
			   WHERE ss.sumario LIKE '".$sumario."' 
			   AND ss.fallo LIKE '".$fallo."' ";
		$re = $db->Execute($sq) or die("Error en: $sq. " . $db->ErrorMsg());	
		$ca = $re->RecordCount();	
		
	} // $accion == "modificaS" || $accion == "eliminaS"
	
	$re = $db->Execute($sq) or die("Error en: $sq. " . $db->ErrorMsg());	
	$ca = $re->RecordCount();	
	
	if ( $ca == 1 ){
		// sc_fallos
		$fallo = $fecha = $expediente = $actor = "";
		$magistrados = $instancia = $sala = $competencia = "";
		$tipo = $libro = $fojas = $web = "";	
		
		if(isset($re->fields["fallo"])){$fallo = $re->fields["fallo"]; } 
		//if(isset($re->fields["falloensc"])){$falloensc = $re->fields["falloensc"]; } 
		//if(isset($re->fields['fecha'])){$fecha = date("d/m/Y",strtotime($re->fields['fecha'])); };
		if(isset($re->fields['fecha'])){$fecha = $re->fields['fecha']; };
		if(isset($re->fields["expediente"])){$expediente = $re->fields["expediente"]; } 
		if(isset($re->fields["actor"])){$actor = $re->fields["actor"]; } 
		if(isset($re->fields["magistrados"])){$magistrados = $re->fields["magistrados"]; }	
		if(isset($re->fields["instancia"])){$instancia = $re->fields["instancia"]; }		
		if(isset($re->fields["sala"])){$sala = $re->fields["sala"]; }  		
		if(isset($re->fields["competencia"])){$competencia = $re->fields["competencia"]; } 
		if(isset($re->fields["tipo"])){$tipo = $re->fields["tipo"]; } 
		if(isset($re->fields["libro"])){$libro = $re->fields["libro"]; } 
		if(isset($re->fields["fojas"])){$fojas = $re->fields["fojas"]; } 
		if(isset($re->fields["web"])){$web = $re->fields["web"]; }	
		
		// sc_sumarios 
		$sumario = $materia = $voces = $texto = "";
		$idem = $idem_fecha = $mantieneF = $mantieneS = "";
		$voto = $adhiereV = $disidente = $adhiereD = $minoria = $adhiereM = "";
		$ampliatorio = $adhiereA = $otrovoto = $adhiereO = "";
				
		if(isset($re->fields["sumario"])){$sumario = $re->fields["sumario"]; } 
		if(isset($re->fields["materia"])){$materia = $re->fields["materia"]; } 
		if(isset($re->fields["voces"])){$voces = $re->fields["voces"]; } 
		if(isset($re->fields["texto"])){$texto = $re->fields["texto"]; } 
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
		
		
		if ( $accion == "modificaF" || $accion == "eliminaF" ) {		
			$sq = "INSERT INTO sc_fallos_bm (
					fallo, fecha, expediente, actor, magistrados, instancia, sala,
					competencia, tipo, libro, fojas, web, 
					alta, ip, usuario, tarea
					) ";
			$sq.= "VALUES (
					'$fallo', '$fecha', '$expediente', '$actor', '$magistrados', '$instancia', '$sala',
					'$competencia', '$tipo', '$libro', '$fojas', '$web', 
					'$ahora', '$ip', '$usuario', '$tarea'
					)";	//echo $sq; exit;
			$re = $db->Execute($sq) or die("ERROR en: $sq." . $db->ErrorMsg());		
			$af = $db->Affected_Rows();
			$abm = $af;
			
			if ( $af == 1 ) { 
				if ( $accion == "modificaF" || $accion == "eliminaF" ){
					$max_f = 0; 
					
					$sq_2 = "SELECT MAX(id_bm_f) AS max_f 
							 FROM sc_fallos_bm AS f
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
		if ( $accion == "modificaS" || $accion == "eliminaS" ){
			$sq = "INSERT INTO sc_sumarios_bm (
				   sumario,	fallo, materia, voces, texto, 
				   idem, idem_fecha, mantieneF, mantieneS, 
				   voto, adhiereV, disidente, adhiereD, minoria,
				   ampliatorio, adhiereA, otrovoto, adhiereO, 
				   alta, ip, usuario, tarea
				   ) ";
			$sq.= "VALUES (
				   '$sumario', '$fallo', '$materia', '$voces', '$texto', 
				   '$idem', '$idem_fecha', '$mantieneF', '$mantieneS', 
				   '$voto', '$adhiereV', '$disidente', '$adhiereD', '$minoria', 
				   '$ampliatorio', '$adhiereA', '$otrovoto', '$adhiereO', 
				   '$ahora', '$ip', '$usuario', '$tarea'
			       )"; //echo $sq; exit;
			$re = $db->Execute($sq) or die("ERROR en: $sq." . $db->ErrorMsg());		
			$af = $db->Affected_Rows();
			//$abm = $af;
			if ( $af == 1 ) {
				if ( $accion == "modificaS" || $accion == "eliminaS" ){
					$max_s = 0; 
					
					$sq_2 = "SELECT MAX(id_bm_s) AS max_s 
							 FROM sc_sumarios_bm AS s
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
	
	
	return $abm; // es el id

}

function deshacer_logicoS_sc($db,$id_abm_s,$fallo,$sumario){
	$sq = "DELETE FROM sc_sumarios_bm 
		   WHERE id_bm_s LIKE '".$id_abm_s."'
		   AND fallo LIKE '".$fallo."' 
		   AND sumario LIKE '".$sumario."' "; //echo $sq; exit;
	$re = $db->Execute($sq) or die("ERROR en: $sq." . $db->ErrorMsg());
	$af = $db->Affected_Rows();
	return $af;
}

function deshacer_logicoF_sc($db,$id_abm_f,$fallo){
	$sq = "DELETE FROM sc_fallos_bm 
		   WHERE id_bm_f LIKE '".$id_bm_f."'
		   AND fallo LIKE '".$fallo."' "; //echo $sq; exit;
	$re = $db->Execute($sq) or die("ERROR en: $sq." . $db->ErrorMsg());
	$af = $db->Affected_Rows();
	return $af;
}


?>