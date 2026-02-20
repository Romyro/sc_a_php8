<?php
header('Content-Type: text/html; charset=UTF-8');

function registros($db,$rs,$ca,$accion){
	
	$registros = "";	
	$idf_antes = 0; 	
	$wwwQr = $causa = $sums = "";
	
	if ( $accion == "idems" ) {$sums = '<div class="row ficha">Sumarios: '.$ca.'</div>'; }
	
	if ( $accion == "externo" ) {
		//$sums = '<table id="tablaSums">';
		$sums = '<tr><td>Sumarios: '.$ca.'</td></tr>'; 
		//$sums.= '<tr><td>&nbsp;</td></tr>'; 
	}
			
	while (!$rs->EOF) {
		// Parche sentencias penales
		$www_penal = "";
	    // Fin parche
		
		$tabla = ""; // tabla mysql origen de los datos
		
		// fallo
		$id_fallo = $fallo = $fecha = $expediente = $actor = $demandado = $objeto = $magistrados = $instancia = "";
		$sala = $circunscripcion = $tipo = $libro = $fojas = $ubicacion = $f_completo = $web = "";	
		$competencia = "";
			
		if(isset($rs->fields['id_fallo'])){$id_fallo = $rs->fields['id_fallo']; }
		if(isset($rs->fields['fallo'])){$fallo = $rs->fields['fallo']; }		
		if(isset($rs->fields['fecha'])){$fecha = date("d/m/Y",strtotime($rs->fields['fecha'])); }
		if(isset($rs->fields['expediente'])){$expediente = $rs->fields['expediente']; }	
		if(isset($rs->fields['actor'])){$actor = $rs->fields['actor']; }
		if(isset($rs->fields['demandado'])){$demandado = $rs->fields['demandado']; }
		if(isset($rs->fields['objeto'])){$objeto = $rs->fields['objeto']; }	
		if(isset($rs->fields['magistrados'])){$magistrados = $rs->fields['magistrados']; }	//echo $magistrados; exit;
		if(isset($rs->fields['instancia'])){$instancia = $rs->fields['instancia']; }		
		if(isset($rs->fields['sala'])){$sala = $rs->fields['sala']; }		
		if(isset($rs->fields['circunscripcion'])){$circunscripcion = $rs->fields['circunscripcion']; }		
		if(isset($rs->fields['tipo'])){$tipo = $rs->fields['tipo']; }			
		if(isset($rs->fields['libro'])){$libro = $rs->fields['libro']; }			
		if(isset($rs->fields['fojas'])){$fojas = $rs->fields['fojas']; }			
		if(isset($rs->fields['ubicacion'])){$ubicacion = $rs->fields['ubicacion']; }			
		if(isset($rs->fields['f_completo'])){$f_completo = $rs->fields['f_completo']; }		
		if(isset($rs->fields['web'])){$web = $rs->fields['web']; }	//echo $web; exit;	
		if(isset($rs->fields['competencia'])){$competencia = $rs->fields['competencia']; }	//echo $competencia; exit;
		
		// sumario
		$sumario = $materia = $thesauro = $voces = $texto = $origen = "";
		
		if(isset($rs->fields['sumario'])){$sumario = $rs->fields['sumario']; }
		if(isset($rs->fields['materia'])){$materia = $rs->fields['materia']; }
		if(isset($rs->fields['thesauro'])){$thesauro = $rs->fields['thesauro']; }
		if(isset($rs->fields['voces'])){$voces = $rs->fields['voces']; }
		if(isset($rs->fields['texto'])){$texto = $rs->fields['texto']; }
		if(isset($rs->fields['origen'])){$origen = $rs->fields['origen']; } //echo "origen: ".$origen; exit;
		
		// verificar web
		
		
		if ( $web != "" ){
			$web = webSegura($web);						
		}
		
		
		
		if ( $idf_antes != $id_fallo ) {
			
			// Carátula		
			$caratula = "";
			if ( $actor != "" ) { $caratula = trim($actor); }
			if ( $demandado != "" ) {
				if ( $caratula != "" ){ $caratula.= " ".trim($demandado); }
				else { $caratula = trim($demandado); }
			}
			if ( $objeto != "" ) {
				if ( $caratula != "" ){ $caratula.= " ".trim($objeto); }
				else { $caratula = trim($objeto); }
			} //echo strlen($caratula); exit;
			if ( strlen($caratula) == 255 ) { $caratula.= "..."; }
			
			
			
			
			// Tribunal - Instancia
			$tri = "";		
			if( $instancia != "" ) {
				$ins = substr($instancia, 0, 2);
				$num = substr($instancia,2); //echo $num; exit;
				switch ( strtoupper($ins) ) {
					case "SC": 
						$tabla = "sc";
						$tri = "Suprema Corte de Justicia"; 
						if ($competencia != "" ) {
							switch ($competencia){
								case "ORI": $tri.= " - Competencia Originaria"; break;
								case "REC": $tri.= " - Competencia Recursiva"; break;
								case "S1": $tri.= " - Sala Primera"; break;
								case "S2": $tri.= " - Sala Segunda"; break;
								
							} // switch
						} else {
							if($sala == "1"){$tri.= " - Sala Primera"; }
							if($sala == "2"){$tri.= " - Sala Segunda"; }							
						}
								
					break;			
					case "CC": $tabla = "cc"; $tri = $num."&#186; C&aacute;mara en lo Civil, Comercial y Minas"; break;
					case "CF": $tabla = "cc"; $tri = "C&aacute;mara de Apelaciones de Familia"; break;
					case "CT": $tabla = "cc"; $tri = $num."&#186; C&aacute;mara del Trabajo"; break;
					case "CR": $tabla = "cc"; $tri = $num."&#186; C&aacute;mara en lo Criminal"; break;
					case "CA": $tabla = "cc"; $tri = "C&aacute;mara de Apelaci&oacute;n en lo Criminal"; break;
					case "CM": $tabla = "cc"; $tri = "C&aacute;mara Penal de Menores"; break;				
				} // switch
			} // if($instancia != "")				
					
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

			// Libro - Fojas		
			if ( $libro != "" && $fojas != "" && $fojas != "000" ) {
				$ubi = "L".substr($libro,0,1)." ".substr($libro,1)."-".$fojas;
			} else { $ubi = ""; }			
			
			// www para Qr
			$wwwQr = 'https://wwwjuri.jus.mendoza.gov.ar/bib/jurisp/sumfal.php?fallo=';
			$wwwQr.= base64_encode($fallo);
			$wwwQr.= '&tabla=';
			$wwwQr.= base64_encode($tabla);
						
			$idf_antes = $id_fallo;					  
			
						
			if ( $accion == "idems" ) {
				$causa = '<p>';
					$causa.= $caratula.'<br>';	
					$causa.= $expediente;
					if($ubi != ""){$causa.= ' - Ubicaci&oacute;n: '.$ubi; }										
					$causa.= '<br>';							
					$causa.= $tri.' - '.$fecha.'<br>';
					$causa.= 'Firmante/s: '.ucwords(mb_strtolower($magistrados)).'<br>';
					if ( $web != "" ) { $causa.= '<a href="'.$web.'" target="_blank" title="Fallo">Fallo</a><br>'; }				
				$causa.= '</p>';				
			} // $accion == "idems"
			
			
			
			if ( $accion == "externo" ) {
				$causa = '<table id="tablaCausa">';					
					$causa.= '<tr><td colspan="4">'.$caratula.'</td></tr>';	
					$causa.= '<tr>';
						$causa.= '<td>Expte.:</td><td>'.$expediente.'</td>';
						$causa.= '<td>Ubica.:</td><td>'.$ubi.'</td>';
					$causa.= '</tr>';				  
					$causa.= '<tr>';
						$causa.= '<td>Tribunal:</td><td>'.$tri.'</td>';
						$causa.= '<td>Fecha:</td><td>'.$fecha.'</td>';
					$causa.= '</tr>';
					$causa.= '<tr>';
						$causa.= '<td>Firmante/s:</td><td colspan="3">'.ucwords(mb_strtolower($magistrados)).'</td>';					 
					$causa.= '</tr>';
				$causa.= '</table>';				
				
			} // $accion == "externo"
			
		} // ( $idf_antes != $id_fallo )
		
		
		// Voces		
		if ( trim($voces) != "" ) {
			$pos = strpos(trim($voces),"-");
			if ( $pos === false ) { $V[0] = $voces; }
			else { $V = explode("-", trim($voces)); }
			$v = trim($V[0]);
			for ( $i=1; $i < count($V); $i++ ) { $v.= " - ".trim($V[$i]); } 				
			$voces = $v;				
		} // if(trim($voces) != "")

		
		// Texto
		$texto = actualizarTxt($texto);
	
	
		if ( $accion == "idems" ){
			$sums.= '<div id="'.$tabla."_".$fallo.'_'.$sumario.'" class="ficha">';						
				$sums.= '<p class="voces">';
					if($thesauro != ""){$sums.= $thesauro." - "; }
					$sums.= $voces;
				$sums.= '</p>';
				$sums.= '<p class="texo">'.$texto.'</p>';
			$sums.= '</div>';
		} // $accion == "idems"
		
		
		if ( $accion == "externo" ){					
			$sums.= '<tr><td>';
				if($thesauro != ""){$sums.= $thesauro." - "; }
				$sums.= $voces;
				$sums.= '<br>';
				$sums.= $texto;	
		} // $accion == "externo" 
		
	
		
		$rs->MoveNext();		
	} // while
	
	
	if ( $accion == "idems" ) { $registros.= $causa."@@".$sums."@@".$wwwQr; }
	
	if ( $accion == "externo" ) { 
		
		// Parche para Sala 2 - Penales
		if ( $web != "" ){				
			$pos = strpos($web,"php?idF=");
			if ( $pos !== false ){ 
				 $P = explode("=",$web); //echo $P[1]; exit;
				 if ( $P[1] > 0 ) {
					 $sql2 = "SELECT sc2_fallos.web FROM sc2_fallos WHERE sc2_fallos.id_fallo LIKE '".$P[1]."' ";
					 $res2 = $db->Execute($sql2) or die("Error: $sql2. " . $db->ErrorMsg());		
					 $can2 = $res2->RecordCount(); 
					 if ( $can2 == 1 ){
					 	$www_penal = $res2->fields['web']; //echo $www_penal; exit;
						$web = $www_penal;
					 }
				 }
			} 
		}
		// Fin parche
		
		$registros = $caratula.'@@'.$expediente.'@@'.$ubi.'@@'.$tri.'@@'.$fecha.'@@'.ucwords(mb_strtolower($magistrados));	
		$registros.= '@@'.$sums."@@".$web."@@";
		//$registros.= strip_tags($f_completo);
		$registros.= $f_completo;	
	}
	return $registros;	
}


function webSegura($w){
	$neow = $w;
	$pos = strpos($w,":"); 
	if ($pos !== false){
		$W = explode(":",$w);
		$neow = "https:".$W[1];
	}

	return $neow;
}

function actualizarTxt($txt){
	// Reemplazar en idems posibles enlaces página anterior; cuando no había iframe
	
	// Expresión Regular
	$re = '/';	
		  $re.= '<a\s*';		
		  $re.= '([^>]+|[^\"]*|[^\']*)';
		  $re.= '(href\=[\'\"]';
		  $re.= 'https?\:\/\/wwwjuri\.jus\.mendoza\.gov\.ar';
		  $re.= '[0-9a-zA-ZáéíóúÁÉÍÓÚñÑ\=\&\/\.\_\?]+[\'\"])';
		  $re.= '([^>]+|[^\"]*|[^\']*)';
		  $re.= '>([^>]+|[0-9a-zA-ZáéíóúÁÉÍÓÚñÑ\.\,\:\-\s\/\_]+)';
		  $re.= '<\/a>';
		 //$re.= '<a\s*([^>]+|[^\"]*|[^\']*)(href\=['\"]https?\:\/\/wwwjuri\.jus\.mendoza\.gov\.ar[0-9a-zA-ZáéíóúÁÉÍÓÚñÑ\=\/\_\.\&\?]+['\"])([^>]+|[^\"]*|[^']*)>([^>]+|[0-9a-zA-ZáéíóúÁÉÍÓÚñÑ\.\,\:\-\s\/\_]+)<\/a>';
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