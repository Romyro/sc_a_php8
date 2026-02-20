<?php
header('Content-Type: text/html; charset=UTF-8');

function registros($db,$re,$ca,$accion){
	
	$registros = "";
	
	if ( $accion == "verF" ) {
		$datos_fallos_invalidos = false;
	}

	if ( $accion == "verS_valido" || $accion == "verS_invalido" ) {		
		//$datos_del_sumario_invalidos = false;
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
/*	*/	
	
	while (!$re->EOF) {		
		
		// sc_fallos
		
		/*$sc_fallos_alta = "";
		if ( isset($re->fields['sc_fallos_alta']) ){
			if (!empty($re->fields['sc_fallos_alta']) && $re->fields['sc_fallos_alta'] !== "0000-00-00 00:00:00" && strtotime($re->fields['sc_fallos_alta']) !== false ){
				$sc_fallos_alta = date("d/m/Y",strtotime($re->fields['sc_fallos_alta'])); 
			}			
		}*/
		
		/*$sc_sumarios_alta = "";
		if ( isset($re->fields['sc_sumarios_alta']) ){
			if (!empty($re->fields['sc_sumarios_alta']) && $re->fields['sc_sumarios_alta'] !== "0000-00-00 00:00:00" && strtotime($re->fields['sc_sumarios_alta']) !== false ){
				$sc_sumarios_alta = date("d/m/Y",strtotime($re->fields['sc_sumarios_alta'])); 
			}			
		}*/
		
		// cor_fallos
		$cor_id = $falloensc = "";
		if(isset($re->fields["cor_id"])){$cor_id = $re->fields["cor_id"]; } //echo $cor_id; exit;
		if(isset($re->fields["falloensc"])){$falloensc = $re->fields["falloensc"]; } 
		
		// cor_sumarios		
		$cor_sumario = $sumensc = "";
		$estado = "";
		if(isset($re->fields["cor_sumario"])){$cor_sumario = $re->fields["cor_sumario"]; } 	
		if(isset($re->fields["sumensc"])){$sumensc = $re->fields["sumensc"]; } 		
		//if(isset($re->fields["estado"])){$estado = $re->fields["estado"]; } 
		
		
		// sc_fallos
		$fallo = $fecha = $expediente = $actor = $magistrados = "";
		$instancia = $sala = $competencia = $tipo = $libro = $fojas = $web = $altaF = "";	
				
		if(isset($re->fields["fallo"])){$fallo = $re->fields["fallo"]; } 
		if( isset($re->fields['fecha']) ){ 
			if ( $re->fields['fecha'] === "0000-00-00" ){ $fecha = ""; }
			else{ $fecha = date("d/m/Y",strtotime($re->fields['fecha'])); }
		}
		if(isset($re->fields["expediente"])){$expediente = $re->fields["expediente"]; } 
		if(isset($re->fields["actor"])){$actor = $re->fields["actor"]; } 
		if(isset($re->fields["magistrados"])){$magistrados = $re->fields["magistrados"]; }	
		if(isset($re->fields["instancia"])){$instancia = $re->fields["instancia"]; }  
		if(isset($re->fields["sala"])){$sala = $re->fields["sala"]; }  				
		if(isset($re->fields["competencia"])){$competencia = $re->fields["competencia"]; } 
		if(isset($re->fields["tipo"])){$tipo = $re->fields["tipo"]; } 
		if(isset($re->fields["libro"])){$libro = $re->fields["libro"]; } 
		if(isset($re->fields["fojas"])){$fojas = $re->fields["fojas"]; } 
		if(isset($re->fields["web"])){$web = $re->fields["web"]; } 
		if(isset($re->fields["altaF"])){
			if (!empty($re->fields['altaF']) && $re->fields['altaF'] !== "0000-00-00 00:00:00" && strtotime($re->fields['altaF']) !== false ){
				$altaF = date("d/m/Y",strtotime($re->fields['altaF'])); 
			}		
		} 
		//if(isset($re->fields["usuarioF"]) && $re->fields["usuarioF"] != ""){$usuarioF = $re->fields["usuarioF"]; } 
		
		// sc_sumarios 
		$sumario = $materia = $voces = $texto = "";
		$idem = $idem_fecha = $mantieneF = $mantieneS = "";
		$voto = $adhiereV = $disidente = $adhiereD = $minoria = $adhiereM = "";
		$ampliatorio = $adhiereA = $otrovoto = $adhiereO = "";	
		$altaS = "";	
		//$usuarioS = "";
		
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
		if(isset($re->fields["altaS"])){			
			if (!empty($re->fields['altaS']) && $re->fields['altaS'] !== "0000-00-00 00:00:00" && strtotime($re->fields['altaS']) !== false ){
				$altaS = date("d/m/Y",strtotime($re->fields['altaS'])); 
			}	
		}
		//if(isset($re->fields["sumarioS"])){$sumarioS = $re->fields["sumarioS"]; } 
		//if(isset($re->fields["usuarioS"])){$usuarioS = $re->fields["usuarioS"]; } 
		
		//
		/*
		$cS = $cS_subidos = $cS_diferencia = "";
		if(isset($re->fields["cS"])){$cS = $re->fields["cS"]; } 
		if(isset($re->fields["cS_subidos"])){$cS_subidos = $re->fields["cS_subidos"]; }  
		if(isset($re->fields["cS_diferencia"])){$cS_diferencia = $re->fields["cS_diferencia"]; } 
		*/
		
		// cor_notas
		/*$cN = ""; // cantidad de notas
		if(isset($re->fields["cN"])){$cN = $re->fields["cN"]; }			
		*/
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
// $accion == "listar_causas"		
//	
		
		if ( $accion == "listar_causas" ){			
			$registros.= '<tr onclick="verFS(\''.$fallo.'\',\''.$sumario.'\',\'verFS\')">';
			/*	
			if ( isset($_SESSION['SC[nivel]']) && $_SESSION['SC[nivel]'] > 39 ){	
				$registros.= '<td class="cen" title="usuario: '.$usuarioF.'">'.$usuarioF.'</td>';
			}*/
				$registros.= '<td class="cen">'.$tipoR.'</td>';
				$registros.= '<td class="cen">'.$comp.'</td>';
				$registros.= '<td class="cen">'.$fecha.'</td>';
				$registros.= '<td class="cen">'.$expediente.'</td>';
				$registros.= '<td class="izq" colspan="2">'.trim($actor).'</td>';
				/*
				$registros.= '<td class="cen">'.$cS.'</td>';
				$registros.= '<td class="cen">'.$cS_subidos.'</td>';
				$registros.= '<td class="cen">';	
					if ( $cS_diferencia == 0 ) { $registros.= '<span class="sisubi">'.$cS_diferencia.'</span>'; }
					if ( $cS_diferencia > 0 ) { $registros.= '<span class="nosubi">'.$cS_diferencia.'</span>'; }
				$registros.= '</td>';
				*/
			$registros.= '</tr>';	
		} // $accion == "listar_causas"

		

//		
// $accion == "antesE"		
//		
/*		if ( $accion == "antesE" ) { 		
			if ( $lista_antes == "" ) {
				$lista_antes = $expediente.' - '.$actor;
				$registros.= $actor."@@";
				$registros.= '<div class="antes_causa">'.$lista_antes.'</div>';
			}
			$registros.= '<div class="antes_enlace" onclick="verFS(\''.$fallo.'\',\''.$sumario.'\',\'verFS\')">'.$fecha. ' - '.$comp.' - '.$tipo_re.'</div>';
		}		
*/

//
// $accion == "verF"		
//
	if ( $accion == "verF" ) { 
		// Verificar que los datos estén completos y correctos
		// $datos_fallos_invalidos = false;
		
		// expediente
		list($expediente_invalido,$expediente_formateo) = validarExpte($expediente);
			
		// actor
		$actor_formateo = $actor;
		$actor_invalido = false;
		if ( trim($actor) == "" ) { 
			$actor_invalido = true;
			$actor_formateo = utf8_decode('<span class="rojo">Cargar carátula.</span>'); 
		}		 
			
		// fecha
		list($fecha_invalida,$fecha_formateo) = validarFecha($fecha);
		
		// competencia		
		$competencia_invalida = false;
		if ( trim($comp) == "" ){
			$competencia_invalida = true;
			$competencia_formateo = utf8_decode('<span class="rojo">Cargar competencia.</span>'); 
		} else {
			$competencia_formateo = '<span>'.$comp.'</span>';
		}
		
		// tipo		
		$tipo_invalido = false;
		if ( trim($tipo_re) == "" ){
			$tipo_invalido = true;
			$tipo_formateo = utf8_decode('<span class="rojo">Cargar tipo de resolución.</span>'); 
		} else { $tipo_formateo = '<span>'.$tipo_re.'</span>'; }
		
		// magistrados
		list($magistrados_invalido,$magistrados_formateo) = validarMagistrados(ucwords(mb_strtolower($magistrados)));
		// list($magistrados_invalido,$magistrados_formateo) = validarMagistrados($magistrados);	
		
		// web
		list($web_invalida,$web_formateo) = validarWeb($web);
		 		
		
		if ( $expediente_invalido == true || $actor_invalido == true || $fecha_invalida == true || $competencia_invalida == true || $tipo_invalido == true || $magistrados_invalido == true || $web_invalida == true){
			$datos_fallos_invalidos = true;
		}
						
			
		
		$registros.= '<i class="fa-solid fa-xmark cerrarIcono" onClick="resetear()"></i>';
		$registros.= '<div class="case-card">';	
			$registros.= '<h2>'.$expediente_formateo.'</h2>';
			$registros.= '<h3>'.$actor_formateo.'</h3>';	
			
			$registros.= '<div class="info-grid col_01">';
				$registros.= '<div class="grilla">';
					$registros.= '<span class="eti">Jueces:</span><span id="firmantesF">'.$magistrados_formateo.'</span>';
					$registros.= '</div>';
			$registros.= '</div>';
			
			$registros.= '<div class="info-grid col_03">';				
				$registros.= '<div class="grilla"><span class="eti">Fecha:</span>'.$fecha_formateo.'</div>';
				
				$registros.= '<div class="grilla">';
					$registros.= '<span class="eti">Competencia:</span>'.$competencia_formateo;
				$registros.='</div>';
				
				$registros.= '<div class="grilla">';
					$registros.= '<span class="eti">Tipo:</span>'.$tipo_formateo;
					$registros.= '<span class="eti"> - </span><span class="eti">Ubicaci&oacute;n:</span><span>'.$ubi.'</span>';				
				$registros.= '</div>';
			$registros.= '</div>';
			
			
			$registros.= '<div class="info-grid col_03">';				
				$registros.= '<div class="grilla">';
					$registros.= '<span class="eti">Fallo:</span> <span id="fallo">'.$fallo.'</span>';					
					/*
					if ( $_SESSION['SC[nivel]'] == 100 ) {
						$registros.= '<span class="eti"> - </span>';	
						$registros.= '<span class="pseudoenlace" onclick="historial_fallo(\''.$fallo.'\')"><i class="fa-solid fa-clock"></i> Historial</span>';
					}					
					
					// Notas
					$registros.= '<span class="eti"> - </span>';					
					$registros.= '<span class="pseudoenlace';
					if ( $cN > 0 ){ $registros.= ' resaltado'; }
					$registros.= '" onclick="notas_fallo(\''.$fallo.'\')"><i class="fa-solid fa-file-pen"></i> Notas</span>'; 
					*/
					
					/*
					// Usuario
					$registros.= '<span class="eti"> - </span>';
					$registros.= '<span>';
						if ( $usuarioF !== "-" ){ $registros.= '<i class="fa-solid fa-user"></i> '.$usuarioF; } 
						else{ $registros.= '<i class="fa-solid fa-user-xmark"></i>'; }
					$registros.= '</span>';	
					*/
				$registros.= '</div>';
				
				$registros.= '<div class="grilla">'.$web_formateo.'</div>';	
				
				$registros.= '<div class="grilla">';
					if ( $falloensc > 0 ){
						$registros.= '<span class="resaltado">';
							$registros.= 'Subido a Base Externa'; 
							if ( $altaF != "" ) { $registros.= ": ".$altaF; }
						$registros.= '</span>';						
					}
					else { $registros.= ''; }
				$registros.= '</div>';
				
				
				//	$registros.= '<div class="grilla"><span class="eti_izq">Tipo:</span>'.$tipo_formateo.'</div>';
					
			$registros.= '</div>'; //class="info-grid"
			
			$registros.= '<div class="actions">';
				//if ( $falloensc == 0 || $falloensc == "" || $falloensc < 1 ) {							
					$registros.= '<button onClick="editaF(\''.$fallo.'\',\''.$cor_id.'\')"><i class="fa-solid fa-file-pen"></i> Modificar Fallo</button>';
					$registros.= '<button onClick="eliminaF(\''.$fallo.'\',\''.$cor_id.'\')"><i class="fa-solid fa-trash-can"></i> Eliminar Fallo</button>';							
				//}					
			$registros.= '</div>'; // class="actions"
				
		$registros.= '</div>'; //class="case-card"	
		
	} // $accion == "verF"



		
//
// $accion == "verS_valido"
// $accion == "verS_invalido"
//
		
	
	if ( $sumario > 0 && ($accion == "verS_valido" || $accion == "verS_invalido") ){
		$datos_del_sumario_invalidos = false;
		//echo $accion; exit;
		// materia
		$materia_formateo = $materia;
		$materia_invalido = false;
		if ( trim($materia) == "" ){
			$materia_invalido = true;
			$materia_formateo = '<span class="rojo">Ingresar Materia</span>';
		}
		
		// voces
		$voces_formateo = $voces;
		$voces_invalido = false;
		if ( empty($voces) ){
			$voces_invalido = true;
			$voces_formateo = '<span class="rojo">Ingresar Voces</span>';
		}
		
		// texto
		$texto_formateo = $texto;
		$texto_invalido = false;		
		if ( trim($texto) === "" ){
			$texto_invalido = true;
			$texto_formateo = '<span class="rojo">Ingresar Texto</span>';
		}
				
		if ( $materia_invalido == true || $voces_invalido == true  || $texto_invalido == true ){
			$datos_del_sumario_invalidos = true;
		}
	
		$clase_estado_subido = 'fichaS';
		if ($sumensc > 0 ) {
			$clase_estado_subido = ' si_subido';
			$sum_si_subido++;
		} else { 
			$clase_estado_subido = ' no_subido';
			$sum_no_subido++;
		}
	
		$registros.= '<div id="'.$fallo.'_'.$sumario.'" class="fichaS '.$clase_estado_subido.'">';		
			$registros.= '<h3 class="materia">'.$materia_formateo.'<h3>';
			$registros.= '<h3>'.$voces_formateo.'</h3>';
			$registros.= '<p>'.$texto_formateo;
				if ( $enlace_idem != "" ){ $registros.= ' <span class="menlace">Idem: </span>'.$enlace_idem; }
			$registros.= '</p>';
			if ( $voto != "" || $disidente != "" || $ampliatorio != "" || $otrovoto != "" ) {
				$registros.= '<p>';				
				if ( $voto != "" ){
					$registros.= 'Voto';
					//if ( $minoria != "" ){ $registros.= ' en minor&iacute;a'; }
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
			$registros.= '<p class="sum_usu">';
				$registros.= '<span>Sumario: '.$sumario.'</span>';
				
				if ( $altaS != "" ) {
					$registros.= '<span class="eti"> - Subido: '.$altaS.'</span>';
				}
				
				$registros.= '<span class="eti"> - cor_sumarios.sumario: '.$cor_sumario.'</span>';
				/*
				if ( $usuarioS != "" ) {
					$registros.= ' - <span><i class="fa-solid fa-user"></i> '.$usuarioS.'</span>';
				} else {
					$registros.= ' - <span><i class="fa-solid fa-user-xmark"></i></span> ';
				}
				*/
			$registros.= '</p>';
			
			
			
			if ( isset($_SESSION['SC[usuario]']) ){
				$registros.= botones_maneja_sumario($fallo,$sumario,$cor_sumario,$altaS,$datos_del_sumario_invalidos,$usuarioS="",$accion);
			}
		
		$registros.= '</div><!--class="fichaS"-->';
	
	
	} // $accion == "verS_valido" || $accion == "verS_invalido"
	
	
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
							$registros.= '<button onClick="editaS(\''.$fallo.'\',\''.$sumario.'\',\''.$cor_sumario.'\')"><i class="fa-solid fa-file-pen"></i> Modificar</button>';
							$registros.= '<button onClick="eliminaS(\''.$fallo.'\',\''.$sumario.'\',\''.$cor_sumario.'\')"><i class="fa-solid fa-trash-can"></i> Eliminar</button>';
						}
						 else {
							$registros.= '<button class="subido">';
							$registros.= 'Sumario Subido a Base Externa';
							if ( $sc_sumarios_alta != "" ){ $registros.= ': '.$sc_sumarios_alta; }
							$registros.= '</button>'; 
						}
					$registros.= '</div><!--class="right-buttons"-->'; 	
					
	
				
				$registros.= '</div><!--class="actions"-->';
				
			$registros.= '</div><!--class="fichaS"-->';
					
		} // $accion == "verS"
*/				
//
// $accion == "editaF"
//
		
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
			$registros.= $cor_id."@@";				
		} // $accion == "editaF"
		


	
		if ( $accion == "editaS" ){
			$esIdem_html = '';
			if ($enlace_idem !== "" ){
				$esIdem_html = '<div id="dato_idem">';
					$esIdem_html.= $enlace_idem;
					$esIdem_html.= '<button onclick="noMantieneFS(\''.$mantieneF.'\',\''.$mantieneS.'\')" title="Eliminar Idem"><i class="fa-solid fa-trash-can"></i></button>';
					$esIdem_html.= '<span id="mfallo">'.$mantieneF.'</span> ';
					$esIdem_html.= '<span id="msumario">'.$mantieneS.'</span> ';
			  		$esIdem_html.= '<span id="mfecha">'.date("Ymd",strtotime($idem_fecha)).'</span>';
					$esIdem_html.= '</div>';
			}
			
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
			$registros.= "@@"; // 18
			$registros.= $sumario."@@"; // 19 
			$registros.= $esIdem_html."@@"; // 20
			
		} // $accion == "editaS"
		
		
		
		$re->MoveNext();		
	} // while
		
	
	
	if ( $accion == "verF" ) {
		return array($registros,$datos_fallos_invalidos);
//		return $registros;	
	}
	
	
	if ( $accion == 'verS_valido' || $accion == 'verS_invalido' ){
		$registros = manejar_sumarios($fallo, $ca, $sum_si_subido, $sum_no_subido).$registros;
	}
	
	
	
	
	return $registros;	
}



function botones_maneja_sumario($fa,$su,$cor_sumario,$sc_sumarios_alta,$datos_del_sumario_invalidos,$usuarioS,$accion){
	
	/*$boton_subir = '<button onClick="subirFS(\''.$fa.'\',\''.$su.'\')">';
		$boton_subir.= '<i class="fa-solid fa-file-arrow-up"></i> Subir a Base Externa';
	$boton_subir.= '</button>';	*/
	
	$boton_editar = '<button onClick="editaS(\''.$fa.'\',\''.$su.'\',\''.$cor_sumario.'\')">';
		$boton_editar.= '<i class="fa-solid fa-file-pen"></i> Modificar';
	$boton_editar.= '</button>';
	
	$boton_borrar = '<button onClick="eliminaS(\''.$fa.'\',\''.$su.'\',\''.$cor_sumario.'\')" id="botonelimina'.$su.'">';
		$boton_borrar.= '<i class="fa-solid fa-trash-can"></i> Eliminar';
	$boton_borrar.= '</button>';
	
	
	if ( $accion == "verS_invalido" || $datos_del_sumario_invalidos == true ) {
		$boton_subir = "";
	}
/*		
	if ( $sumensc > 0 ){
		$boton_subir = '';
		
		$boton_editar = '<button class="subido">';
			$boton_editar.= 'Sumario Subido a Base Externa';
			if ( $sc_sumarios_alta != "" ){ $boton_editar.= ': '.$sc_sumarios_alta; }
		$boton_editar.= '</button>'; 
		
		$boton_borrar = '';	
	}
		
	if ( $_SESSION['SC[nivel]'] < 50 ){ $boton_subir = ''; }	
	
	if ( isset($_SESSION['SC[nivel]']) && $_SESSION['SC[nivel]'] < 100 ){
		
		if ( $usuarioS !== "" ){
			
			if ( $usuarioS !== $_SESSION['SC[usuario]'] ){
				$boton_subir = '';
				if ( $sumensc == 0 || $sumensc == "" ) { $boton_editar = ''; }
				$boton_borrar = '';					
			} else {
				if ( $_SESSION['SC[nivel]'] < 50 ){
					$boton_subir = '';
				}
			}
		
		} // ( $usuarioS != "" )		
		
	} //$_SESSION['SC[nivel]'] === 100	
	*/
	
	$botonera = '<div class="actions">';
		$botonera.= '<div class="left-section">';
			//$botonera.= $boton_subir;
		$botonera.= '</div>';
		
		$botonera.= '<div class="right-buttons">';
			$botonera.= $boton_editar;
			$botonera.= $boton_borrar;
		$botonera.= '</div>';	
	$botonera.= '</div><!--class="actions"-->';
	//$botonera.= 'sumensc: '.$sumensc.' usuarioS: '.$usuarioS;
	return $botonera;

}

function manejar_sumarios($fa, $ca, $si_subido, $no_subido){
	
	$maneja_sumarios = '';
	$maneja_sumarios = '<div id="maneja_sumarios" class="menu_sumarios">';
		$maneja_sumarios.= '<div class="menu-left">';
			$maneja_sumarios.= '<span class="title">Sumarios:</span>';
			$maneja_sumarios.= '<button id="mostrar_all" onclick="mostrar_fichaS(\'all\')"><i class="fa-solid fa-server"></i>Total: '.$ca.'</button>';
			
			/*if ( $ca > 0 ){
				$maneja_sumarios.= '<button id="mostrar_no_subido" onclick="mostrar_fichaS(\'no_subido\')"><i class="fa-solid fa-calendar-minus"></i>NO Subido/s: '.$no_subido.'</button>';
				$maneja_sumarios.= '<button id="mostrar_si_subido" onclick="mostrar_fichaS(\'si_subido\')" ><i class="fa-solid fa-calendar-check"></i>SI Subido/s: '.$si_subido.'</button>';				
			}		*/	
		$maneja_sumarios.= '</div><!--class="menu-left"-->';
		
		$maneja_sumarios.= '<div class="menu-right">';
			/*$maneja_sumarios.= '<button onClick="neoS(\''.$fa.'\')" class="nuevo_sumario">';
				$maneja_sumarios.= '<i class="fa-solid fa-file-lines"></i> Nuevo Sumario';
			$maneja_sumarios.= '</button>';*/
		$maneja_sumarios.= '</div><!--class="menu-right"-->';
	$maneja_sumarios.= '</div> <!-- id="maneja_sumarios" -->';
	
	return $maneja_sumarios;
}

function encabezado(){
	
	$encabezado = '<tr>';	
		
	/*if ( isset($_SESSION['SC[nivel]']) && $_SESSION['SC[nivel]'] > 39 ){	
		$encabezado.= '<th class="cen">';
			$encabezado.= '<span class="ordena"><i id="userA" class="fa-regular fa-square-caret-up"></i></span>';
			$encabezado.= '<span><i class="fa-solid fa-user"></i></span>';
			$encabezado.= '<span class="ordena"><i id="userD" class="fa-regular fa-square-caret-down"></i></span>'; 
		$encabezado.= '</th>';		
	}*/
		$encabezado.= '<th class="cen t_tipo">';
			$encabezado.= '<span class="ordena"><i id="tipoA" class="fa-regular fa-square-caret-up"></i></span>'; 
			$encabezado.= '<span>Tipo</span>';
			$encabezado.= '<span class="ordena"><i id="tipoD" class="fa-regular fa-square-caret-down"></i></span>'; 
		$encabezado.= '</th>';
		
		$encabezado.= '<th class="t_competencia cen">';
			$encabezado.= '<span class="ordena"><i id="compA" class="fa-regular fa-square-caret-up"></i></span>'; 
			$encabezado.= '<span title="Competencia">Compete.</span>';
			$encabezado.= '<span class="ordena"><i id="compD" class="fa-regular fa-square-caret-down"></i></span>'; 
		$encabezado.= '</th>';
		
		$encabezado.= '<th class="cen t_fecha">';
			$encabezado.= '<span class="ordena"><i id="fechA" class="fa-regular fa-square-caret-up"></i></span>';
			$encabezado.= '<span>Fecha</span>';
			$encabezado.= '<span class="ordena"><i id="fechD" class="fa-regular fa-square-caret-down"></i></span>'; 
		$encabezado.= ' </th>';
		
		$encabezado.= '<th class="cen t_expte">';
			$encabezado.= '<span class="ordena"><i id="cuijA" class="fa-regular fa-square-caret-up"></i></span>'; 
			$encabezado.= '<span>CUIJ</span>';
			$encabezado.= '<span class="ordena"><i id="cuijD" class="fa-regular fa-square-caret-down"></i></span>';
		$encabezado.= '</th>';
		
		$encabezado.= '<th class="t_car">';
			$encabezado.= '<span class="ordena"><i id="caraA" class="fa-regular fa-square-caret-up"></i></span>';
			$encabezado.= '<span>Car&aacute;tula</span>';
			$encabezado.= '<span class="ordena"><i id="caraD" class="fa-regular fa-square-caret-down"></i></span>'; 
		$encabezado.= '</th>';
		/*
		$encabezado.= '<th class="cen tdnum">';
			$encabezado.= '<span class="ordena"><i id="sumaA" class="fa-regular fa-square-caret-up"></i></span>'; 
			$encabezado.= '<span title="Cantidad de Sumarios">Cs</span>';
			$encabezado.= '<span class="ordena"><i id="sumaD" class="fa-regular fa-square-caret-down"></i></span>'; 
		$encabezado.= '</th>';
		
		$encabezado.= '<th class="cen tdnum">';
			$encabezado.= '<span class="ordena"><i id="subiA" class="fa-regular fa-square-caret-up"></i></span>'; 
			$encabezado.= '<span title="Sumarios subidos a sitio externo" >Su</span>';
			$encabezado.= '<span class="ordena"><i id="subiD" class="fa-regular fa-square-caret-down"></i></span>'; 
		$encabezado.= '</th>';
		
		$encabezado.= '<th class="cen tdnum">';
			$encabezado.= '<span class="ordena"><i id="difeA" class="fa-regular fa-square-caret-up"></i></span>';
			$encabezado.= '<span title="Sumarios no subidos">Ns</span>';
			$encabezado.= '<span class="ordena"><i id="difeD" class="fa-regular fa-square-caret-down"></i></span>'; 
		$encabezado.= '</th>';
		*/
	$encabezado.= '</tr>';

	return $encabezado ;
}

/*function validarExpte($dato_expediente){
	$dato_invalido = false;
	if (empty($dato_expediente)) {
		$dato_invalido = true;
        return array($dato_invalido,'<span class="rojo">Ingresar CUIJ / Expediente.</span>');
    }
	
	if (!is_int($dato_expediente)) {
		$regex = "/^13-\d{8}-\d(\/\d{1,2})?$/";	
		// Validar el formato de `$expediente`
		if (!preg_match($regex, $dato_expediente)) { 
			$dato_invalido = true;
			return array($dato_invalido,'<span class="rojo">' . htmlspecialchars($dato_expediente, ENT_QUOTES, 'UTF-8') . '</span>');
		} else { 
			return array($dato_invalido,htmlspecialchars($dato_expediente, ENT_QUOTES, 'UTF-8')); 
		}
	} else {
		return array($dato_invalido,$dato_expediente);
	}
}*/

function validarExpte($dato_expediente) {
    $dato_invalido = false;

    if (empty($dato_expediente)) {
        $dato_invalido = true;
        return array($dato_invalido, '<span class="rojo">Ingresar CUIJ / Expediente.</span>');
    }

    // Si es un número, validar que esté en rango
    if (is_numeric($dato_expediente)) {
        $numero = intval($dato_expediente);
        if ($numero >= 50000 && $numero <= 200000) {
            return array($dato_invalido, $numero);
        }
    }

    // Validar formato CUIJ (en cualquier otro caso)
    $regex = "/^13-\d{8}-\d(\/\d{1,2})?$/";
    if (preg_match($regex, $dato_expediente)) {
        return array($dato_invalido, htmlspecialchars($dato_expediente, ENT_QUOTES, 'UTF-8'));
    }

    // No cumple con ninguna condición válida
    $dato_invalido = true;
    return array($dato_invalido, '<span class="rojo">' . htmlspecialchars($dato_expediente, ENT_QUOTES, 'UTF-8') . '</span>');
}

function validarFecha($dato_fecha) {
    $dato_invalido = false;
    
	if (empty($dato_fecha)) {
		$dato_invalido = true;
        return array($dato_invalido,utf8_decode('<span class="rojo">Fecha vacía.</span>'));
    }  
	  
    // Validar formato con expresión regular
    $regex = "/^(0[1-9]|[12][0-9]|3[01])\/(0[1-9]|1[0-2])\/\d{4}$/";
    if (!preg_match($regex, $dato_fecha)) {
		$dato_invalido = true;        
		return array($dato_invalido,'<span class="rojo">'.$dato_fecha.' Formato de fecha inválido.</span>');
    }

    // Verificar si la fecha es válida
    list($dia, $mes, $anio) = explode("/", $dato_fecha);
    if (!checkdate($mes, $dia, $anio)) {
		$dato_invalido = true;
        return array($dato_invalido,'<span class="rojo">La fecha'.$dato_fecha.' no es válida.</span>');
    }

    return array($dato_invalido,'<span>'.$dato_fecha.'</span>');
}

function validarMagistrados($dato_magistrados){
	$dato_invalido = false;
    
	if (empty($dato_magistrados)) {
		$dato_invalido = true;
        return array($dato_invalido,utf8_decode('<span class="rojo">Ingresar jueces.</span>'));
    } 
	
	if (strpos($dato_magistrados, '.') !== false ){
		$dato_invalido = true;
        return array($dato_invalido,$dato_magistrados.utf8_decode(' -<span class="rojo"> Eliminar "."</span>'));	
	}
	
	if (strpos($dato_magistrados, ',') !== false ){
		$dato_invalido = true;
        return array($dato_invalido,$dato_magistrados.utf8_decode(' -<span class="rojo"> Eliminar ","</span>'));		
	}
	
	if (strpos($dato_magistrados, ';') !== false ){
		$dato_invalido = true;
        return array($dato_invalido,$dato_magistrados.utf8_decode(' -<span class="rojo"> Eliminar ";"</span>'));		
	}
	
	return array($dato_invalido, $dato_magistrados);
}
	
	
function validarWeb($dato_web){
	$dato_invalido = false;
	
	if ( empty($dato_web) ){
		//$dato_invalido = true;
        return array($dato_invalido,'<span class="rojo">Ingresar web.</span>');
	}
	
	if ( filter_var($dato_web, FILTER_VALIDATE_URL) === false ) {
		$dato_invalido = true;
        return array($dato_invalido,$dato_web.utf8_decode(' -<span class="rojo"> Web inválida.</span>'));
	}
	
	$s = '';	
	//$s.= '<span class="eti">Enlace:</span>';							
	$s.= '<a class="fallo-link" target="_blank" href="'.$dato_web.'">'; 
	$s.= '<i class="fa-solid fa-file-lines"></i> Texto Completo</a>'; 
	
	return array($dato_invalido,$s);
}


function quitarAcentos($cadena) {
   
    $acentos = array(
        'Á' => 'A', 'É' => 'E', 'Í' => 'I', 'Ó' => 'O', 'Ú' => 'U',
        'á' => 'a', 'é' => 'e', 'í' => 'i', 'ó' => 'o', 'ú' => 'u'
    );

    return str_replace(array_keys($acentos), array_values($acentos), $cadena);
}

function eliminarAcentos($cadena) { //echo "prueba ".$cadena."<br>"; //exit;

  //  $cadena = preg_replace('/[áàâãäå]/u', 'a', $cadena);
//    $cadena = preg_replace('/[ÁÀÂÃÄÅ]/u', 'A', $cadena);
//    $cadena = preg_replace('/[éèêë]/u', 'e', $cadena);
//    $cadena = preg_replace('/[ÉÈÊË]/u', 'E', $cadena);
//    $cadena = preg_replace('/[íìîï]/u', 'i', $cadena);
//    $cadena = preg_replace('/[ÍÌÎÏ]/u', 'I', $cadena);
//    $cadena = preg_replace('/[óòôõö]/u', 'o', $cadena);
//    $cadena = preg_replace('/[ÓÒÔÕÖ]/u', 'O', $cadena);
//    $cadena = preg_replace('/[úùûü]/u', 'u', $cadena);
//    $cadena = preg_replace('/[ÚÙÛÜ]/u', 'U', $cadena);
//    $cadena = preg_replace('/[ç]/u', 'c', $cadena);
//    $cadena = preg_replace('/[Ç]/u', 'C', $cadena);
   // $cadena = preg_replace('/[ñ]/u', 'n', $cadena);
   // $cadena = preg_replace('/[Ñ]/u', 'N', $cadena);
	//$cadena = iconv('UTF-8', 'ASCII//TRANSLIT', $cadena); echo "2: ". $cadena."<br>";
    $acentos = array(
        'Á', 'É', 'Í', 'Ó', 'Ú', 'á', 'é', 'í', 'ó', 'ú',
        'À', 'È', 'Ì', 'Ò', 'Ù', 'à', 'è', 'ì', 'ò', 'ù',
        'Â', 'Ê', 'Î', 'Ô', 'Û', 'â', 'ê', 'î', 'ô', 'û',
        'Ä', 'Ë', 'Ï', 'Ö', 'Ü', 'ä', 'ë', 'ï', 'ö', 'ü',
        'Ã', 'Õ', 'ã', 'õ', 'Å', 'å', 'Ñ', 'ñ', 'Ç', 'ç'
    );
    $sin_acentos = array(
        'A', 'E', 'I', 'O', 'U', 'a', 'e', 'i', 'o', 'u',
        'A', 'E', 'I', 'O', 'U', 'a', 'e', 'i', 'o', 'u',
        'A', 'E', 'I', 'O', 'U', 'a', 'e', 'i', 'o', 'u',
        'A', 'E', 'I', 'O', 'U', 'a', 'e', 'i', 'o', 'u',
        'A', 'O', 'a', 'o', 'A', 'a', 'N', 'n', 'C', 'c'
    );
	
	//$sin = str_replace($acentos, $sin_acentos, $cadena);
	//echo "sa: ".$sin; exit;
    return str_replace($acentos, $sin_acentos, $cadena);
}

// Ejemplo de uso
//$cadena_original = "Canción";
//$cadena_sin_acentos = eliminarAcentos($cadena_original);
//echo $cadena_sin_acentos; // Muestra "Cancion"

//$p ="GÓMEZ"; 
//echo normalize($p);

function normalize ($string) {
    $table = array(
        'Š'=>'S', 'š'=>'s', 'Đ'=>'Dj', 'đ'=>'dj', 'Ž'=>'Z', 'ž'=>'z', 'Č'=>'C', 'č'=>'c', 'Ć'=>'C', 'ć'=>'c',
        'À'=>'A', 'Á'=>'A', 'Â'=>'A', 'Ã'=>'A', 'Ä'=>'A', 'Å'=>'A', 'Æ'=>'A', 'Ç'=>'C', 'È'=>'E', 'É'=>'E',
        'Ê'=>'E', 'Ë'=>'E', 'Ì'=>'I', 'Í'=>'I', 'Î'=>'I', 'Ï'=>'I', 'Ñ'=>'N', 'Ò'=>'O', 'Ó'=>'O', 'Ô'=>'O',
        'Õ'=>'O', 'Ö'=>'O', 'Ø'=>'O', 'Ù'=>'U', 'Ú'=>'U', 'Û'=>'U', 'Ü'=>'U', 'Ý'=>'Y', 'Þ'=>'B', 'ß'=>'Ss',
        'à'=>'a', 'á'=>'a', 'â'=>'a', 'ã'=>'a', 'ä'=>'a', 'å'=>'a', 'æ'=>'a', 'ç'=>'c', 'è'=>'e', 'é'=>'e',
        'ê'=>'e', 'ë'=>'e', 'ì'=>'i', 'í'=>'i', 'î'=>'i', 'ï'=>'i', 'ð'=>'o', 'ñ'=>'n', 'ò'=>'o', 'ó'=>'o',
        'ô'=>'o', 'õ'=>'o', 'ö'=>'o', 'ø'=>'o', 'ù'=>'u', 'ú'=>'u', 'û'=>'u', 'ý'=>'y', 'ý'=>'y', 'þ'=>'b',
        'ÿ'=>'y', 'Ŕ'=>'R', 'ŕ'=>'r',
    );
    
    return strtr($string, $table);
}
?>