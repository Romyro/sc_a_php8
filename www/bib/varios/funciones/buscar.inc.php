<?php
header('Content-Type: text/html; charset=UTF-8');

function registros($db,$re,$ca,$accion){
	$registros = "";
	
	if ( $accion == "buscaS" ) { $orden = 1;}
	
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
		$sumario = $materia = $voces = $texto = "";
		$mantieneF = $mantieneS = "";
		$voto = $adhiereV = $disidente = $adhiereD = $minoria = $adhiereM = "";
		$ampliatorio = $adhiereA = $otrovoto = "";
		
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
		
		// Ubicación
		$ubi = "";
		if( $libro != "" && $fojas != "" ){
			$ubi = 'L'.substr(trim($libro),0,1).' '.substr(trim($libro),1,4).'-'.$fojas;
		}

		// Idems
		$idem = "";	
		if ( $mantieneF != "" && $mantieneS > 0 ) {
			$sq01 = "SELECT f.actor, f.fecha, f.tipo, f.libro, f.fojas 
					 FROM sc_fallos AS f 
					 WHERE fallo LIKE '".$mantieneF."' ";
			$re01 = $db->Execute($sq01) or die("Error en: $sq01. " . $db->ErrorMsg());	
			$ca01 = $re01->RecordCount();
			if ( $ca01 == 1 ){
				$idem_actor = $idem_fecha = $idem_libro = $idem_fojas = "";
				if(isset($re01->fields["actor"])){$idem_actor = $re01->fields["actor"]; }	
				if(isset($re01->fields['fecha'])){$idem_actor = date("d/m/Y",strtotime($re01->fields['fecha'])); }
				if(isset($re01->fields["libro"])){$idem_libro = $re01->fields["libro"]; }
				if(isset($re01->fields["fojas"])){$idem_fojas = $re01->fields["fojas"]; }
				
				if ( $idem_libro != "" && $idem_libro != "S000" && $idem_libro != "A000" && $idem_fojas != "" && $idem_fojas != "000" ) {
					$idem = ' - Idem: ';
					$idem.= 'L'.substr(trim($idem_libro),0,1).' '.substr(trim($idem_libro),1,4).'-'.$idem_fojas;
				} else {
					$A = explode(" ",$idem_actor);
					$idem = ' - Idem: ';
					$idem = ucwords(strtolower($A[0]))."..., ".$idem_actor; 
				}
			}
		}
		
		// Web
		$www = "";
		if ( $web != "" ) {
			$www = '<a class="linkFallo"href="'.$web.'" target="_blank" title="Texto Completo">';
				$www.= '<i class="fa-regular fa-file-lines"></i>';
				$www.= '<span class="lft">Fallo</span>';
			$www.= '</a>';
		}
		
// buscaS
		if ( $accion == "buscaS" ) { 
		
			$registros.= '<div id="'.$fallo.'_'.$sumario.'" class="ficha">';
				
				$registros.= '<div class="row">';
					$registros.= '<div class="c100 der linea">'.$orden.' / '.$ca.'</div>';
				$registros.= '</div>';
				
				$registros.= '<div class="row">';
					$registros.= '<div class="c100 der linea"><span class="eti">Materia: </span> <b>'.$materia.'</b></div>';
				$registros.= '</div>';
				
				$registros.= '<div class="row">';
					$registros.= '<div class="c100 jus linea"><b>'.$voces.'</b></div>';
				$registros.= '</div>';
				
				$registros.= '<div class="row"><div class="c100 jus lineaT">'.$texto.$idem.'</div></div>';
				
				$registros.= '<div class="row">';
					$registros.= '<div class="c100 lineaF causa">';
						$registros.= $expediente.'<span> - </span>'.$actor;
					$registros.= '</div>';
				$registros.= '</div>';
				
				$registros.= '<div class="row">';
					$registros.= '<div class="c100 lineaF">';
						$registros.= '<span class="eti">Fecha:</span>'.$fecha;
						$registros.= '<span class="eti"> - Resoluci&oacute;n:</span>'.$tipoR;
					$registros.= '</div>';
				$registros.= '</div>';
				
				$registros.= '<div class="row">';
					$registros.= '<div class="c100 lineaF">';
						$registros.= '<span class="eti">Jueces:</span>'.ucwords( mb_strtolower($magistrados) );
					$registros.= '</div>';
				$registros.= '</div>';
				
				$registros.= '<div class="row">';
					$registros.= '<div class="c100 lineaF"><span class="eti">Tribunal:</span>Suprema Corte - '.$comp.'</div>';
				$registros.= '</div>';

				if ( $www != "" ) {
					$registros.= '<div class="row">';
						$registros.= '<div class="c100 der linea">'.$www.'</div>';
					$registros.= '</div>';
				} // $www != ""
				
			$registros.= '</div>';
			
			$orden++;
		} // $accion == "buscaS"
		
//
	
	
	$registros.= '';
		
		$re->MoveNext();		
	} // while
	
	if ( $accion == "buscaS" ) {}

	return $registros;	
}