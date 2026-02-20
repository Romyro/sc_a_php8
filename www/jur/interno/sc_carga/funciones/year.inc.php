<?php
header('Content-Type: text/html; charset=UTF-8');

function year_registros($db,$re,$ca,$accion,$aaaa,$filtroCompetencia,$filtroTipo,$filtroFecha_aux,$filtroExpediente,$filtroCaratula,$filtroUsuario){
	$registros = "";
	
	//echo $filtroCompetencia; exit;
	
	if ( $accion == "yearListar" ) { }
		
	// Filtros
	$Co_f = $Ti_f = $Fe_f = $Ex_f = $Us_f = array();
	
	while (!$re->EOF) {		
		
		// corte_fallos
		$fallo = $falloensc = $fecha = $expediente = $actor = "";
		$competencia = $tipo = $usuarioF = "";	
		
		if(isset($re->fields["fallo"])){$fallo = $re->fields["fallo"]; } 
		//if(isset($re->fields["falloensc"])){$falloensc = $re->fields["falloensc"]; } 
		//if(isset($re->fields["relacionados"])){$relacionados = $re->fields["relacionados"]; }	
		if(isset($re->fields['fecha'])){$fecha = date("d/m/Y",strtotime($re->fields['fecha'])); }
		if(isset($re->fields["expediente"])){$expediente = $re->fields["expediente"]; } 
		if(isset($re->fields["actor"])){$actor = $re->fields["actor"]; } 
		//if(isset($re->fields["magistrados"])){$magistrados = $re->fields["magistrados"]; } 		
		if(isset($re->fields["competencia"])){$competencia = $re->fields["competencia"]; } 
		if(isset($re->fields["tipo"])){$tipo = $re->fields["tipo"]; } 
		//if(isset($re->fields["libro"])){$libro = $re->fields["libro"]; } 
		//if(isset($re->fields["fojas"])){$fojas = $re->fields["fojas"]; } 
		//if(isset($re->fields["web"])){$web = $re->fields["web"]; }  
		if(isset($re->fields["usuarioF"])){$usuarioF = $re->fields["usuarioF"]; } 
		
		// corte_sumarios 
		$sumario = "";		
		if(isset($re->fields["sumario"])){$sumario = $re->fields["sumario"]; } 
		
//		if(isset($re->fields["materia"])){$materia = $re->fields["materia"]; } 
//		if(isset($re->fields["voces"])){$voces = $re->fields["voces"]; } 
//		if(isset($re->fields["texto"])){$texto = $re->fields["texto"]; } 
//		if(isset($re->fields["sumensc"])){$sumensc = $re->fields["sumensc"]; } 		
//		if(isset($re->fields["estado"])){$estado = $re->fields["estado"]; }  
//		if(isset($re->fields["mantieneF"])){$mantieneF = $re->fields["mantieneF"]; } 
//		if(isset($re->fields["mantieneS"])){$mantieneS = $re->fields["mantieneS"]; } 
//		if(isset($re->fields["voto"])){$voto = $re->fields["voto"]; } 
//		if(isset($re->fields["adhiereV"])){$adhiereV = $re->fields["adhiereV"]; } 
//		if(isset($re->fields["disidente"])){$disidente = $re->fields["disidente"]; } 
//		if(isset($re->fields["adhiereD"])){$adhiereD = $re->fields["adhiereD"]; } 
//		if(isset($re->fields["minoria"])){$minoria = $re->fields["minoria"]; } 
//		if(isset($re->fields["adhiereM"])){$adhiereM = $re->fields["adhiereM"]; } 
//		if(isset($re->fields["ampliatorio"])){$ampliatorio = $re->fields["ampliatorio"]; } 
//		if(isset($re->fields["adhiereA"])){$adhiereA = $re->fields["adhiereA"]; } 
//		if(isset($re->fields["otrovoto"])){$otrovoto = $re->fields["otrovoto"]; } 
//		if(isset($re->fields["adhiereO"])){$adhiereO = $re->fields["adhiereO"]; } 
//		if(isset($re->fields["usuarioS"])){$usuarioS = $re->fields["usuarioS"]; } 
//		
//		if(isset($re->fields["altaS"])){$altaS = date("d/m/Y",strtotime($re->fields['altaS'])); }

		$cS = $cS_subidos = $cS_diferencia = "";
		if(isset($re->fields["cS"])){$cS = $re->fields["cS"]; } 
		if(isset($re->fields["cS_subidos"])){$cS_subidos = $re->fields["cS_subidos"]; }  
		if(isset($re->fields["cS_diferencia"])){$cS_diferencia = $re->fields["cS_diferencia"]; } 
		
		// Filtros
		//$Co_f = $Ti_f = $Fe_f = $Ex_f
		if ( $competencia != "" ){ array_push($Co_f, $competencia); }
		if ( $tipo != "" ){ array_push($Ti_f, $tipo); }
		if ( $fecha != "" ){ array_push($Fe_f, $fecha);	}	
		if ( $expediente != "" ){ array_push($Ex_f, $expediente); }		
		if ( $usuarioF != "" ){ array_push($Us_f, $usuarioF); }
		
		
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
			case "A": $tipoR = '<span title="Auto">'.$tipo.'</span>'; break;
			case "S": $tipoR = '<span title="Sentencia">'.$tipo.'</span>'; break;
			case "CP": $tipoR = '<span title="En Pleno">'.$tipo.'</span>'; break;
			case "P": $tipoR = '<span title="Plenario">'.$tipo.'</span>'; break;
		}
				
//		
// $accion == "yearListar"		
//
		if ( $accion == "yearListar" ) { 		
			$registros.= '<tr onclick="verFS(\''.$fallo.'\',\''.$sumario.'\',\'verFS\')">';
				$registros.= '<td class="izq">'.$comp.'</td>';
				$registros.= '<td class="cen">'.$tipoR.'</td>';
				$registros.= '<td class="cen">'.$fecha.'</td>';
				$registros.= '<td class="cen">'.$expediente.'</td>';
				$registros.= '<td class="izq">'.trim($actor).'</td>';
				$registros.= '<td class="cen">'.$cS.'</td>';
				$registros.= '<td class="cen">'.$cS_subidos.'</td>';
				$registros.= '<td class="cen">';	
					if ( $cS_diferencia == 0 ) { $registros.= '<span class="sisubi">'.$cS_diferencia.'</span>'; }
					if ( $cS_diferencia > 0 ) { $registros.= '<span class="nosubi">'.$cS_diferencia.'</span>'; }
				$registros.= '</td>';
				$registros.= '<td class="cen" title="Usuario: '.$usuarioF.'"><i class="fa-regular fa-user"></i></td>';
			$registros.= '</tr>';
		} //  $accion == "yearListar"

		
		$re->MoveNext();		
	} // while
	
	
	// Filtros
	// $filtroCompetencia $filtroTipo $filtroFecha $filtroExpte $filtroUsuario
	
	$estado_limpiarFiltros = ' class="desabilitado" disabled';
	
	$Co_f = array_values(array_unique($Co_f)); 
	sort($Co_f); // print_r($Co_f); exit;
	$Ti_f = array_values(array_unique($Ti_f));
	sort($Ti_f); // print_r($Ti_f); exit;
	$Fe_f = array_values(array_unique($Fe_f)); // print_r($Fe_f);
	$Ex_f = array_values(array_unique($Ex_f));
	sort($Ex_f); // print_r($Ex_f);
	$Us_f = array_values(array_unique($Us_f)); // print_r($Us_f); exit;
	sort($Us_f);
	$Filt = array($Co_f,$Ti_f,$Fe_f,$Ex_f);
	$filtros = "";
	$nfiltro = "";
	$op = "";
	
	for ($i = 0; $i < count($Filt); $i++){		
		
			
		$filtros.= '<td>';
		$filtros.= '<select onChange="yearListar(\''.$aaaa.'\',\'fechA\')" ';
		switch($i){
			case 0: 
				$filtros.= 'id="filtroCompetencia" '; 
				if ( $filtroCompetencia != "" ){ $filtros.= 'class="filtro_seleccionado" '; }
				$nfiltro = "Competencia"; 
			break;
			case 1: 
				$filtros.= 'id="filtroTipo" '; 
				if ( $filtroTipo != "" ){ $filtros.= 'class="filtro_seleccionado" '; }
				$nfiltro="Tipo"; 
			break;
			case 2: 
				$filtros.= 'id="filtroFecha" '; 
				if ( $filtroFecha_aux != "" ){ $filtros.= 'class="filtro_seleccionado" '; }
				$nfiltro="Fecha"; 
			break;
			case 3: 
				$filtros.= 'id="filtroExpediente" '; 
				if ( $filtroExpediente != "" ){ $filtros.= 'class="filtro_seleccionado" '; }
				$nfiltro="Expediente"; 
			break;
		}		
		//$filtros.= '"';
		$filtros.= '>';
		
				
		$filtros.= '<option value="">'.$nfiltro.'</option>';
		
		foreach($Filt[$i] as $vl){
			$filtros.= '<option ';
			
			if ( $vl == $filtroCompetencia || $vl == $filtroTipo || $vl == $filtroFecha_aux || $vl == $filtroExpediente ) { 
				$filtros.= 'selected="selected" ';
				$estado_limpiarFiltros = ' class="habilitado"'; 				
			}
			
			$filtros.= 'value="'.$vl.'">';
			switch($vl){								
				case "S1": $op = "Sala Primera"; break;
				case "S2": $op = "Sala Segunda"; break;
				case "ORI": $op = "Originaria"; break;
				case "Ext": $op = "Extraordinaria"; break;
				case "A": $op = "Auto"; break;
				case "S": $op = "Sentencia"; break;
				case "CP": $op = "En Pleno"; break;
				case "P": $op = "Plenario"; break;
				default: $op = $vl; break;
				
			}
			
			$filtros.= $op;
			$filtros.= '</option>';
		}		
		$filtros.= '</select>';
		$filtros.= '</td>';	
	}
	
	$filtros.= '<td><input type="text" id="filtroCaratula" placeholder="Car&aacute;tula" value="'.$filtroCaratula.'"></td>';
	
	$filtros.= '<td colspan="2">';
	$filtros.= '<select onChange="yearListar(\''.$aaaa.'\',\'fechA\')" id="filtroUsuario">';
	$filtros.= '<option value="">Usuario</option>';	
	
	for ( $i = 0; $i < count($Us_f); $i++ ){	
		$filtros.='<option ';
		if (  $Us_f[$i] != "" && $Us_f[$i] == $filtroUsuario ) { $filtros.= 'selected="selected" '; }
		$filtros.= 'value="'.$Us_f[$i].'">'.$Us_f[$i].'</option>';	
	}
	if ( $filtroUsuario == "" || $filtroUsuario == 's/u' ) {
		$filtros.= '<option ';
		if ( $filtroUsuario == 's/u' ) { $filtros.= 'selected="selected"'; }
		$filtros.= 'value="s/u">-Sin Usuario-</option>';	
	}
	
	$filtros.= '</select>';
	$filtros.= '</td>';	
	
	$filtros.= '<td>&nbsp;</td>';	
	$filtros.= '<td>';
	$filtros.= '<button onclick="year_limpiar_filtros(\''.$aaaa.'\',\'fechA\')" '.$estado_limpiarFiltros.'>';
	//if ($filtroCompetencia,$filtroTipo,$filtroFecha_aux,$filtroExpediente,$filtroCaratula,$filtroUsuario){}
	$filtros.= '<i class="fa-solid fa-filter-circle-xmark"></i></button>';
	$filtros.= '</td>';
			
	return $filtros."@@".$registros;	
}

?>