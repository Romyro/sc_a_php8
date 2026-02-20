<?php
header('Content-Type: text/html; charset=UTF-8');


function armarFiltro($db,$re,$ca,$filtroCampo) {
	
	$idSelect = "filtro".ucfirst($filtroCampo);
	
	$saleFiltro = '<select id="'.$idSelect.'">';
	if ( $ca == 0 || $ca > 1 ) {
		$saleFiltro.= '<option value="" selected="selected">';
		$saleFiltro.= ucfirst($filtroCampo);
		$saleFiltro.= '</option>';
	}
		
	while (!$re->EOF) {		
		$opcion =  $op = "";
		//if(isset($re->fields["competencia"])){$opcion = $re->fields["competencia"]; } 
		//if(isset($re->fields["tipo"])){$opcion = $re->fields["tipo"]; } 	
		if(isset($re->fields['fecha'])){$opcion = date("d/m/Y",strtotime($re->fields['fecha'])); }
		if(isset($re->fields["expediente"])){$opcion = $re->fields["expediente"]; } 	
		 
		switch($opcion) {
			case "S1": $op = "Sala Primera"; break;
			case "S2": $op = "Sala Segunda"; break;
			case "ORI": $op = "Originaria"; break;
			case "REC": $op = "Recursiva"; break;
			case "A": $op = "Auto"; break;
			case "S": $op = "Sentencia"; break;
			case "CP": $op = "En Pleno"; break;
			case "P": $op = "Plenario"; break;
			default: $op = $opcion; break;
		} // switch
		
		$saleFiltro.= '<option value="'.$opcion.'">'.$op.'</option> ';
		
		
		$re->MoveNext();		
	} // while
	
	
	$saleFiltro.= '</select>';
	return $saleFiltro;
	
}



function registros($db,$re,$ca,$accion){
	
	$registros = "";	
	$registrosAntes = "";
	
	if ( $accion == "antesNumero" ) {}
	
	if ( $accion == "yearListar" ) { }
	
	if ( $accion == "verF" ) {}
	
	if ( $accion == "verS" ) { $registros = '<div class="caja">'; }
	
	if ( $accion == "editaF" ){}
	/*if ( $accion == "editaS" ){}
	
	*/
	while (!$re->EOF) {		
		
		// corte_fallos
		$fallo = $relacionados = $fecha = $expediente = $actor = "";
		$magistrados = $web = "";	
		
		if(isset($re->fields["fallo"])){$fallo = $re->fields["fallo"]; }  
		
		if(isset($re->fields["relacionados"])){$relacionados = $re->fields["relacionados"]; }	
		if(isset($re->fields['fecha'])){$fecha = date("d/m/Y",strtotime($re->fields['fecha'])); }
		if(isset($re->fields["expediente"])){$expediente = $re->fields["expediente"]; } 
		if(isset($re->fields["actor"])){$actor = $re->fields["actor"]; } 
		if(isset($re->fields["magistrados"])){$magistrados = $re->fields["magistrados"]; } 	
		if(isset($re->fields["web"])){$web = $re->fields["web"]; } 
		
		// corte_sumarios 
		$sumario = $materia = $voces = $texto = "";
		$voto = $adhiereV = $disidente = $adhiereD = $minoria = $adhiereM = "";
		$ampliatorio = $adhiereA = $otrovoto = $adhiereO = "";
		$altaS = "";
		
		if(isset($re->fields["sumario"])){$sumario = $re->fields["sumario"]; } 
		if(isset($re->fields["materia"])){$materia = $re->fields["materia"]; } 
		if(isset($re->fields["voces"])){$voces = $re->fields["voces"]; } 
		if(isset($re->fields["texto"])){$texto = $re->fields["texto"]; } 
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
		
		if(isset($re->fields["altaS"])){$altaS = date("d/m/Y",strtotime($re->fields['altaS'])); }
		
		$cS = "";
		if(isset($re->fields["cS"])){$cS = $re->fields["cS"]; } 
/*
		$cS_subidos = $cS_diferencia = "";
		
		if(isset($re->fields["cS_subidos"])){$cS_subidos = $re->fields["cS_subidos"]; }  
		if(isset($re->fields["cS_diferencia"])){$cS_diferencia = $re->fields["cS_diferencia"]; } 
*/		
		
		
		// Magistrados Fix
		if ( $magistrados != "" ){
			$magistrados = str_replace("-", " - ", $magistrados);
			$magistrados = str_replace("  ", " ", $magistrados);			
		}
		
		
				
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
		
		

		
		
		/*
		$enlace = $idem = "";
		$texto_sin_enlace = $enlace_completo = "";
		$texto_enlace = "";	
		
		if ( $mantieneF != "") {
			
			// Extraer el texto sin el enlace
			$patron_texto_sin_enlace = '/^(.*?)<a[^>]*class="menlace"[^>]*>.*?<\/a>/s';
			if (preg_match($patron_texto_sin_enlace, $texto, $coincidencias_texto)) {
				$texto_sin_enlace = $coincidencias_texto[1]; // Obtener el texto sin el enlace		
				//echo "texto sin enlace: ".$texto_sin_enlace."<br>";		
			} 
			
			// Extraer el enlace completo
			$patron_enlace_completo = '/<a[^>]*class="menlace"[^>]*>.*?<\/a>/s';
			if (preg_match($patron_enlace_completo, $texto, $coincidencias_enlace)) {
				$enlace_completo = $coincidencias_enlace[0]; // Obtener el enlace completo
				//echo "Enlace completo: $enlace_completo<br>";
			}			
			
			// Extraer texto del enlace
			$patron_texto_enlace = '/>(.*?)<\/a>/s';
			if (preg_match($patron_texto_enlace, $enlace_completo, $coincidencias_texto_enlace)) {
				$texto_enlace = $coincidencias_texto_enlace[1]; // Obtener el texto del enlace
				// echo "Texto del enlace: $texto_enlace<br>";
			}
			
			$sq01 = "SELECT f.actor, f.fecha, f.tipo, f.libro, f.fojas 
					 FROM sc_fallos AS f 
					 WHERE fallo LIKE '".$mantieneF."' ";
			$re01 = $db->Execute($sq01) or die("Error en: $sq01. " . $db->ErrorMsg());	
			$ca01 = $re01->RecordCount();
			if ( $ca01 == 1 ){
				$scActor = $scFecha = $scLibro = $scFojas = "";
				if(isset($re01->fields["actor"])){$scActor = $re01->fields["actor"]; }	
				if(isset($re01->fields['fecha'])){$scFecha = date("d/m/Y",strtotime($re01->fields['fecha'])); }
				if(isset($re01->fields["libro"])){$scLibro = $re01->fields["libro"]; }
				if(isset($re01->fields["fojas"])){$scFojas = $re01->fields["fojas"]; }
				
				if ( $scLibro != "" && $scLibro != "S000" && $scLibro != "A000" && $scFojas != "" && $scFojas != "000" ) {
					$idem = 'L'.substr(trim($scLibro),0,1).' '.substr(trim($scLibro),1,4).'-'.$scFojas;
				} else {
					$A = explode(" ",$scActor);
					$idem = ucwords(strtolower($A[0]))."..., ".$scFecha; 
				}
				//echo "idem: ".$idem."<br>";
				//echo "texto_enlace: ".$texto_enlace."<br>"; //exit;
				if ( strtolower($texto_enlace) != strtolower($idem) ){
					echo "entro";
						// Modificar el texto del enlace
    					$patron = '/>' . preg_quote($texto_enlace) . '</'; // Construir la expresión regular
    					$reemplazo = '>' . $idem . '<'; // Construir la cadena de reemplazo    
    					$enlace =  preg_replace($patron, $reemplazo, $enlace_completo);
						    
				} else { $enlace = $enlace_completo; }
			}
			$texto = $texto_sin_enlace;
		}
		
		*/
		
		//echo "texto sin enlace: ".$texto."<br>" ;
		//echo "enlace: ". $enlace; 
		//exit;
		////////////////////////////////////////////////////////////////////////////////////////////////
		
		/*
		// Competencia
		$comp = ""; 
		switch($competencia) {
			case "S1": $comp = "Sala Primera"; break;
			case "S2": $comp = "Sala Segunda"; break;
			case "ORI": $comp = "Originaria"; break;
			case "EXT": $comp = "Extraordinaria"; break;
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
			$ubi = 'L'.substr(trim($libro),0,1).' '.substr(trim($libro),1,4).'-'.$fojas;
		}
		
		*/
		
//		
// $accion == "antesNumero"	|| $accion == "antesFecha" 	
//		
		if ( $accion == "antesNumero" || $accion == "antesFecha" ) { 
			
			if ( $ca == 1 ) {
				$registros.= $fallo."@@".$fecha."@@".$actor;
			} else { 
				//$registrosAntes.= '<a href="#" onclick="verFS(\''.$fallo.'\',\'\',\'verFS\')">';
				//$registrosAntes.= $fecha." - ".$expediente.' - '.$actor.'</a>'; 
				
				$registrosAntes.= '<div class="row" onclick="verFS(\''.$fallo.'\',\'\',\'verFS\')">';
					$registrosAntes.= '<div class="c10 cen">'.$fecha.'</div>';
					$registrosAntes.= '<div class="c12">'.$expediente.'</div>';
					$registrosAntes.= '<div class="c78">'.$actor.'</div>';
				$registrosAntes.= '</div>';
				
			}
		}	
		
//		
// $accion == "yearListar"		
//
		if ( $accion == "yearListar" ) { 		
			$registros.= '<tr onclick="verFS(\''.$fallo.'\',\''.$sumario.'\',\'verFS\')">';
				$registros.= '<td class="t_fecha">'.$fecha.'</td>';
				$registros.= '<td class="t_expte">'.$expediente.'</td>';
				//$registros.= '<td class="t_car" title="'.$actor.'">'.substr(trim($actor),0,110).'...</td>';
				$registros.= '<td class="t_car" title="'.$actor.'">'.trim($actor).'</td>';
				$registros.= '<td class="t_num">'.$cS.'</td>';	
			$registros.= '</tr>';
		} //  $accion == "yearListar"

	
//
// $accion == "verF"		
//
		if ( $accion == "verF" ) { 
			$registros = '<div class="caja">';
				$registros.= '<div id="esMenuF" class="topnav">';
					
					$registros.= '<div class="topnav-right">';
						$registros.= '<a href="javascript:void(0)" onClick="editaF(\''.$fallo.'\')">Modificar Fallo</a>';
						$registros.= '<a href="javascript:void(0)" onClick="eliminaF(\''.$fallo.'\')">Eliminar Fallo</a>';					
						$registros.= '<a href="javascript:void(0)" onClick="resetear()">Cancelar</a>';
					$registros.= '</div>';
				$registros.= '</div>';
				
				/*
				$registros.= '<div class="row">';
					$registros.= '<div class="c10"></div>';
					$registros.= '<div class="c90"></div>';
				$registros.= '</div>';				
				*/
				$registros.= '<div class="row">';
					//$registros.= '<div class="c12 datoF">'.$expediente.'</div>';
					//$registros.= '<div class="c88 datoF">'.$actor.'</div>';
					$registros.= '<div class="c100 datoF">'.$expediente.'&nbsp;&nbsp;&nbsp;&nbsp;'.$actor.'</div>';
				$registros.= '</div>';
								
				$registros.= '<div class="row">';
					//$registros.= '<div class="c10 datoF"><span class="eti">Fecha</span></div>';
					//$registros.= '<div class="c90 datoF">'.$fecha.'</div>';
					$registros.= '<div class="c100 datoF"><span class="eti">Fecha</span>'.$fecha.'</div>';
				$registros.= '</div>';	
				
				$registros.= '<div class="row">';
					//$registros.= '<div class="c12 datoF"><span class="eti">Jueces</span></div>';
					//$registros.= '<div id="firmantesF" class="c88 datoF">'.ucwords(mb_strtolower($magistrados)).'</div>';
					$registros.= '<div class="c100 datoF"><span class="eti">Jueces</span><span id="firmantesF">'.ucwords(mb_strtolower($magistrados)).'</span></div>';					
				$registros.= '</div>';	
								
				$registros.= '<div class="row">';
					$registros.= '<div class="c20 datoF">';
						$registros.= '<span class="eti">Fallo&nbsp;</span>&nbsp;';
						$registros.= '<span class="eti" id="fallo">'.$fallo.'</span>';						
					$registros.= '</div>';
					
					$registros.= '<div class="c80 datoF der">';				
						if ( $web != "" ) { $registros.= '<a class="la_web" target="_blank" href="'.$web.'">Fallo</a>'; }
						else { $registros.= '<span class="alerta">Cargar Web del Fallo</span>'; }					
					$registros.= '</div>';
				$registros.= '</div>';	
				
				
			$registros.= '</div>';
		} // $accion == "verF"
		
//
// $accion == "verS"
//

		if ( $accion == "verS" ) {
			
			$registros.= '<div class="fichaS">';
				$registros.= '<div class="row"><div class="c100 materia"><span class="eti">Materia: </span> <b>'.$materia.'</b></div></div>';
				$registros.= '<div class="row"><div class="c100 linea"><b>'.$voces.'</b></div></div>';
				$registros.= '<div class="row"><div class="c100 linea">'.$texto.'</div></div>';
				
				if ( $votacion != "" ) { 
					$registros.= '<div class="row"><div class="c100 linea"><i>'.$votacion.'</i></div></div>';					
				}
				
				$registros.= '<div class="row"><div class="c100 linea"><span class="eti">Sumario: '.$sumario.'</span></div></div>';			
				$registros.= '<div class="topnav"><div class="topnav-right">';
					$registros.= '<a href="javascript:void(0)" onClick="editaS(\''.$sumario.'\')">Modificar</a>';
					$registros.= '<a href="javascript:void(0)" onClick="eliminaS(\''.$fallo.'\',\''.$sumario.'\')">Eliminar</a>';									
				$registros.= '</div></div>';				
			$registros.= '</div>'; //echo $registros; exit;
		} // $accion == "verS"
		
		
		if ( $accion == "editaF" ) {
			$registros.= $expediente."@@";
			$registros.= $fecha."@@";
			$registros.= $actor."@@";
			$registros.= $magistrados."@@";
			$registros.= $web."@@";
			$registros.= $fallo."@@";				
		} // $accion == "editaF"
		
		
		if ( $accion == "editaS" ){
			
			$registros = $materia."@@"; // 1
			$registros.= $voces."@@"; // 2
			$registros.= str_replace("'", '"', $texto)."@@"; // 3
			$registros.= $voto."@@"; // 4
			$registros.= ucwords(strtolower($adhiereV))."@@"; // 5
			$registros.= ucwords(strtolower($disidente))."@@"; // 6 
			$registros.= ucwords(strtolower($adhiereD))."@@"; // 7
			$registros.= ucwords(strtolower($ampliatorio))."@@"; // 8
			$registros.= ucwords(strtolower($adhiereA))."@@"; // 9
			$registros.= ucwords(strtolower($otrovoto))."@@"; // 10
			$registros.= ucwords(strtolower($adhiereO))."@@"; // 11
			$registros.= $sumario."@@"; // 12 
			
			
		} // $accion == "editaS"
		
		
		
		$re->MoveNext();		
	} // while
	
	if ( $accion == "antesNumero" || $accion == "antesFecha" ) { 
		if ( $ca == 1 ) { $registros."@@".$registrosAntes; }
		if ( $ca > 1 ) { 
			$registros = $fallo."@@".$fecha."@@".$actor."@@"; 
			$registros.= '<div class="row"><div class="c100"><b>Resoluciones Cargadas Previamente</b></div></div>'.$registrosAntes;
		}
	}
	
	
	if ( $accion == "verF" ) {
		$registros.= '<div id="bNeoS"class="topnav"><div class="topnav-right">';
		$registros.= '<a href="javascript:void(0)" onClick="neoS(\''.$fallo.'\')">Nuevo Sumario</a>';
		$registros.= '</div></div>';	
	}
	
	if ( $accion == "verS" ) { $registros.= '</div>'; }
	return $registros;	
}

?>