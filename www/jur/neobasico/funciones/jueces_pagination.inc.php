<?php

/*
  V4.93 10 Oct 2006  (c) 2000-2007 John Lim (jlim#natsoft.com.my). All rights reserved.
  Released under both BSD license and Lesser GPL library license. 
  Whenever there is any discrepancy between the two licenses, 
  the BSD license will take precedence.
  
  Some pretty-printing by Chris Oxenreider <oxenreid@state.net>
*/ 
  
// specific code for tohtml
GLOBAL $gSQLMaxRows,$gSQLBlockRows,$ADODB_ROUND;

$ADODB_ROUND=4; // rounding
$gSQLMaxRows = 1000; // max no of rows to download
$gSQLBlockRows=5; // max no of rows per table block


function rs2html($db,&$re,$htmlspecialchars=true,$echo = true){
	$s = '';
	$rows=0;
	$docnt = false; 
	
	GLOBAL $gSQLMaxRows,$gSQLBlockRows,$ADODB_ROUND;

	if (!$re) {
		printf(ADODB_BAD_RS,'rs2html');
		return false;
	}
	
	$salida = "";
		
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
		
		// Idems
		$idem = "";	
		// if ( $mantieneF != "" && $mantieneS > 0 ) {
		/*if ( $mantieneF != "" ) {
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
					$idem = ' - <a class="www" href="javascript:void(0)" onclick="selCausa(\''.$mantieneF.'\')">Idem: ';
					$idem.= 'L'.substr(trim($idem_libro),0,1).' '.substr(trim($idem_libro),1,4).'-'.$idem_fojas;
					$idem.= '</a>';
				} else {
					$A = explode(" ",trim($idem_actor));
					$idem = ' - <a class="www" href="javascript:void(0)" onclick="selCausa(\''.$mantieneF.'\')">Idem: ';
					//$idem.= '<a class="www" href="javascript:void(0)" onclick="selCausa(\''.$mantieneF.'\')">';
					$idem.= ucwords(mb_strtolower($A[0]))."..., "; 
					$idem.= '</a>';
				}
			}
		}*/
		
		// Web
		$www = "";
		if ( $web != "" ) {
			$www = '<a class="www" href="'.$web.'" target="_blank" title="Texto Completo">';
				//$www.= '<i class="fa-regular fa-file-lines"></i>';
				// $www.= '<span class="lft">Fallo</span>';
				$www.= "Fallo";
			$www.= '</a>';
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
		
		
			
		$registros = '<div id="'.$fallo.'_'.$sumario.'" class="ficha">';
			
			$registros.= '<div class="row">';
				$registros.= '<div class="c100 der linea"><span class="eti">Materia: </span> <b>'.$materia.'</b></div>';
			$registros.= '</div>';
			
			$registros.= '<div class="row">';
				$registros.= '<div class="c100 jus linea"><b>'.$voces.'</b></div>';
			$registros.= '</div>';
						
			$registros.= '<div class="row">';
				$registros.= '<div class="c100 jus lineaT">';
					$registros.= $texto;
					//if ( $votacion != "" ) { $registros.= '<br><span class="votacion"><i>'.$votacion.'</i></span>'; }
				$registros.= '</div>';
			$registros.= '</div>';
			
			if ( $votacion != "" ) { 
				$registros.= '<div class="row">';
					$registros.= '<div class="c100 jus">';
						$registros.= '<span class="votacion"><i class="fa-solid fa-file-signature"></i> <i>'.$votacion.'</i></span>';
					$registros.= '</div>';
				$registros.= '</div>';
			}
			
			
			$registros.= '<div class="row">';
				$registros.= '<div class="c100 causa">';
					$registros.= '<a href="javascript:void(0)" onclick="selCausa(\''.$fallo.'\')" title="Ver">';
						$registros.= $expediente.'<span> - </span>'.$actor;
					$registros.= '</a>';
				$registros.= '</div>';
			$registros.= '</div>';
			
			$registros.= '<div class="row">';
				$registros.= '<div class="c100 ">';
					$registros.= '<span class="eti">Fecha:</span>'.$fecha;
					//$registros.= '<span class="eti"> - Resoluci&oacute;n:</span>'.$tipoR;
				$registros.= '</div>';
			$registros.= '</div>';
			
			$registros.= '<div class="row">';
				$registros.= '<div class="c100 ">';
					$registros.= '<span class="eti">Jueces:</span>'.ucwords( mb_strtolower($magistrados) );
				$registros.= '</div>';
			$registros.= '</div>';
			
			$registros.= '<div class="row">';
				$registros.= '<div class="c70 "></div>';
				$registros.= '<div class="c30 der">'.$www.'</div>';
			$registros.= '</div>';

			
			
		$registros.= '</div>';
		
		
		$s.= $registros;		
		$rows += 1;
		if ($rows >= $gSQLMaxRows) {
			$rows = "<p>Truncated at $gSQLMaxRows</p>";
			break;
		} // switch
		
		$re->MoveNext();
		
	// additional EOF check to prevent a widow header
		if (!$re->EOF && $rows % $gSQLBlockRows == 0) {
	
		//if (connection_aborted()) break;// not needed as PHP aborts script, unlike ASP
			if ($echo) print $s . "";
			else $html .= $s ."";
			//$s = $hdr;
		}
	} // while
	return $s; exit;
}

?>