<?php error_reporting(E_ALL);
header('Content-Type: text/html; charset=UTF-8'); 
/*
// include("../../../../adodb/adodb.inc.php"); 
// include('../../../../Connections/conex.php');

// $db = NewADOConnection("mysql"); 
// $db-> Connect("$hostname", "$username", "$password", "$database") or die ("No es posible conectar!"); 

// $fallo = 181;
// $sumario = 1884;

// // $old_voces = "PRUEBA DE VOZ - CADUCIDAD - PLAZOS";
// // $neo_voces = "PRUEBA DE VOZ - CADUCIDAD - PLAZOS - OTRA PRUEBA";


// $old_voces = "PRUEBA DE VOZ - CADUCIDAD - PLAZOS - OTRA PRUEBA";
// $neo_voces = "PRUEBA DE VOZ - CADUCIDAD - PLAZOS";


// // $accion = "altaS";
// $accion = "modificaS";
// // $accion = "eliminaS";


// echo "Fallo: ".$fallo." - Sumario: ".$sumario."<br>";
// echo "accion: ".$accion."<br>";

// echo actualizarVoces($db,$fallo,$sumario,$old_voces,$neo_voces,$accion);
*/



function actualizarVoces($db,$fallo,$sumario,$old_voces,$neo_voces,$accion){

	$actualizar_Voces = 0;
	
	$resulta = "<hr><br>";
	
	if ( $accion == "altaS" ) {
		$resulta.= "ALTA<br>";
		$resulta.= alta_voces($db,$neo_voces);	
		$actualizar_Voces = 1; 	
	} // $accion == "altaS"
	
	if ( $accion == "modificaS" ) {	
		
		$resulta.= "MODIFICACION<br>";
		// $fix_guiones = 0;
		// No haría falta. Tabla cor_base_sumarios campo voces ya está bien formateado 
		// $fix_guiones = verificaGuiones($db, "cor_base_sumarios");
		$fix_guiones = 1; // porque ya está formateado el campo voces en cor_base_sumarios
		
		if ( $fix_guiones >= 0 ){
			$resulta.= "1º Eliminar voces, en caso de corresponder, de cor_base_voces<br>";
			$resulta.= baja_voces($db,$fallo,$sumario,$old_voces);
			$resulta.= "2º Alta voces, en caso de corresponder, en cor_base_voces<br>";
			$resulta.= alta_voces($db,$neo_voces);	
			$actualizar_Voces = 1; 	
		} // $guiones >= 0
	
	} // $accion == "modificaS"
	
	
	if ( $accion == "eliminaS" ) {
		
		$resulta.= "BAJA<br>";
		// $fix_guiones = 0;
		// No haría falta. Tabla cor_base_sumarios campo voces ya está bien formateado 
		// $fix_guiones = verificaGuiones($db, "cor_base_sumarios");
		$fix_guiones = 1; // porque ya está formateado el campo voces en cor_base_sumarios
		if ( $fix_guiones >= 0 ){
			$resulta.= baja_voces($db,$fallo,$sumario,$old_voces);
			$actualizar_Voces = 1; 	
		} // $guiones >= 0
		
	} // $accion == "eliminaS"
	return $resulta;
	//return $actualizar_Voces; 	
}

function verificaGuiones($db, $tablaSumarios){

		$sql = 'UPDATE cor_base_sumarios SET cor_base_sumarios.voces = REPLACE(voces,"-"," - ")';
		$res = $db->Execute($sql) or die("Error: $sql. " . $db->ErrorMsg());	
		$afe = $db->Affected_Rows();
		//echo "Reemplazos: ".$afe; exit;
		$guiones = 0;		
		$guiones = arreglarGuiones($db, "cor_base_sumarios", "0");
		return $guiones;
}

function arreglarGuiones($db, $tablaSumarios, $repeticiones){
	$repeticiones++;
	$sq = 'UPDATE '.$tablaSumarios.' SET '.$tablaSumarios.'.voces = TRIM(voces) ';
	$re = $db->Execute($sq) or die("Error: $sq. " . $db->ErrorMsg());	
	$af = $db->Affected_Rows();
	
	$sq = 'UPDATE '.$tablaSumarios.' SET '.$tablaSumarios.'.voces = REPLACE(voces,"  "," ") ';
	$re = $db->Execute($sq) or die("Error: $sq. " . $db->ErrorMsg());	
	$af = $db->Affected_Rows();
	
	$sq = 'SELECT '.$tablaSumarios.'.voces 
		   FROM '.$tablaSumarios.' 
		   WHERE '.$tablaSumarios.'.voces LIKE "%  %" '; 	
	$re = $db->Execute($sq) or die("Error: $sq. " . $db->ErrorMsg());
	$ca = $re->RecordCount();	
	//echo $sq."<br>can: ".$ca; exit;
	if ( $ca > 0 ){
		return arreglarGuiones($db, $tablaSumarios, $repeticiones);
	}
	
	return $repeticiones;
	
}




function baja_voces($db,$fallo,$sumario,$old_voces){
	
	$salida = "";
	
	$antes_voz = "";
	$antes = 0;
	$si_baja = 0;
	$si_voz = "";
	$no_baja = 0;
	$no_voz = "";
	$salida.= "<br>Voces a borrar: ".$old_voces."<br>";
/*	
	$sq = "SELECT s.voces AS old_voces 
		   FROM cor_base_sumarios AS s 
		   WHERE s.fallo LIKE '".$fallo."' 
		   AND s.sumario LIKE '".$sumario."' ";
		  // echo $sq; return;
	$re = $db->Execute($sq) or die("Error en: $sq. " . $db->ErrorMsg());	
	$ca = $re->RecordCount();	
	
	if ( $ca == 0 ) {
		return "ERROR no se encontró níngún sumario con fallo=".$fallo." y sumario=".$sumario;
	} // $ca == 0
	
	$old_voces = "";
	if ( isset($re->fields["old_voces"]) ) { $old_voces = $re->fields["old_voces"]; }	
	//echo $old_voces; return;
	if ( $old_voces == "" ) { 
		return "ERROR campo voces VACIO de la tabla cor_base_sumarios con fallo=".$fallo." y sumario=".$sumario; 
	}
*/
	$old_voces = trim($old_voces);
	$old_voces = str_replace('  ', ' ', $old_voces);	
	$old_voces = str_replace(' -', '-', $old_voces);	
	$old_voces = str_replace('- ', '-', $old_voces);	
	$old_voces = str_replace('  ', ' ', $old_voces);
	
	$Vo = array();
		
	$pos = strpos($old_voces,"-");
	if( $pos !== false ) { $Vo = explode("-",$old_voces); }
	else { array_push($Vo,$old_voces); }
	
	
	for ( $i = 0; $i < count($Vo); $i++ ){
		
		$vo = trim($Vo[$i]);
		
		$sq = "SELECT COUNT(s.voces) AS cS 
			   FROM cor_base_sumarios AS s 
			   WHERE s.voces LIKE '".$vo."' 
			   OR s.voces LIKE '".$vo." -%' 
			   OR s.voces LIKE  '%- ".$vo." -%' 
			   OR s.voces LIKE  '%- ".$vo."' 
			   ";
		$re = $db->Execute($sq) or die("Error en: $sq. " . $db->ErrorMsg());	
		$ca = $re->RecordCount();
		
		$cS = 0;
		if ( isset($re->fields["cS"]) ) { $cS = $re->fields["cS"]; }	
		
		if ( $cS == 0 ) {}
		
		
		if ( $cS == 1 ) {
			// Eliminar de cor_base_voces - No existe en ningún otro sumario
			$sq2 = "DELETE FROM cor_base_voces WHERE voz LIKE '".$vo."' "; //echo $sql; exit;
			$re2 = $db->Execute($sq2) or die("ERROR en: $sq2." . $db->ErrorMsg());
			$af2 = $db->Affected_Rows();
			if ( $af2 == 1 ){
				$si_baja++;
				if ( $si_voz != "" ) { $si_voz.= '<br>'; }
				$si_voz.= $vo;
			}
			if ( $af2 == 0 ){
				$no_baja++;
				if ( $no_voz != "" ) { $no_voz.= '<br>'; }
				$no_voz.= $vo;
			}
			
		} // $cS == 1
		
		if ( $cS > 1 ){
			// No eliminar existe al menos en otro sumario
			$antes++;
			if ( $antes_voz != "" ) { $antes_voz.= '<br>'; }
			$antes_voz.= $vo; 			
		}				
	} // for
	
	$salida.= "<br>Voces a borrar: ".$old_voces."<br>";
	$salida.= "<br>Total: ".count($Vo)."<br>";
	$salida.= "<br>Voces existentes al menos en otro sumario: ".$antes."<br>".$antes_voz."<br>";
	$salida.= "<br>Voces eliminadas de cor_base_voces: ".$si_baja."<br>".$si_voz."<br> ";
	$salida.= "<br>Fallos al dar de baja: ".$no_baja."<br>".$no_voz."<br>";
	
	return $salida;
}




function alta_voces($db,$neo_voces) {
	
	
	$salida = "";
	
	$antes_voz = "";
	$antes = 0;
	$si_alta = 0;
	$no_alta = 0;
	$si_voz = "";
	$no_voz = "";
	
	$neo_voces = trim($neo_voces);
	$neo_voces = str_replace('  ', ' ', $neo_voces);
	$neo_voces = str_replace(' -', '-', $neo_voces);
	$neo_voces = str_replace('- ', '-', $neo_voces);
	$neo_voces = str_replace('  ', ' ', $neo_voces);
	
	$Vo = array();
		
	$pos = strpos($neo_voces,"-");
	if( $pos !== false ) { $Vo = explode("-",$neo_voces); }
	else { array_push($Vo,$neo_voces); }
		
	
	for ( $i = 0; $i < count($Vo); $i++ ){
		
		$vo = trim($Vo[$i]);
		
		$sq = "SELECT v.id_voz, v.voz 
			   FROM cor_base_voces AS v 
			   WHERE v.voz LIKE '".$vo."' ";
		$re = $db->Execute($sq) or die("Error en: $sq. " . $db->ErrorMsg());	
		$ca = $re->RecordCount();			
		
		if ( $ca > 0 ) {
			$antes++;
			if ( $antes_voz != "" ) { $antes_voz.= '<br>'; }
			$antes_voz.= $vo; 
		} // $ca > 0 
		
		if ( $ca == 0 ) {			
			
				$sq2 = "INSERT INTO cor_base_voces (voz) ";
				$sq2.= "VALUES ('$vo')"; 
				
				$re2 = $db->Execute($sq2) or die("ERROR en: $sq2." . $db->ErrorMsg());		
				$af2 = $db->Affected_Rows();
				
				if ( $af2 == 1 ){ 
					$si_alta++; 
					if ( $si_voz != "" ) { $si_voz.="<br>"; }
					$si_voz.= " - Alta: ".$vo;
				}
				if ( $af2 == 0 ){ 
					$no_alta++; 
					if ( $no_voz != "" ) { $no_voz.="<br>"; }
					$no_voz.= " - Fallo alta: ".$vo;
				}	
		} // $ca == 0
		
	} // for
	
	$salida.= "<br>Voces recibidas: ".$neo_voces."<br>";
	$salida.= "<br>Total: ".count($Vo)."<br>";
	$salida.= "<br>Voces existentes con anterioridad: ".$antes."<br>".$antes_voz."<br>";
	$salida.= "<br>Voces dadas de alta: ".$si_alta."<br>".$si_voz."<br> ";
	$salida.= "<br>Fallos al dar de alta: ".$no_alta."<br>".$no_voz."<br>";
	
	return $salida;
}




function actualizar_voces($db,$fallo,$voces_aux,$accion){
	
	$borrados_ini = 0;
	
	$sq1 = "SELECT GROUP_CONCAT(s.voces SEPARATOR '-') AS vo 
		   	 FROM cor_base_sumarios AS s 
		     WHERE s.fallo LIKE '".$fallo."' ";
	$re1 = $db->Execute($sq01) or die("Error en: $sq1. " . $db->ErrorMsg());	
	$ca1 = $re1->RecordCount();
	
	if ( $ca1 == 1 ) {
		
		$vo = $re01->fields['vo']; 
		
		$vo = trim($vo);
		$vo = str_replace('  ', ' ', $vo);	
		$vo = str_replace(' -', '-', $vo);	
		$vo = str_replace('- ', '-', $vo);	
		$vo = str_replace('  ', ' ', $vo);
		
		$Vo = explode("-",$vo); //print_r($Vo); exit;
		$lo = count($Vo);
		
		$mensaje = "Cantidad de Voces: ".$lo."<br>";
		$mensaje.= "Voces: <br>". $vo."<hr>";
		
		for ( $i = 0; $i < $lo; $i++ ) {
			//$afe = $can2 = 0;
			$v = trim($Vo[$i]);
			
			$sq2 = "SELECT COUNT(s.sumario) AS cS 
					FROM cor_base_sumarios AS s 
					WHERE s.voces LIKE '".$v."' 
					OR s.voces LIKE '".$v." -%' 
					OR s.voces LIKE '".$v."-%' 
					OR s.voces LIKE '%- ".$v." -%' 
					OR s.voces LIKE '%- ".$v."-%' 
					OR s.voces LIKE '%-".$v." -%' 
					OR s.voces LIKE '%-".$v."-%' 
					OR s.voces LIKE '%- ".$v."' 
					OR s.voces LIKE '%-".$v."' ";
			$re2 = $db->Execute($sq2) or die("Error: $sq2. " . $db->ErrorMsg());
			
			
			
			//$sq2 = "INSERT INTO cor_base_voces (voz) VALUES('$v')"; //echo $sq2; exit;
			//$sq2 = "DELETE FROM cor_base_voces WHERE voz LIKE '".$v."' ";
			$re2 = $db->Execute($sq2) or die("Error: $sq2. " . $db->ErrorMsg());
			//$afe = $db->Affected_Rows();
			if ( $afe == 0 ) { $mensaje.= '<br>Pos.: '.$i.' - Voz: '.$v; }	
			if ( $afe == 1 ) { 
				$borrados_ini++; 
				$mensaje.= "<br>Eliminada: ".$v;
			}	
			
		} // for $i
	} // $ca1 == 1		
			 
	
}


function vocesAnteriores($db,$fallo,$sumario) {	
	
	$old_voces = "";
	
	$sq1 = "SELECT s.voces AS old_voces 
		    FROM cor_base_sumarios AS s 
		    WHERE s.fallo LIKE '".$fallo."' 
			AND s.sumario LIKE '".$sumario."' ";
	$re1 = $db->Execute($sq1) or die("Error en: $sq1. " . $db->ErrorMsg());	
	$ca1 = $re1->RecordCount();
	
	if ( $ca1 == 1 ){
		if ( isset($re->fields["old_voces"]) ) { $old_voces = $re->fields["old_voces"]; }	
	}
	
	return $old_voces;
	
}

?>