<?php
header('Content-Type: text/html; charset=utf-8');



function registros_sucesores($db,$re,$ca,$accion){
	$registros = "";
	$Sucede = array();
		 
	if ( $accion == "sucesores" ){ } // $accion == "sucesores"


	while (!$re->EOF) {	
		$sucede_fecha = $sucede_actor = $sucede_libro = $sucede_fojas = $sucede_fallo = "";			
		if(isset($re->fields["sucede_fecha"])){$sucede_fecha = $re->fields['sucede_fecha']; }			
		if(isset($re->fields["sucede_actor"])){$sucede_actor = $re->fields['sucede_actor']; } 		
		if(isset($re->fields["sucede_libro"])){$sucede_libro = $re->fields["sucede_libro"]; } //echo $sucede_libro."<br>";		
		if(isset($re->fields["sucede_fojas"])){$sucede_fojas = $re->fields["sucede_fojas"]; } //echo $sucede_fojas."<br>";	
		if(isset($re->fields["sucede_fallo"])){$sucede_fallo = $re->fields["sucede_fallo"]; }
		
		$idem = ""; 
			
		if($sucede_libro != "" && $sucede_libro != "S000" && $sucede_libro != "A000" && $sucede_fojas != "" && $sucede_fojas != "000"){
			$idem = 'L'.substr(trim($sucede_libro),0,1).' '.substr(trim($sucede_libro),1,4).'-'.$sucede_fojas; 
		} else {
			$A = explode(" ",trim($sucede_actor));
			$idem.= date("Y", strtotime($sucede_fecha))." ".ucfirst(mb_strtolower(trim($A[0])))."..."; 
		}	
		//echo $idem; exit;
		$sucesores = array('idem' => $idem, 'mantieneF' => $sucede_fallo, 'tabla' => 'SC', 'idem_fecha' => $sucede_fecha );  
		array_push($Sucede, $sucesores);	
	
		$re->MoveNext();	
	
	} // while
	//print_r($Sucede); exit;
	$idem_sucesores = "";		
	if ( count($Sucede) > 0 ){ $idem_sucesores = son_sucesores($Sucede); }
	return $idem_sucesores; 
}




		
function registros($db,$re,$ca,$tabla){
	$registros = '';
	$tablaF = $fila_fallo = '';
		
	$datosS = "";	
	
	$Precede = array();	
	
	// sc_fallos y cor_fallos
	$fallo = $fecha = $expediente = $actor = $magistrados = $sala = $instancia = ""; 
	$circunscripcion = $competencia = $tipo = $libro = $fojas = $f_completo = $web = ""; 
	
	// cor_fallos
	$falloensc = "";
		  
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

	if(isset($re->fields["falloensc"])){$falloensc = $re->fields["falloensc"]; }  
	
// Magistrados			
	// Magistrados Fix	
	$magistrados_fix = "";	
	if ( trim($magistrados) != "" ){
		$magistrados_fix = str_replace("(AMPLIATORIO)", "", $magistrados);	
		$magistrados_fix = str_replace("(DISIDENCIA)", "", $magistrados_fix);
		$magistrados_fix = str_replace("(MINORIA)", "", $magistrados_fix);	
		
		$magistrados_fix = str_replace("-", " - ", $magistrados_fix);
		$magistrados_fix = str_replace("  ", " ", $magistrados_fix);
			
   		$magistrados_fix = utf8_encode(mb_strtolower($magistrados_fix));
	}
		
// Sala
	$sale_fix = "";
	if ( $sala == '1' ){ $sale_sala = 'Sala Primera'; }
	if ( $sala == '2' ){ $sale_sala = 'Sala Segunda'; }
	
// Tribunal - Instancia - Competencia		
	if ( $instancia != "" ) {
		$ins = substr($instancia, 0, 2);
		$num = substr($instancia,2); //echo $num; exit
		
		$tri = "";		
		switch ( strtoupper($ins) ) {
			case "CC": $tri = $num."&#186; C&aacute;mara en lo Civil, Comercial y Minas"; break;
			case "CF": $tri = "C&aacute;mara de Apelaciones de Familia"; break;
			case "CT": $tri = $num."&#186; C&aacute;mara del Trabajo"; break;
			case "CR": $tri = $num."&#186; C&aacute;mara en lo Criminal"; break;
			case "CA": $tri = "C&aacute;mara de Apelaci&oacute;n en lo Criminal"; break;
			case "CM": $tri = "C&aacute;mara Penal de Menores"; break;	
			default: $tri = "Suprema Corte de Justicia"; break; 			
		} // switch
		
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
	} // $instancia != ""
				
// Tribunal - Circunscripción		
	if ( $circunscripcion != "" && strtolower($tabla) != "sc" && strtolower($tabla) != "cor" ) {
		switch($circunscripcion){
			case "1": $tri.= " - Primera Cicunscripci&oacute;n"; break;
			case "2": $tri.= " - Segunda Cicunscripci&oacute;n"; break;
			case "3": $tri.= " - Tercera Cicunscripci&oacute;n"; break;
			case "4": $tri.= " - Cuarta Cicunscripci&oacute;n"; break;
		} // switch
	} // if($circunscripcion != "" && strtolower($tabla) != "sc" && strtolower($tabla) != "cor")				
					
// Tipo	de Resolución			
	$ti = "";
	switch(strtoupper($tipo)) {
		case "A": $ti = "Auto"; break;
		case "S": $ti = "Sentencia"; break;
		case "CP": $ti = "Corte en Pleno"; break;
		case "P": $ti = "Plenario"; break;
		default: $ti = "Sentencia"; break;
	} // switch	
	$tipo_fix = $ti;
				
// Ubicación
	$ubi_fix = "";
	if( $libro != "" && $fojas != "" ){
		$ubi_fix = 'L'.substr(trim($libro),0,1).' '.substr(trim($libro),1,4).'-'.$fojas;
	}
	
	$iframe = "";
	if ( $web != "" ){
		$partes_web = parse_url($web); //print_r($partes_url); //exit;
		$host_web = $partes_web['host'];
		$path_web = $partes_web['path'];
		$query_web = "";
		if ( isset($partes_web['query']) ) { $query_web = $partes_web['query']; } //echo $query_web."<br>";
		$extension_web = pathinfo($web, PATHINFO_EXTENSION); //echo $extension_web; exit;		
		// Para la iframe y pasar a pdf - Comparar si estamos en el mismo host
		$host_actual = $_SERVER['HTTP_HOST']; //echo "El host actual es: " . $host_actual; exit;
		
		if ( strtolower($extension_web) == "pdf" ){ 
			$clase = ' class="si_pdf" '; 
		}
		else { 
			$clase = ' class="no_pdf" '; 			
		}
		
		$iframe.= '<div class="cont_ifrm">';
			$iframe.= '<iframe id="ifrm" src="'.$web.'"'.$clase.'></iframe>';
		$iframe.= '</div>';		
	} // $web != ""


///		
	$fila_fallo = '<tr>';
		$fila_fallo.= '<td colspan="6" class="td_caratula">'.utf8_encode($actor).'</td>';
		$fila_fallo.= '<td rowspan="4" class="td_qr"><div id="qrcode"></div></td>';
	$fila_fallo.= '</tr>';	
	
	$fila_fallo.= '<tr>';
		$fila_fallo.= '<td class="td_uno"><span class="eti">Tribunal</span></td>';
		$fila_fallo.= '<td colspan="5">'.$tri.'</td></td>';
	$fila_fallo.= '</tr>';
	
	$fila_fallo.= '<tr>';
		$fila_fallo.= '<td class="td_uno"><span class="eti">Jueces</span></td>';
		$fila_fallo.= '<td colspan="5">'.ucwords(strtolower($magistrados_fix)).'</td></td>';
	$fila_fallo.= '</tr>';
	
	$fila_fallo.= '<tr>';
		$fila_fallo.= '<td class="td_uno"><span class="eti">Fecha</span></td>';
		$fila_fallo.= '<td class="td_fecha">'.$fecha.'</td>';
		$fila_fallo.= '<td class="td_eti_causa"><span class="eti">Causa</span></td>';
		$fila_fallo.= '<td class="td_causa">'.$expediente.'</td>';
		$fila_fallo.= '<td class="td_eti_ubica"><span class="eti">Ubicaci&oacute;n</span></td>';
		$fila_fallo.= '<td class="td_ubica">'.$ubi_fix.'</td>';
	$fila_fallo.= '</tr>';
		
	
		
// Buscar sucesores
	$lineas_sucesores = "";
	if ( strtolower($tabla) == "sc" ){			
		$sq2 = "SELECT f.fecha AS sucede_fecha,
			   f.actor AS sucede_actor, 
			   f.libro AS sucede_libro, 
			   f.fojas AS sucede_fojas, 
			   f.fallo AS sucede_fallo 
			   FROM sc_fallos AS f 
			   INNER JOIN sc_sumarios AS s ON f.fallo = s.fallo 
			   WHERE s.mantieneF LIKE '".$fallo."' 
			   GROUP BY (s.fallo) 
			   ORDER BY f.fecha ASC ";
		$re2 = $db->Execute($sq2) or die("Error: $sq2. " . $db->ErrorMsg());		
		$ca2 = $re2->RecordCount(); //echo "<br>".$sq2."<br>".$ca2; //exit; 
		if ( $ca2 > 0 ){
			$lineas_sucesores = '<tr>';
				$lineas_sucesores.= '<td>Fallo citado por: </td>';
				$lineas_sucesores.= '<td colspan="6" class="citados">'.registros_sucesores($db,$re2,$ca2,"sucesores").'</td>';
			$lineas_sucesores.= '</tr>';
		}
	}
	
	
	if ( strtolower($tabla) == "cor" && $falloensc > 0 ){		
		// SOLAMENTE TIENE SUCESORES si el fallo está subido en las tablas externas sc_fallos y sc_sumarios
		// $falloensc debe ser mayor a 0		
		$sq2 = "SELECT f.fecha AS sucede_fecha,
			   f.actor AS sucede_actor, 
			   f.libro AS sucede_libro, 
			   f.fojas AS sucede_fojas, 
			   f.fallo AS sucede_fallo 
			   FROM sc_fallos AS f 
			   INNER JOIN sc_sumarios AS s ON f.fallo = s.fallo 
			   WHERE s.mantieneF LIKE '".$falloensc."' 
			   GROUP BY (s.fallo) 
			   ORDER BY f.fecha ASC ";
		$re2 = $db->Execute($sq2) or die("Error: $sq2. " . $db->ErrorMsg());		
		$ca2 = $re2->RecordCount(); //echo "<br>".$sq2."<br>".$ca2; exit; 
		if ( $ca2 > 0 ){
			$lineas_sucesores = '<tr>';
				$lineas_sucesores.= '<td>Fallo citado por: </td>';
				$lineas_sucesores.= '<td colspan="6" class="citados">'.registros_sucesores($db,$re2,$ca2,"sucesores").'</td>';
			$lineas_sucesores.= '</tr>';
		}
	}
				
		
	while (!$re->EOF) {	
		// sc_sumarios
		$sumario = $materia = $voces = $texto = "";
		$sumensc = "";
		$idem = $idem_fecha = $mantieneF = $mantieneS = "";
		$voto = $adhiereV = $disidente = $adhiereD = $minoria = $adhiereM = "";
		$ampliatorio = $adhiereA = $otrovoto = $adhiereO ="";
		
		if(isset($re->fields["sumario"])){$sumario = $re->fields["sumario"]; } 
		if(isset($re->fields["materia"])){$materia = $re->fields["materia"]; } 
		if(isset($re->fields["voces"])){$voces = $re->fields["voces"]; } 
		if(isset($re->fields["texto"])){$texto = $re->fields["texto"]; } 
		if(isset($re->fields["sumensc"])){$sumensc = $re->fields["sumensc"]; } 		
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
		
		
		//Precedentes
		$precedentes = "";	
		if ( $mantieneF != "" && $idem != "" && $idem_fecha != "" && $idem_fecha != "0000-00-00") {//echo $mantieneF; exit;							
			$precedentes = array('idem' => $idem, 'mantieneF' => $mantieneF, 'tabla' => 'SC', 'idem_fecha' => $idem_fecha );
			array_push($Precede, $precedentes);				
		} // $mantieneF != "" && $idem != "" 
			
		// Tipo de Voto
		$votacion = "";
		if ( $voto != "" ) {
			$votacion = "Voto: "; 			
			//if ( $minoria != "" ) { $votacion = "Voto en minor&iacute;a: "; }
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
			
		
		$datosS.= '<div id="s'.$sumario.'" class="ficha">';					
			$datosS.= '<p>'.$materia.'</p>';
			$datosS.= '<p>'.$voces .'</p>';
			$datosS.= '<p>'.$texto;
			if ( $mantieneF != "" && $idem != "" && $idem_fecha != "" && $idem_fecha != "0000-00-00" ) { 
				//Destino web	
				//https://wwwjuri.jus.mendoza.gov.ar/jur/sumfal/sf.php?fallo=OTExOTkyODE=&tabla=c2M=
				$falloEncode = base64_encode($mantieneF);
				$tablaEncode = base64_encode('SC');
				$datosS.= '&nbsp;&nbsp;Idem: ';
				$datosS.= '<a target="'.$mantieneF.'" ';
				$datosS.= 'href="https://wwwjuri.jus.mendoza.gov.ar/jur/sumfal/sf.php?fallo='.$falloEncode.'&tabla='.$tablaEncode.'">';
				$datosS.= $idem.'</a>';
			}
			if ( $votacion != "" ) { $datosS.= '<br>'.$votacion; }
			$datosS.= '</p>';
			
			if ( strtolower($tabla) == "cor") {
				if ( $sumensc == "" || $sumensc == 0  )  {
					$datosS.= '<p style="color: red">Sin Subir a Base Externa</p>';
				}
			}
			$datosS.= '<p>&nbsp;</p>';
			$datosS.= '<p>&nbsp;</p>';				
		$datosS.= '</div>';

			
		
		$re->MoveNext();	
	
	} // while

	// Precedentes
	$idem_precedentes = ""; 	
	if ( count($Precede) > 0 ) { 
		$idem_precedentes = '<tr>';
			$idem_precedentes.= '<td class="td_uno"><span class="eti">Este fallo cita a:</span></td>';
			$idem_precedentes.= '<td colspan="6" class="citados">'.citados_vector($Precede).'</td>';	
		$idem_precedentes.= '</tr>';
	}
	
	
	
	
	$Pagina_titulo = explode( " ",trim($actor) );
	$pagTitulo = $Pagina_titulo[0]." ".$expediente;
		
	$celular = '<div id="paraCelular">';
		$celular.= '<div class="row"><div class="c100 cen"><div id="qrcode2"></div></div></div>';
		$celular.= '<div id="laCausaCelular">';
			$celular.= '<p>'.utf8_encode($actor).'</p>';
			$celular.= '<p>'.$tri.'</p>';
			$celular.= '<p><span class="eti">Jueces:</span> '.ucwords(strtolower($magistrados_fix)).'</p>';
			$celular.= '<p><span class="eti">Causa:</span> '.$expediente.'</p>';
			$celular.= '<p><span class="eti">Fecha:</span> '.$fecha.'</p>';
			if ( $ubi_fix != "" ){ $celular.= '<p><span class="eti">Ubicaci&oacute;n:</span> '.$ubi_fix.'</p>'; }	
			//if ( trim($idem_sucede) != '' ) { $celular.= '<p><span class="eti">Fallo citado por:</span> '.$idem_sucede.'</p>';	}	
			//if ( trim($idem_precede) != '' ) { $celular.= '<p><span class="eti">Este fallo cita a:</span> '.$idem_precede.'</p>';	}
		$celular.= '</div>';
	$celular.= '</div>';	
		
	
	$tablaF = '<table id="laCausa">';
		$tablaF.= $fila_fallo;
		$tablaF.= $lineas_sucesores;
		$tablaF.= $idem_precedentes;
	$tablaF.= '</table>';
	
	$losSum = '<div id="losSumarios">';
		$losSum.= '<h2>Sumarios: '.$ca.'</h2>';
		$losSum.= utf8_encode($datosS);
	$losSum.= '</div>';
	
	

	$contenedor = '<div id="contenedor">';
		$contenedor.= $tablaF;
		$contenedor.= $losSum;
		$contenedor.= '<a class="para_pdf" href="'.$web.'" target="_blank" title="Fallo">Fallo Completo</a>';
	$contenedor.= '</div>';
	
	
	return array($pagTitulo,$celular,$contenedor,$iframe);
	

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



function quitarAcentos($cadena) {
   
    $acentos = array(
        'Á' => 'A', 'É' => 'E', 'Í' => 'I', 'Ó' => 'O', 'Ú' => 'U',
        'á' => 'a', 'é' => 'e', 'í' => 'i', 'ó' => 'o', 'ú' => 'u'
    );

    return str_replace(array_keys($acentos), array_values($acentos), $cadena);
}

?>