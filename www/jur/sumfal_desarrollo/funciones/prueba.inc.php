<?php
header('Content-Type: text/html; charset=utf-8');

		
function registros($db,$re,$ca,$accion){
	$registros = '';
	
	$tablaSucesores = '';
	
	if ( $accion == "verF" ){
		
		$tablaF = "";		
		$Sucede = $sucesores = array();
		
	// sc_fallos
		$fallo = $fecha = $expediente = $actor = $magistrados = $sala = $instancia = ""; 
		$circunscripcion = $competencia = $tipo = $libro = $fojas = $f_completo = $web = ""; 
		  
		if(isset($re->fields["fallo"])){$fallo = $re->fields["fallo"]; } 
		if(isset($re->fields["fecha"])){$fecha = date("d/m/Y",strtotime($re->fields['fecha'])); } 
		if(isset($re->fields["expediente"])){$expediente = $re->fields["expediente"]; } 
		if(isset($re->fields["actor"])){$actor = $re->fields["actor"]; } 
		if(isset($re->fields["magistrados"])){$magistrados = $re->fields["magistrados"]; } 
		if(isset($re->fields["sala"])){$sala = $re->fields["sala"]; } 
		if(isset($re->fields["instancia"])){$instancia = $re->fields["instancia"]; } 
		if(isset($re->fields["circunscripcion"])){$circunscripcion = $re->fields["circunscripcion"]; } 
		if(isset($re->fields["competencia"])){$competencia = $re->fields["competencia"]; }
		if(isset($re->fields["tipo"])){$tipo = $re->fields["tipo"]; } 
		if(isset($re->fields["libro"])){$libro = $re->fields["libro"]; } 
		if(isset($re->fields["fojas"])){$fojas = $re->fields["fojas"]; } 
		if(isset($re->fields["f_completo"])){$f_completo = $re->fields["f_completo"]; } 
		if(isset($re->fields["web"])){$web = $re->fields["web"]; }  
		
// Tribunal - Instancia - Competencia	
		$tri = "";		
		if ( $instancia != "" ) {
			$ins = substr($instancia, 0, 2);
			$num = substr($instancia,2); //echo $num; exit;
		
			if ( strtoupper($ins) == "SC"){
				$tri = "Suprema Corte de Justicia";
				
				if ( $tipo == 'CP' ){ $tri.= ' - Corte en Pleno'; } 
				if ( $tipo == 'P' ) { $tri.= ' - Plenario'; } 
				
				if ( $tipo == 'S' || $tipo == 'A' ){
					
					if ( $competencia == "ORI" ) { $tri.= ' - Competencia Originaria'; }
					if ( $competencia == "EXT" ) { $tri.= ' - Competencia Extraordinaria'; }
					if ( $competencia == "S1" ) { $tri.= ' - Sala Primera'; }
					if ( $competencia == "S2" ) { $tri.= ' - Sala Segunda'; }
					
					if ( $competencia == "SC" || $competencia == "" ) {
						if ( $sala == '1' ){ $tri.= ' - Sala Primera'; }
						if ( $sala == '2' ){ $tri.= ' - Sala Segunda'; }
					}
				
				} // ( $tipo == 'S' || $tipo == 'A' )
				
			} else {
				switch ( strtoupper($ins) ) {
					case "CC": $tabla = "cc"; $tri = $num."&#186; C&aacute;mara en lo Civil, Comercial y Minas"; break;
					case "CF": $tabla = "cc"; $tri = "C&aacute;mara de Apelaciones de Familia"; break;
					case "CT": $tabla = "cc"; $tri = $num."&#186; C&aacute;mara del Trabajo"; break;
					case "CR": $tabla = "cc"; $tri = $num."&#186; C&aacute;mara en lo Criminal"; break;
					case "CA": $tabla = "cc"; $tri = "C&aacute;mara de Apelaci&oacute;n en lo Criminal"; break;
					case "CM": $tabla = "cc"; $tri = "C&aacute;mara Penal de Menores"; break;				
				} // switch
			}// strtoupper($ins) == "SC"
		} //  $instancia != ""
		
			
// Tribunal - Circunscripción		
		if ( $circunscripcion != "" && strtoupper($ins) != "SC" ) {
			switch($circunscripcion){
				case "1": $tri.= " - Primera Cicunscripci&oacute;n"; break;
				case "2": $tri.= " - Segunda Cicunscripci&oacute;n"; break;
				case "3": $tri.= " - Tercera Cicunscripci&oacute;n"; break;
				case "4": $tri.= " - Cuarta Cicunscripci&oacute;n"; break;
			} // switch
		} // if($circunscripcion != "" && strtoupper($ins) != "SC")				
			
				
// Tipo	de Resolución			
		$ti = "";
		switch(strtoupper($tipo)) {
			case "A": $ti = "Auto"; break;
			case "S": $ti = "Sentencia"; break;
			case "CP": $ti = "Corte en Pleno"; break;
			case "P": $ti = "Plenario"; break;
			default: $ti = "Sentencia"; break;
		} // switch	
		$tipo = $ti;
						
		
// Magistrados	


		// Magistrados Fix
		if ( trim($magistrados) != "" ){
			$magistrados = str_replace("(AMPLIATORIO)", "", $magistrados);	
			$magistrados = str_replace("(DISIDENCIA)", "", $magistrados);
			$magistrados = str_replace("(MINORIA)", "", $magistrados);	
			
			$magistrados = str_replace("-", " - ", $magistrados);
			$magistrados = str_replace("  ", " ", $magistrados);
		}

		/*if( trim($magistrados) != "" ) {
			$M = explode("-", trim($magistrados));
			$m = trim($M[0]);
			for($i=1; $i < count($M); $i++ ){$m.= " - ".trim($M[$i]); } 
			$magistrados = $m;
		}	*/
		
// Ubicación
		$ubi = "";
		if( $libro != "" && $fojas != "" ){
			$ubi = 'L'.substr(trim($libro),0,1).' '.substr(trim($libro),1,4).'-'.$fojas;
		}
		
		
// Sucesores		
		$idem_sucesores = '';
		$sq01 = "SELECT 
					f.fecha AS sucede_fecha,
					f.actor AS sucede_actor, 
					f.libro AS sucede_libro,
					f.fojas AS sucede_fojas, 
					f.fallo AS sucede_fallo 
				FROM sc_fallos AS f 
				LEFT JOIN sc_sumarios AS s ON f.fallo = s.fallo 
				WHERE s.mantieneF LIKE '".$fallo."' 
				GROUP BY (s.fallo) 
				ORDER BY f.fecha ASC ";
	
			   
		$re01 = $db->Execute($sq01) or die("Error en: $sq01. " . $db->ErrorMsg());	
		$ca01 = $re01->RecordCount(); //echo $sq01; exit;
		
		while (!$re01->EOF) {		
			$sucede_fecha = $sucede_actor = $sucede_libro = $sucede_fojas = $sucede_fallo = "";			
			if(isset($re01->fields["sucede_fecha"])){$sucede_fecha = $re01->fields['sucede_fecha']; }			
			if(isset($re01->fields["sucede_actor"])){$sucede_actor = $re01->fields['sucede_actor']; }			
			if(isset($re01->fields["sucede_libro"])){$sucede_libro = $re01->fields["sucede_libro"]; }			
			if(isset($re01->fields["sucede_fojas"])){$sucede_fojas = $re01->fields["sucede_fojas"]; }			
			if(isset($re01->fields["sucede_fallo"])){$sucede_fallo = $re01->fields["sucede_fallo"]; }	
			
			$idem = ""; 
			
			if($sucede_libro != "" && $sucede_libro != "S000" && $sucede_libro != "A000" && $sucede_fojas != "" && $sucede_fojas != "000"){
				$idem = 'L'.substr(trim($sucede_libro),0,1).' '.substr(trim($sucede_libro),1,4).'-'.$sucede_fojas;
			} else {
				$A = explode(" ",trim($sucede_actor));
				$idem.= date("Y", strtotime($sucede_fecha))." ".ucfirst(mb_strtolower(trim($A[0])))."..."; 
			}	
			
			$sucesores = array('idem' => $idem, 'mantieneF' => $sucede_fallo, 'tabla' => 'SC', 'idem_fecha' => $sucede_fecha );  
			array_push($Sucede, $sucesores);	
		
			$re01->MoveNext();	
			
		} // while (!$re01->EOF)
		//print_r($Sucede); exit;   
	
	
		
// Sucesores
		$idem_sucesores = "";		
		if ( count($Sucede) > 0 ){ $idem_sucesores = son_sucesores($Sucede); }
			
	
		$Pagina_titulo = explode( " ",trim($actor) );
		$pagTitulo = $Pagina_titulo[0]." ".$expediente;		
		
		
// URL / www 			
		$www = '';
		$elFallo = '';
		$iFrame = '';
		$es_iframe = '';
		if ( $web != "" ){
			
			$partes_web = parse_url($web); //print_r($partes_url); //exit;
			$host_web = $partes_web['host'];
			$path_web = $partes_web['path'];
			$query_web = "";
			if ( isset($partes_web['query']) ) { $query_web = $partes_url['query']; }
			$extension_web = pathinfo($www, PATHINFO_EXTENSION);
			
			
			// Para la iframe y pasar a pdf - Comparar si estamos en el mismo host
			$host_actual = $_SERVER['HTTP_HOST']; //echo "El host actual es: " . $host_actual; exit;
			
			
			$enlace_fallo_apdf = "";
			if ( $host_actual === $host_web ){ //echo "mismo host"; exit;
				// SI se va a poder acceder al texto
				// Determinar si la dirección web es o no un pdf
				if (strtolower($extension_web) !== 'pdf') { //echo "no pdf"; exit;
					// Crear enlace para pasar a pdf el texto del fallo
					$enlace_fallo_apdf = '<div class="row">';
						$enlace_fallo_apdf.= '<div class="c100 der">';
							$enlace_fallo_apdf.= '<a href="javascript:void(0)" onclick="generarPDFDesdeElTexto()" class="ss-btn ss-btn-fallo-topdf" title="Descargar Fallo">';
								$enlace_fallo_apdf.= '<i class="fa-regular fa-file-pdf"></i> <span>Fallo</span>';
							$enlace_fallo_apdf.= '</a>';
						$enlace_fallo_apdf.= '</div>';
					$enlace_fallo_apdf.= '</div>';
				}
			} else {
				// NO se va a poder acceder al texto para pasarlo a pdf
			}
			
			if (strtolower($extension_web) !== 'pdf') { $claseIfrm = "no_pdf"; }
			else { $claseIfrm = "si_pdf"; }
			
			$es_iframe = $enlace_fallo_apdf;
			$es_iframe.= '<iframe id="ifrm" class="'.$claseIfrm.'" src="'.$web.'"></iframe>';
			//////
			
			
		} // $web != ""
				
		//echo $elFallo; exit;
		return array($pagTitulo,$actor,$tri,ucwords(mb_strtolower($magistrados)),$fecha,$expediente,$ubi,$idem_sucesores,$www,$elFallo,$es_iframe);
		
	
	} // $accion == "verF"
	


// SUMARIOS
	
	if ( $accion == "verS" ){
		
		$tablaS = '<div id="losSumarios">';
		$tablaS.= '<h2>Sumarios: '.$ca.'</h2>';
		
		$precede_final = "";		
		$Precede = $precedentes = array();		
		
		//$losSumarios = '';
		
		while (!$re->EOF) {	
			// sc_sumarios
			$sumario = $materia = $voces = $texto = "";
			$idem = $idem_fecha = $mantieneF = $mantieneS = "";
			$voto = $adhiereV = $disidente = $adhiereD = $minoria = $adhiereM = "";
			$ampliatorio = $adhiereA = $otrovoto = $adhiereO ="";
			
			if(isset($re->fields["sumario"])){$sumario = $re->fields["sumario"]; } 
			if(isset($re->fields["materia"])){$materia = $re->fields["materia"]; } 
			if(isset($re->fields["voces"])){$voces = $re->fields["voces"]; } 
			if(isset($re->fields["texto"])){$texto = $re->fields["texto"]; } 
			if(isset($re->fields["idem"])){$idem = $re->fields["idem"]; } 
			if(isset($re->fields["idem_fecha"])){$idem_fecha = $re->fields['idem_fecha']; } 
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
			
			
	// IDEMS 
	
	//Precedentes	
			if ( $mantieneF != "" && $idem != "" && $idem_fecha != "" && $idem_fecha != "0000-00-00") {		//echo $mantieneF; exit;							
				$precedentes = array('idem' => $idem, 'mantieneF' => $mantieneF, 'tabla' => 'SC', 'idem_fecha' => $idem_fecha );  				 				array_push($Precede, $precedentes);				
			} // $mantieneF != "" && $idem != "" 
			
	// Tipo de Voto
			$votacion = "";
			if ( $voto != "" ) { 			
				if ( $minoria != "" ) { $votacion = "Voto en minor&iacute;a: "; }
				else { $votacion = "Voto: "; }			
				$votacion.= $voto;			
				if ( $adhiereV != "" ){ $votacion.= ", adhiere: ".$adhiereV; }		
			}
			if ( $disidente != "" ) {
				$votacion = "Disidencia: ".$disidente;
				if ( $adhiereD != "" ) { $votacion.= ", adhiere: ".$adhiereD; }
			}
			if ( $ampliatorio != "" ) {
				$votacion = "Voto ampliatorio: ".$ampliatorio;
				if ( $adhiereA != "" ) { $votacion.= ", adhiere: ".$adhiereA; }
			}
			if ( $otrovoto != "" ) {
				$votacion = "Por su voto: ".$otrovoto;
				if ( $adhiereO != "" ) { $votacion.= ", adhiere: ".$adhiereO; }
			}
			if ( $votacion != "" ){
				$votacion = str_replace("-"," - ",trim($votacion));
				$votacion = str_replace("  "," ",$votacion);
			}
			
			$tablaS.= '<div class="ficha">';		
				$tablaS.= '<p>'.$materia.'</p>';
				$tablaS.= '<p>'.$voces .'</p>';
				$tablaS.= '<p>'.$texto;
				if ( $mantieneF != "" && $idem != "" && $idem_fecha != "" && $idem_fecha != "0000-00-00" ) { 
					//Destino web	
					//https://wwwjuri.jus.mendoza.gov.ar/jur/sumfal/sf.php?fallo=OTExOTkyODE=&tabla=c2M=
					$falloEncode = base64_encode($mantieneF);
					$tablaEncode = base64_encode('SC');
					
					$tablaS.= '&nbsp;&nbsp;Idem: ';
					$tablaS.= '<a target="'.$mantieneF.'" ';
					$tablaS.= 'href="https://wwwjuri.jus.mendoza.gov.ar/jur/sumfal/sf.php?fallo='.$falloEncode.'&tabla='.$tablaEncode.'">';
					$tablaS.= $idem.'</a>';
				}
				if ( $votacion != "" ) { $tablaS.= '<br>'.$votacion; }
				//$tablaS.= '</td></tr>';
				$tablaS.= '</p>';
				$tablaS.= '<p>&nbsp;</p>';
				$tablaS.= '<p>&nbsp;</p>';
				
			$tablaS.= '</div>';
			
			$re->MoveNext();	
			
			
			
		} // while
		
		$tablaS.= '</div>';
	
	
	
	// Precedentes
		$idem_precedentes = ""; 	
		if ( count($Precede) > 0 ) { 
			$idem_precedentes = citados_vector($Precede);	
		}
		
		return array($idem_precedentes, $tablaS);
		
	} // $accion == "verS"
	

}


function son_sucesores($Vector){ 
	// $Vector = [0] => Array ( [idem] => 2024 AYAIME... [mantieneF] => 10000004042 [tabla] => SC [idem_fecha] => 2024-11-06 ) 
	
	$citados = $citados_1 = $citados_2 = '';	
	$cant_por_fila = 10;
		
	for ( $i = 0; $i < count($Vector); $i++ ) {
							
		$fila = $Vector[$i];		
		//https://wwwjuri.jus.mendoza.gov.ar/jur/sumfal/sf.php?fallo=OTExOTkyODE=&tabla=U0M=
		$falloEncode = base64_encode($fila['mantieneF']);
		$tablaEncode = base64_encode('SC');
		$citados = '<a target="'.$fila['mantieneF'].'" ';
		$citados.= 'href="https://wwwjuri.jus.mendoza.gov.ar/jur/sumfal/sf.php?fallo='.$falloEncode.'&tabla='.$tablaEncode.'"';
		$citados.= '>'.$fila['idem'].'</a>';
		
		if ( $i < $cant_por_fila ) { $citados_1.= $citados; }
		if ( $i >= $cant_por_fila ) { $citados_2.= $citados; }		
		
	} // for
	
	$citados = $citados_1;
	
	if ( $citados_2 != "" ){
		$citados.= '<a href="javascript:void(0)" onclick="ver_mas_sucesores(this)" class="ver_mas"><i class="fa-regular fa-square-plus"></i></a>';
		$citados.= '<div class="mas_sucesores" style="display:none">'.$citados_2.'</div>';
	}
		
	return $citados;
}


function citados_vector($Vector){	//print_r($Vector);
	
	$citados = '';
	// Convertir la matriz a una cadena para que array_unique() funcione
	$VectorSerialized = array_map('serialize', $Vector);
	$VectorUnique = array_unique($VectorSerialized);	
	
	// Deserializar para obtener la matriz original sin duplicados
	$Vector = array_map('unserialize', $VectorUnique); //print_r($Vector);exit;
	// Ordenar el array usando la función de comparación
	usort($Vector, 'compararPorIdemFecha'); //print_r($Vector); exit;
	
	foreach ($Vector as $fila) {
//		$mantieneF = $fila['mantieneF']; 
//		$tabla = $fila['tabla'];
//		$idem = $fila['idem'];
				
		//https://wwwjuri.jus.mendoza.gov.ar/jur/sumfal/sf.php?fallo=OTExOTkyODE=&tabla=U0M=
		$falloEncode = base64_encode($fila['mantieneF']);
		$tablaEncode = base64_encode('SC');
		$citados.= '<a target="'.$fila['mantieneF'].'" ';
		$citados.= 'href="https://wwwjuri.jus.mendoza.gov.ar/jur/sumfal/sf.php?fallo='.$falloEncode.'&tabla='.$tablaEncode.'"';
		$citados.= '>'.$fila['idem'].'</a>'; //echo $citados; exit;		
		
	} //echo $citados; exit;
	return $citados;
	
}


function compararPorIdemFecha($a, $b) {
    // Convertir las fechas a objetos DateTime para una comparación precisa
    $fechaA = new DateTime($a['idem_fecha']);
    $fechaB = new DateTime($b['idem_fecha']);

    // Comparar las fechas
    if ($fechaA == $fechaB) {
        return 0; // Las fechas son iguales
    }
    return $fechaA < $fechaB ? -1 : 1; // Orden ascendente
}

// Ordenando el array

// Ordenar el array usando la función de comparación
//usort($Precedentes, 'compararPorIdemAlfanumerico');




?>