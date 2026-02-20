<?php
header('Content-Type: text/html; charset=UTF-8');

function registros($db,$re,$ca,$accion){
	
	//$nivel =  $_SESSION['SC[nivel]'];
	//$sc_usuario = $_SESSION['SC[usuario]'];
	//echo $nivel; 
	//echo "<br>".$sc_usuario; exit;
	
	//$nivel = 99;
	$registros = "";
	
	if ( $accion == "historialF" ) {}
	if ( $accion == "historico_abm_F" ) {}
	if ( $accion == "movimientosF" ){}
	
	/*
	if ( $accion == "verS" ) {
		$sum_si_subido = $sum_no_subido = 0;			
	}
	if ( $accion == "listar_causas" ){}
		
	if ( $accion == "antesE" ) { 		
		$lista_antes = "";
	}
	
	if ( $accion == "editaF" ){
		$availableJuez = array("ADARO","DAY","GARAY CUELI","GOMEZ","LLATSER","PALERMO","VALERIO");
	}
	
	if ( $accion == "editaS" ){}
	*/
	
	while (!$re->EOF) {		
		
		// cor_fallos_abm2
		$id_abm_f = $tarea = $cor_fallos_abm2_alta = "";
		if ( isset($re->fields['id_abm_f']) ){ $id_abm_f = $re->fields['id_abm_f']; }
		if ( isset($re->fields['tarea']) ){ $tarea = $re->fields['tarea']; }
		if ( isset($re->fields['cor_fallos_abm2_alta']) ){
			if (!empty($re->fields['cor_fallos_abm2_alta']) && $re->fields['cor_fallos_abm2_alta'] !== "0000-00-00 00:00:00" && strtotime($re->fields['cor_fallos_abm2_alta']) !== false ){
				$cor_fallos_abm2_alta = date("d/m/Y h:m",strtotime($re->fields['cor_fallos_abm2_alta'])); 
			}			
		}
		
		// sc_fallos
		$sc_fallos_alta = "";
		if ( isset($re->fields['sc_fallos_alta']) ){
			if (!empty($re->fields['sc_fallos_alta']) && $re->fields['sc_fallos_alta'] !== "0000-00-00 00:00:00" && strtotime($re->fields['sc_fallos_alta']) !== false ){
				$sc_fallos_alta = date("d/m/Y",strtotime($re->fields['sc_fallos_alta'])); 
			}			
		}
		
		// sc_sumarios
		$sc_sumarios_alta = "";
		if ( isset($re->fields['sc_sumarios_alta']) ){
			if (!empty($re->fields['sc_sumarios_alta']) && $re->fields['sc_sumarios_alta'] !== "0000-00-00 00:00:00" && strtotime($re->fields['sc_sumarios_alta']) !== false ){
				$sc_sumarios_alta = date("d/m/Y",strtotime($re->fields['sc_sumarios_alta'])); 
			}			
		}
				
		// cor_fallos
		$fallo = $falloensc = $relacionados = $fecha = $expediente = $actor = "";
		$magistrados = $competencia = $tipo = $libro = $fojas = $web = "";	
		$usuarioF = "-";
		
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
		if(isset($re->fields["usuarioF"]) && $re->fields["usuarioF"] != ""){$usuarioF = $re->fields["usuarioF"]; } 
		
		// cor_sumarios 
		$sumario = $materia = $voces = $texto = $sumensc = $estado = "";
		$idem = $idem_fecha = $mantieneF = $mantieneS = "";
		$voto = $adhiereV = $disidente = $adhiereD = $minoria = $adhiereM = "";
		$ampliatorio = $adhiereA = $otrovoto = $adhiereO = "";		
		$usuarioS = "";
		
		if(isset($re->fields["sumario"])){$sumario = $re->fields["sumario"]; } 
		if(isset($re->fields["materia"])){$materia = $re->fields["materia"]; } 
		if(isset($re->fields["voces"])){$voces = $re->fields["voces"]; } 
		if(isset($re->fields["texto"])){$texto = $re->fields["texto"]; } 
		if(isset($re->fields["sumensc"])){$sumensc = $re->fields["sumensc"]; } 		
		if(isset($re->fields["estado"])){$estado = $re->fields["estado"]; } 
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
		//if(isset($re->fields["sumarioS"])){$sumarioS = $re->fields["sumarioS"]; } 
		if(isset($re->fields["usuarioS"])){$usuarioS = $re->fields["usuarioS"]; } 
		
		//if(isset($re->fields["altaS"])){$altaS = date("d/m/Y",strtotime($re->fields['altaS'])); }

		$cS = $cS_subidos = $cS_diferencia = "";
		if(isset($re->fields["cS"])){$cS = $re->fields["cS"]; } 
		if(isset($re->fields["cS_subidos"])){$cS_subidos = $re->fields["cS_subidos"]; }  
		if(isset($re->fields["cS_diferencia"])){$cS_diferencia = $re->fields["cS_diferencia"]; } 
						
		// Magistrados Fix
		if ( $magistrados != "" ){
			$magistrados = str_replace("-", " - ", $magistrados);
			$magistrados = str_replace("  ", " ", $magistrados);	
   			$magistrados = quitarAcentos(utf8_encode($magistrados));
   			//echo $magistrados; exit;
		}
				
		// Idem
		$enlace_idem = '';
		if ( $idem != '' && $idem_fecha != '' && $idem_fecha !== '0000-00-00' && $mantieneF != '' ){
						
			$enlace_idem = ' <a class="menlace" target="_blank" href="';		
			$enlace_idem.= 'https://wwwjuri.jus.mendoza.gov.ar/jur/sumfal/sf.php?fallo=';
			$enlace_idem.= base64_encode($mantieneF);
			if ( $mantieneS > 0 ){ $enlace_idem.= '&sumario='.base64_encode($mantieneS); }
			$enlace_idem.= '&tabla='.base64_encode("sc").'">'.$idem.'</a>';				
		}	
				
		// Competencia
		$comp = ""; 
		switch($competencia) {
			case "S1": $comp = "Sala Primera"; break;
			case "S2": $comp = "Sala Segunda"; break;
			case "ORI": $comp = "Originaria"; break;
			case "EXT": $comp = "Extraordinaria"; break;
		} // switch
				
		// Tipo de Resolucion
		$tipoR = $tipo_re = "";
		switch($tipo){
			case "A": 
				$tipoR = '<span title="Auto">'.$tipo.'</span>'; 
				$tipo_re = 'Auto';
				break;
			case "S": 
				$tipoR = '<span title="Sentencia">'.$tipo.'</span>'; 
				$tipo_re = 'Sentencia';				
				break;
			case "CP": 
				$tipoR = '<span title="En Pleno">'.$tipo.'</span>'; 
				$tipo_re = 'Corte en Pleno';
				break;
			case "P": 
				$tipoR = '<span title="Plenario">'.$tipo.'</span>'; 				
				$tipo_re = 'Plenario';
				break;
		}
		
		//	Ubicación	
		$ubi = "";
		//echo $libro." - ".$fojas; exit;
		if( $libro != "" && $fojas != "" ){ 
			$ubi = 'L'.substr(trim($libro),0,1).' '.substr(trim($libro),1,4).'-'.$fojas;
		}

//		
// $accion == "movimientosF"		
//			
		if ( $accion == "movimientosF" ){			
			$registros.= '<button onclick="historico_abm_F(\''.$id_abm_f.'\')">';
				$registros.= $tarea." ".$cor_fallos_abm2_alta;
			$registros.= '</button>';	
		} // $accion == "movimientosF"

		


//
// $accion == "historialF"		
//
		if ( $accion == "historialF" ) { 
		
			//$registros.= '<i class="fa-solid fa-xmark cerrarIcono" onClick="resetear()"></i>';
			$registros.= '<div class="case-card">';
				
				$expediente_invalido = false;
				if ( !is_int($expediente) ) {
					$regex = "/^13-\d{8}-\d(\/\d{1,2})?$/";
					if (!preg_match($regex, $expediente)) { 
						$expediente_invalido = true; 
					} 
				}
				$registros.= '<h2>';
					if ( $expediente_invalido == true ) { $registros.= '<span class="rojo">'.$expediente.'</span>'; }
					else { $registros.= $expediente; }
				$registros.= '</h2>';
				
				$registros.= '<h3>'.$actor.'</h3>';					
				$registros.= '<div class="info-grid">';
					$registros.= '<div class="grilla"><span class="eti_izq">Fecha:</span>'.$fecha.'</div>';
					$registros.= '<div class="grilla"><span class="eti_der">Competencia:</span>'.$comp.'</div>';
					$registros.= '<div class="grilla"><span class="eti_izq">Tipo:</span>'.$tipo_re.'</div>';
					$registros.= '<div class="grilla"><span class="eti_der">Ubicaci&oacute;n:</span>'.$ubi.'</div>';	
					$registros.= '<div class="grilla"><span class="eti_izq">Jueces:</span><span id="firmantesF">'.ucwords(mb_strtolower($magistrados)).'</span></div>';	
				
					$registros.= '<div class="grilla">';
						if ( $web != "" && filter_var($web, FILTER_VALIDATE_URL) !== false ) {
							$registros.= '<span class="eti_der">Enlace:</span>';							
							$registros.= $web; 							
						} else { 
							$registros.= '<span class="alerta">Cargar Web </span>'; 							
						}					
					$registros.= '</div>';
					
					
					$registros.= '<div class="grilla"><span class="eti_izq">Fallo:</span> <span id="fallo">'.$fallo.'</span></div>';	
					$registros.= '<div class="grilla">';
						$registros.= '<a href="#" class="historialF"></a>';					
						if ( $falloensc > 0 ){ 
							$registros.= '<span class="subido">';	
								$registros.= 'Subido a Base Externa'; 
								if ( $sc_fallos_alta != "" ) { $registros.= ": ".$sc_fallos_alta; }
							$registros.= '</span>';						
						}
						else { $registros.= ''; }
					$registros.= '</div>';
							
				$registros.= '</div>'; //  class="info-grid"				
				/*
				$registros.= '<div class="actions">';
					if ( $falloensc == 0 || $falloensc == "" || $falloensc < 1 ) {							
						$registros.= '<button onClick="editaF(\''.$fallo.'\')"><i class="fa-solid fa-file-pen"></i> Modificar Fallo</button>';
						$registros.= '<button onClick="eliminaF(\''.$fallo.'\')"><i class="fa-solid fa-trash-can"></i> Eliminar Fallo</button>';							
					}					
				$registros.= '</div>'; // class="actions"
				*/
			$registros.= '</div>'; //class="case-card"			

		} // $accion == "historialF"

//
// $accion == "historico_abm_F"
//
		if ( $accion == "historico_abm_F" ) { 
		
			
			$registros.= '<div class="case-card">';
				$registros.= '<h2>'.$expediente.'</h2>';				
				$registros.= '<h3>'.$actor.'</h3>';					
				$registros.= '<div class="info-grid">';
					$registros.= '<div class="grilla"><span class="eti_izq">Fecha:</span>'.$fecha.'</div>';
					$registros.= '<div class="grilla"><span class="eti_der">Competencia:</span>'.$comp.'</div>';
					$registros.= '<div class="grilla"><span class="eti_izq">Tipo:</span>'.$tipo_re.'</div>';
					$registros.= '<div class="grilla"><span class="eti_der">Ubicaci&oacute;n:</span>'.$ubi.'</div>';	
					$registros.= '<div class="grilla"><span class="eti_izq">Jueces:</span><span id="firmantesF">'.ucwords(mb_strtolower($magistrados)).'</span></div>';	
				
					$registros.= '<div class="grilla">';
						$registros.= '<span class="eti_der">Enlace:</span>'.$web; 
					$registros.= '</div>';
							
				$registros.= '</div>'; //  class="info-grid"				
				
			$registros.= '</div>'; //class="case-card"			

		} // $accion == "historico_abm_F"
		
//
// $accion == "verS"
//
		
/*		
		if ( $accion == "verS" ) {
			$clase_estado_subido = 'fichaS';
			if ($sumensc > 0 ) {
				$clase_estado_subido = ' si_subido';
				$sum_si_subido++;
			} else { 
				$clase_estado_subido = ' no_subido';
				$sum_no_subido++;
			}
			
			$registros.= '<div id="'.$fallo.'_'.$sumario.'" class="fichaS '.$clase_estado_subido.'">';
				$registros.= '<h3 class="materia">'.$materia.'<h3>';
				$registros.= '<h3>'.$voces.'</h3>';
				$registros.= '<p>'.$texto;
					if ( $enlace_idem != "" ){ $registros.= ' <span class="menlace">Idem: </span>'.$enlace_idem; }
				$registros.= '</p>';
				if ( $voto != "" || $disidente != "" || $ampliatorio != "" || $otrovoto != "" ) {
					$registros.= '<p>';
					
					if ( $voto != "" ){
						$registros.= 'Voto';
						if ( $minoria != "" ){ $registros.= ' en minor&iacute;a'; }
						$registros.= ': '.$voto;
						if ( $adhiereV != "" ) {$registros.= ' - Adhiere: '.$adhiereV; }
					}
					if ( $disidente != "" ) {
						$registros.= 'Disidente: '.$disidente;
						if ( $adhiereD != "" ) {$registros.= ' - Adhiere: '.$adhiereD; }
					}
					if ( $ampliatorio != "" ) {
						$registros.= 'Voto ampliatorio: '.$ampliatorio;
						if ( $adhiereA != "" ) {$registros.= ' - Adhiere: '.$adhiereA; }
					}
					if ( $otrovoto != "" ) {
						$registros.= 'Voto: '.$otrovoto;
						if ( $adhiereO != "" ) {$registros.= ' - Adhiere: '.$adhiereO; }
					}			
					
					$registros.= '</p>';
				}
				$registros.= '<p>Sumario: '.$sumario.'</p>';
			
								
				$registros.= '<div class="actions">';
					$registros.= '<div class="left-section">';
						if ( $sumensc == "" || $sumensc == 0 ){
							if ( isset($_SESSION['SC[nivel]']) && $_SESSION['SC[nivel]'] > 49 ) { 								
								$registros.= '<button onClick="subirFS(\''.$fallo.'\',\''.$sumario.'\')">';
								$registros.= '<i class="fa-solid fa-file-arrow-up"></i> Subir a Base Externa</button>';								
							} else {
								$registros.= '<button class="disabled">';
									$registros.= 'Subir a Base Externa';									
								$registros.= '</button>';
							}
						}						
					$registros.= '</div>';
					
					$registros.= '<div class="right-buttons">'; 	
						if ( $sumensc == "" || $sumensc == 0 ){
							$registros.= '<button onClick="editaS(\''.$fallo.'\',\''.$sumario.'\')"><i class="fa-solid fa-file-pen"></i> Modificar</button>';
							$registros.= '<button onClick="eliminaS(\''.$fallo.'\',\''.$sumario.'\')"><i class="fa-solid fa-trash-can"></i> Eliminar</button>';
						} else {
							$registros.= '<button class="subido">';
							$registros.= 'Sumario Subido a Base Externa';
							if ( $sc_sumarios_alta != "" ){ $registros.= ': '.$sc_sumarios_alta; }
							$registros.= '</button>'; 
						}
					$registros.= '</div><!--class="right-buttons"-->'; 	
					
					
					
					//if ( isset($_SESSION['SC[nivel]']) && $_SESSION['SC[nivel]'] > 49 ){
//						if ( $sumensc == 0 || $sumensc == "" ) {	
//							$registros.= '<button class="right-aligned" onClick="subirFS(\''.$fallo.'\',\''.$sumario.'\')">Subir a Base Externa</button>';
//						}
//					}
//					$registros.= '<div class="right-buttons">';
//						if ($sumensc > 0 ){
//							$registros.= '<button class="subido">Sumario Subido a Base Externa</button>';
//						} else {
//							$registros.= '<button onClick="editaS(\''.$fallo.'\',\''.$sumario.'\')">Modificar</button>';
//							$registros.= '<button onClick="eliminaS(\''.$fallo.'\',\''.$sumario.'\')">Eliminar</button>';						
//						}
//					$registros.= '</div><!--class="right-buttons"-->'; 
//					
				
				$registros.= '</div><!--class="actions"-->';
				
			$registros.= '</div><!--class="fichaS"-->';
					
		} // $accion == "verS"
*/				

		
		$re->MoveNext();		
	} // while
		
	
	
	if ( $accion == "historialF" ) {
		//return array($registros,$fallo_invalido);	
	}
		
	
	if ( $accion == "verS" ) {
		/*
		$maneja_sumarios = '<div id="maneja_sumarios" class="menu_sumarios">';
			$maneja_sumarios.= '<div class="menu-left">';
				$maneja_sumarios.= '<span class="title">Sumarios:</span>';
				$maneja_sumarios.= '<button id="mostrar_all" onclick="mostrar_fichaS(\'all\')"><i class="fa-solid fa-server"></i>Total: '.$ca.'</button>';
				$maneja_sumarios.= '<button id="mostrar_no_subido" onclick="mostrar_fichaS(\'no_subido\')"><i class="fa-solid fa-calendar-minus"></i>NO Subido/s: '.$sum_no_subido.'</button>';
				$maneja_sumarios.= '<button id="mostrar_si_subido" onclick="mostrar_fichaS(\'si_subido\')" ><i class="fa-solid fa-calendar-check"></i>SI Subido/s: '.$sum_si_subido.'</button>';
			$maneja_sumarios.= '</div>';
			$maneja_sumarios.= '<div class="menu-right">';
				$maneja_sumarios.= '<button onClick="neoS(\''.$fallo.'\')" class="nuevo_sumario"><i class="fa-solid fa-file-lines"></i> Nuevo Sumario</button>';
			$maneja_sumarios.= '</div>';
		$maneja_sumarios.= '</div>'; 
		
		
		$registros_auxiliar = "";
		
		$registros_auxiliar.= $maneja_sumarios;	
		$registros_auxiliar.= '<div class="caja">';					
			$registros_auxiliar.= $registros;
		$registros_auxiliar.= '</div>';

		$registros = $registros_auxiliar;*/
	}
	
	
	return $registros;	
}


function quitarAcentos($cadena) {
   
    $acentos = array(
        'Á' => 'A', 'É' => 'E', 'Í' => 'I', 'Ó' => 'O', 'Ú' => 'U',
        'á' => 'a', 'é' => 'e', 'í' => 'i', 'ó' => 'o', 'ú' => 'u'
    );

    return str_replace(array_keys($acentos), array_values($acentos), $cadena);
}

?>