<?php
session_start();
header('Content-Type: text/html; charset=UTF-8');
include('../../../../adodb/adodb.inc.php');
include('../../../../Connections/bibli.php');
include('subir_inicio.inc.php');
$db = NewADOConnection("mysql"); 
$db-> Connect("$hostname", "$username", "$password", "$database","charset=UTF8") or die ("No es posible conectar!");
?>
<?php
foreach($_POST AS $clave => $valor){
	${$clave} = utf8_decode($valor); 
	//${$clave} = $valor; 	
	//echo $clave."=".$valor."<br>";	
} //exit;


if($funcion == "buscar"){
	// parametros: $fuero, $tribunal, $expediente, $mes, $aaaa, $estado, $accion
	$sale = "";
	
	$fuero = strtoupper($fuero);
	$expediente = trim($expediente); 
	
	if ( $tribunal != "") {$tribunal = strtoupper($tribunal); }	
	
	
	$sql = "SELECT f.id_fallo AS fallo, f.falloencc AS fallo_externo, f.fecha, f.numero, f.caratula, 
			f.juez, f.tribunal, f.ubicacion, f.www, f.alta AS fal_alta, 
			s.id_sumario, s.materia, s.voces, s.sumario AS texto, s.sumencc AS sum_externo, s.estado, s.alta AS alta_sum  
			FROM cam_fallos AS f, cam_sumarios AS s 
			WHERE f.id_fallo = s.id_fallo ";					
	// Tribunal
	if ($tribunal != "" ) { 
		if ( strlen($tribunal) == 2 ) {	$sql.= "AND f.tribunal LIKE '%".$tribunal."%' "; }
		else { 
			if ( strlen($tribunal) > 2 ) {	$sql.= "AND f.tribunal LIKE '".$tribunal."' "; }
		}
	}
	// Expediente
	if ( $expediente != "") { $sql.= "AND numero LIKE '".$expediente."' "; 	}				
	// Estado
	if ( $estado != "0") {
		if ( $estado == "SiS" ) { $sql.= "AND sumencc > 1 AND estado LIKE 'S' "; }
		if ( $estado == "NoS" ) { 
			$sql.= "AND (sumencc IS NULL OR sumencc LIKE '0' OR sumencc LIKE '') 
					AND (estado IS NULL OR estado LIKE '0' OR estado LIKE '') "; 
		}
	}
									
	
		
	// Fecha
	if( $aaaa != "" ){
		if ( $mes != "0" ){
			$fini = $aaaa.$mes."01";
			$ffin = $aaaa.$mes."31";
		} else if ( $mes == "0" ) {
			$fini = $aaaa."0101";
			$ffin = $aaaa."1231";
		}
		$sql.= "AND fecha >= '".$fini."' AND fecha <= '".$ffin."' ";  
	}
	
	$sql.= "ORDER BY s.alta ASC "; 
	//echo $sql; exit;	
	$ADODB_FETCH_MODE = ADODB_FETCH_ASSOC;				
	$res = $db->Execute($sql) or die("Error: $sql. " . $db->ErrorMsg());		
	$can = $res->RecordCount(); // echo "sql: ".$sql."<br>can: ".$can."<br>";
	
	if ( $can == 0 ){
		$sale = "SIN COINCIDENCIAS";	
	} else {
		$sale = registros($db,$res,$can,$fuero,$accion);
	}
	
	echo utf8_encode($sale);
}

if($funcion == "subirFS"){
	
	// parametros: 
	// 			$fuero - tabla externa en la que se da de alta a la info.
	//			$idFa - id_fallo de tabla cam_fallos
	//			$idSu - id_sumario de tabla cam_sumarios
	//			$accion - "alta"
	
	$msg = "";
	$fallo_externo = 0; 
	$modificaFaInterno = 0; 
	$sumario_externo = 0;
	$modificaSuInterno = 0; 
	$modificaRelacionadosExterno = 0;
	$actualizaTesauroInterno = "";
		
	$fallo_externo = existeFalloExterno($db,$idFa,$fuero); // devuelve, si existe:  cc_fallos.fallo; sino 0;
	
	// Fallo NO existe en cc_fallos  -> Dar de alta en cc_fallos
	if ( $fallo_externo == 0 ){
		
		$fallo_externo = grabaFalloExterno($db,$idFa,$fuero);
		
		if ( $fallo_externo > 0 ) {
			// modificar cor_fallos.falloensc / cam_fallos.falloensc
			$modificaFaInterno = modificaFalloInterno($db,$idFa,$fallo_externo,$fuero);
			if ( $modificaFaInterno == 0 ){
				$msg.= "<br>ERROR: cam_fallos.falloencc no actualizó con externo = ".$fallo_externo;
			} else {
				$msg.= "<br>Alta exitosa en cc_fallos.fallo con ".$fallo_externo." ";
			}
		}
		
	} else {
		$msg.= "<br>Fallo en cc_fallos.fallo = ".$fallo_externo." ";
		$msg.= "previamente existente.";
	}//  $fallo_externo == 0
	
	// SUBIR SUMARIO
	if ( $fallo_externo > 0 ){
		
		$sumario_externo = grabaSumarioExterno($db,$idFa,$idSu,$fallo_externo,$fuero);
		
		if ( $sumario_externo == 0 ) {
			$msg.= "<br>ERROR: cam_sumarios.sumencc con sumario = ".$idSu." 
					no fue dado de alta en cc_sumarios";
		}
		
		if ( $sumario_externo > 0 ) {
			$modificaSuInterno = modificaSumarioInterno($db,$idFa,$idSu,$sumario_externo,$fuero);
			if ($modificaSuInterno == 0 ) {
				$msg.= "<br>ERROR: cam_sumarios.sumencc con sumario = ".$idSu." 
						no actualizó con sumario externo = ".$sumario_externo;
			} else { 
				$msg.= "<br>Actualización exitosa en cam_sumarios.sumencc con sumario = ".$idSu." 
						con sumario externo = ".$sumario_externo;			
			}
			//echo $sumario_externo; exit;
			$modificaRelacionadosExterno = modificaRelacionadosExterno($db,$idFa,$idSu,$fallo_externo,$sumario_externo,$fuero);
			
			if ( $modificaRelacionadosExterno == 0 ){			
				$msg.= "<br>ERROR: cc_fallos.relacionados con fallo = ".$fallo_externo. " 
						no actualizó con sumario externo = ".$sumario_externo;
			} else {			
				$msg.= "<br>Actualización exitosa en cc_fallos.relacionados con fallo = ".$fallo_externo. " 
						con sumario externo = ".$sumario_externo;
			}
			
			
		} // $sumario_externo > 0 		
		
	} // $fallo_externo > 0 
		
	echo $fallo_externo."@@".$sumario_externo."@@".$msg."@@".$actualizaTesauroInterno;
}

?>