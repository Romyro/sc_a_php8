<?php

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
	
	if ( $accion == "buscarMaterias" ) {} 
	
	if ( $accion == "buscarVocesAsociadas" ){}
	
	if ( $accion == "lasVoces" ) {}
	
	if ( $accion == "losSumarios" ){}
	
	if ( $accion == "lasCausas" ) {}
	
	if ( $accion == "soloFallo" ) { }
	
	if ( $accion == "soloSumarios" ) { $cuentaS = 0; }
	
	if ( $accion == "listarVoces" ) {}
	
	while (!$re->EOF) {	
	
	
		// sc_sumarios
		$sc_sumarios_alta = "";
		if ( isset($re->fields['sc_sumarios_alta']) ){
			if (!empty($re->fields['sc_sumarios_alta']) && $re->fields['sc_sumarios_alta'] !== "0000-00-00 00:00:00" && strtotime($re->fields['sc_sumarios_alta']) !== false ){
				$sc_sumarios_alta = date("d/m/Y",strtotime($re->fields['sc_sumarios_alta'])); 
			}			
		}
			
		// cor_fallos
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
		
		// cor_sumarios
		$sumario = $materia = $voces = $texto = $sumensc = "";
		$idem = $idem_fecha = $mantieneF = $mantieneS = "";
		$voto = $adhiereV = $disidente = $adhiereD = $minoria = $adhiereM = "";
		$ampliatorio = $adhiereA = $otrovoto = $adhiereO = "";
		
		if(isset($re->fields["sumario"])){$sumario = $re->fields["sumario"]; } 
		if(isset($re->fields["materia"])){$materia = $re->fields["materia"]; } 
		if(isset($re->fields["voces"])){$voces = $re->fields["voces"]; } 
		if(isset($re->fields["texto"])){$texto = $re->fields["texto"]; } 
		if(isset($re->fields["sumensc"])){$sumensc = $re->fields["sumensc"]; } 
		if(isset($re->fields["idem"])){$idem = $re->fields["idem"]; } 
		if(isset($re->fields["idem_fecha"])){$idem_fecha = $re->fields["idem_fecha"]; } 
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
		
		// Idems
		$enlace_idem = "";
		if ( $mantieneF != "" && $idem != "" ) {
			$enlace_idem = '<a class="menlace" target="_blank" ';
			$enlace_idem.= 'href="https://wwwjuri.jus.mendoza.gov.ar/jur/sumfal/sf.php';
			$enlace_idem.= '?fallo='.base64_encode($mantieneF);
			if ( $mantieneS > 0 ){ $enlace_idem.= '&sumario='.base64_encode($mantieneS); }
			$enlace_idem.= '&tabla='.base64_encode("sc").'">'.$idem.'</a>';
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
		
		// Web
		$www = "";
		if ( $web != "" ) {
			$www = '<a class="www" href="'.$web.'" target="_blank" title="Texto Completo">Fallo';
			$www.= '</a>';
		}
		
		
		// www para Qr
		$wwwQr = 'https://wwwjuri.jus.mendoza.gov.ar/jur/sumfal/sf.php?fallo=';		
		$wwwQr.= base64_encode($fallo);
		$wwwQr.= '&tabla=';
		$wwwQr.= base64_encode("cor");	// echo $wwwQr; exit;	
		
		// Texto, preguntar si termina en punto sino agregarlo
		if (substr(trim($texto), -1) !== ".") { $texto .= "."; }
	
		// externo	
		$externo = "";	
		$externo = '<a class="enlace_salir" ';
		$externo.= 'target="'.$fallo.'" ';
		$externo.= 'href="'.$wwwQr.'"';
		$externo.= '><i class="fa-solid fa-arrow-up-right-from-square"></i></a>';
		
		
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
		
/*		
		// Precedentes
		if ( $mantieneF != "" ) {		//echo $mantieneF; exit;	
			$sq02 = "SELECT YEAR(f.fecha) AS precede_aaaa, f.actor AS precede_actor, 
					f.libro AS predede_libro, f.fojas AS precede_fojas  
					FROM sc_fallos AS f 
					LEFT JOIN sc_sumarios AS s ON f.fallo = s.fallo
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




		
// buscarMaterias
		
		if ( $accion == "buscarMaterias" ) { 
			$registros.= '<a href="javascript:void(0)" class="panel_enlace" ';
			$registros.= 'onclick="selMateria(\''.$materia.'\')"'; 
			$registros.= '>'.$materia.'</a>';	
		} // $accion == "buscarMaterias" 



// lasCausas
		if ( $accion == "lasCausas" ) {
			$registros.= '<a href="javascript:void(0)" class="panel_enlace" title="'.$actor.'" ' ;
			$registros.= 'onclick="selCausa(\''.$fallo.'\')"'; 
			//$registros.= '>'.$fecha." - ".substr($actor, 0, 15).'...</a>'; 
			$registros.= '>'.$fecha." - ".$actor.'</a>';			
					 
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
					$registros.= '<span class="eti">Jueces: </span> '.$magistrados;
				$registros.= '</div>';
			$registros.= '</div>';
			
			$registros.= '<div class="row">';
				$registros.= '<div class="c90">';
					$registros.= '<span class="eti">Fecha: </span>'.$fecha.' - ';					
					if ( $tipoR != ""){ $registros.= '<span class="eti">Tipo: </span>'.$tipoR." - ";}
					if ( $ubi != "" ) { $registros.= '<span class="eti">Ubicaci&oacute;n: </span> '.$ubi. ' - '; }
					$registros.= 'Suprema Corte '.$comp;
				$registros.= '</div>';
				$registros.= '<div class="c10 der">';
					if ( $www != "" ) { $registros.= $www; }
				$registros.= '</div>';
			$registros.= '</div>';	
			
			/*$registros.= '<div class="row">';
				$registros.= '<div class="c100 der">';
					if ( $www != "" ) { $registros.= $www; }
				$registros.= '</div>';
			$registros.= '</div>';
			
			$registros.= '<div class="row">';
				$registros.= '<div class="c34"><span class="eti">Fecha: </span> '.$fecha.'</div>';
				$registros.= '<div class="c33">';
					if ( $ubi != "" ) { $registros.= '<span class="eti">Ubicaci&oacute;n: </span> '.$ubi; }
				$registros.= '</div>';
				$registros.= '<div class="c33 der">';
					if ( $www != "" ) { $registros.= $www; }
				$registros.= '</div>';
			$registros.= '</div>';	
			
			$registros.= '<div class="row">';
				$registros.= '<div class="c100 ">';
					$registros.= 'Suprema Corte '.$comp;
				$registros.= '</div>';
			$registros.= '</div>';	*/
			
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
					$registros.= '<div class="c30"><span class="eti">'.$cuentaS.' / '.$ca.'</span></div>';
					$registros.= '<div class="c70 der linea"><span class="eti">Materia: </span> <b>'.$materia.'</b></div>';
				$registros.= '</div>';
				
				$registros.= '<div class="row">';
					$registros.= '<div class="c100 jus linea"><b>'.$voces.'</b></div>';
				$registros.= '</div>';
				
				//$registros.= '<div class="row"><div class="c100 jus lineaT">'.$texto.'</div></div>';			
				$registros.= '<div class="row">';
					$registros.= '<div class="c100 jus lineaT">';
						$registros.= $texto;
						if ( $enlace_idem != "" ) { $registros.= ' <span style="font-style:italic;">Idem </span>'.$enlace_idem; }
						if ( $votacion != "" ) { $registros.= '<br><span class="votacion"><i>'.$votacion.'</i></span>'; }
						
						if ( $sumensc > 0 ) { 
							$registros.= '<br><i class="fa-regular fa-eye" style="color: #0064B2;"></i> Subido a Base Externa';  
							if ( $sc_sumarios_alta != "" ) { $registros.= ' desde: '.$sc_sumarios_alta; }
						}else{
							$registros.= '<br><i class="fa-solid fa-eye-slash" style="color: #B24C00;"></i> Sin Subir a Base Externa';
						}
					$registros.= '</div>';
				$registros.= '</div>';	
			$registros.= '</div>';				
		} // $accion == "soloSumarios"
			
	
/////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////

// listarVoces	
		// Campo para $accion = buscarVoces
		$v = "";		
		if(isset($re->fields['vozTesauro'])){$v = $re->fields['vozTesauro']; }
		
		if ( $accion == "listarVoces") {
			$registros.= '<a class="vozT" title="'.$v.'" href="javascript:void(0)" ';
			$registros.= 'onclick="selTesauro(\''.$v.'\')">'.$v.'</a>';
		}
		
/////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////		
		

			
		
		
		
		$re->MoveNext();		
	} // while

			
//	buscarVocesAsociadas	
	if ( $accion == "buscarVocesAsociadas" ){
		$V = $Vo = array();
		$A = array(); // voces asociadas		
		$Aux = explode("-", $all_voz);
		$long = count($Aux);
		for ( $i = 0; $i < $long; $i++ ) {
			$v = trim($Aux[$i]);
			if ( $v != "" ) {
				//Comprueba si $v solo contiene letras, espacios y caracteres acentuados.
				if (preg_match('/^[A-Za-zÁÉÍÓÚÑáéíóúñ ]+$/u', $v)){
					 //Si $v contiene números o símbolos, la condición fallará y no ejecutará el siguiente bloque.
					if ( !in_array($v, $A) ) { array_push($V,$v); }
				}
				
				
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
	} // if ( $accion == "buscarVocesAsociadas" ) { }
	
/*	
// soloSumarios
		
	if ( $accion == "soloSumarios" ) {
		
		// Sucesores 
		$sq03 = "SELECT YEAR(f.fecha) AS sucede_aaaa, f.actor AS sucede_actor, 
		f.libro AS sucede_libro, f.fojas AS sucede_fojas, f.fallo AS sucede_fallo  
		FROM sc_fallos AS f 
		LEFT JOIN sc_sumarios AS s ON f.fallo = s.fallo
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

/*
function citados($Vector){
	$citados = '';
	// Eliminar los valores duplicados
	$Vector = array_unique($Vector); 
	sort($Vector);	
	
	for ( $iaux = 0; $iaux < count($Vector); $iaux++ ){
		$Vaux = explode("_",$Vector[$iaux]);
		$citados.= '<a href="javascript:void(0)" class="button is-info" ';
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
	
}*/
?>