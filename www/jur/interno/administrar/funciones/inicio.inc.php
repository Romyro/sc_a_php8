<?php
error_reporting(E_ALL);
ini_set('session.gc_maxlifetime', 14400);
session_set_cookie_params(14400); // 4 horas
header('Content-Type: text/html; charset=UTF-8');
include('../../../../adodb/adodb.inc.php');
include('../../../../Connections/bibli.php');
//include('adodb-paginar.inc.php');
$db = NewADOConnection("mysql"); 
$db-> Connect("$hostname", "$username", "$password", "$database","charset=UTF8") or die ("No es posible conectar!");
?>
<?php

function actualizaTesauroInterno($db,$fallo_externo,$sumario_externo,$fuero){
	 
	$ms = "";
	$sq = "SELECT s.voces FROM sc_sumarios AS s 	 
		   WHERE s.fallo LIKE '".$fallo_externo."' 
		   AND s.sumario LIKE '".$sumario_externo."' "; 
	$re = $db->Execute($sq) or die("Error: $sq. " . $db->ErrorMsg());		
	$ca = $re->RecordCount(); //echo "sq: ".$sq."<br>ca: ".$ca."<br>";	
	if ( $ca != 1 ) { echo ""; exit; }
	
	$voces = "";
	if(isset($re->fields['voces'])){$voces = $re->fields['voces']; }
	
	if ( $voces != "" ){
		$voces = trim($voces);
		$pos = strpos($voces,"-");
		if( $pos !== false ) { $V = explode("-",$voces); }
		else { array_push($V,$voces); }
		
		for ( $i = 0; $i < count($V); $i++ ){
			$v = trim($V[$i]);
			if ( $v != "" ){
				$sq2 = "SELECT voz FROM sc_voces WHERE voz LIKE '".$v."' ";
				$re2 = $db->Execute($sq2) or die("Error: $sq2. " . $db->ErrorMsg());		
				$ca2 = $re2->RecordCount(); //echo "sq2: ".$sq2."<br>ca: ".$ca2."<br>";
				if ( $ca2 == 0 ) {
					$sq3 = "INSERT INTO sc_voces (voz) ";
			  		$sq3 = "VALUES('$v') ";   //echo $sq3; exit;	
					$re3 = $db->Execute($sq3) or die("Error: $sq3. " . $db->ErrorMsg());		
					$af3 = $db->Affected_Rows();	
					if ( $af3 == 1 ) { 
						$ms.= "Se agregó en sc_voces: ".$v."<br>";
					}
				} else {
					$ms.= $v." existía anteriormente.<br>";
				}// $ca2 == 0 
				
			} // $v != ""
			
		} // for $i
		
	} //  $voces != ""
		
	return $ms;	

}


function grabaSumarioExterno($db,$idFa,$idSu,$fallo_externo,$fuero){
	$neoSumario = 0; 
	// Leer datos internos: cor_sumarios o cam_sumarios
	if ( $fuero == "SC" ){ 				
		$sq = "SELECT s.sumario AS id_sumario, s.materia, s.voces, s.texto, 
		s.idem, s.idem_fecha, s.mantieneF, s.mantieneS, 
		s.voto, s.adhiereV, s.disidente, s.adhiereD, s.minoria, s.adhiereM, 
		s.ampliatorio, s.adhiereA, s.otrovoto, s.adhiereO, 	
		s.ip AS ip_S, s.alta AS sum_alta 
		FROM cor_sumarios AS s 
		WHERE s.fallo LIKE '".$idFa."' 
		AND s.sumario LIKE '".$idSu."' ";	
	} else { 		
		$sq = "SELECT s.id_sumario, s.materia, s.voces, s.sumario AS texto, 
		s.ip AS ip_S, s.alta AS sum_alta   
		FROM cam_fallos AS f, cam_sumarios AS s 
		WHERE f.id_fallo = s.id_fallo 
		AND s.id_fallo LIKE '".$idFa."' 
		AND s.id_sumario LIKE '".$idSu."' ";					
	} // $fuero == "SC" 		
	$re = $db->Execute($sq) or die("Error: $sq. " . $db->ErrorMsg());		
	$ca = $re->RecordCount(); //echo "sq: ".$sq."<br>ca: ".$ca."<br>";		
	
	if ( $ca == 1 ){		
		// campos: sumarios
		$id_sumario = $materia = $voces = $texto = $sum_externo = $estado = $ip_S = $alta_sum = $origen = "";
		$idem = $idem_fecha = $mantieneF = $mantieneS = "";
		$voto = $adhiereV = $disidente = $adhiereD = $minoria = $adhiereM = "";
		$ampliatorio = $adhiereA = $otrovoto = $adhiereO  = "";			
				
		if(isset($re->fields['id_sumario'])){$id_sumario = $re->fields['id_sumario']; }
		if(isset($re->fields['materia'])){$materia = $re->fields['materia']; }
		if(isset($re->fields['voces'])){$voces = $re->fields['voces']; }
		if(isset($re->fields['texto'])){$texto = $re->fields['texto']; }
		if(isset($re->fields['sum_externo'])){$sum_externo = $re->fields['sum_externo']; }
		if(isset($re->fields['estado'])){$estado = $re->fields['estado']; }
		if(isset($re->fields['ip_S'])){$ip_S = $re->fields['ip_S']; }
		if(isset($re->fields['alta_sum'])){$alta_sum = date("d/m/Y",strtotime($re->fields['alta_sum'])); }
		if(isset($re->fields['origen'])){$origen = $re->fields['origen']; }
		
		if(isset($re->fields['idem'])){$idem = $re->fields['idem']; }
		if(isset($re->fields['idem_fecha'])){$idem_fecha = $re->fields['idem_fecha']; }
		if(isset($re->fields['mantieneF'])){$mantieneF = $re->fields['mantieneF']; }
		if(isset($re->fields['mantieneS'])){$mantieneS = $re->fields['mantieneS']; }
		if(isset($re->fields['voto'])){$voto = $re->fields['voto']; }
		if(isset($re->fields['adhiereV'])){$adhiereV = $re->fields['adhiereV']; }
		if(isset($re->fields['disidente'])){$disidente = $re->fields['disidente']; }
		if(isset($re->fields['adhiereD'])){$adhiereD = $re->fields['adhiereD']; }
		if(isset($re->fields['minoria'])){$minoria = $re->fields['minoria']; }
		if(isset($re->fields['adhiereM'])){$adhiereM = $re->fields['adhiereM']; }
		if(isset($re->fields['ampliatorio'])){$ampliatorio = $re->fields['ampliatorio']; }
		if(isset($re->fields['adhiereA'])){$adhiereA = $re->fields['adhiereA']; }
		if(isset($re->fields['otrovoto'])){$otrovoto = $re->fields['otrovoto']; }
		if(isset($re->fields['adhiereO'])){$adhiereO = $re->fields['adhiereO']; }
		
	
		$texto = str_replace("'", '"', $texto);
		$s_alta =  date('YmdHis');
		
		// Subir sumario a sc_sumarios o cc_sumarios 
		if ( $fuero == "SC" ){		
			  $sq_e = "INSERT INTO sc_sumarios (fallo, materia, voces, texto, ip, alta, 
					   idem, idem_fecha, mantieneF, mantieneS, voto, adhiereV, 
					   disidente, adhiereD, minoria, adhiereM, 
					   ampliatorio, adhiereA, otrovoto, adhiereO) ";
			  $sq_e.= "VALUES('$fallo_externo','$materia', '$voces', '$texto', '$ip_S', '$s_alta', 
					  '$idem', '$idem_fecha', '$mantieneF', '$mantieneS', '$voto', '$adhiereV', 
					  '$disidente', '$adhiereD', '$minoria', '$adhiereM', 
					  '$ampliatorio', '$adhiereA', '$otrovoto', '$adhiereO') ";   //echo $sq_e; exit;
		} else {			
			  $sq_e = "INSERT INTO cc_sumarios (fallo, materia, voces, texto, ip, alta) ";
			  $sq_e.= "VALUES('$fallo_externo', '$materia', '$voces', '$texto', '$ip_S', '$s_alta')";  			
		} // $fuero == "SC"
		
		//echo $sq_e; exit;
		$re_e = $db->Execute($sq_e) or die("Error: $sq_e. " . $db->ErrorMsg());		
		$af_e = $db->Affected_Rows();	//  
			
		if ( $af_e == 1 ) {
			// Consultar el numero de sumario grabado
			$sq_sumario = "SELECT s.sumario AS neoSumario ";
			if ( $fuero == "SC" ){ 
				$sq_sumario.= "FROM sc_fallos AS f 
							   LEFT JOIN sc_sumarios AS s ON f.fallo = s.fallo "; 
			} else { 
				$sq_sumario.= "FROM cc_fallos AS f 
							   LEFT JOIN cc_sumarios AS s ON f.fallo = s.fallo "; 
			}
			$sq_sumario.= "WHERE f.fallo LIKE '".$fallo_externo."' 
						   AND s.alta = '".$s_alta."' ";
			
			$re_sumario = $db->Execute($sq_sumario) or die("Error: $sq_sumario. " . $db->ErrorMsg());		
			$ca_sumario = $re_sumario->RecordCount(); 
			if ( $ca_sumario == 1 ) {				
				if(isset($re_sumario->fields['neoSumario'])){$neoSumario = $re_sumario->fields['neoSumario']; }	
			}
			
		}	
	} // $ca == 1
	return $neoSumario;

}

function modificaSumarioInterno($db,$idFa,$idSu,$sumario_externo,$fuero){
	// Actualizar cor_sumarios or cam_sumarios
	if ( $fuero == "SC" ) {
	$sq_e = "UPDATE cor_sumarios SET sumensc = '$sumario_externo', 
		    estado = 'S' 	 
		    WHERE cor_sumarios.fallo LIKE '".$idFa."' 
		    AND cor_sumarios.sumario LIKE '".$idSu."' ";
	} else {
	$sq_e = "UPDATE cam_sumarios SET sumencc = '$sumario_externo', 
		    estado = 'S' 	 
		    WHERE cam_sumarios.id_fallo LIKE '".$idFa."' 
		    AND cam_sumarios.id_sumario LIKE '".$idSu."' ";	
	}
	
	$re_e = $db->Execute($sq_e) or die("Error: $sq_e. " . $db->ErrorMsg());		
	$af_e = $db->Affected_Rows();	
	
	return $af_e;
	
}

function modificaRelacionadosExterno($db,$idFa,$idSu,$fallo_externo,$sumario_externo,$fuero){
	
	$af = 0; 
	
	$sq_sumario = "SELECT f.relacionados ";
	if ( $fuero == "SC" ) { $sq_sumario.= "FROM sc_fallos AS f "; } 
	else { $sq_sumario.= "FROM cc_fallos AS f "; 	}
	$sq_sumario.= "WHERE f.fallo LIKE '".$fallo_externo."' ";
	
	$re_sumario = $db->Execute($sq_sumario) or die("Error: $sq_sumario. " . $db->ErrorMsg());		
	$ca_sumario = $re_sumario->RecordCount(); 
	
	if ( $ca_sumario == 1 ){	
		$relacionados = "";	
		if(isset($re_sumario->fields['relacionados'])){$relacionados = $re_sumario->fields['relacionados']; }
	
		if ( $relacionados == "" ){ $relacionados = $sumario_externo; }
		else { $relacionados.= "-".$sumario_externo; }	

		// Actualizar campo relacionados en sc_fallos o cc_fallo
		if ( $fuero == "SC" ) { $sq = "UPDATE sc_fallos "; } 							
		else { $sq = "UPDATE cc_fallos "; }
		$sq.= "SET relacionados = '$relacionados' 
				WHERE fallo LIKE '".$fallo_externo."' "; //echo $sqF; exit;						
		$re = $db->Execute($sq) or die("Error: $sq. " . $db->ErrorMsg());		
		$af = $db->Affected_Rows(); 		
	}
	return $af;

}


function grabaFalloExterno($db,$idFa,$fuero){
	
	$neoFallo = 0;
	
	if ( $fuero == "SC" ){ 	
		$sq = "SELECT f.id AS fallo, f.fecha,
				f.expediente AS numero, f.actor AS caratula, f.magistrados AS juez, 
				f.sala AS tribunal, f.competencia, f.instancia, f.tipo, f.libro, f.fojas, 
				f.f_completo AS www, f.alta AS fal_alta, f.ip AS ip_F 
				FROM cor_fallos AS f 
				WHERE f.id LIKE '".$idFa."' ";
	} else { 		
		$sq = "SELECT f.id_fallo AS fallo,f.falloencc AS fallo_externo, f.fecha, 
				f.numero, f.caratula, f.juez, 
				f.tribunal, f.ubicacion, 
				f.www, f.alta AS fal_alta, f.ip AS ip_F 
				FROM cam_fallos AS f 
				WHERE f.id_fallo LIKE '".$idFa."' ";					
	} // $fuero == "SC" 
	
	$re = $db->Execute($sq) or die("Error: $sq. " . $db->ErrorMsg());		
	$ca = $re->RecordCount(); //echo "sql: ".$sql."<br>ca: ".$ca."<br>";
	
	if ( $ca == 1 ) {		
		// campos: fallo
		$fallo = $fecha = $numero = $caratula = $juez = "";
		$tribunal = $competencia = $instancias = $circ = $ubicación = $tipo = $libro = $fojas = "";
		$www = $fal_alta = $ip_F = "";		
				
		//if(isset($re->fields['fecha'])){$fecha = date("d/m/Y",strtotime($re->fields['fecha'])); }
		if(isset($re->fields['fecha'])){$fecha = $re->fields['fecha']; }
		if(isset($re->fields['numero'])){$numero = $re->fields['numero']; }
		if(isset($re->fields['caratula'])){$caratula = $re->fields['caratula']; }
		if(isset($re->fields['juez'])){$juez = $re->fields['juez']; }
		if(isset($re->fields['tribunal'])){$tribunal = $re->fields['tribunal']; }
		if(isset($re->fields['competencia'])){$competencia = $re->fields['competencia']; }
		if(isset($re->fields['instancias'])){$instancias = $re->fields['instancias']; }
		if(isset($re->fields['circ'])){$circ = $re->fields['circ']; }
		if(isset($re->fields['ubicación'])){$ubicación = $re->fields['ubicación']; }
		if(isset($re->fields['tipo'])){$tipo = $re->fields['tipo']; }
		if(isset($re->fields['libro'])){$libro = $re->fields['libro']; }
		if(isset($re->fields['fojas'])){$fojas = $re->fields['fojas']; }
		if(isset($re->fields['www'])){$www = $re->fields['www']; }
		if(isset($re->fields['fal_alta'])){$fal_alta = date("d/m/Y",strtotime($re->fields['fal_alta'])); }
		if(isset($re->fields['ip_F'])){$ip_F = $re->fields['ip_F']; }
		
		$f_alta =  date('YmdHis');
		$fe = str_replace('/', '-', $fecha);
		$fe = date('Ymd', strtotime($fe)); 
		
		// Buscar último fallo cargado y sumarle 1		
		$sq_e = "SELECT MAX( CAST(fallo AS UNSIGNED)) AS neoFallo FROM ";
		if ( $fuero == "SC" ) { $sq_e.= "sc_fallos"; }
		else {$sq_e.= "cc_fallos"; }	  
		$re_e = $db->Execute($sq_e) or die("Error: $sq_e. " . $db->ErrorMsg());	
		$ca_e = $re_e->RecordCount();	
		// acá suma 1
		if ( $ca_e == 1 ){ 
			if( isset($re_e->fields['neoFallo']) && $re_e->fields['neoFallo'] > 0 ){$neoFallo = $re_e->fields['neoFallo']; }
			$neoFallo++;
		}
			
		// Insertar en sc_fallos o en cc_fallos
		if ( $fuero == "SC" ){	
			if ($competencia==""){$competencia = "S".$tribunal; }		
			$sq_e = "INSERT INTO sc_fallos (fallo, fecha, expediente, actor, magistrados, instancia, sala, circunscripcion, 
					 tipo, libro, fojas, web, alta, ip, permiso, competencia) ";
			$sq_e.= "VALUES('$neoFallo', '$fecha', '$numero', '$caratula', '$juez', 'SC', '$tribunal', '1', 
					 '$tipo', '$libro', '$fojas', '$www', '$f_alta', '$ip_F','$tribunal','$competencia')";  
		} else {
			$circ = $tribunal[0];
			$inst = substr($tribunal,1,strlen($tribunal));		
			$sq_e = "INSERT INTO cc_fallos (fallo, fecha, expediente, actor, magistrados, instancia, circunscripcion, 
					 tipo, libro, fojas, web, alta, ip) ";
			$sq_e.= "VALUES('$neoFallo', '$fe', '$numero', '$caratula', '$juez', '$inst', '$circ', 
					 '$tipo', '$libro', '$fojas', '$www', '$f_alta', '$ip_F')";  		
		}
		
		$re_e = $db->Execute($sq_e) or die("Error: $sq_e. " . $db->ErrorMsg());		
		$af_e = $db->Affected_Rows();	
		
	} // $ca == 1
	
	return $neoFallo;
}


function modificaFalloInterno($db,$idFa,$fallo_externo,$fuero){
	if ( $fuero == "SC" ){	
		$sq = "UPDATE cor_fallos SET falloensc = '$fallo_externo' 
				  WHERE cor_fallos.id LIKE '".$idFa."' "; 
	} else { 
		$sq = "UPDATE cam_fallos SET falloencc = '$fallo_externo'
				  WHERE cam_fallos.id_fallo LIKE '".$idFa."' "; 
	}
	$re = $db->Execute($sq) or die("Error: $sq. " . $db->ErrorMsg());		
	$af = $db->Affected_Rows();	
	return $af;
}


function existeFalloExterno($db,$idFa,$fuero){
	$f_externo = 0;
	
	// Verificar si el FALLO ya está cargago en la tabla externa sc_fallos o cc_fallos
	if ( $fuero == "SC" ){ 	
		$sq = "SELECT sc_fallos.fallo AS f_externo 
			   FROM cor_fallos
			   INNER JOIN sc_fallos ON cor_fallos.falloensc = sc_fallos.fallo 
			   WHERE cor_fallos.id LIKE '".$idFa."' ";
				
	} else { 
		$sq = "SELECT cc_fallos.fallo AS f_externo 
			   FROM cam_fallos
			   INNER JOIN cc_fallos ON cam_fallos.falloencc = cc_fallos.fallo 
			   WHERE cam_fallos.id_fallo LIKE '".$idFa."' ";		
	} // $fuero == "SC" 
				
	//echo $sql; exit;	
	$ADODB_FETCH_MODE = ADODB_FETCH_ASSOC;				
	$re = $db->Execute($sq) or die("Error: $sq. " . $db->ErrorMsg());		
	$ca = $re->RecordCount(); // echo "sql: ".$sql."<br>can: ".$can."<br>";
	
	if ( $ca == 1 ) { 
		if ( isset($re->fields['f_externo']) ){ $f_externo = $re->fields['f_externo']; }		
	}
	
	return $f_externo;
	
}






function registros($db,$rs,$ca,$fuero,$accion){ 

	$registros = "";
	
	if ( $accion == "buscar" ){
		$registros = '<div class="row">';
			$registros.= '<div class="c100">Coincidencias: '.$ca.'</div>';
		$registros.= '</div>';
		
		$registros.= '<div class="row">';
			$registros.= '<div class="c08 cen">Fecha</div>';
			$registros.= '<div class="c12">Expte.</div>';
			$registros.= '<div class="c05">Sala</div>';
			$registros.= '<div class="c20">Caratula</div>';
			$registros.= '<div class="c55">Sumario</div>';
		$registros.= '</div>';
		
	} // $accion == "buscar"
	
	
	while (!$rs->EOF) {
		// campos: fallo
		$fallo = $fallo_externo = $relacionados = $fecha = $numero = $caratula = $juez = "";
		$tribunal = $competencia = $instancias = $circ = $ubicación = $tipo = $libro = $fojas = "";
		$www = $fal_alta = $ip_F = "";
		// campos: sumarios
		$id_sumario = $materia = $voces = $texto = $sum_externo = $estado = $ip_S = $alta_sum = $origen = "";
		$idem = $mantieneF = $mantieneS = "";
		$voto = $adhiereV = $disidente = $adhiereD = $minoria = $adhiereM = "";
		$ampliatorio = $adhiereA = $otrovoto = $adhiereO  = "";
			
		if(isset($rs->fields['fallo'])){$fallo = $rs->fields['fallo']; }
		if(isset($rs->fields['fallo_externo'])){$fallo_externo = $rs->fields['fallo_externo']; }
		if(isset($rs->fields['relacionados'])){$relacionados = $rs->fields['relacionados']; }
		if(isset($rs->fields['fecha'])){$fecha = date("d/m/Y",strtotime($rs->fields['fecha'])); }
		if(isset($rs->fields['numero'])){$numero = $rs->fields['numero']; }
		if(isset($rs->fields['caratula'])){$caratula = $rs->fields['caratula']; }
		if(isset($rs->fields['juez'])){$juez = $rs->fields['juez']; }
		if(isset($rs->fields['tribunal'])){$tribunal = $rs->fields['tribunal']; }
		if(isset($rs->fields['competencia'])){$competencia = $rs->fields['competencia']; }
		if(isset($rs->fields['instancias'])){$instancias = $rs->fields['instancias']; }
		if(isset($rs->fields['circ'])){$circ = $rs->fields['circ']; }
		if(isset($rs->fields['ubicación'])){$ubicación = $rs->fields['ubicación']; }
		if(isset($rs->fields['tipo'])){$tipo = $rs->fields['tipo']; }
		if(isset($rs->fields['libro'])){$libro = $rs->fields['libro']; }
		if(isset($rs->fields['fojas'])){$fojas = $rs->fields['fojas']; }
		if(isset($rs->fields['www'])){$www = $rs->fields['www']; }
		if(isset($rs->fields['fal_alta'])){$fal_alta = date("d/m/Y",strtotime($rs->fields['fal_alta'])); }
		if(isset($rs->fields['ip_F'])){$ip_F = $rs->fields['ip_F']; }
		
		if(isset($rs->fields['id_sumario'])){$id_sumario = $rs->fields['id_sumario']; }
		if(isset($rs->fields['materia'])){$materia = $rs->fields['materia']; }
		if(isset($rs->fields['voces'])){$voces = $rs->fields['voces']; }
		if(isset($rs->fields['texto'])){$texto = $rs->fields['texto']; }
		if(isset($rs->fields['sum_externo'])){$sum_externo = $rs->fields['sum_externo']; }
		if(isset($rs->fields['estado'])){$estado = $rs->fields['estado']; }
		if(isset($rs->fields['ip_S'])){$ip_S = $rs->fields['ip_S']; }
		if(isset($rs->fields['alta_sum'])){$alta_sum = date("d/m/Y",strtotime($rs->fields['alta_sum'])); }
		if(isset($rs->fields['origen'])){$origen = $rs->fields['origen']; }
		
		if(isset($rs->fields['idem'])){$idem = $rs->fields['idem']; }
		if(isset($rs->fields['mantieneF'])){$mantieneF = $rs->fields['mantieneF']; }
		if(isset($rs->fields['mantieneS'])){$mantieneS = $rs->fields['mantieneS']; }
		if(isset($rs->fields['voto'])){$voto = $rs->fields['voto']; }
		if(isset($rs->fields['adhiereV'])){$adhiereV = $rs->fields['adhiereV']; }
		if(isset($rs->fields['disidente'])){$disidente = $rs->fields['disidente']; }
		if(isset($rs->fields['adhiereD'])){$adhiereD = $rs->fields['adhiereD']; }
		if(isset($rs->fields['minoria'])){$minoria = $rs->fields['minoria']; }
		if(isset($rs->fields['adhiereM'])){$adhiereM = $rs->fields['adhiereM']; }
		if(isset($rs->fields['ampliatorio'])){$ampliatorio = $rs->fields['ampliatorio']; }
		if(isset($rs->fields['adhiereA'])){$adhiereA = $rs->fields['adhiereA']; }
		if(isset($rs->fields['otrovoto'])){$otrovoto = $rs->fields['otrovoto']; }
		if(isset($rs->fields['adhiereO'])){$adhiereO = $rs->fields['adhiereO']; }
		
		
	
// enlace idem 
		$enlace_idem = "";
		if ( $mantieneF != "" && $idem != "" ) {
			$enlace_idem = '<a class="menlace" target="_blank" ';
			$enlace_idem.= 'href="sumfal.php?fallo='.base64_encode($mantieneF);
			if ( $mantieneS > 0 ){ $enlace_idem.= '&sumario='.base64_encode($mantieneS); }
			$enlace_idem.= '&tabla='.base64_encode("sc").'">'.$idem.'</a>';
		}
		
				
		if ( $accion == "buscar" ){
			$registros.= '<div class="row">';
				$registros.= '<div class="c08 cen">'.$fecha.'</div>';
				$registros.= '<div class="c12">'.$numero.'</div>';
				$registros.= '<div class="c05">Sala</div>';
				$registros.= '<div class="c20">'.$caratula.'</div>';
				$registros.= '<div class="c55">';
					$registros.= '<div class="c100 der">'.$materia.'</div>';
					$registros.= '<div class="c100">'.$voces.'</div>';
					
					$registros.= '<div class="c100">'.$texto;
						if ( $enlace_idem != "" ) { $registros.= ' <span style="color: #06F">Idem </span>'.$enlace_idem; }	
					$registros.= '</div>';
					
					//$registros.= '<div class="row c100">';
					$registros.= '<div class="c33">Sumario: '.$id_sumario.'</div>';
					$registros.= '<div class="c33">Cargado: '.$alta_sum.'</div>';
					$registros.= '<div class="c34">';
						if ( $sum_externo > 0 ) {$registros.= "Subido el: ".$alta_sum; }
						else {
							$registros.= "Subir desde el: ". date("d/m/Y",strtotime(($rs->fields['alta_sum'])."+ 9 days")); 
						}
					$registros.= '</div>';						
					//$registros.= '</div>';
				if ( $sum_externo == "" || $sum_externo == 0 ) { 
					$registros.= '<div class="c100 botones">';
						$registros.= '<a href="javascript:void(0)" onclick="subirFS(\''.$fuero.'\',\''.$fallo.'\',\''.$id_sumario.'\',\'alta\')">Subir</a> ';
												
					$registros.= '</div>';
				}
				$registros.= '</div>';
			$registros.= '</div>';		
		} // $accion == "buscar"
		
		
		$rs->MoveNext();
	} // while
	
	if ( $accion == "buscar" ){ } // $accion == "buscar"
	
	
	return $registros;
		
}



?>