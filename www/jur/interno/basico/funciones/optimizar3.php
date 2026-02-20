<?php error_reporting(E_ALL);
header('Content-Type: text/html; charset=UTF-8'); 
/*
include("../../../../adodb/adodb.inc.php"); 
include('../../../../Connections/conex.php');

$db = NewADOConnection("mysql"); 
$db-> Connect("$hostname", "$username", "$password", "$database") or die ("No es posible conectar!"); 

	$fallo = 191;
	$sumario = 1914;
	
	$old_voces = "PRESCRIPCION - CADUCIDAD - CADUCIDAD DE INSTANCIA";
	$neo_voces = "PRESCRIPCION - CADUCIDAD - CADUCIDAD DE INSTANCIA";
	
	$accion = "altaS";
	$accion = "modificaS";
	$accion = "eliminaS";

	echo "Fallo: ".$fallo." - Sumario: ".$sumario."<br>";
	echo "accion: ".$accion."<br>";
	echo "old_voces: ".$old_voces."<br>";
	echo "neo_voces: ".$neo_voces."<br>";

	// echo vocesAnteriores($db,$fallo,$sumario);
	// echo actualizarVoces($db,$fallo,$sumario,$old_voces,$neo_voces,$accion);

*/


function vocesAnteriores($db,$fallo,$sumario) {	
	
	$old_voces = "";
	
	$sq = "SELECT s.voces AS old_voces 
		   FROM cor_base_sumarios AS s 
		   WHERE s.fallo LIKE '".$fallo."' 
		   AND s.sumario LIKE '".$sumario."' "; //echo $sq; exit;
		
	$re = $db->Execute($sq) or die("Error en: $sq. " . $db->ErrorMsg());	
	$ca = $re->RecordCount();
	
	if ( $ca == 1 ){
		if ( isset($re->fields["old_voces"]) ) { $old_voces = $re->fields["old_voces"]; }	
	}
	
	return $old_voces;
		
}


function actualizarVoces($db,$fallo,$sumario,$old_voces,$neo_voces,$accion){	
	
	$alta_can = 0;
	$baja_can = 0;
	
	if ( $accion == "altaS" ) { 
		$alta_can = contar_voces_subir($db,$neo_voces); // echo "Subidos: ".$alta_can."<br>"; 
	} 
	
	if ( $accion == "eliminaS" ) { 
		$baja_can = contar_voces_bajar($db,$old_voces); // echo "Eliminados: ".$baja_can."<br>"; 
	} 
	
	if ( $accion == "modificaS" ) {	
		
		$voces_a_sacar = "";
		$voces_a_cargar = "";
		
		// Convierte las cadenas en arrays
		$old_voces_array = explode(" - ", $old_voces);
		$neo_voces_array = explode(" - ", $neo_voces);
		
		// Compara los arrays para encontrar los elementos que están en $old_voces pero no en $neo_voces
		$voces_a_sacar_array = array_diff($old_voces_array, $neo_voces_array);		
		// Convierte el resultado en una cadena
		$voces_a_sacar = implode(" - ", $voces_a_sacar_array);	
		
		// Compara los arrays para encontrar los elementos que están en $neo_voces pero no en $old_voces
		$voces_a_cargar_array = array_diff($neo_voces_array, $old_voces_array);		
		// Convierte el resultado en una cadena
		$voces_a_cargar = implode(" - ", $voces_a_cargar_array);	
				
		if ( $voces_a_sacar != "" ){
			$baja_can = contar_voces_bajar($db,$voces_a_sacar); // echo "Eliminados: ".$baja_can."<br>"; 
		}
				
		if ( $voces_a_cargar != "" ) {
			$alta_can = contar_voces_subir($db,$voces_a_cargar); // echo "Subidos: ".$alta_can."<br>"; 
		}		
	} // $accion == "modificaS"
	
	return ($alta_can + $baja_can);
}


function contar_voces_subir($db,$voces_a_cargar){
	
	$Vo = explode(" - ", $voces_a_cargar);
	
	$si_alta = 0;
	
	for ( $i = 0; $i < count($Vo); $i++ ){
	
		$vo = trim($Vo[$i]);
		
		$sq = "SELECT v.id_voz, v.voz 
			   FROM cor_base_voces AS v 
			   WHERE v.voz LIKE '".$vo."' "; 
		$re = $db->Execute($sq) or die("Error en: $sq. " . $db->ErrorMsg());	
		$ca = $re->RecordCount();	
		
		if ( $ca == 0 ) {
			$sq2 = "INSERT INTO cor_base_voces (voz) ";
			$sq2.= "VALUES ('$vo')"; 
			$re2 = $db->Execute($sq2) or die("ERROR en: $sq2." . $db->ErrorMsg());		
			$af2 = $db->Affected_Rows();
			if ( $af2 == 1 ){ $si_alta++; } 
		}
	} // for
	
	return $si_alta++;
}


function contar_voces_bajar($db,$voces_a_sacar){
	
	$Vo = explode(" - ", $voces_a_sacar);
	
	$si_baja = 0;
	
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
		
		if ( $cS == 1 || $cS == 0 ) {
			// Eliminar de cor_base_voces - No existe en ningún otro sumario
			$sq2 = "DELETE FROM cor_base_voces WHERE voz LIKE '".$vo."' "; //return $sq2; //exit;
			$re2 = $db->Execute($sq2) or die("ERROR en: $sq2." . $db->ErrorMsg());
			$af2 = $db->Affected_Rows();
			if ( $af2 == 1 ){
				$si_baja++;
			}
		} // $cS == 1
		
	} // for
	
	return $si_baja;
	
}



/*
function verificaGuiones($db, $tablaSumarios){

		$sql = 'UPDATE cor_base_sumarios SET cor_base_sumarios.voces = REPLACE(voces,"-"," - ")';
		$res = $db->Execute($sql) or die("Error: $sql. " . $db->ErrorMsg());	
		$afe = $db->Affected_Rows();
		//echo "Reemplazos: ".$afe; exit;
		$guiones = 0;		
		$guiones = arreglarGuiones($db, "cor_base_sumarios", "0");
		return $guiones;
}
*/
/*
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
*/


/*
function baja_voces($db,$fallo,$sumario,$old_voces){
	
	$salida = "";
	
	$antes_voz = "";
	$antes = 0;
	$si_baja = 0;
	$si_voz = "";
	$no_baja = 0;
	$no_voz = "";
	$salida.= "<br>Voces a borrar: ".$old_voces."<br>";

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
*/

/*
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
*/


/*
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
*/

?>