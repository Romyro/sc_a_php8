<?php
//session_start();
header('Content-Type: text/html; charset=UTF-8');
include('../../../../adodb/adodb.inc.php');
include('../../../../Connections/bibli.php');
include('registros.php');
$db = NewADOConnection("mysql"); 
$db-> Connect("$hostname", "$username", "$password", "$database","charset=UTF8") or die ("No es posible conectar!");
?>

<?php
foreach($_POST AS $clave => $valor){
	${$clave} = utf8_decode($valor); 
	//${$clave} = $valor; 	
	//echo $clave."=".$valor."<br>";	
} //exit;

if($funcion == "armarSql"){
		
	$sql = "";
	
// $accion = "listado"	
	if ( $accion === "listado" ){
		// parametros: $fuero, $tribunal, $expediente, $mes, $aaaa, $estado, $accion
		
		$listado = ""; 
		$fuero = strtoupper($fuero);
		$expediente = trim($expediente); 
		if ( $tribunal != "") {$tribunal = strtoupper($tribunal); }
	
		if ( $fuero === "SC" ) {			
			
			$sql = "SELECT f.id AS fallo, f.falloensc AS fallo_externo, f.fecha, f.expediente AS numero, f.actor AS caratula, 
					f.magistrados AS juez, f.sala AS tribunal, f.tipo, f.libro, f.fojas, f.f_completo AS www, f.alta AS fal_alta,
					f.competencia,  
					s.sumario AS id_sumario, s.materia, s.voces, s.texto, s.sumensc AS sum_externo, 
					s.idem, s.mantieneF, s.mantieneS, 
					s.voto, s.adhiereV, s.disidente, s.adhiereD, s.minoria, s.adhiereM, 
					s.ampliatorio, s.adhiereA, s.otrovoto, s.adhiereO,	
					s.estado, s.alta AS alta_sum 
					FROM cor_fallos AS f, cor_sumarios AS s 
					WHERE f.id = s.fallo ";
				
			// Tribunal se refiere a Sala
			if ($tribunal === "SC1" ) { $sql.= "AND f.sala LIKE '1' "; }
			if ($tribunal === "SC2" ) { $sql.= "AND f.sala LIKE '2' ";}
			// Expediente
			if ( $expediente != "") {$sql.= "AND f.expediente LIKE '".$expediente."' "; }
			// Estado
			if ( $estado != "0") {
				if ( $estado == "SiS" ) { $sql.= "AND sumensc > 1 AND estado LIKE 'S' "; }
				if ( $estado == "NoS" ) { 
					$sql.= "AND (sumensc IS NULL OR sumensc LIKE '0' OR sumensc LIKE '') 
							AND (estado IS NULL OR estado LIKE '0' OR estado LIKE '') "; 
				}
			}		
	
		} else {
			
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
									
		} // if fuero
		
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
				
	} // $accion === "listado"
	
// $accion = "alta"	
	if ( $accion === "alta" ) {
		//$falloExt = $sumExt = "";
		// parametros: 
		// 			$fuero - tabla externa en la que se da de alta a la info.
		//			$idFa - id_fallo de tabla cor_fallos o cam_fallos
		//			$idSu - id_sumario de tabla cor_fallos o cam_fallos
		//			$accion - "alta"
		
		$F = array();
		$msg = "";	
		
		if ( $fuero == "SC" ){ 	
			$sql = "SELECT f.id AS fallo, f.falloensc AS fallo_externo, f.fecha,
					f.expediente AS numero, f.actor AS caratula, f.magistrados AS juez, 
					f.sala AS tribunal, f.competencia, f.instancia, f.tipo, f.libro, f.fojas, 
					f.f_completo AS www, f.alta AS fal_alta, f.ip AS ip_F,
					s.sumario AS id_sumario, s.materia, s.voces, s.texto, 
					s.idem, s.mantieneF, s.mantieneS, 
					s.voto, s.adhiereV, s.disidente, s.adhiereD, s.minoria, s.adhiereM, 
					s.ampliatorio, s.adhiereA, s.otrovoto, s.adhiereO, 	
					s.ip AS ip_S, s.alta AS sum_alta 
					FROM cor_fallos AS f, cor_sumarios AS s 
					WHERE f.id = s.fallo
					AND f.id LIKE '".$idFa."' 
					AND s.sumario LIKE '".$idSu."' ";	
		} else { 		
			$sql = "SELECT f.id_fallo AS fallo,f.falloencc AS fallo_externo, f.fecha, 
					f.numero, f.caratula, f.juez, 
					f.tribunal, f.ubicacion, 
					f.www, f.alta AS fal_alta, f.ip AS ip_F, 					
					s.id_sumario, s.materia, s.voces, s.sumario AS texto, 
					s.ip AS ip_S, s.alta AS sum_alta   
					FROM cam_fallos AS f, cam_sumarios AS s 
					WHERE f.id_fallo = s.id_fallo 
					AND f.id_fallo LIKE '".$idFa."' 
					AND s.id_sumario LIKE '".$idSu."' ";					
		} // $fuero == "SC" 
				
	} //  $accion === "alta"

		
	//echo $sql; exit;	
	$ADODB_FETCH_MODE = ADODB_FETCH_ASSOC;				
	$res = $db->Execute($sql) or die("Error: $sql. " . $db->ErrorMsg());		
	$can = $res->RecordCount();
	//echo utf8_encode($can."@@".$sql);	exit;		
	if ( $can == 0 ) {
		if ( $accion === "alta" ){ echo "ERROR fallo ".$idFa." no encontrado en tabla origen "; exit; }
	}
	
	if ( $can > 0 ){

// $accion = "listado"		
		if ( $accion === "listado" ){
			$listado = '<div class="row"><div class="c100">Coindicencias: '.$can.'</div></div>';
			$listado.= '<div class="row encabezado">';
				$listado.= '<div class="c08 cen">Fecha</div>';
				$listado.= '<div class="c12">Expte.</div>';
				$listado.= '<div class="c05">';
				if ( $fuero === "SC" ) { $listado.= "Sala"; }
				else { $listado.= "Trib."; }
				$listado.= '</div>';
				$listado.= '<div class="c20">Caratula</div>';
				$listado.= '<div class="c55">Sumario</div>';
			$listado.= '</div>'; 
			$listado.= registros($db,$res,$can,$fuero,$accion);	
		} // $accion === "listado"
		
		
// $accion = "alta"		
		if ( $accion === "alta" ) {
			
			if ( $can == 0 ) {
				 echo "ERROR al dar de alta en base externa: sin coincidencias para fallo: ".$idFa." e id_sumario: ".$idSu; 
				 exit; 
			}
			
			if ( $can > 1 ) { 
				echo "ERROR al dar de alta en base externa: al menos dos registros con fallo: ".$idFa." e id_sumario: ".$idSu; 
				exit; 
			}
			
			if ( $can === 1 ) { 
				$F =  registros($db,$res,$can,$fuero,$accion); // array( $alta_F_ext, $modificaF_ext, $alta_S_ext, $modificaF_int, $modificaS_int )
				$msg = "";
				if ( $F[0] == 1 ) { $msg.= "Fallo: Alta en BD externa<br>"; }
				if ( $F[1] == 1 ) { 
					$msg.= "Fallo: Actualizacion ";
					if ( $fuero == "SC" ) { $msg.= "falloensc "; }
					else { $msg.= "falloencc ";}
					$msg.= "BD externa<br>"; 
				}
				if ( $F[2] == 1 ) { $msg.= "Sumario: Alta en BD externa<br>"; }
				if ( $F[3] == 1 ) { $msg.= "Sumario: Actualizacion relacionados BD externa<br>"; }
				if ( $F[4] == 1 ) { 
					$msg.= "Sumario: Actualizacion ";
					if ( $fuero == "SC" ) { $msg.= "sumensc "; }
					else { $msg.= "sumencc "; }
					$msg.= "BD externa<br>"; 
				}
			} // $can === 1 
			
		} //  $accion === "alta"
		
		
	} // $can > 0
	
	
		
	
	
	if ( $accion === "listado" ){ echo utf8_encode($listado); exit; }
	
	if ( $accion === "alta" ) { echo utf8_encode($msg); exit; }
	
}


?>