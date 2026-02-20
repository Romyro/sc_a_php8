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
		if(isset($re->fields["competencia"])){$opcion = $re->fields["competencia"]; } 
		if(isset($re->fields["tipo"])){$opcion = $re->fields["tipo"]; } 	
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
	
	
	if ( $accion == "antesE" ) { 
		if ( $ca > 1 ) { $registros.= '<div class="anterior">'; }
	}
	
	if ( $accion == "antesEF" ) {
		if ( $ca > 1 ) { $registros.= '<div class="anterior">'; }
	}
	
	if ( $accion == "yearListar" ) { }
		
	if ( $accion == "verF" ) {}
	
	if ( $accion == "verS" ) {
		$sum_si_subido = $sum_no_subido = 0;		
	}
	
	if ( $accion == "editaF" ){}
	if ( $accion == "editaS" ){}
	
	
	while (!$re->EOF) {		
		
		// corte_fallos
		$fallo = $falloensc = $relacionados = $fecha = $expediente = $actor = "";
		$magistrados = $competencia = $tipo = $libro = $fojas = $web = "";	
		
		if(isset($re->fields["fallo"])){$fallo = $re->fields["fallo"]; } 
		if(isset($re->fields["falloensc"])){$falloensc = $re->fields["falloensc"]; } 
		if(isset($re->fields["relacionados"])){$relacionados = $re->fields["relacionados"]; }	
		if(isset($re->fields['fecha'])){$fecha = date("d/m/Y",strtotime($re->fields['fecha'])); }
		if(isset($re->fields["expediente"])){$expediente = $re->fields["expediente"]; } 
		if(isset($re->fields["actor"])){$actor = $re->fields["actor"]; } 
		if(isset($re->fields["magistrados"])){$magistrados = $re->fields["magistrados"]; } 		
		if(isset($re->fields["competencia"])){$competencia = $re->fields["competencia"]; } 
		if(isset($re->fields["tipo"])){$tipo = $re->fields["tipo"]; } 
		if(isset($re->fields["libro"])){$libro = $re->fields["libro"]; } 
		if(isset($re->fields["fojas"])){$fojas = $re->fields["fojas"]; } 
		if(isset($re->fields["web"])){$web = $re->fields["web"]; } 
		
		// corte_sumarios 
		$sumario = $materia = $voces = $texto = $sumensc = $estado = "";
		$idem = $idem_fecha = $mantieneF = $mantieneS = "";
		$voto = $adhiereV = $disidente = $adhiereD = $minoria = $adhiereM = "";
		$ampliatorio = $adhiereA = $otrovoto = $adhiereO = "";
		$altaS = "";
		
		if(isset($re->fields["sumario"])){$sumario = $re->fields["sumario"]; } 
		if(isset($re->fields["materia"])){$materia = $re->fields["materia"]; } 
		if(isset($re->fields["voces"])){$voces = $re->fields["voces"]; } 
		if(isset($re->fields["texto"])){$texto = $re->fields["texto"]; } 
		if(isset($re->fields["sumensc"])){$sumensc = $re->fields["sumensc"]; } 		
		if(isset($re->fields["estado"])){$estado = $re->fields["estado"]; }  
		if(isset($re->fields["idem"])){$idem = $re->fields["idem"]; }   
		if(isset($re->fields["idem_fecha"])){$idem_fecha = date("Ymd",strtotime($re->fields['idem_fecha'])); }  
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
		
		if(isset($re->fields["altaS"])){$altaS = date("d/m/Y",strtotime($re->fields['altaS'])); }

		$cS = $cS_subidos = $cS_diferencia = "";
		if(isset($re->fields["cS"])){$cS = $re->fields["cS"]; } 
		if(isset($re->fields["cS_subidos"])){$cS_subidos = $re->fields["cS_subidos"]; }  
		if(isset($re->fields["cS_diferencia"])){$cS_diferencia = $re->fields["cS_diferencia"]; } 
		
		
		
		// Magistrados Fix
		if ( $magistrados != "" ){
			$magistrados = str_replace("-", " - ", $magistrados);
			$magistrados = str_replace("  ", " ", $magistrados);			
		}
		
		
		$enlace_idem = "";
		if ( $mantieneF != "" && $idem != "" ) {
			$enlace_idem = '<a class="menlace" target="_blank" ';
			$enlace_idem.= 'href="sumfal.php?fallo='.base64_encode($mantieneF);
			if ( $mantieneS > 0 ){ $enlace_idem.= '&sumario='.base64_encode($mantieneS); }
			$enlace_idem.= '&tabla='.base64_encode("sc").'">'.$idem.'</a>';
		}
		
		
		
//			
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
					//echo "entro";
						// Modificar el texto del enlace
    					$patron = '/>' . preg_quote($texto_enlace) . '</'; // Construir la expresión regular
    					$reemplazo = '>' . $idem . '<'; // Construir la cadena de reemplazo    
    					$enlace =  preg_replace($patron, $reemplazo, $enlace_completo);
						    
				} else { $enlace = $enlace_completo; }
			}
			$texto = $texto_sin_enlace;
		}
		
		//echo "texto sin enlace: ".$texto."<br>" ;
		//echo "enlace: ". $enlace; 
		//exit;
		////////////////////////////////////////////////////////////////////////////////////////////////
		
		*/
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
		
		
		
//		
// $accion == "antesE"		
//		
		if ( $accion == "antesE" ) { 
			if ( $ca == 1 ) { $registros.= $actor; }
			else { $registros.= '<a href="#">'.$expediente.' - '.$actor.'</a><br>'; }
		}		
//		
// $accion == "antesEF"
//
		if ( $accion == "antesEF" ) { 
			if ( $ca == 1 ) { $registros.= $fallo; }
			else { $registros.= '<a href="#">'.$fecha.' - '.$expediente.' - '.$actor.'</a><br>'; }	
		}
		
		
//		
// $accion == "yearListar"		
//
		if ( $accion == "yearListar" ) { 		
			$registros.= '<tr onclick="verFS(\''.$fallo.'\',\''.$sumario.'\',\'verFS\')">';
			$registros.= '<td class="t_competencia">'.$comp.'</td>';
			$registros.= '<td class="t_tipo">'.$tipoR.'</td>';
			$registros.= '<td class="t_fecha">'.$fecha.'</td>';
			$registros.= '<td class="t_expte">'.$expediente.'</td>';
			$registros.= '<td class="t_car" title="'.$actor.'">'.substr(trim($actor),0,60).'...</td>';
			$registros.= '<td class="t_num">'.$cS.'</td>';
			$registros.= '<td class="t_num">'.$cS_subidos.'</td>';
			$registros.= '<td class="t_num">';	
				if ( $cS_diferencia == 0 ) { $registros.= '<span class="sisubi">'.$cS_diferencia.'</span>'; }
				if ( $cS_diferencia > 0 ) { $registros.= '<span class="nosubi">'.$cS_diferencia.'</span>'; }
			$registros.= '</td>';	
			$registros.= '<td class="t_fecha">'.$altaS.'</td>';			
			$registros.= '</tr>';
		} //  $accion == "yearListar"
	
//
// $accion == "verF"		
//
		if ( $accion == "verF" ) { 
			$registros = '<div class="caja">';
			$registros.= '<div id="esMenuF" class="topnav">';
				$registros.= '<a href="javascript:void(0)" onclick="verFS(\''.$fallo.'\',\'\',\'verFS\')"><i class="fa-solid fa-rotate"></i> Actualizar</a>';
				$registros.= '<div class="topnav-right">';
					if ( $falloensc > 0 ){
						$registros.= '<a href="javascript:void(0)" class="subido">Fallo Subido a Base Externa</a>';
					} else {
						$registros.= '<a href="javascript:void(0)" onClick="editaF(\''.$fallo.'\')">Modificar Fallo</a>';
						$registros.= '<a href="javascript:void(0)" onClick="eliminaF(\''.$fallo.'\')">Eliminar Fallo</a>';
					}
					$registros.= '<a href="javascript:void(0)" onClick="resetear()">Cancelar</a>';
				$registros.= '</div>';
			$registros.= '</div>';
			
						
			$registros.= '<table>';		
				
				$registros.= '<tr>';
					$registros.= '<td class="td_expte">'.$expediente.'</td>';
					$registros.= '<td colspan="5" class="td_car">'.$actor.'</td>';
				$registros.= '</tr>';	
								
				$registros.= '<tr>';
					$registros.= '<td><span class="eti">Fecha</span></td><td>'.$fecha.'</td>';
					$registros.= '<td style="text-align:right"><span class="eti">Ubicaci&oacute;n</span></td><td>'.$ubi.'</td>';
					$registros.= '<td style="text-align:right"><span class="eti">Competencia</span></td><td>'.$comp.'</td>';				
				$registros.= '</tr>';

				$registros.= '<tr>';
					$registros.= '<td><span class="eti">Jueces</span></td>';
					$registros.= '<td id="firmantesF" colspan="5">'.ucwords(mb_strtolower($magistrados)).'</td>';
				$registros.= '</tr>'; 
				
				$registros.= '<tr><td colspan="6"><span class="eti">Fallo: </span><span class="eti" id="fallo">'.$fallo.'</span></td></tr>';	
				$registros.= '<tr>
								<td></td>
								<td></td>
								<td></td>
								<td></td>
								<td></td>
								<td>';
									if ( $web != "" ) { $registros.= '<a class="td_enlace" target="_blank" href="'.$web.'">Fallo</a>'; }
									else { $registros.= '<span class="alerta">Cargar Web del Fallo</span>'; }
				$registros.= '</td></tr>'; 
				
							
			$registros.= '</table>';
			$registros.= '</div>';
		} // $accion == "verF"
		
//
// $accion == "verS"
//

		if ( $accion == "verS" ) {
			
			if ($sumensc > 0 ) {
				$registros.= '<div class="fichaS si_subido">';
				$sum_si_subido++;
			} else { 
				$registros.= '<div class="fichaS no_subido">';
				$sum_no_subido++;
			}
			//$registros.= '<div class="fichaS">';
				$registros.= '<div class="row"><div class="c100 materia"><span class="eti">Materia: </span> <b>'.$materia.'</b></div></div>';
				$registros.= '<div class="row"><div class="c100 linea"><b>'.$voces.'</b></div></div>';
				
				$registros.= '<div class="row"><div class="c100 linea">'.$texto;
				if ( $enlace_idem != "" ) { $registros.= ' <span style="color: #06F">Idem </span>'.$enlace_idem; }
				$registros.= '</div></div>';
				
				$registros.= '<div class="row"><div class="c100 linea"><span class="eti">Sumario: '.$sumario.'</span></div></div>';			
				$registros.= '<div class="topnav"><div class="topnav-right">';
					if ($sumensc > 0 ){
						$registros.= '<a href="javascript:void(0)" class="subido">Sumario subido a Base Externa</a>';
					} else {
						$registros.= '<a href="javascript:void(0)" onClick="editaS(\''.$sumario.'\')">Modificar</a>';
						$registros.= '<a href="javascript:void(0)" onClick="eliminaS(\''.$fallo.'\',\''.$sumario.'\')">Eliminar</a>';
					}
					
				$registros.= '</div></div>';
				
			$registros.= '</div>'; //echo $registros; exit;
		} // $accion == "verS"
		
		
		if ( $accion == "editaF" ) {
			$registros = $competencia."@@";
			$registros.= $tipo."@@";
			$registros.= $expediente."@@";
			$registros.= $fecha."@@";
			$registros.= $actor."@@";
			$registros.= $magistrados."@@";
			$registros.= $libro."@@";
			$registros.= $fojas."@@";
			$registros.= $web."@@";
			$registros.= $fallo."@@";				
		} // $accion == "editaF"
		
		
		if ( $accion == "editaS" ){
			
			$registros = $materia."@@"; // 1
			$registros.= $voces."@@"; // 2
			$registros.= str_replace("'", '"', $texto)."@@"; // 3
			$registros.= $sumensc."@@"; // 4
			$registros.= $estado."@@"; // 5
			$registros.= $mantieneF."@@"; // 6
			$registros.= $mantieneS."@@"; // 7
			$registros.= $voto."@@"; // 8
			$registros.= ucwords(strtolower($adhiereV))."@@"; // 9
			$registros.= ucwords(strtolower($disidente))."@@"; // 10 
			$registros.= ucwords(strtolower($adhiereD))."@@"; // 11
			$registros.= ucwords(strtolower($minoria))."@@"; // 12
			$registros.= ucwords(strtolower($adhiereM))."@@"; // 13
			$registros.= ucwords(strtolower($ampliatorio))."@@"; // 14
			$registros.= ucwords(strtolower($adhiereA))."@@"; // 15
			$registros.= ucwords(strtolower($otrovoto))."@@"; // 16
			$registros.= ucwords(strtolower($adhiereO))."@@"; // 17
			$registros.= $enlace_idem."@@"; // 18
			$registros.= $sumario."@@"; // 19
			$registros.= $idem_fecha."@@"; // 20
			
		} // $accion == "editaS"
		
		
		
		$re->MoveNext();		
	} // while
	
	if ( $accion == "antesE" ) { 
		if ( $ca > 1 ) { $registros.= '</div>'; }
	}
	
	if ( $accion == "antesEF" ) { 
		if ( $ca > 1 ) { $registros.= '</div>'; }
	}
	
	if ( $accion == "verF" ) {
		$registros.= '<div id="bNeoS"class="topnav"><div class="topnav-right">';
		$registros.= '<a href="javascript:void(0)" onClick="neoS(\''.$fallo.'\')">Nuevo Sumario</a>';
		$registros.= '</div></div>';	
	}
	
	if ( $accion == "verS" ) {
		
		$maneja_sumarios = '<div id="maneja_sumarios" class="topnav">';
			$maneja_sumarios.= '<a class="nolink">Sumarios</a>';
			$maneja_sumarios.= '<a id="mostrar_all" href="javascript:void(0)" onclick="mostrar_fichaS(\'all\')" >Total: '.$ca.'</a>';
			$maneja_sumarios.= '<a id="mostrar_si_subido" href="javascript:void(0)" onclick="mostrar_fichaS(\'si_subido\')" >SI Subido: '.$sum_si_subido.'</a>';
			$maneja_sumarios.= '<a id="mostrar_no_subido" href="javascript:void(0)" onclick="mostrar_fichaS(\'no_subido\')">NO Subido: '.$sum_no_subido.'</a>';
		$maneja_sumarios.= '</div>'; 
		
		
		
		$registros_auxiliar = '<div class="caja">';
			$registros_auxiliar.= $maneja_sumarios;			
			$registros_auxiliar.= $registros;
		$registros_auxiliar.= '</div>';
		
		$registros = $registros_auxiliar;
	}
	
	return $registros;	
}

?>