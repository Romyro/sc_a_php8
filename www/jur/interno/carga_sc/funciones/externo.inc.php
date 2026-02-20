<?php
header('Content-Type: text/html; charset=UTF-8');

function registros_externos($db,$re,$ca,$accion){
	$registros = "";
	
	if ( $accion == "mantieneFS" ) {			
		$f_anterior = ""; // fallo anterior	
			
	}
	
	while (!$re->EOF) {		
		
		// sc_fallos
		$fallo = $relacionados = $fecha = $expediente = $actor = $magistrados = $instancia = ""; 
		$competencia = $tipo = $libro = $fojas = $ubicacion = $f_completo = $web = ""; 
		
		if(isset($re->fields["fallo"])){$fallo = $re->fields["fallo"]; } 
		if(isset($re->fields["relacionados"])){$relacionados = $re->fields["relacionados"]; } 
		if(isset($re->fields["fecha"])){$fecha = date("d/m/Y",strtotime($re->fields['fecha'])); } 
		if(isset($re->fields["expediente"])){$expediente = $re->fields["expediente"]; } 
		if(isset($re->fields["actor"])){$actor = $re->fields["actor"]; } 
		if(isset($re->fields["magistrados"])){$magistrados = $re->fields["magistrados"]; } 
		if(isset($re->fields["instancia"])){$instancia = $re->fields["instancia"]; } 
		if(isset($re->fields["competencia"])){$competencia = $re->fields["competencia"]; } 
		if(isset($re->fields["tipo"])){$tipo = $re->fields["tipo"]; } 
		if(isset($re->fields["libro"])){$libro = $re->fields["libro"]; } 
		if(isset($re->fields["fojas"])){$fojas = $re->fields["fojas"]; } 
		if(isset($re->fields["ubicacion"])){$ubicacion = $re->fields["ubicacion"]; } 
		if(isset($re->fields["f_completo"])){$f_completo = $re->fields["f_completo"]; } 
		if(isset($re->fields["web"])){$web = $re->fields["web"]; } 
		
		// sc_sumarios
		$sumario = $materia = $voces = $texto = $mantieneF = $mantieneS = "";
		$voto = $adhiereV = $disidente = $adhiereD = $minoria = $adhiereM = $ampliatorio = $adhiereA = $otrovoto = "";
		
		if(isset($re->fields["sumario"])){$sumario = $re->fields["sumario"]; } 
		if(isset($re->fields["materia"])){$materia = $re->fields["materia"]; } 
		if(isset($re->fields["voces"])){$voces = $re->fields["voces"]; } 
		if(isset($re->fields["texto"])){$texto = $re->fields["texto"]; } 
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
		
		
		
		// Competencia
		$comp = ""; 
		switch($competencia) {
			case "S1": $comp = "Sala Primera"; break;
			case "S2": $comp = "Sala Segunda"; break;
			case "ORI": $comp = "Originaria"; break;
			case "REC": $comp = "Recursiva"; break;
		} // switch
		
		// Tipo de Resolucion
		$tipoR = "";
		switch($tipo){
			case "A": $tipoR = "Auto"; break;
			case "S": $tipoR = "Sentencia"; break;
			case "CP": $tipoR = "En Pleno"; break;
			case "P": $tipoR = "Plenario"; break;
		}
		
		$ubi = "";
		if( $libro != "" && $fojas != "" ){
			$ubi = 'L'.substr(trim($libro),0,1).' '.substr(trim($libro),1,4).'-'.$fojas; }
		else {
			$A = explode(" ",$actor);
			// Verificar si $A[0] termina en una coma
			if (substr($A[0], -1) === ",") {
   				$A[0] = rtrim($A[0], ","); // Eliminar la coma del final
			}
			$ubi = ucfirst(mb_strtolower($A[0]))."..., ". $fecha;
		}
		
		
		if ( $accion == "mantieneFS" ) {
			
			if ( $f_anterior != $fallo ) {
				
				  $registros.= '<div id="mf'.$fallo.'" class="mantieneF">';
					  
					  $registros.= '<div class="row">';
						  $registros.= '<div class="c100 m_causa">';
								$registros.=  $expediente.' &nbsp;-&nbsp; '.$actor; 
						  $registros.= '</div>';
					  $registros.= '</div>';
					
					 
					  $registros.= '<div class="row">';
					  	   $registros.= '<div class="c100"><span>Jueces: '.$magistrados.'</span></div>';
					  $registros.= '</div>';
					
					 
					  $registros.= '<div class="row">';
					  	   $registros.= '<div class="c25"><span>Fecha:</span><span class="m_fecha">'.$fecha.'</span></div>';
						   $registros.= '<div class="c50 cen"><span class="m_cita">';
						   		 $registros.= $ubi;
						   $registros.= '</span></div>';
						   
						   $registros.= '<div class="c25 der">';
						   		if ( $web != "" ) {
									$registros.= '<a title="Fallo" target="_blank" href="'.$web.'">Fallo</a>';
								} else {
									$registros.= '<span>Sin Fallo</span>';
								}
						   $registros.= '</div>';
					  $registros.= '</div>';
					  
					  
					$registros.= '<a id="idem_'.$fallo.'_0" class="m_enlace" href="javascript:void(0)" ';
						$registros.= 'onclick="idemFS(\''.$fallo.'\',\'0\',\''.date("Ymd",strtotime($re->fields['fecha'])).'\')">';
						$registros.= 'Sin Sumario';
					$registros.= '</a>';
					  
				  $registros.= '</div>'; //echo $registros; exit;
				  
				  $registros.= '<div class="cantS">';
					  $registros.= '<div class="row">';
					  	   $registros.= '<div class="c100">Sumarios: '.$ca.'</div>';
					  $registros.= '</div>';				  
				  $registros.= '</div>';
		
				 
					 
			} 			
			
			$registros.= '<div id="ms'.$sumario.'" class="mantieneS">';
				$registros.= '<div class="m_materia der">'.$materia.'</div>';
				$registros.= '<div class="m_voces">'.$voces.'</div>';
				//$registros.= '<div class="m_texto">'.strip_tags($texto).'</div>';
				$registros.= '<div class="m_texto">'.$texto.'</div>';
				$registros.= '<a id="idem_'.$fallo.'_'.$sumario.'" class="m_enlace" href="javascript:void(0)" ';
				$registros.= 'onclick="idemFS(\''.$fallo.'\',\''.$sumario.'\',\''.date("Ymd",strtotime($re->fields['fecha'])).'\')">';
					$registros.= 'Seleccionar';
				$registros.= '</a>';
			$registros.= '</div>';
			
			$f_anterior = $fallo;
			
		} // $accion == "mantieneFS"

		$re->MoveNext();		
	} // while
	
	if ( $accion == "mantieneFS" ) {}

	return $registros;	
}



function existeFalloExterno($db,$idFa){
	
	$f_externo = 0;
	
	// Verificar si el FALLO ya está cargago en la tabla externa sc_fallos
	$sq = "SELECT sc_fallos.fallo AS f_externo 
		   FROM cor_fallos
		   INNER JOIN sc_fallos ON cor_fallos.falloensc = sc_fallos.fallo 
		   WHERE cor_fallos.id LIKE '".$idFa."' ";
	$ADODB_FETCH_MODE = ADODB_FETCH_ASSOC;				
	$re = $db->Execute($sq) or die("Error: $sq. " . $db->ErrorMsg());		
	$ca = $re->RecordCount();  //echo "sq: ".$sq."<br>ca: ".$ca."<br>";
	
	if ( $ca == 1 ) { 
		if ( isset($re->fields['f_externo']) ){ $f_externo = $re->fields['f_externo']; }		
	}
	
	return $f_externo;
}


function grabaFalloExterno($db,$idFa){
	
	$neoFallo = 0;	
	
	$sq = "SELECT f.fecha,
			f.expediente, f.actor, f.magistrados, 
			f.sala, f.competencia, f.tipo, f.libro, f.fojas, 
			f.f_completo, f.web 
			FROM cor_fallos AS f 
			WHERE f.id LIKE '".$idFa."' ";
	
	
	$re = $db->Execute($sq) or die("Error: $sq. " . $db->ErrorMsg());		
	$ca = $re->RecordCount(); //echo "sq: ".$sq."<br>ca: ".$ca."<br>";
	
	if ( $ca == 1 ) {		
		// campos: fallo
		$fecha = $expediente = $actor = $magistrados = "";
		$sala = $competencia = $tipo = $libro = $fojas = "";
		$f_completo = $web = "";		
				
		if(isset($re->fields['fecha'])){$fecha = date("Ymd",strtotime($re->fields['fecha'])); }
		//if(isset($re->fields['fecha'])){$fecha = $re->fields['fecha']; }
		if(isset($re->fields['expediente'])){$expediente = $re->fields['expediente']; }
		if(isset($re->fields['actor'])){$actor = $re->fields['actor']; }
		if(isset($re->fields['magistrados'])){$magistrados = $re->fields['magistrados']; }
		if(isset($re->fields['sala'])){$sala = $re->fields['sala']; }
		if(isset($re->fields['competencia'])){$competencia = $re->fields['competencia']; }
		if(isset($re->fields['tipo'])){$tipo = $re->fields['tipo']; }
		if(isset($re->fields['libro'])){$libro = $re->fields['libro']; }
		if(isset($re->fields['fojas'])){$fojas = $re->fields['fojas']; }
		if(isset($re->fields['f_completo'])){$f_completo = $re->fields['f_completo']; }
		if(isset($re->fields['web'])){$web = $re->fields['web']; }
		$f_alta =  date('YmdHis');
		$ip_F =  $_SESSION['SC[ip]']; 
		
		// Buscar último fallo cargado y sumarle 1		
		$sq_e = "SELECT MAX( CAST(fallo AS UNSIGNED)) AS neoFallo FROM sc_fallos ";
		 
		$re_e = $db->Execute($sq_e) or die("Error: $sq_e. " . $db->ErrorMsg());	
		$ca_e = $re_e->RecordCount();	//echo $sq_e."<br>".$ca_e; exit;
		// acá suma 1
		if ( $ca_e == 1 ){ 
			if( isset($re_e->fields['neoFallo']) && $re_e->fields['neoFallo'] > 0 ){ $neoFallo = $re_e->fields['neoFallo']; }
			$neoFallo++; 
		}
				
		if ($competencia==""){$competencia = "S".$sala; }
		// Parche para sc_fallos.web 
		if ( $web == ""){ $web = $f_completo; }
				
		// Insertar en sc_fallos				
		$sq_e = "INSERT INTO sc_fallos (
				 fallo, fecha, expediente, actor, magistrados, instancia,
				 sala, competencia, circunscripcion, 
				 tipo, libro, fojas, web, alta, ip) ";
		$sq_e.= "VALUES(
				 '$neoFallo', '$fecha', '$expediente', '$actor', '$magistrados', 'SC',
				 '$sala', '$competencia', '1', 
				 '$tipo', '$libro', '$fojas', '$web', '$f_alta', '$ip_F')";  //echo $sq_e;; exit;
		
		$re_e = $db->Execute($sq_e) or die("Error: $sq_e. " . $db->ErrorMsg());		
		$af_e = $db->Affected_Rows();	//echo $sq_e."<br>".$af_e; exit;
		
		if ( $af_e != 1 ){ $neoFallo = ""; } 
	} // $ca == 1
	
	return $neoFallo;
}


function modificaFalloInterno($db,$idFa,$fallo_externo){
	
	$sq = "UPDATE cor_fallos SET falloensc = '$fallo_externo' 
	 	   WHERE cor_fallos.id LIKE '".$idFa."' "; 		   
	$re = $db->Execute($sq) or die("Error: $sq. " . $db->ErrorMsg());		
	$af = $db->Affected_Rows();	
	return $af;
	
}


// SUMARIO

function grabaSumarioExterno($db,$idFa,$idSu,$fallo_externo){
	$neoSumario = 0; 
	// Leer datos internos: cor_sumarios
	
	$sq = "SELECT s.sumario, s.materia, s.voces, s.texto, 
	s.idem, s.idem_fecha, s.mantieneF, s.mantieneS, 
	s.voto, s.adhiereV, s.disidente, s.adhiereD, s.minoria, s.adhiereM, 
	s.ampliatorio, s.adhiereA, s.otrovoto, s.adhiereO 
	FROM cor_sumarios AS s 
	WHERE s.fallo LIKE '".$idFa."' 
	AND s.sumario LIKE '".$idSu."' ";	
		
	$re = $db->Execute($sq) or die("Error: $sq. " . $db->ErrorMsg());		
	$ca = $re->RecordCount(); //echo "sq: ".$sq."<br>ca: ".$ca."<br>";		
	
	if ( $ca == 1 ){		
		// campos: sumarios
		//$id_sumario = "";
		$materia = $voces = $texto = "";
		//$sum_externo = $estado = $ip_S = $alta_sum = $origen = "";
		$idem = $idem_fecha = $mantieneF = $mantieneS = "";
		$voto = $adhiereV = $disidente = $adhiereD = $minoria = $adhiereM = "";
		$ampliatorio = $adhiereA = $otrovoto = $adhiereO  = "";			
				
		//if(isset($re->fields['id_sumario'])){$id_sumario = $re->fields['id_sumario']; }
		if(isset($re->fields['materia'])){$materia = $re->fields['materia']; }
		if(isset($re->fields['voces'])){$voces = $re->fields['voces']; }
		if(isset($re->fields['texto'])){$texto = $re->fields['texto']; }
		//if(isset($re->fields['sum_externo'])){$sum_externo = $re->fields['sum_externo']; }
		//if(isset($re->fields['estado'])){$estado = $re->fields['estado']; }
//		if(isset($re->fields['ip_S'])){$ip_S = $re->fields['ip_S']; }
//		if(isset($re->fields['alta_sum'])){$alta_sum = date("d/m/Y",strtotime($re->fields['alta_sum'])); }
//		if(isset($re->fields['origen'])){$origen = $re->fields['origen']; }
		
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
		
		// Subir sumario a sc_sumarios 
			
		$sq_e = "INSERT INTO sc_sumarios (
				 fallo, materia, voces, texto, 
				 idem, idem_fecha, mantieneF, mantieneS, voto, adhiereV, 
				 disidente, adhiereD, minoria, adhiereM, 
				 ampliatorio, adhiereA, otrovoto, adhiereO,
				 alta
				 ) ";
		$sq_e.= "VALUES(
				 '$fallo_externo','$materia', '$voces', '$texto', 
				'$idem', '$idem_fecha', '$mantieneF', '$mantieneS', '$voto', '$adhiereV', 
				'$disidente', '$adhiereD', '$minoria', '$adhiereM', 
				'$ampliatorio', '$adhiereA', '$otrovoto', '$adhiereO',
				'$s_alta'
				) ";   //echo $sq_e; exit;
		
		
		//echo $sq_e; exit;
		$re_e = $db->Execute($sq_e) or die("Error: $sq_e. " . $db->ErrorMsg());		
		$af_e = $db->Affected_Rows();	//  
			
		if ( $af_e == 1 ) {
			// Consultar el numero de sumario grabado
			$sq_sumario = "SELECT s.sumario AS neoSumario 
						   FROM sc_fallos AS f 
						   LEFT JOIN sc_sumarios AS s ON f.fallo = s.fallo 
						   WHERE f.fallo LIKE '".$fallo_externo."' 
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

function modificaSumarioInterno($db,$idFa,$idSu,$sumario_externo){
	// Actualizar cor_sumarios
	
	$sq_e = "UPDATE cor_sumarios SET sumensc = '$sumario_externo', 
		    estado = 'S' 	 
		    WHERE cor_sumarios.fallo LIKE '".$idFa."' 
		    AND cor_sumarios.sumario LIKE '".$idSu."' ";
	
	$re_e = $db->Execute($sq_e) or die("Error: $sq_e. " . $db->ErrorMsg());		
	$af_e = $db->Affected_Rows();	
	
	return $af_e;
	
}

function modificaRelacionadosExterno($db,$idFa,$idSu,$fallo_externo,$sumario_externo){
	
	$af = 0; 
	
	$sq_sumario = "SELECT f.relacionados 
				   FROM sc_fallos AS f 
				   WHERE f.fallo LIKE '".$fallo_externo."' ";
	
	$re_sumario = $db->Execute($sq_sumario) or die("Error: $sq_sumario. " . $db->ErrorMsg());		
	$ca_sumario = $re_sumario->RecordCount(); 
	
	if ( $ca_sumario == 1 ){	
		$relacionados = "";	
		if(isset($re_sumario->fields['relacionados'])){$relacionados = $re_sumario->fields['relacionados']; }
	
		if ( $relacionados == "" ){ $relacionados = $sumario_externo; }
		else { $relacionados.= "-".$sumario_externo; }	

		// Actualizar campo relacionados en sc_fallos
		$sq = "UPDATE sc_fallos 
			   SET relacionados = '$relacionados' 
			   WHERE fallo LIKE '".$fallo_externo."' "; //echo $sqF; exit;						
		$re = $db->Execute($sq) or die("Error: $sq. " . $db->ErrorMsg());		
		$af = $db->Affected_Rows(); 		
	}
	return $af;

}



function actualiza_voces_sc($db,$fallo_externo,$sumario_externo){
	 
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

?>