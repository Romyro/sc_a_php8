<?php
header('Content-Type: text/html; charset=UTF-8');


function registros($db,$re,$ca,$accion){
	
	$registros = '';
	
	$fallo_anterior = "";			
	$tablaF = '<table id="laCausa">';
	
	$tablaS = '<table id="losSumarios">';
	$tablaS.= '<tr><td><h3>Sumarios '.$ca.'</h3></td></tr>';
	
	$cuentaS = 0; 
	$precedentes = $sucesores = "";
	$Precede = $Sucede = array();
	
	while (!$re->EOF) {	
		// sc_fallos
		$fallo = $relacionados = $fecha = $expediente = $actor = $magistrados = $sala = $instancia = ""; 
		$circunscripcion = $competencia = $tipo = $libro = $fojas = $ubicacion = $f_completo = $web = ""; 
		$sala = $competencia = "";
		
		if(isset($re->fields["fallo"])){$fallo = $re->fields["fallo"]; } 
		if(isset($re->fields["relacionados"])){$relacionados = $re->fields["relacionados"]; } 
		if(isset($re->fields["fecha"])){$fecha = date("d/m/Y",strtotime($re->fields['fecha'])); } 
		if(isset($re->fields["expediente"])){$expediente = $re->fields["expediente"]; } 
		if(isset($re->fields["actor"])){$actor = $re->fields["actor"]; } 
		if(isset($re->fields["magistrados"])){$magistrados = $re->fields["magistrados"]; } 
		if(isset($re->fields["sala"])){$sala = $re->fields["sala"]; } 
		if(isset($re->fields["instancia"])){$instancia = $re->fields["instancia"]; } 
		if(isset($re->fields["circunscripcion"])){$circunscripcion = $re->fields["circunscripcion"]; } 
		if(isset($re->fields["tipo"])){$tipo = $re->fields["tipo"]; } 
		if(isset($re->fields["libro"])){$libro = $re->fields["libro"]; } 
		if(isset($re->fields["fojas"])){$fojas = $re->fields["fojas"]; } 
		if(isset($re->fields["ubicacion"])){$ubicacion = $re->fields["ubicacion"]; } 
		if(isset($re->fields["f_completo"])){$f_completo = $re->fields["f_completo"]; } 
		if(isset($re->fields["web"])){$web = $re->fields["web"]; } 
		if(isset($re->fields["sala"])){$sala = $re->fields["sala"]; } 
		if(isset($re->fields["competencia"])){$competencia = $re->fields["competencia"]; } 
		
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
	
		
	// Tribunal - Instancia - Competencia	
		$tri = "";		
		if( $instancia != "" ) {
			$ins = substr($instancia, 0, 2);
			$num = substr($instancia,2); //echo $num; exit;
			
			if ( strtoupper($ins) == "SC"){
				$tri = "Suprema Corte de Justicia";
				switch($competencia) {
					case "S1": $tri.= " - Sala Primera"; break;
					case "S2": $tri.= " - Sala Segunda"; break;
					case "ORI": $tri.= " - Competencia Originaria"; break;
					case "EXT": $tri.= " - Competencia Extraordnaria"; break;
					default: $tri.= " - Sala ".$sala; break;
				} // switch		
				
			} else {
				switch ( strtoupper($ins) ) {
					case "CC": $tabla = "cc"; $tri = $num."&#186; C&aacute;mara en lo Civil, Comercial y Minas"; break;
					case "CF": $tabla = "cc"; $tri = "C&aacute;mara de Apelaciones de Familia"; break;
					case "CT": $tabla = "cc"; $tri = $num."&#186; C&aacute;mara del Trabajo"; break;
					case "CR": $tabla = "cc"; $tri = $num."&#186; C&aacute;mara en lo Criminal"; break;
					case "CA": $tabla = "cc"; $tri = "C&aacute;mara de Apelaci&oacute;n en lo Criminal"; break;
					case "CM": $tabla = "cc"; $tri = "C&aacute;mara Penal de Menores"; break;				
				} // switch
			}// strtoupper($ins) == "SC"
		}
			
				
		// Tribunal - Circunscripción		
		if( $circunscripcion != "" && strtoupper($ins) != "SC" ) {
			switch($circunscripcion){
				case "1": $tri.= " - Primera Cicunscripci&oacute;n"; break;
				case "2": $tri.= " - Segunda Cicunscripci&oacute;n"; break;
				case "3": $tri.= " - Tercera Cicunscripci&oacute;n"; break;
				case "4": $tri.= " - Cuarta Cicunscripci&oacute;n"; break;
			} // switch
		} // if($circunscripcion != "" && strtoupper($ins) != "SC")				
					
						
		// Tipo	de Resolución			
		$ti = "";
		switch(strtoupper($tipo)) {
			case "A": $ti = "Auto"; break;
			case "S": $ti = "Sentencia"; break;
			case "CP": $ti = "Corte en Pleno"; break;
			case "P": $ti = "Plenario"; break;
			default: $ti = "Sentencia"; break;
		} // switch	
		$tipo = $ti;
						
  
		// Magistrados	
		if( trim($magistrados) != "" ) {
			$M = explode("-", trim($magistrados));
			$m = trim($M[0]);
			for($i=1; $i < count($M); $i++ ){$m.= " - ".trim($M[$i]); } 
			$magistrados = $m;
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
				$nuevo_enlace = '<a href="javascript:void(0)" onclick="selCausa_neo(\''.$fallo_idem.'\', \''.$sumario_idem.'\', \''.$t_idem.'\')">'.$enlace_texto.'</a>';
				//echo $nuevo_enlace; exit;
				// Reemplazar el enlace original con el nuevo enlace en el texto
				$texto = str_replace($match[0], $nuevo_enlace, $texto);
			}
		} else {
			//echo "No se encontraron enlaces que coincidan con el patrón especificado.";
		}
				
		
		$www = "";
		if ( $web != "" ){
			$pos = strpos($web,":"); 
			if ($pos !== false){
				$W = explode(":",$web);
				$www = "https:".$W[1];
			}
		}
		
		$tipoUrl = "";
		$extension = pathinfo($www, PATHINFO_EXTENSION);		
		// Verificar si la extensión es PDF
		if (strtolower($extension) === 'pdf') {
			//echo "La URL corresponde a un archivo PDF.";
			$tipoUrl = 'pdf';
		} else {
			//echo "La URL no corresponde a un archivo PDF.";
			$tipoUrl = "";
		}
		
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
					//$precedentes.= $precede_aaaa." ".ucwords(mb_strtolower(trim($A[0]))).""; 
					$precedentes.= $precede_aaaa." ".mb_strtoupper(mb_strtolower(trim($A[0])))."..."; 
				}								
				$precedentes.= "_".$mantieneF; 
				array_push($Precede,$precedentes);				//
			}
			
		} // $mantieneF != "" 
		
		
		if ( $fallo_anterior != $fallo ) { 			
			
			$tablaF.= '<tr>';
				$tablaF.= '<td width="80%" colspan="6" id="cel_caratula">'.$actor.'</td>';
				$tablaF.= '<td width="20%" rowspan="4"><div id="qrcode"></div></td>';
			$tablaF.= '</tr>';
			
			$tablaF.= '<tr>';
				$tablaF.= '<td><span class="eti">Tribunal:</span></td>';
				$tablaF.= '<td colspan="5" id="cel_tri">'.$tri.'</td>';
			$tablaF.= '</tr>';
			
			$tablaF.= '<tr>';
				$tablaF.= '<td><span class="eti">Jueces:</span></td>';
				$tablaF.= '<td colspan="5" id="cel_juez">'.ucwords(strtolower($magistrados)).'</td>';
			$tablaF.= '</tr>';
			
			$tablaF.= '<tr>';
				$tablaF.= '<td><span class="eti">Fecha</span></td>';
				$tablaF.= '<td id="cel_fec">'.$fecha.'</td>';
				$tablaF.= '<td><span class="eti">Causa:</span></td>';
				$tablaF.= '<td id="cel_expte">'.$expediente.'</td>';
				$tablaF.= '<td><span class="eti">Ubicaci&oacute;n</span></td>';
				$tablaF.= '<td id="cel_ubi">'.$ubi.'</td>';
			$tablaF.= '</tr>';
			
			$fallo_anterior = $fallo;
		
		} // $fallo_anterior != $fallo
		
		
		$tablaS.= '<tr><td>'.$voces."<br>".$texto.'</td></tr>';
		
		
		$re->MoveNext();	
	} // while
	
	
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
			//$sucesores.= $sucede_aaaa." ".ucwords(mb_strtolower(trim($A[0]))).""; 
			$sucesores.= $sucede_aaaa." ".mb_strtoupper(mb_strtolower(trim($A[0])))."..."; 
		}						
		$sucesores.= '_'.$sucede_fallo;
		array_push($Sucede,$sucesores);
		
		$re03->MoveNext();
	} // while
		
		
	if ( count($Precede) > 0 ) {
		//$precedentes = '<tr><td>Este Fallo cita a: </td><td>'.citados($Precede).'</td></tr>';								
		$tablaF.= '<tr><td>Este Fallo cita a: </td><td colspan="6" class="citados">'.citados($Precede).'</td></tr>';	
	}		
	
	if ( count($Sucede) > 0 ) {
		//$sucesores = '<tr><td>Fallo citado por: </td><td>'.citados($Sucede).'</td></tr>';	
		$tablaF.= '<tr><td>Fallo citado por: </td><td colspan="6" class="citados">'.citados($Sucede).'</td></tr>';							
	}	
	
		 
	$tablaF.= '</table>';
	$tablaS.= '</table>';
	  
	$elTexto = '';
	
	if ( $www != ""  ) {
		if ( $tipoUrl !== 'pdf' ){
			$elTexto = '<table id="elFallo">';
				$elTexto.= '<tr><td id="elTexto"></td></tr>';
			$elTexto.= '</div>'; 			
		}
	}
	
	$iFrame = "";
	
	if ( $www != ""  ) {
		if ( $tipoUrl !== 'pdf' ){
			$iFrame = '<div class="cont_ifrm"><iframe id="ifrm" class="no_pdf" src="'.$www.'"></iframe></div>';	
		} else {
			$iFrame = '<div class="cont_ifrm"><iframe id="ifrm" class="si_pdf" src="'.$www.'"></iframe></div>';
		}
	}
	
	$celular = '<div id="paraCelular">';
		$celular.= '<div class="row"><div class="c100 cen"><div id="qrcode2"></div></div></div>';
        $celular.= '<div id="laCausaCelular">';
			$celular.= "<br>".$actor;
			$celular.= "<br>".$tri;
			$celular.= "<br>Jueces: ".ucwords(strtolower($magistrados));
			$celular.= "<br>Causa: ".$expediente;
			$celular.= "<br>Fecha: ".$fecha;
			if ( $ubi != "" ){ $celular.= "<br>Ubicaci&oacute;n: ".$ubi; }
			if ( count($Precede) > 0 ) { $celular.= "<br>Este Fallo cita a:<br>".citados($Precede); }		
			if ( count($Sucede) > 0 ) { $celular.= "<br>Fallo citado por:<br>".citados($Sucede); }			
		$celular.= '</div>';
	$celular.= '</div>';
	
	
	$Pagina_titulo = explode( " ",trim($actor) );
	$pagTitulo = $Pagina_titulo[0]." ".$expediente;
	
	$registros = $pagTitulo."@@".$celular.$tablaF.$tablaS.$elTexto.$iFrame;
	
	return $registros;
	
}



function citados($Vector){
	$citados = '';
	// Eliminar los valores duplicados
	$Vector = array_unique($Vector); 
	sort($Vector);	
	
	for ( $iaux = 0; $iaux < count($Vector); $iaux++ ){
		$Vaux = explode("_",$Vector[$iaux]);
		if ( $citados != "" ){ $citados.= " - "; }
		$citados.= '<a href="javascript:void(0)" ';
		$citados.= 'onclick="selCausa_neo(\''.$Vaux[2].'\', \'\',\'SC\')"> ';
		//$citados.= $Vaux[0].' - '.$Vaux[1];
		$citados.= $Vaux[1];
		$citados.= '</a>';
	} // for
	
	return $citados;
}


///////////////////////////////////////////////////////////////////////////

function webSegura($w){
	// SIN USO
	$neow = $w;
	$pos = strpos($w,":"); 
	if ($pos !== false){
		$W = explode(":",$w);
		$neow = "https:".$W[1];
	}

	return $neow;
}

function actualizarTxt($txt){
	// SIN USO
	// Reemplazar en idems posibles enlaces página anterior; cuando no había iframe
	
	// Expresión Regular
	$re = '/';	
		  $re.= '<a\s*';		
		  $re.= '([^>]+|[^\"]*|[^\']*)';
		  $re.= '(href\=[\'\"]';
		  $re.= 'https?\:\/\/www2\.jus\.mendoza\.gov\.ar';
		  $re.= '[0-9a-zA-ZáéíóúÁÉÍÓÚñÑ\=\&\/\.\_\?]+[\'\"])';
		  $re.= '([^>]+|[^\"]*|[^\']*)';
		  $re.= '>([^>]+|[0-9a-zA-ZáéíóúÁÉÍÓÚñÑ\.\,\:\-\s\/\_]+)';
		  $re.= '<\/a>';
		 //$re.= '<a\s*([^>]+|[^\"]*|[^\']*)(href\=['\"]https?\:\/\/www2\.jus\.mendoza\.gov\.ar[0-9a-zA-ZáéíóúÁÉÍÓÚñÑ\=\/\_\.\&\?]+['\"])([^>]+|[^\"]*|[^']*)>([^>]+|[0-9a-zA-ZáéíóúÁÉÍÓÚñÑ\.\,\:\-\s\/\_]+)<\/a>';
	$re.= '/';
	//echo $re; exit;
			
	if( preg_match_all($re, $txt, $matches) ){//print_r($matches); //exit;

		$idemfallo = $idemsumario = $idemexpediente = $t = "";
		
		for($i=0; $i < count($matches[2]); $i++){ //echo $matches[2][$i]."<br>"; //exit;
		
			$url = str_replace('"','',$matches[2][$i]); //echo $url."<br>"; // exit;		
			$pos1 = strpos($url,"?");
			
			if($pos1 !== false){ // echo "si en: ".$pos."<br>"; 
				
				$Da = explode("?",$url); // print_r($Da); //exit;
				$pos2 = strpos($Da[1],"&");
				
				if($pos2 !== false){
					$D = explode("&",$Da[1]); //print_r($D); //exit;
					for ( $j = 0; $j < count($D); $j++ ) {
						$pos3 = strpos($D[$j],"="); 
						if ( $pos3 !== false ) {
							$Aux = explode("=",$D[$j]);
							switch(trim($Aux[0])){
								case "fallo": $idemfallo = $Aux[1]; break;
								case "sumario": $idemsumario = $Aux[1]; break;
								case "expediente": $idemexpediente = $Aux[1]; break;
								case "t": $t = trim($Aux[1]); break;									
							}// switch;
						}
					} // for j	//echo $t; exit;	
						
					$idemfuncion = 'onclick="losIdems(\''.$t.'\',\''.$idemfallo.'\',\''.$idemsumario.'\',\''.$idemexpediente.'\')"';
					$restoenlace = $matches[1][$i]." ".$matches[3][$i];
					$restoenlace = str_replace('target="_blank"','',$restoenlace);
					$final = '<a '.$restoenlace.' href="#" '.$idemfuncion.'>'.$matches[4][$i].'</a>'; //echo $final;
					$txt = str_replace($matches[0][$i],$final,$txt);
				} // if($pos2 !== false)
			
			} // ($pos1 !== false )
		
		} // for $i;
		
	} // if( preg_match_all($re, $txt, $matches) )

	return $txt;

}



?>