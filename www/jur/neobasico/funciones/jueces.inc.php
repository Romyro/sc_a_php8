<?php
//header('Content-Type: text/html; charset=UTF-8');



function restrictores($juez,$tipoVoto,$materia,$voces,$fecha,$causa,$libro,$fojas,$libre,$compet){
	
	$sql_restrictores = "";	
	$sql_restrictoresJ = ""; // para juez y tipo de voto
	$sql_restrictoresM = ""; // para materia
	$sql_restrictoresV = ""; // para voces
	
	$sql_restrictoresF = ""; // para fecha	
	$sql_restrictoresC = "" ; // para causa: expediente y/o  caratula;
	$sql_restrictoresU = "" ; // para ubicacion: libro y fojas
	$sql_restrictoresL = "" ; // para libre
	$sql_restrictoresK = "" ; // para competencia
	
	$Causa = $Libre = array();
		
	// Materia	
	if ( $materia != "" ) { $sql_restrictoresM.= "AND (s.materia LIKE '".$materia."') "; }
	else { $sql_restrictoresM.= "AND (s.materia LIKE '%') ";  }
	
	
			
	// Voces
	$Voces = array();	
	if (  trim($voces) != "" ) { // echo "voces: ".$voces;
		$pos = strpos($voces, "#");
		if ( $pos === false ) { array_push($Voces,trim($voces)); }
		else { $Voces = explode("#",$voces); } 		
		for ($i = 0; $i < count($Voces); $i++) {
			$sql_restrictoresV.= "AND (
									s.voces LIKE '".$Voces[$i]."' 
									OR s.voces LIKE '".$Voces[$i]." -%' 
									OR s.voces LIKE '%- ".$Voces[$i]." -%'  									
									OR s.voces LIKE '%- ".$Voces[$i]."' 									
									)";
		}
	} else { $sql_restrictoresV.= "AND s.voces LIKE '%' "; }
		
	// echo $sql_restrictoresV; exit;
	// Juez y Tipo de Voto
	if ( $juez != "" ) {		
		// Tipo de Voto
		switch ( $tipoVoto ) {		
			case "v_pre":
				$sql_restrictoresJ.= "AND f.magistrados LIKE '".$juez."%' 				 
						AND (
							  (
								(s.voto LIKE '' OR s.voto IS NULL ) 
								AND (s.adhiereV LIKE '' OR s.adhiereV IS NULL  )
								AND (s.minoria LIKE '' OR s.minoria IS NULL )  
								AND (s.adhiereM LIKE '' OR s.adhiereM IS NULL ) 
								AND (s.disidente LIKE '' OR s.disidente IS NULL ) 	
								AND (s.adhiereD LIKE '' OR s.adhiereD IS NULL ) 
								AND (s.ampliatorio LIKE '' OR s.ampliatorio IS NULL ) 
								AND (s.adhiereA LIKE '' OR s.adhiereA IS NULL ) 
								AND (s.otrovoto LIKE '' OR s.otrovoto IS NULL ) 
								AND (s.adhiereO LIKE '' OR s.adhiereO IS NULL ) 
							  ) 
							  OR (s.voto  LIKE '%".$juez."%' ) 
							) ";
				
			break;		
			case "v_min":	
				$sql_restrictoresJ.= "AND f.magistrados LIKE '".$juez."%' 
						AND s.minoria LIKE '%".$juez."%' ";		
			break;		
			case "v_dis":	
				$sql_restrictoresJ.= "AND f.magistrados LIKE '%-%".$juez."%' 
						AND (s.disidente LIKE '%".$juez."%' OR s.adhiereD LIKE '%".$juez."%') ";	
			break;		
			case "v_amp":	
				$sql_restrictoresJ.= "AND f.magistrados LIKE '%".$juez."%' 
						AND (s.ampliatorio LIKE '%".$juez."%' OR s.adhiereA LIKE '%".$juez."%') ";			
			break;		
			case "v_otr":	
				$sql_restrictoresJ.= "AND f.magistrados LIKE '%".$juez."%' 
						AND (s.otrovoto LIKE '%".$juez."%' OR s.adhiereO LIKE '%".$juez."%') ";				
			break;	
			case "v_adh": 
				$sql_restrictoresJ.= "AND f.magistrados LIKE '%-%".$juez."%' 
						AND ( (
							(s.voto LIKE '' OR s.voto IS NULL ) 
							AND (s.adhiereV LIKE '' OR s.adhiereV IS NULL  ) 
							AND (s.minoria LIKE '' OR s.minoria IS NULL ) 
							AND (s.adhiereM LIKE '' OR s.adhiereM IS NULL ) 
							AND (s.disidente LIKE '' OR s.disidente IS NULL ) 	
							AND (s.adhiereD LIKE '' OR s.adhiereD IS NULL ) 
							AND (s.ampliatorio LIKE '' OR s.ampliatorio IS NULL ) 
							AND (s.adhiereA LIKE '' OR s.adhiereA IS NULL ) 
							AND (s.otrovoto LIKE '' OR s.otrovoto IS NULL ) 
							AND (s.adhiereO LIKE '' OR s.adhiereO IS NULL ) 
						)
						OR (s.voto NOT LIKE '' AND s.adhiereV LIKE '%".$juez."%' ) )";				
			break;			
			case "v_tot":
				$sql_restrictoresJ.= "AND f.magistrados LIKE '%".$juez."%' 
						AND ( ( 
							(s.voto LIKE '' OR s.voto IS NULL ) 
							AND (s.adhiereV LIKE '' OR s.adhiereV IS NULL ) 
							AND (s.disidente LIKE '' OR s.disidente IS NULL) 
							AND (s.adhiereD LIKE '' OR s.adhiereD IS NULL) 
							AND (s.minoria LIKE '' OR s.minoria IS NULL) 
							AND (s.adhiereM LIKE '' OR s.adhiereM IS NULL) 
							AND (s.ampliatorio LIKE '' OR s.ampliatorio IS NULL) 
							AND (s.adhiereA LIKE '' OR s.adhiereA IS NULL) 
							AND (s.otrovoto LIKE '' OR s.otrovoto IS NULL)  
							AND (s.adhiereO LIKE '' OR s.adhiereO IS NULL) 
						)
						OR (
							s.voto LIKE '%".$juez."%' 
							OR s.adhiereV LIKE '%".$juez."%' 
							OR s.disidente LIKE '%".$juez."%'
							OR s.adhiereD  LIKE '%".$juez."%'
							OR s.minoria LIKE '%".$juez."%'
							OR s.adhiereM LIKE '%".$juez."%'
							OR s.ampliatorio LIKE '%".$juez."%'
							OR s.adhiereA LIKE '%".$juez."%'
							OR s.otrovoto LIKE '%".$juez."%'
							OR s.adhiereO LIKE '%".$juez."%'
						) ) ";				
			break;			
		} // switch
	} // $juez != ""	
		
	if ( $fecha != "" ) { $sql_restrictoresF.= "AND f.fecha = '".$fecha."' "; }
		
	if ( trim($causa) != "" ) { 
		$pos = strpos($causa, " ");
		if ( $pos === false ) { array_push($Causa,trim($causa)); }
		else { $Causa = explode(" ",$causa); } 		
		for ($i = 0; $i < count($Causa); $i++) {
			$sql_restrictoresC.= "AND (
									f.expediente LIKE '".$Causa[$i]."%' 
									OR f.actor LIKE '% ".$Causa[$i]."%' 
									OR f.actor LIKE '".$Causa[$i]."%' 									
								 )";
		}
	} 
	
	
	if ( $libro != "" && $libro != "000" && $fojas != "" && $fojas != "000" ){
		$sql_restrictoresU.= "AND (f.libro LIKE '%".$libro."%' )";
		$sql_restrictoresU.= "AND (f.fojas LIKE '".$fojas."') ";		
	}
		
	if ( trim($libre) != "" ) { 
		$pos = strpos($libre, " ");
		if ( $pos === false ) { array_push($Libre,trim($libre)); }
		else { $Libre = explode(" ",$libre); } 		
		for ($i = 0; $i < count($Libre); $i++) {
			if ( $Libre[$i] > 1 ) { 
				$numero_formateado = number_format($Libre[$i], 0, '.', '.');
				
				$sql_restrictoresL.= "AND (
										s.texto REGEXP '\\\\b".$numero_formateado."\\\\b' 
										OR s.texto REGEXP '\\\\b".$Libre[$i]."\\\\b' 
									 ) ";
			/*
				$sql_restrictoresL.= 'AND ( 
										s.texto LIKE "% '.$Libre[$i].' %"   
										OR s.texto LIKE "% '.$Libre[$i].'_ %"  
										OR s.texto LIKE "% '.$Libre[$i].'_"
									 ) '; 
			*/
			} else { $sql_restrictoresL.= "AND ( s.texto LIKE '%".$Libre[$i]."%' )"; }
		}
	} 
	
	if ( $compet != "" ){
		$sql_restrictoresK.= "AND ( f.competencia LIKE '".$compet."' ) ";
	}
		
	
	
	
	
	$sql_restrictores = $sql_restrictoresM.$sql_restrictoresV.$sql_restrictoresJ;
	$sql_restrictores.= $sql_restrictoresF.$sql_restrictoresU.$sql_restrictoresL;
	$sql_restrictores.= $sql_restrictoresK;
	//echo $sql_restrictores; exit;
	
	return $sql_restrictores.$sql_restrictoresC;	
}





function registros($db,$re,$ca,$accion){
	$registros = "";
	
	if ( $accion == "lasMaterias" ) { }
	
	if ( $accion == "lasVoces" ) { 
		//$registros = '<select>';
	}
	
	if ( $accion == "losSumarios" ) { }
	
	if ( $accion == "lasCausas" ) { }
	
	if ( $accion == "soloFallo" ) { }
	
	if ( $accion == "soloSumarios" ) { 
		$cuentaS = 0; 
		$precedentes = $sucesores = "";
		$Precede = $Sucede = array();
		$registros_aux = '';
	}
	
	if ( $accion == "listarVoces" ) { 
		$cuentaS = 0; 
		$registros = '<div id="esTesauro">';
	}
	
	while (!$re->EOF) {		
		
		// cor_base_fallos
		$fallo = $relacionados = $fecha = $expediente = $actor = $magistrados = $sala = $instancia = ""; 
		$competencia = $tipo = $libro = $fojas = $ubicacion = $f_completo = $web = ""; 
		
		if(isset($re->fields["fallo"])){$fallo = $re->fields["fallo"]; } 
		if(isset($re->fields["relacionados"])){$relacionados = $re->fields["relacionados"]; } 
		if(isset($re->fields["fecha"])){$fecha = date("d/m/Y",strtotime($re->fields['fecha'])); } 
		if(isset($re->fields["expediente"])){$expediente = $re->fields["expediente"]; } 
		if(isset($re->fields["actor"])){$actor = $re->fields["actor"]; } 
		if(isset($re->fields["magistrados"])){$magistrados = $re->fields["magistrados"]; } 
		if(isset($re->fields["sala"])){$sala = $re->fields["sala"]; } 
		if(isset($re->fields["instancia"])){$instancia = $re->fields["instancia"]; } 
		if(isset($re->fields["competencia"])){$competencia = $re->fields["competencia"]; } 
		if(isset($re->fields["tipo"])){$tipo = $re->fields["tipo"]; } 
		if(isset($re->fields["libro"])){$libro = $re->fields["libro"]; } 
		if(isset($re->fields["fojas"])){$fojas = $re->fields["fojas"]; } 
		if(isset($re->fields["ubicacion"])){$ubicacion = $re->fields["ubicacion"]; } 
		if(isset($re->fields["f_completo"])){$f_completo = $re->fields["f_completo"]; } 
		if(isset($re->fields["web"])){$web = $re->fields["web"]; } 
		
		// cor_base_sumarios
		$sumario = $materia = $voces = $texto = "";
		$mantieneF = $mantieneS = "";
		$voto = $adhiereV = $disidente = $adhiereD = $minoria = $adhiereM = "";
		$ampliatorio = $adhiereA = $otrovoto = $adhiereO = "";
		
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
		if(isset($re->fields["adhiereO"])){$adhiereO = $re->fields["adhiereO"]; } 
		
		$cS = 0; 
		if(isset($re->fields["cS"])){$cS = $re->fields["cS"]; } 			
		
		$all_voz = "";
		if(isset($re->fields["all_voz"])){$all_voz = $re->fields["all_voz"]; } 
			
		
		// Magistrados Fix
		if ( $magistrados != "" ){
			$magistrados = str_replace("(AMPLIATORIO)", "", $magistrados);	
			$magistrados = str_replace("(DISIDENCIA)", "", $magistrados);
			$magistrados = str_replace("(MINORIA)", "", $magistrados);	
			
			$magistrados = str_replace("-", " - ", $magistrados);
			$magistrados = str_replace("  ", " ", $magistrados);	
		}
		
		// Competencia
		$comp = ""; 
		switch($competencia) {
			case "S1": $comp = "Sala Primera"; break;
			case "S2": $comp = "Sala Segunda"; break;
			case "ORI": $comp = "Competencia Originaria"; break;
			case "REC": $comp = "Competencia Recursiva"; break;
			default: $comp = "Sala ".$sala; break;
		} // switch
		
		// Tipo de Resolucion
		$tipoR = "";
		switch($tipo){
			case "A": $tipoR = "Auto"; break;
			case "S": $tipoR = "Sentencia"; break;
			case "CP": $tipoR = "En Pleno"; break;
			case "P": $tipoR = "Plenario"; break;			
		}
		
		// Ubicación
		$ubi = "";
		if( $libro != "" && $fojas != "" ){
			$ubi = 'L'.substr(trim($libro),0,1).' '.substr(trim($libro),1,4).'-'.$fojas;
		}
		
		
		// Texto - Fixear idems 		
		// Definir la expresión regular para buscar los enlaces <a> con los patrones de URL deseados
		$patron = '/<a\s+(?:[^>]*?\s+)?href=["\'](?:https?:\/\/)?www2\.jus\.mendoza\.gov\.ar\/jurisprudencia\/consultar\/index\.php\?fallo=(?<fallo>[^&"\']*)(?:&sumario=(?<sumario>[^&"\']*))?&t=(?<t>[^&"\']*)["\'].*?>(.*?)<\/a>/i';
		
		// Buscar todas las coincidencias en el texto
		if (preg_match_all($patron, $texto, $matches, PREG_SET_ORDER)) {
			// Iterar sobre cada coincidencia
			foreach ($matches as $match) {
				// Extraer los valores de fallo, sumario, t y el texto del enlace
				$fallo_idem = $match['fallo'];
				$sumario_idem = isset($match['sumario']) ? $match['sumario'] : ''; // Verificar si existe el valor de sumario
				$t_idem = $match['t']; 
				$enlace_texto = htmlspecialchars_decode($match[4]); // Índice 4 corresponde al texto del enlace
		
				// Crear el nuevo enlace con los valores extraídos
				//$nuevo_enlace = '<a href="javascript:void(0)" onclick="selCausa(\''.$fallo.'\', \''.$sumario.'\', \''.$t.'\')">'.$enlace_texto.'</a>';
				$nuevo_enlace = '<a href="javascript:void(0)" onclick="selCausa(\''.$fallo_idem.'\')">'.$enlace_texto.'</a>';
				
				//echo $nuevo_enlace; exit;
				// Reemplazar el enlace original con el nuevo enlace en el texto
				$texto = str_replace($match[0], $nuevo_enlace, $texto);
			}
		} else {
			//echo "No se encontraron enlaces que coincidan con el patrón especificado.";
		}
		
		
	///
		// Idems
		$idem = "";	
		/*
		// if ( $mantieneF != "" && $mantieneS > 0 ) {
		if ( $mantieneF != "" ) {
			$sq01 = "SELECT f.actor AS idem_actor, f.fecha AS idem_fecha, 
					 f.libro AS idem_libro, f.fojas AS idem_fojas 
					 FROM cor_base_fallos AS f 
					 WHERE fallo LIKE '".$mantieneF."' "; //echo $sq01;
			$re01 = $db->Execute($sq01) or die("Error en: $sq01. " . $db->ErrorMsg());	
			$ca01 = $re01->RecordCount();
			if ( $ca01 == 1 ){
				$idem_actor = $idem_fecha = $idem_libro = $idem_fojas = "";
				if(isset($re01->fields["idem_actor"])){$idem_actor = $re01->fields["idem_actor"]; }	
				if(isset($re01->fields['idem_fecha'])){$idem_fecha = date("d/m/Y",strtotime($re01->fields['idem_fecha'])); }
				if(isset($re01->fields["idem_libro"])){$idem_libro = $re01->fields["idem_libro"]; }
				if(isset($re01->fields["idem_fojas"])){$idem_fojas = $re01->fields["idem_fojas"]; }
				
				if ( $idem_libro != "" && $idem_libro != "S000" && $idem_libro != "A000" && $idem_fojas != "" && $idem_fojas != "000" ) {
					$idem = ' - Idem: ';
					$idem.= 'L'.substr(trim($idem_libro),0,1).' '.substr(trim($idem_libro),1,4).'-'.$idem_fojas;
				} else {
					$A = explode(" ",trim($idem_actor));
					$idem = ' - Idem: ';
					$idem.= ucwords(mb_strtolower($A[0]))."..., "; 
				}
			}
		}
		*/
			
		// Web
		$www = "";
		if ( $web != "" ) {
			$www = '<a class="www" href="'.$web.'" target="_blank" title="Texto Completo">Fallo';
				//$www.= '<i class="fa-regular fa-file-lines"></i>';
				//$www.= '<span class="lft">Fallo</span>';
			$www.= '</a>';
		}
		
		
		// www para Qr
		$wwwQr = 'sumfal.php?fallo=';		
		$wwwQr.= base64_encode($fallo);
		$wwwQr.= '&tabla=';
		$wwwQr.= base64_encode("sc");	// echo $wwwQr; exit;		
		
		//$falloEncode = base64_encode($fallo);
		//$tablaEncode = base64_encode($tabla);
		
		// externo		
		$externo = '<a class="enlace_salir" ';
		$externo.= 'target="'.$fallo.'" ';
		$externo.= 'href="'.$wwwQr.'"';
		$externo.= '><i class="fa-solid fa-arrow-up-right-from-square"></i></a>';
		
		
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
			$votacion = "Voto: ".$otrovoto;
			if ( $adhiereO != "" ) { $votacion.= ", adhiere: ".$adhiereO; }
		}
		if ( $votacion != "" ){
			$votacion = str_replace("-"," - ",trim($votacion));
			$votacion = str_replace("  "," ",$votacion);
		}
		
		
		
		// Precedentes
		/*if ( $mantieneF != "" ) {		//echo $mantieneF; exit;	
			$sq02 = "SELECT YEAR(f.fecha) AS precede_aaaa, f.actor AS precede_actor
					FROM cor_base_fallos AS f 
					LEFT JOIN cor_base_sumarios AS s ON f.fallo = s.fallo
					WHERE f.fallo LIKE '".$mantieneF."' 
					GROUP BY f.fallo "; //echo $sq02; exit;
			$re02 = $db->Execute($sq02) or die("Error en: $sq02. " . $db->ErrorMsg());	
			$ca02 = $re02->RecordCount();
			if ( $ca02 > 0 ){
				$precede_aaaa = $precede_actor = $predede_libro = $precede_fojas = "";			
				if(isset($re02->fields["precede_aaaa"])){$precede_aaaa = $re02->fields['precede_aaaa']; }			
				if(isset($re02->fields["precede_actor"])){$precede_actor = $re02->fields['precede_actor']; }			
				if(isset($re02->fields["predede_libro"])){$predede_libro = $re02->fields["predede_libro"]; }			
				if(isset($re02->fields["precede_fojas"])){$precede_fojas = $re02->fields["precede_fojas"]; }
			
				$precedentes = $precede_aaaa.'_';
				if ( $predede_libro != "" && $predede_libro != "S000" && $predede_libro != "A000" && $precede_fojas != "" && $precede_fojas != "000" ) {
					$precedentes.= 'L'.substr(trim($predede_libro),0,1).' '.substr(trim($predede_libro),1,4).'-'.$precede_fojas;
				} else {
					$A = explode(" ",trim($precede_actor));
					$precedentes.= ucwords(mb_strtolower(trim($A[0])))."..."; 
				}								
				$precedentes.= "_".$mantieneF;
				array_push($Precede,$precedentes);				//
			}
			
		} // $mantieneF != "" 
		*/
// lasMaterias
		
		if ( $accion == "lasMaterias" ) { 
			$registros.= '<a href="javascript:void(0)" class="panel_enlace" ';
			$registros.= 'onclick="selMateria(\''.$materia.'\')"'; 
			$registros.= '>'.ucwords(strtolower($materia)).'</a>';	
		} // $accion == "lasMaterias" 

// lasCausas
		if ( $accion == "lasCausas" ) {
			$registros.= '<a href="javascript:void(0)" class="panel_enlace" title="'.$actor.'" ' ;
			$registros.= 'onclick="selCausa(\''.$fallo.'\')"'; 
			$registros.= '>'.$fecha." - ".substr($actor, 0, 20).'...</a>';				 
		} //$accion == "lasCausas"
		
		
// soloFallo		
		if ( $accion == "soloFallo" ) { 
			$registros.= '<div class="row">';
				$registros.= '<div class="c100 ">';
					$registros.= '<h2>';
					$registros.= $expediente.'<span> - </span>'.$actor;
					$registros.= ' '.$externo;
					$registros.= '</h2>';
				$registros.= '</div>';
			$registros.= '</div>';
			
			$registros.= '<div class="row">';
				$registros.= '<div class="c100 ">';
					$registros.= '<span class="eti">Jueces:</span>'.$magistrados;
				$registros.= '</div>';
			$registros.= '</div>';
			
			$registros.= '<div class="row">';
				$registros.= '<div class="c34"><span class="eti">Fecha:</span>'.$fecha.'</div>';
				$registros.= '<div class="c33">';
					//if ( $ubi != "" ) { $registros.= '<span class="eti">Ubicaci&oacute;n:</span>'.$ubi; }
				$registros.= '</div>';
				$registros.= '<div class="c33 der">';
					if ( $www != "" ) { $registros.= $www; }
				$registros.= '</div>';
			$registros.= '</div>';	
			
			$registros.= '<div class="row">';
				$registros.= '<div class="c100 ">';
					$registros.= 'Suprema Corte de Justicia de Mendoza';
				$registros.= '</div>';
			$registros.= '</div>';	
			
			$registros.= '<div class="row">';
				$registros.= '<div class="c100 ">';
					$registros.= '';
				$registros.= '</div>';
			$registros.= '</div>';			
		} // $accion == "soloFallo"
		
		
// soloSumarios
		
		if ( $accion == "soloSumarios" ) { 
			$cuentaS++;			
			$registros.= '<div id="'.$fallo.'_'.$sumario.'" class="ficha">';
				$registros.= '<div class="row">';
					$registros.= '<div class="c30">'.$cuentaS.' / '.$ca.'</div>';
					$registros.= '<div class="c70 der linea"><span class="eti">Materia: </span> <b>'.$materia.'</b></div>';
				$registros.= '</div>';
				
				$registros.= '<div class="row">';
					$registros.= '<div class="c100 jus linea"><b>'.$voces.'</b></div>';
				$registros.= '</div>';
				
				//$registros.= '<div class="row"><div class="c100 jus lineaT">'.$texto.'</div></div>';	
				
						
				$registros.= '<div class="row">';
					$registros.= '<div class="c100 jus lineaT">';
						$registros.= $texto;
						if ( $votacion != "" ) { $registros.= '<br><span class="votacion"><i>'.$votacion.'</i></span>'; }
					$registros.= '</div>';
				$registros.= '</div>';
				
				
				
			$registros.= '</div>';				
		} // $accion == "soloSumarios"
			
		
/////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////

// listarVoces	
		// Campo para $accion = listarVoces
		$v = "";		
		if(isset($re->fields['vozTesauro'])){$v = $re->fields['vozTesauro']; }
		
		if ( $accion == "listarVoces") {
			$registros.= '<a class="vozT" title="'.$v.'" href="javascript:void(0)" ';
			$registros.= 'onclick="selTesauro(\''.$v.'\')">'.$v.'</a>';
		}
		
/////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////		
		

			
		
		
		
		$re->MoveNext();		
	} // while

// listarVoces	
	if ( $accion == "listarVoces" ) { $registros.= '</div">'; }
	
			
//	lasVoces	
	if ( $accion == "lasVoces" ) { 
		$V = $Vo = array();
		$A = array(); // voces asociadas		
		$Aux = explode("-", $all_voz);
		$long = count($Aux);
		for ( $i = 0; $i < $long; $i++ ) {
			$v = trim($Aux[$i]);
			if ( $v != "" ) {
				if ( !in_array($v, $A) ) { array_push($V,$v); }
			}
										
		} // for
		sort($V);	
		$Vo = array_count_values($V);
		$registros.= count($Vo)."@@";
		//$registros.='<select size="'.count($Vo).'">';
		foreach ($Vo as $vo => $val) {		
			// $registros.= '<a class="panel_enlace" href="javascript:void(0)" ';
			// $registros.= 'onclick="selAsociada(\''.utf8_encode($vo).'\')" >'.utf8_encode($vo).' ('.$val.')</a>';	
			$registros.= '<option value="'.utf8_encode($vo).'">'.utf8_encode($vo).' ('.$val.')</option>';	
			
		} 
		//$registros.='</select>'; 
	} // if ( $accion == "lasVoces" ) { }
	
	
// soloSumarios
	/*	
	if ( $accion == "soloSumarios" ) {
		
		// Sucesores 
		$sq03 = "SELECT YEAR(f.fecha) AS sucede_aaaa, f.actor AS sucede_actor, 
		f.fallo AS sucede_fallo  
		FROM cor_base_fallos AS f 
		LEFT JOIN cor_base_sumarios AS s ON f.fallo = s.fallo
		WHERE s.mantieneF LIKE '".$fallo."' 
		GROUP BY f.fallo "; //echo $sq03; exit;
		$re03 = $db->Execute($sq03) or die("Error en: $sq03. " . $db->ErrorMsg());	
		$ca03 = $re03->RecordCount();
		while (!$re03->EOF) {		
			$sucede_aaaa = $sucede_actor = $sucede_libro = $sucede_fojas = $sucede_fallo = "";			
			if(isset($re03->fields["sucede_aaaa"])){$sucede_aaaa = $re03->fields['sucede_aaaa']; }			
			if(isset($re03->fields["sucede_actor"])){$sucede_actor = $re03->fields['sucede_actor']; }			
			if(isset($re03->fields["sucede_libro"])){$sucede_libro = $re03->fields["sucede_libro"]; }			
			if(isset($re03->fields["sucede_fojas"])){$sucede_fojas = $re03->fields["sucede_fojas"]; }			
			if(isset($re03->fields["sucede_fallo"])){$sucede_fallo = $re03->fields["sucede_fallo"]; }
			
			$sucesores = $sucede_aaaa.'_';
			
			if ( $sucede_libro != "" && $sucede_libro != "S000" && $sucede_libro != "A000" && $sucede_fojas != "" && $sucede_fojas != "000" ) {
				$sucesores.= 'L'.substr(trim($sucede_libro),0,1).' '.substr(trim($sucede_libro),1,4).'-'.$sucede_fojas;
			} else {
				$A = explode(" ",trim($sucede_actor));
				$sucesores.= ucwords(mb_strtolower(trim($A[0])))."..."; 
			}						
			$sucesores.= '_'.$sucede_fallo;
			array_push($Sucede,$sucesores);
			
			$re03->MoveNext();
		} // while
			
				
		if ( count($Precede) > 0 ) {
			$precedentes = '<div class="row cita">
								<div class="c11"><span class="eti">Este Fallo cita a:</span></div>
								<div class="c89">'.citados($Precede).'</div>
							</div>';									
		}		
		
		if ( count($Sucede) > 0 ) {
			$sucesores = '<div class="row cita">
							<div class="c11"><span class="eti">Fallo citado por:</span></div>
							<div class="c89">'.citados($Sucede).'</div>
						  </div>';							
		}		
		
		$registros_aux = $precedentes.$sucesores;
		
		$registros_aux.= '<div class="row">';
			$registros_aux.= '<div class="c100 ">';
				$registros_aux.= '<h3>Sumarios: '.$ca.'</h3>';
			$registros_aux.= '</div>';
		$registros_aux.= '</div>'; 
		
		$registros_aux.= '@@'.$registros; 
		$registros = $registros_aux;
	} // $accion == "soloSumarios"
	*/
	return $registros;	
}


function citados($Vector){
	$citados = '';
	// Eliminar los valores duplicados
	$Vector = array_unique($Vector); 
	sort($Vector);	
	
	for ( $iaux = 0; $iaux < count($Vector); $iaux++ ){
		$Vaux = explode("_",$Vector[$iaux]);
		$citados.= '<a href="javascript:void(0)" ';
		$citados.= 'onclick="selCausa(\''.$Vaux[2].'\')"> ';
		$citados.= $Vaux[0].' - '.$Vaux[1];
		$citados.= '</a>';
	} // for
	
	return $citados;
}


function etiquetar($o,$s,$tipoE) {
	//echo $tipoE; exit;
	// $o = objeto string;
	// $s = separador
	// $tipoE = tipo de etiquetación
	$e = "";
	$Vector = array();
	$pos = strpos($o, $s);
	if ( $pos === false ) { array_push( $Vector,trim($o) ); }
	else { $Vector = explode($s,$o); } 		
	
	if ( $tipoE == "jueces" ) {		
		$k=0;
		for( $k = 0; $k < count($Vector); $k++ ){
			if ( $e != "" ) { $e.= " - "; }			
			$e.= '<a href="javascript:void(0)" onclick="selJuez(\''.trim($Vector[$k]).'\')">'.trim($Vector[$k]).'</a>';			
		} // for
		
	}
	
	return $e;
	
}