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


function rs2html(&$rs,$htmlspecialchars=true,$echo = true){
	$s ='';
	$rows=0;
	$docnt = false; 
	
	GLOBAL $gSQLMaxRows,$gSQLBlockRows,$ADODB_ROUND;

	if (!$rs) {
		printf(ADODB_BAD_RS,'rs2html');
		return false;
	}
	
	$salida = "";
	
		
	while (!$rs->EOF) {
	
		$tabla = ""; // tabla mysql origen de los datos
		// fallo
		$id_fallo = $fallo = $fecha = $expediente = $actor = $demandado = $objeto = $magistrados = $instancia = "";
		$sala = $circunscripcion = $tipo = $libro = $fojas = $ubicacion = $web = $f_completo = $escaneado = "";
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
		if(isset($rs->fields['web'])){$web = $rs->fields['web']; }																					
		if(isset($rs->fields['f_completo'])){$f_completo = $rs->fields['f_completo']; }																						
		if(isset($rs->fields['escaneado'])){$escaneado = $rs->fields['escaneado']; }																					
		if(isset($rs->fields['competencia'])){$competencia = $rs->fields['competencia']; }		
		
		// sumario
		$sumario = $materia = $thesauro = $voces = $texto = $origen = "";
		$voto = $adhiereV = $disidente = $adhiereD = "";
		$minoria = $adhiereM = $ampliatorio = $adhiereA = "";
		$otrovoto = $adhiereO = "";
		
		if(isset($rs->fields['sumario'])){$sumario = $rs->fields['sumario']; }
		if(isset($rs->fields['materia'])){$materia = $rs->fields['materia']; }
		if(isset($rs->fields['thesauro'])){$thesauro = $rs->fields['thesauro']; }
		if(isset($rs->fields['voces'])){$voces = $rs->fields['voces']; }
		if(isset($rs->fields['texto'])){$texto = $rs->fields['texto']; }
		if(isset($rs->fields['origen'])){$origen = $rs->fields['origen']; } //echo "origen: ".$origen; exit;
		
		
		if(isset($rs->fields['voto'])){$voto = $rs->fields['voto']; }
		if(isset($rs->fields['adhiereV'])){$adhiereV = $rs->fields['adhiereV']; }
		if(isset($rs->fields['disidente'])){$disidente = $rs->fields['disidente']; }
		if(isset($rs->fields['adhiereD'])){$adhiereD = $rs->fields['adhiereD']; }
		if(isset($rs->fields['minoria'])){$minoria = $rs->fields['minoria']; }
		if(isset($rs->fields['adhiereM'])){$adhiereM = $rs->fields['adhiereM']; }
		if(isset($rs->fields['ampliatorio'])){$ampliatorio = $rs->fields['ampliatorio']; }
		if(isset($rs->fields['adhiereA'])){$adhiereA = $rs->fields['adhiereA']; }
		if(isset($rs->fields['otrovoto'])){$otrovoto = $rs->fields['otrovoto']; }
		if(isset($rs->fields['adhiereO'])){$adhiereO = $rs->fields['adhiereO']; }
		
		
		
		
		// referencias
		$normativa = ""; 
		if(isset($rs->fields['normativa'])){$normativa = $rs->fields['normativa']; }
		/*
		$id_norma = $norma = $descripcion = $numero = $articulo = $tipo_norma = $ano = $inciso = $provincia = "";
		if(isset($rs->fields['id_norma'])){$id_norma = $rs->fields['id_norma']; }
		if(isset($rs->fields['norma'])){$norma = $rs->fields['norma']; }
		if(isset($rs->fields['descripcion'])){$descripcion = $rs->fields['descripcion']; }
		if(isset($rs->fields['numero'])){$numero = $rs->fields['numero']; }
		if(isset($rs->fields['articulo'])){$articulo = $rs->fields['articulo']; }
		if(isset($rs->fields['tipo_norma'])){$tipo_norma = $rs->fields['tipo_norma']; }
		if(isset($rs->fields['ano'])){$ano = $rs->fields['ano']; }
		if(isset($rs->fields['inciso'])){$inciso = $rs->fields['inciso']; }
		if(isset($rs->fields['provincia'])){$provincia = $rs->fields['provincia']; }
		*/


		
// Normativa		
		if($normativa != ""){
			// r.norma, r.descripcion, r.numero, r.articulo, r.tipo, r.inciso, r.ano, r.provincia
			
			$norma = ""; 
						
			$pos = strpos($normativa,'|');
			if ( $pos === false ){	//echo "normativa: ". $normativa; exit; 
				$N[0] = $normativa;				
			} else{ $N = explode('|',$normativa); }
			
			for ( $i = 0; $i < count($N); $i++ ){
				$pos2 = strpos($N[$i],'#');				
				if($pos2 !== false){					
					$Nn = explode("#",$N[$i]);
					$norma.= '<br>';	
										
					switch($Nn[0]){
						case "ACO": $norma.= "Acordada ";  
							//$norma.= number_format((int)$Nn[2],0,'','.')." ";
						break; 					
//						case "CAD": $norma.= "Código Aduanero "; $tipoN = "C"; break; 
//						case "CAL": $norma.= "Código Alimentario "; $tipoN = "C"; break; 
//						case "CCC": $norma.= "Código Civil y Comercial "; $tipoN = "C";; break; 
//						case "CCI": $norma.= "C&oacute;digo Civil "; $tipoN = "C"; break; 
//					    case "CCO": $norma.= "Código de Comercio "; $tipoN = "C"; break; 
//						case "CFA": $norma.= "Código de Faltas "; $tipoN = "C"; break; 
//						case "CFP": $norma.= "Código Fiscal "; $tipoN = "C"; break; 
//						case "CMI": $norma.= "Código Minero "; $tipoN = "C"; break; 
//						case "CON": $norma.= "Constitución Nacional "; $tipoN = "C"; break; 
//						case "CONM": $norma.= "Constitución Provincial "; $tipoN = "C"; break; 
//						case "CPA": $norma.= "Código Procesal Administrativo "; $tipoN = "C"; break; 
//						case "CPC": $norma.= "Código Procesal Civil "; $tipoN = "C"; break; 
//						case "CPCT": $norma.= "Código Procesal Civil, Comercial y Tributario "; $tipoN = "C"; break; 
						case "CPE": $norma.= "C&oacute;digo Penal "; $tipoN = "C"; break; 
//						case "CPL": $norma.= "Código Procesal Laboral "; $tipoN = "C"; break; 
						case "CPP": $norma.= "C&oacute;digo Procesal Penal "; $tipoN = "C"; break; 
						case "DEC": $norma.= "Decreto "; break; 
//						case "DLE": $norma.= "Decreto Ley "; break; 
//						case "LEA": $norma.= "Ley General de Aguas"; break; 
						case "LEY": $norma.= "Ley "; break; 
//						case "LPA": $norma.= "Ley 3918 "; $tipoN = "C"; break; 
//						case "ORD": $norma.= "Ordenanza "; break; 
						case "RES": $norma.= "Resoluci&oacute;n "; break; 
						//default: $norma.= " "; break;
					} // 
					
					if( $Nn[2] != ""  && $tipoN != "C" ) { $norma.= number_format((int)$Nn[2],0,'','.').' '; }
					
					if( $Nn[3] != "" ){ $norma.= 'art. '.$Nn[3].' '; }
					
					if( $Nn[4] != "" ){ $norma.= ''.$Nn[4].' '; }
					
					if( $Nn[5] != "" ){ $norma.= 'inc. '.$Nn[5].' '; }
					
					
				} // if ($pos2 === false)
			} // for $i			
		} // if($normativa != "")
		
// Voces		
		if(trim($voces) != ""){
			$pos = strpos(trim($voces),"-");
			if($pos === false){$V[0] = $voces; }
			else{
				$V = explode("-", trim($voces));
			}
			$v = trim($V[0]);
			for($i=1; $i < count($V); $i++ ){
				$v.= " - ".trim($V[$i]);
			} // for
			
			$voces = $v;				
		} // if(trim($voces) != "")

// Carátula		
		$caratula = "";
		if($actor != ""){$caratula = trim($actor); }
		if($demandado != ""){
			if($caratula != ""){$caratula.= " ".trim($demandado); }
			else{$caratula = trim($demandado); }
		}
		if($objeto != ""){
			if($caratula != ""){$caratula.= " ".trim($objeto); }
			else{$caratula = trim($objeto); }
		}
		if ( strlen($caratula) == 255 ) { $caratula.= "..."; }

// Tipo				
		$ti = "";
		switch(strtoupper($tipo)) {
			case "A": $ti = "Auto"; break;
			case "S": $ti = "Sentencia"; break;
			case "CP": $ti = "Corte en Pleno"; break;
			case "P": $ti = "Plenario"; break;
			default: $ti = "Sentencia"; break;
		} // switch	
		$tipo = $ti;		
		

// Instancia		
		if($instancia != ""){
			$ins = substr($instancia, 0, 2);
			$num = substr($instancia,2); //echo $num; exit;
			$tri = "";
			switch(strtoupper($ins)){
				case "SC": 
					$tabla = "sc";
					$tri = "SUPREMA CORTE DE JUSTICIA"; 
					if ( $competencia != "" ) {
						switch ($competencia){
							case "ORI": $tri.= " - COMPETENCIA ORIGINARIA"; break;
							case "REC": $tri.= " - COMPETENCIA RECURSIVA"; break;
							case "S1": $tri.= " - SALA PRIMERA"; break;
							case "S2": $tri.= " - SALA SEGUNDA"; break;
						}
					} else {
						if($sala == "1"){$tri.= " - SALA PRIMERA"; }
						if($sala == "2"){$tri.= " - SALA SEGUNDA"; }	
					}
				break;
				case "CC": $tabla = "cc"; $tri = $num."&#186; C&#193;MARA EN LO CIVIL, COMERCIAL Y MINAS"; break;
				case "CF": $tabla = "cc"; $tri = "C&#193;MARA DE APELACIONES DE FAMILIA"; break;
				case "CT": $tabla = "cc"; $tri = $num."&#186; C&#193;MARA DEL TRABAJO"; break;
				case "CR": $tabla = "cc"; $tri = $num."&#186; C&#193;MARA EN LO CRIMINAL"; break;
				case "CA": $tabla = "cc"; $tri = "C&#193;MARA DE APELACIÓN EN LO CRIMINAL"; break;
				case "CM": $tabla = "cc"; $tri = "C&#193;MARA PENAL DE MENORES"; break;				
			} // switch
		} // if($instancia != "")

// Parche competencia

		if ($competencia != ""){
			$tri = "SUPREMA CORTE DE JUSTICIA"; 
			switch($competencia){
				case "S1":  $tri.= " - SALA PRIMERA"; break;
				case "S2":	$tri.= " - SALA SEGUNDA"; break;
				case "ORI": $tri.= " - COMPETENCIA ORIGINARIA"; break;
				case "REC": $tri.= " - COMPETENCIA RECURSIVA"; break;
			}
		}

// Fin Parche competencia


// Circunscripción		
		if($circunscripcion != "" && strtoupper($ins) != "SC"){
			switch($circunscripcion){
				case "1": $tri.= " - PRIMERA CIRCUNSCRIPCION"; break;
				case "2": $tri.= " - SEGUNDA CIRCUNSCRIPCION"; break;
				case "3": $tri.= " - TERCERA CIRCUNSCRIPCION"; break;
				case "4": $tri.= " - CUARTA CIRCUNSCRIPCION"; break;
			} // switch
		} // if($circunscripcion != "" && strtoupper($ins) != "SC")



// www para Qr
		//$wwwQr = 'https://wwwjuri.jus.mendoza.gov.ar/bib/jurisp/sumfal.php?fallo=';
		$wwwQr = 'sumfal.php?fallo=';
		$wwwQr.= base64_encode($fallo);
		$wwwQr.= '&tabla=';
		$wwwQr.= base64_encode($tabla);	// echo $wwwQr; exit;
		
		
		$falloEncode = base64_encode($fallo);
		$tablaEncode = base64_encode($tabla);
// externo		
		$externo = '<a class="enlace_Salir" ';
		$externo.= 'target="'.$fallo.'" ';
		$externo.= 'href="'.$wwwQr.'"';
		$externo.= '><i class="fa-solid fa-arrow-up-right-from-square"></i></a>';
		
		
// Magistrados		
		if(trim($magistrados) != ""){
			$M = explode("-", trim($magistrados));
			$m = trim($M[0]);
				for($i=1; $i < count($M); $i++ ){
					$m.= " - ".trim($M[$i]);
				} // for
				$magistrados = $m;
		} // if(trim($magistrados) != "")

// Origen		
		if($origen == ""){$origen = 0; }
		$ori = "";
		switch($origen){
			case 0: $ori = "Oficina de Jurisprudencia"; break;
			case 1: $ori = "Tribunal de Origen"; break;			
			default: $ori = "Oficina de Jurisprudencia"; break;
		} // switch

// Libro - Fojas		
		if($libro != "" && $fojas != "" && $fojas != "000"){
			$ubi = "L".substr($libro,0,1)." ".substr($libro,1)."-".$fojas;
		}else{ $ubi = ""; }


// Web - f_completo - escaneado
		if( $web == "" ) {
			if ( $f_completo != "" ){ // $web = 'fallo.php?fallo='.$fallo.'&tabla='.$tabla; 
				$web = 'fal.php?fallo=';
				$web.= base64_encode($fallo);
			    $web.= '&tabla=';
			    $web.= base64_encode($tabla);	// echo $web; exit;	
			} else {
				if( $escaneado != "" ){ $web = '../../../jurisprudencia/escaneados/'.$escaneado; }
			}
		}

	
//echo "texto: ".$texto."<hr>"; exit;		
		
// Texto 
		// Reemplazar en idems posibles enlaces página anterior; cuando no había iframe		
		
$patron = '/<a\b[^>]*href="([^"]*wwwjuri.jus.mendoza.gov.ar\/jurisprudencia\/consultar\/index.php[^"]*)"[^>]*>(.*?)<\/a>/si';
// Obtener todos los enlaces que contienen la cadena "wwwjuri.jus.mendoza.gov.ar/jurisprudencia/consultar/index.php"
//preg_match_all($patron, $texto, $enlaces, PREG_SET_ORDER);

if (preg_match_all($patron, $texto, $coincidencias, PREG_SET_ORDER)) {
   
    foreach ($coincidencias as $coincidencia) { 
		
		//print_r($coincidencia); exit;
        
		$href = '';
        $title = '';
        $target = '';
		$contenido = $coincidencia[2]; //echo "<br>contenido: ".$contenido."<hr>";exit;

        preg_match('/title="([^"]*)"/i', $coincidencia[0], $coincidencia_title);
        if (isset($coincidencia_title[1])) {
            $title = $coincidencia_title[1];
        }

        preg_match('/target="([^"]*)"/i', $coincidencia[0], $coincidencia_target);
        if (isset($coincidencia_target[1])) {
            $target = $coincidencia_target[1];
        }


        preg_match('/href="([^"]*)"/i', $coincidencia[0], $coincidencia_href);
        if (isset($coincidencia_href[1])) {
            $href = $coincidencia_href[1];
			
			if ( strpos($href,"?") !== false ) {
				$H = explode("?",$href);
				if ( strpos($H[1],"&") != false ) { echo $H[1]."<br>";
					$F = explode("&",$H[1]);  print_r($F); //exit;	
					
					$idemfallo = $idemsumario = $idemexpediente = $idemtabla = $destino = "";
					$neo_href = 'https://wwwjuri.jus.mendoza.gov.ar/bib/jurisp/sumfal.php';				
					
					for ( $i = 0; $i < count($F); $i++ ) {
						if ( strpos($F[$i],"=") != false ) {
							$G = explode("=",$F[$i]); //print_r($G); //exit;
							switch( trim($G[0]) ) {
								case "fallo": $idemfallo = 'fallo='.base64_encode($G[1]); 
									$destino = $G[1]; 
								break;
								case "sumario": $idemsumario = 'sumario='.base64_encode($G[1]); break;
								case "expediente": $idemexpediente = 'expediente='.base64_encode($G[1]); break;
								case "t": $idemtabla = 'tabla='.base64_encode(trim($G[1])); break;									
							}// switch								
						} // if						
					} // for $i
					 
					if ( ($idemfallo != "" || $idemexpediente != "") && $idemtabla != "" ){
						$neo_href.= '?';
						if ( $idemfallo != "" ) { $neo_href.= $idemfallo; }
						if ( $idemexpediente != "" ) { $neo_href.= "&".$idemexpediente; }
						if ( $idemtabla != "" ) { $neo_href.= "&".$idemtabla; }
					}					
					//echo "<br>".$neo_href."<br>"; //exit;
				}
				
			} // if
			
        }
		//echo "<br>neo ".$neo_href."<br>"; //exit;
        
		//echo "<br>href: $href,<br>title: $title, <br>target: $target<br>contenido: $contenido<br>";
		
		$final = '<a target="'.$destino.'" href="'.$neo_href.'">'.$contenido.'</a>';
						
	   // echo '<br>'.$final."<hr>"; //exit;
		$texto = str_replace($coincidencia[0],$final,$texto);
		
		
    } // foreach
} else {
   // echo "No se encontró ningún enlace con href, title y target que contenga la cadena especificada";
}

			
// Votos
	$votacion = "";	
	
	// Preopinante
	/*if ( $voto != "" ) {	
		
		$pos = strpos($voto,'-');		
		if ( $pos === false ){	
			// ¿Es minonía?
			if ( trim(strtoupper($voto)) == trim(strtoupper($minoria)) ) { 
				$votacion = 'Voto en Minor&iacute;a '; 
				if ( trim(strtoupper($voto)) == "DAY" || trim(strtoupper($voto)) == "ORBELLI" ){
					
					 
				} else { $votacion.= 'Dr. '; }
			}
		}
		
	
		$votacion = armar_votacion($voto,$adhiereV);
		$votacion = "Voto";
		$pos = strpos($voto,'-');		
		if ( $pos !== false ){	
			// Más de un juez
			$Votos = explode('-',$voto);	
			$Votos_aux = array();			
			// Eliminar espacios en blanco al inicio y al final de cada elemento
			$Votos = array_map('trim', $Votos);
			
			foreach ($Votos as $apellido_juez) {
    			// Determinar el prefijo según el valor del nombre
				if ( trim(strtoupper($apellido_juez)) === "DAY" || trim(strtoupper($apellido_juez)) === "ORBELLI") {
					$prefijo = 'Dra.';
				} else {
					$prefijo = 'Dr.';
				}
				$Votos_aux[] = "$prefijo $apellido_juez";
			}			
			// Convertir el array a un string separado por comas
			$votacion.= implode(', ', $Votos_aux);			
		} else{
			// Solo un juez
			if ( trim(strtoupper($voto)) == trim(strtoupper($minoria)) ) { $votacion.= ' en Minor&iacute;a'; }
			if ( trim(strtoupper($voto)) == "DAY" ||  trim(strtoupper($voto)) == "ORBELLI" ){$votacion.= ' Dra. '; }
			else { $votacion.= ' Dr. '; }
			$votacion.= trim($voto);			
		}
		// Adhiere voto preopinante
		if ( $adhiereV != "" ) {
			$pos = strpos($adhiereV,'-');
			if ( $pos !== false ){	
				$Votos = explode('-',$adhiereV);
				$Votos = array_map('trim', $Votos);	
				$votacion.= " - Adhieren Dres.: ".implode(", ", $Votos);		
			} else {
				$votacion.= " - Adhiere: ".trim($adhiereV);
			}
		}
		
	} // $voto != ""
	
	if ( $disidente != "" ){	
		$pos = strpos($disidente,'-');
		if ( $pos !== false ){	
			$Votos = explode('-',$disidente);	
			// Eliminar espacios en blanco al inicio y al final de cada elemento
			$Votos = array_map('trim', $Votos);
			// Convertir el array a un string separado por comas
			$votacion = "Voto en Disidencia Dres.: ".implode(", ", $Votos);			
		} else{
			$votacion = "Voto en Disidencia: ". trim($disidente);
		}
		
		if ( $adhiereD != "" ) {
			$pos = strpos($adhiereV,'-');
			if ( $pos !== false ){	
				$Votos = explode('-',$adhiereD);
				$Votos = array_map('trim', $Votos);	
				$votacion.= " - Adhieren Dres.: ".implode(", ", $Votos);		
			} else {
				$votacion.= " - Adhiere: ".trim($adhiereD);
			}
		
		}	
	}
	
	if ( $ampliatorio != "" ){	
		$pos = strpos($ampliatorio,'-');
		if ( $pos !== false ){	
			$Votos = explode('-',$ampliatorio);	
			// Eliminar espacios en blanco al inicio y al final de cada elemento
			$Votos = array_map('trim', $Votos);
			// Convertir el array a un string separado por comas
			$votacion = "Voto Ampliatorio Dres.: ".implode(", ", $Votos);			
		} else{
			$votacion = "Voto Ampliatorio: ". trim($ampliatorio);
		}
		
		if ( $adhiereA != "" ) {
			$pos = strpos($adhiereA,'-');
			if ( $pos !== false ){	
				$Votos = explode('-',$adhiereA);
				$Votos = array_map('trim', $Votos);	
				$votacion.= " - Adhieren Dres.: ".implode(", ", $Votos);		
			} else {
				$votacion.= " - Adhiere: ".trim($adhiereA);
			}		
		}		
	}
	
	if ( $otrovoto != "" ){	
		$pos = strpos($otrovoto,'-');
		if ( $pos !== false ){	
			$Votos = explode('-',$otrovoto);	
			// Eliminar espacios en blanco al inicio y al final de cada elemento
			$Votos = array_map('trim', $Votos);
			// Convertir el array a un string separado por comas
			$votacion = "Por su Voto Dres.: ".implode(", ", $Votos);			
		} else{
			$votacion = "Por su Voto: ". trim($otrovoto);
		}
		
		if ( $adhiereO != "" ) {
			$pos = strpos($adhiereO,'-');
			if ( $pos !== false ){	
				$Votos = explode('-',$adhiereO);
				$Votos = array_map('trim', $Votos);	
				$votacion.= " - Adhieren Dres.: ".implode(", ", $Votos);		
			} else {
				$votacion.= " - Adhiere: ".trim($adhiereO);
			}		
		}		
	}
	
	*/
	if ( trim($voto) != "" ) {
		$votacion = 'Voto ';
		$votacion.= armar_votacion($voto,$minoria);
		if ( trim($adhiereV) != "" ){
			$votacion.= ' - Adhiere: ';
			$votacion.= armar_votacion($adhiereV,"");
		}
	}
	
	if ( trim($disidente) != "" ) {
		$votacion = 'Voto en Disidencia ';
		$votacion.= armar_votacion($disidente,"");
		if ( trim($adhiereD) != "" ){
			$votacion.= ' - Adhiere: ';
			$votacion.= armar_votacion($adhiereD,"");
		}
	}
	
	if ( trim($ampliatorio) != "" ) {
		$votacion = 'Voto Ampliatorio ';
		$votacion.= armar_votacion($ampliatorio,"");
		if ( trim($adhiereA) != "" ){
			$votacion.= ' - Adhiere: ';
			$votacion.= armar_votacion($adhiereA,"");
		}
	}
	
	if ( trim($otrovoto) != "" ) {
		$votacion = 'Voto ';
		$votacion.= armar_votacion($otrovoto,"");
		if ( trim($adhiereO) != "" ){
			$votacion.= ' - Adhiere: ';
			$votacion.= armar_votacion($adhiereO,"");
		}
	}
	
//	$voto = $adhiereV = $disidente = $adhiereD = "";
//	$minoria = $adhiereM = $ampliatorio = $adhiereA = "";
//	$otrovoto = $adhiereO = "";

	





//*********************************************************************************************
		
		$registro = '<div id="'.$tabla."_".$fallo.'_'.$sumario.'" class="ficha">';
			
// Seleccionar			
			$registro.= '<div class="row">';
				$registro.= '<div class="c100 izq nimp">';
				
					$registro.= '<span class="eti">Seleccionar </span>
								 <input class="chk_fs" type="checkbox" id="c_'.$tabla.'_'.$fallo.'_'.$sumario.'" onchange="eligeFS(this)">';
				
				$registro.= '</div>';
			$registro.= '</div>';
			
// Materia			
			$registro.= '<div class="row">';
				$registro.= '<div class="c100 der materia">'.$materia.'</div>';
			$registro.= '</div>';
			
// Tesauro			
			$registro.= '<div class="row">';
				$registro.= '<div class="c100 voces">';
					if($thesauro != ""){$registro.= $thesauro." - "; }
					$registro.= $voces;
				$registro.='</div>';
			$registro.= '</div>';
			
// Texto 			
			$registro.= '<div class="row">';
				$registro.= '<div class="c100 texto">'.$texto;
// Votación					
					if ( $votacion != "" ) { $registro.= '<br><span class="votacion">'.$votacion.'</span>'; }
				$registro.= '</div>';
			$registro.= '</div>';
			

			
				
			
// Blanco			
			$registro.= '<div class="row">';
				$registro.= '<div class="c100"> </div>';
			$registro.= '</div>';

// Expediente			
			$registro.= '<div class="row">';
				$registro.= '<div class="c100 expte">';
					$registro.= '<span class="eti">Expte: </span>'.trim($expediente).' - '.mb_strtoupper($caratula);
					$registro.= '&nbsp;&nbsp;&nbsp;'.$externo;
				$registro.= '</div>';
			$registro.= '</div>';

// Fecha - Tipo			
			$registro.= '<div class="row">';
				$registro.= '<div class="c100 fecha"><span class="eti">Fecha: </span>'.$fecha.' - '.$tipo.'</div>';
			$registro.= '</div>';

// Tribunal			
			$registro.= '<div class="row">';
				$registro.= '<div class="c100 trib"><span class="eti">Tribunal: </span>'.$tri.'</div>';
			$registro.= '</div>';

// Firmantes			
			$registro.= '<div class="row">';
				$registro.= '<div class="c100 juez"><span class="eti">Magistrados: </span>'.mb_strtoupper($magistrados).'</div>';
			$registro.= '</div>';

// Ubicación				
			$registro.= '<div class="row">';
				$registro.= '<div class="c100 ubi">';
				if($ubi != ""){ $registro.= '<span class="eti">Ubicaci&oacute;n: </span>'.$ubi; }
				$registro.= '</div>';
			$registro.= '</div>';
			

// Origen 	
		/*		
			$registro.= '<div class="row">';
				$registro.= '<div class="c100"><span class="eti">Fuente: </span>'.$ori.'</div>';
			$registro.= '</div>';
		*/
		
// Normativa
		/*
			if($normativa != ""){
				$registro.= '<div class="row">';
					$registro.= '<div class="c100"><span class="eti">Normativa: </span></div>';
				$registro.= '</div>';
				$registro.= $norma;
			}
		*/
		
// Enlace Fallo	
									
			$registro.= '<div class="row"><div class="c100 der enlace">';
				if($web != ""){
					$registro.= '<a class="linkfallo" href="'.$web.'" target="_blank" title="Fallo">';
						$registro.= '<i class="fa-regular fa-file-lines"></i>';
						$registro.= '<span class="lft">Fallo</span>';
					$registro.= '</a>'; 					
				}
				
			$registro.= '</div></div>';				
		
		
		$registro.= '</div>';
		
		$s.= $registro;		
		$rows += 1;
		if ($rows >= $gSQLMaxRows) {
			$rows = "<p>Truncated at $gSQLMaxRows</p>";
			break;
		} // switch
		
		$rs->MoveNext();
		
	// additional EOF check to prevent a widow header
		if (!$rs->EOF && $rows % $gSQLBlockRows == 0) {
	
		//if (connection_aborted()) break;// not needed as PHP aborts script, unlike ASP
			if ($echo) print $s . "";
			else $html .= $s ."";
			//$s = $hdr;
		}
	} // while
	return $s; exit;
}
 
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



function armar_votacion($votantes,$voto_minoria){
	
	$votacion_sale = '';
	
	$pos = strpos($votantes,'-');
	if ( $pos !== false ){	
		// Más de un juez
		$Votos = explode('-',$votantes);
		// Eliminar espacios en blanco al inicio y al final de cada elemento
		$Votos = array_map('trim', $Votos);
				
		$Votos_aux = array();		
		foreach ($Votos as $apellido_juez) {
    		// Determinar el prefijo según el valor del nombre
			if ( trim(strtoupper($apellido_juez)) === "DAY" || trim(strtoupper($apellido_juez)) === "ORBELLI") {
				$prefijo = 'Dra.';
			} else {
				$prefijo = 'Dr.';
			}
			$Votos_aux[] = "$prefijo $apellido_juez";
		} // foreach			
		
		// Convertir el array a un string separado por comas
		$votacion_sale.= implode(', ', $Votos_aux);				
	
	} else {
		// Solo un juez
		if ( $voto_minoria != "" ) { // Voto en Minoría
			if ( trim(strtoupper($votantes)) == trim(strtoupper($voto_minoria)) ) { $votacion_sale.= ' en Minor&iacute;a'; }
		}
		
		if ( trim(strtoupper($votantes)) == "DAY" ||  trim(strtoupper($votantes)) == "ORBELLI" ){
				$votacion_sale.= ' Dra. '; 
		}
		else { $votacion_sale.= ' Dr. '; }
		$votacion_sale.= trim($votantes);	
			
	}
	
	
	
	
	
	
	return $votacion_sale;
	
/*
$votacion = "Voto";
		$pos = strpos($voto,'-');		
		if ( $pos !== false ){	
			// Más de un juez
			$Votos = explode('-',$voto);	
			$Votos_aux = array();			
			// Eliminar espacios en blanco al inicio y al final de cada elemento
			$Votos = array_map('trim', $Votos);
			
			foreach ($Votos as $apellido_juez) {
    			// Determinar el prefijo según el valor del nombre
				if ( trim(strtoupper($apellido_juez)) === "DAY" || trim(strtoupper($apellido_juez)) === "ORBELLI") {
					$prefijo = 'Dra.';
				} else {
					$prefijo = 'Dr.';
				}
				$Votos_aux[] = "$prefijo $apellido_juez";
			}			
			// Convertir el array a un string separado por comas
			$votacion.= implode(', ', $Votos_aux);			
		} else{
			// Solo un juez
			if ( trim(strtoupper($voto)) == trim(strtoupper($minoria)) ) { $votacion.= ' en Minor&iacute;a'; }
			if ( trim(strtoupper($voto)) == "DAY" ||  trim(strtoupper($voto)) == "ORBELLI" ){$votacion.= ' Dra. '; }
			else { $votacion.= ' Dr. '; }
			$votacion.= trim($voto);			
		}
		// Adhiere voto preopinante
		if ( $adhiereV != "" ) {
			$pos = strpos($adhiereV,'-');
			if ( $pos !== false ){	
				$Votos = explode('-',$adhiereV);
				$Votos = array_map('trim', $Votos);	
				$votacion.= " - Adhieren Dres.: ".implode(", ", $Votos);		
			} else {
				$votacion.= " - Adhiere: ".trim($adhiereV);
			}
		}
*/
}
?>