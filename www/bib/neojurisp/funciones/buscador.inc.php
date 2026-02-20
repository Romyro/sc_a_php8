<?php
header('Content-Type: text/html; charset=UTF-8');

function registros($db,$rs,$ca,$tabla,$accion){
	
	$registros = "";	
	//$suma = 0;
	if ( $accion == "listarVoces") {}
	
	while (!$rs->EOF) {		
		// fallo
		$id_fallo = $fallo = $fecha = $expediente = $actor = $demandado = $objeto = $magistrados = $instancia = "";
		$sala = $circunscripcion = $tipo = $libro = $fojas = $ubicacion = $f_completo = $web = "";	
			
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
		
		// sumario
		$sumario = $materia = $thesauro = $voces = $texto = $origen = "";
		$mantieneF = $mantieneS = "";
		
		if(isset($rs->fields['sumario'])){$sumario = $rs->fields['sumario']; }
		if(isset($rs->fields['materia'])){$materia = $rs->fields['materia']; } //echo $materia; exit;
		if(isset($rs->fields['thesauro'])){$thesauro = $rs->fields['thesauro']; }
		if(isset($rs->fields['voces'])){$voces = $rs->fields['voces']; }
		if(isset($rs->fields['texto'])){$texto = $rs->fields['texto']; }
		if(isset($rs->fields['origen'])){$origen = $rs->fields['origen']; } //echo "origen: ".$origen; exit;
		if(isset($rs->fields['mantieneF'])){$mantieneF = $rs->fields['mantieneF']; }
		if(isset($rs->fields['mantieneS'])){$mantieneS = $rs->fields['mantieneS']; }
				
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
							
		// Tribunal - Instancia
		$tri = "";		
		if( $instancia != "" ) {
			$ins = substr($instancia, 0, 2);
			$num = substr($instancia,2); //echo $num; exit;
			switch ( strtoupper($ins) ) {
				case "SC": 
					$tabla = "sc";
					$tri = "Suprema Corte de Justicia"; 
					if($sala == "1"){$tri.= " - Sala Primera"; }
					if($sala == "2"){$tri.= " - Sala Segunda"; }					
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
		$ubi = "";	
		if ( $libro != "" && $fojas != "" && $fojas != "000" ) {
			$ubi = "L".substr($libro,0,1)." ".substr($libro,1)."-".$fojas;
		}	
		
		// Thesauro - Voces
		if ( trim($thesauro) != "" ) { $voces = $thesauro." - ".$voces; }
		
		
/////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
		
		// Campo para $accion = listarVoces
		$v = "";		
		if(isset($rs->fields['v'])){$v = $rs->fields['v']; }
		
		if ( $accion == "listarVoces") {
			$registros.= '<a title="'.$v.'" href="javascript:void(0)" onclick="elegirVoz(\''.$v.'\',\''.$tabla.'\')">'.$v.'</a>';
		}
		
/////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////		
		
		$rs->MoveNext();		
	} // while
	
	return $registros;	
}
	
	
?>