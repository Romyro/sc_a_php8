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
		$idem = $mantieneF = $mantieneS = "";
		$voto = $adhiereV = $disidente = $adhiereD = $minoria = $adhiereM = "";
		$ampliatorio = $adhiereA = $otrovoto = $adhiereO = "";
		
		if(isset($re->fields["sumario"])){$sumario = $re->fields["sumario"]; } 
		if(isset($re->fields["materia"])){$materia = $re->fields["materia"]; } 
		if(isset($re->fields["voces"])){$voces = $re->fields["voces"]; } 
		if(isset($re->fields["texto"])){$texto = $re->fields["texto"]; }  
		if(isset($re->fields["sumensc"])){$sumensc = $re->fields["sumensc"]; } 		
		if(isset($re->fields["idem"])){$idem = $re->fields["idem"]; }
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
		
		// sc_sumarios		
		$sc_sumarios_alta = "";
		if ( isset($re->fields['sc_sumarios_alta']) ){
			if (!empty($re->fields['sc_sumarios_alta']) && $re->fields['sc_sumarios_alta'] !== "0000-00-00 00:00:00" && strtotime($re->fields['sc_sumarios_alta']) !== false ){
				$sc_sumarios_alta = date("d/m/Y",strtotime($re->fields['sc_sumarios_alta'])); 
			}			
		}
		
		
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
		
		
		// Texto, preguntar si termina en punto sino agregarlo
		if (substr(trim($texto), -1) !== ".") { $texto .= "."; }
		
		
		// Idems
		$enlace_idem = "";
		if ( $mantieneF != "" && $idem != "" ) {
			$enlace_idem = '<a class="menlace" target="_blank" ';
			//$enlace_idem.= 'href="sumfal.php?fallo='.base64_encode($mantieneF);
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
			case "CP": $tipoR = "Tribunal en Pleno"; break;
			case "P": $tipoR = "Plenario"; break;			
		}
		
		// Ubicación
		$ubi = "";
		if( $libro != "" && $fojas != "" ){
			$ubi = 'L'.substr(trim($libro),0,1).' '.substr(trim($libro),1,4).'-'.$fojas;
		}
		
		
		/*
		// Texto - Fixear idems 		
		// Definir la expresión regular para buscar los enlaces <a> con los patrones de URL deseados
		$patron = '/<a\s+(?:[^>]*?\s+)?href=["\'](?:https?:\/\/)?wwwjuri\.jus\.mendoza\.gov\.ar\/jurisprudencia\/consultar\/index\.php\?fallo=(?<fallo>[^&"\']*)(?:&sumario=(?<sumario>[^&"\']*))?&t=(?<t>[^&"\']*)["\'].*?>(.*?)<\/a>/i';
		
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
		*/
		
		
		// Web
		$www = "";
		if ( $web != "" ) {
			$www = '<a class="www" href="'.$web.'" target="_blank" title="Texto Completo">';
				$www.= "Fallo";
			$www.= '</a>';
		}
		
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
		
		
			
		$registros = '<div id="'.$fallo.'_'.$sumario.'" class="ficha">';
			
			$registros.= '<div class="row">';
				$registros.= '<div class="c100 der linea"><span class="eti">Materia: </span> <b>'.$materia.'</b></div>';
			$registros.= '</div>';
			
			$registros.= '<div class="row">';
				$registros.= '<div class="c100"><b>'.$voces.'</b></div>';
			$registros.= '</div>';			
						
			$registros.= '<div class="row">';
				$registros.= '<div class="c100">';
					$registros.= $texto;
					if ( $enlace_idem != "" ) { $registros.= ' <span style="font-style: italic">Idem </span>'.$enlace_idem; }
					if ( $votacion != "" ) { $registros.= '<br><span class="votacion"><i>'.$votacion.'</i></span>'; }
				$registros.= '</div>';
			$registros.= '</div>';				
			
			$registros.= '<div class="row">';
				$registros.= '<div class="c100 causa">';
					$registros.= '<a href="javascript:void(0)" onclick="selCausa(\''.$fallo.'\')" title="Ver">';
						$registros.= $expediente.'<span> - </span>'.$actor;
					$registros.= '</a>';
				$registros.= '</div>';
			$registros.= '</div>';
			
			$registros.= '<div class="row">';
				$registros.= '<div class="c100">';
					$registros.= '<span class="eti">Jueces:</span>'.ucwords( mb_strtolower($magistrados) );
				$registros.= '</div>';
			$registros.= '</div>';
			
			$registros.= '<div class="row">';
				$registros.= '<div class="c100">';
					$registros.= '<span class="eti">Fecha: </span>'.$fecha;
					$registros.= '<span> - </span>';
					$registros.= '<span class="eti">Tipo: </span>';
					$registros.= $tipoR;
					if ( $ubi != "" ) {	
						$registros.= '<span> - </span>';
						$registros.= utf8_decode('<span class="eti">Ubicación: </span>').$ubi; 
					}
					$registros.= '<span> - </span>';
					//$registros.= 'Suprema Corte';
					$registros.= $comp;
				$registros.= '</div>';
			$registros.= '</div>';
			
			$registros.= '<div class="row">';
				//$registros.= '<div class="c70"><span class="eti">Tribunal:</span>Suprema Corte - '.$comp.'</div>';
				$registros.= '<div class="c70">';
					$registros.= '<span class="eti">';
					if ( $sumensc > 0 ) { 
						$registros.= '<i class="fa-regular fa-eye" style="color: #0064B2;"></i> Subido a Base Externa'; 
						if ( $sc_sumarios_alta != "" ) { $registros.= " desde: ".$sc_sumarios_alta; }
					} else {
						$registros.= '<i class="fa-solid fa-eye-slash" style="color: #B24C00;"></i> Sin Subir a Base Externa';
					}
					$registros.= '</span>';
				$registros.= '</div>';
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
/* 
// pass in 2 dimensional array
function arr2html(&$arr,$ztabhtml='',$zheaderarray='')
{
	if (!$ztabhtml) $ztabhtml = 'BORDER=1';
	
	$s = "<TABLE $ztabhtml>";//';print_r($arr);

	if ($zheaderarray) {
		$s .= '<TR>';
		for ($i=0; $i<sizeof($zheaderarray); $i++) {
			$s .= "	<TH>{$zheaderarray[$i]}</TH>\n";
		}
		$s .= "\n</TR>";
	}
	
	for ($i=0; $i<sizeof($arr); $i++) {
		$s .= '<TR>';
		$a = &$arr[$i];
		if (is_array($a)) 
			for ($j=0; $j<sizeof($a); $j++) {
				$val = $a[$j];
				if (empty($val)) $val = '&nbsp;';
				$s .= "	<TD>$val</TD>\n";
			}
		else if ($a) {
			$s .=  '	<TD>'.$a."</TD>\n";
		} else $s .= "	<TD>&nbsp;</TD>\n";
		$s .= "\n</TR>\n";
	}
	$s .= '</TABLE>';
	print $s;
	
}
*/
?>