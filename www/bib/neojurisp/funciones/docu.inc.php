<?php
header('Content-Type: text/html; charset=UTF-8');

function registros($db,$rs,$ca,$tabla,$accion){
	
	$registros = "";
	
	if ( $accion == "losSumarios" ) {
		//$registros = '<div class="accordion-item" data-panel-id="nesting-sumarios">Sumarios: '.$ca.'</div>';
		//$registros.= '<div class="accordion-panel" id="nesting-sumarios">';
		//$registros = '<div class="caja">Sumarios: '.$ca.'</div>';
		//$registros.= '<div class="subcaja" id="nesting-sumarios">';
	}
	
	
	if ( $accion == "lasVoces" ) { $V = array(); }
	
	if ( $accion == "losSucesores" ) { 	}
	
	if ( $accion == "buscarVoz" ){ }
	
	if( $accion == "buscarMaterias" ){ 
		$registros = array();
		
	}
		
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
		
		
		// Campos para $accion = "losSucesores" y para $accion = "loisPrecedentes"
		$aaF = $cF = $flf = "";
		if(isset($rs->fields['aaF'])){$aaF = $rs->fields['aaF']; }
		if(isset($rs->fields['cF'])){$cF = $rs->fields['cF']; } // cant de fallos por año
		if(isset($rs->fields['flf'])){$flf = $rs->fields['flf']; } // fallo_libro_fojas
		
		
		// Campo para $accion = buscarMaterias
		$cS = "";
		if(isset($rs->fields['cS'])){$cS = $rs->fields['cS']; }
		
		// Campo para $accion = lasVoces - thesauro voces	
		//$thvo = ""; 
		//if(isset($rs->fields['thvo'])){$thvo = $rs->fields['thvo']; }
		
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
		
		
		
		
		if( $accion == "buscarMaterias") {
			array_push($registros,$materia."|".$cS);	
		}
		
		
		/*if ( $accion == "buscarVoz" ){ 
			
			if ( $materia_anterior != $materia ){
				if ( $registros == "" ) { $registros.= '<button class="accordion">'.$materia.'</button>'; }
				else { $registros.= '</div><button class="accordion">'.$materia.'</button>'; }				
			} 
			$registros.= '<br><br>'.$voces.'<br>'.$texto.'<br>'.$fecha.'<br>';
			$materia_anterior = $materia;			
			
		}*/
		
		
		if ( $accion == "losPrecedentes" ) {
			$registros.= procesarEnlaces($tabla,$aaF,$cF,$flf);
		}
		
		if ( $accion == "losSucesores" ) {
			$registros.= procesarEnlaces($tabla,$aaF,$cF,$flf);
		} 
		
		if ( $accion == "lasVoces" ){$registros = procesarVoces($fallo,$voces,$tabla); }
		
		
		if ( $accion == "losSumarios" ) {
			$registros.= '<div id="f_'.$fallo.'|s_'.$sumario.'" class="ficha">';
				//$registros.= crearEtiquetas($db,$fallo,$tabla,$voces);
				$registros.= '<div class="s_materia">'.$materia.'</div>';
				$registros.= '<div class="s_voces">'.$voces.'</div>';
				$registros.= '<div class="s_texto">'.$texto.'</div>';
			$registros.= '</div>'; 
		}
		
		
		if ( $accion == "buscarVoz" ) {
			$registros.= '<div id="f_'.$fallo.'|s_'.$sumario.'">';
				$registros.= $voces."<br>".$texto;
				$registros.= "<br>".$fecha." ".$caratula;
				if ( $ubi != "" ){
					$registros.= '<br><a href="javascript:void(0)" onclick="examinar(\''.$fallo.'\',\''.$tabla.'\')">'.$ubi.'</a>';
				} else {
					$registros.= '<br><a href="javascript:void(0)" onclick="examinar(\''.$fallo.'\',\''.$tabla.'\')">Ver</a>';
				}
			$registros.= '</div>'; 
		}
	
		
		$rs->MoveNext();		
	} // while
	
	if ( $accion == "losSumarios" ) {
			//$registros.= '</div>'; 
		}
	
	if ( $accion == "esFallo" && $ca == 1 ) {
			$registros.= strtoupper($caratula)."@@";
			$registros.= $tri."@@";
			$registros.= ucwords(mb_strtolower($magistrados))."@@";
			$registros.= $fecha."@@";
			$registros.= $expediente."@@";
			$registros.= $ubi;
	}// ( $accion == "esFallo" && $ca == 1 )
	
	
	if ( $accion == "lasVoces" ){
		//$registros = crearEtiquetas($db,$fallo,$tabla,$V);
		//print_r($V); exit;
		
	}
	
	return $registros;	
}




function procesarEnlaces($tabla,$aaF,$cF,$flf){
	// $flf: $fallo, $libro, $fojas
	$enlaces = $e = "";
	$w = 'docu.php?fst=';
		
	$Aux = array();
	
	$pos = strpos($flf, "|"); 	
	if ( $pos === false ) { array_push($Aux,$flf); } 		
	else { $Aux = explode("|",$flf); }
	
	for ( $i = 0; $i < count($Aux); $i++ ) {
		$V = explode("_",$Aux[$i]); //print_r($V); exit;
		$e.= '<a target="\''.$V[0].'\'" ';
		$e.= 'href="'.$w.base64_encode($V[0]."&0&".$tabla).'">';
		$e.= 'L'.substr($V[1],0,1)." ".substr($V[1],1)."-".$V[2].'</a>';		
	}
	
	$enlaces = '<div class="accordion-item" data-panel-id="nesting-'.$aaF.'">'.$aaF.' <span class="badge">'.$cF.'</span></div>';
	$enlaces.= '<div class="accordion-panel" id="nesting-'.$aaF.'">'.$e.'</div>';
	
	return $enlaces;
}


function crearEtiquetas($db,$fallo,$tabla,$voces){
	
	$etiquetas = "";
	$Voz = array();
	$pos = strpos($voces, "-"); 
	if ( $pos === false ) {
		array_push($Voz,$voces);	
	} else { $Voz = explode("-",$voces); }
	
	//sort($Voz);
	
	$caS = 0;
	for ( $i=0; $i<count($Voz); $i++ ) {
		$v = trim($Voz[$i]);
		$aux = '<a href="javascript:void(0)" onclick="buscarVoz(\''.$v.'\',\''.$fallo.'\',\''.$tabla.'\')">'.trim($Voz[$i]);
		
		/*if ( $tabla=="sc"  ){ 
			$sq_aux = "SELECT COUNT(s.sumario) AS can_S 
				   	   FROM sc_fallos AS f 
				       LEFT JOIN sc_sumarios AS s ON f.fallo = s.fallo 
				   	   WHERE s.fallo NOT LIKE '".$fallo."' 
				       AND ( s.voces LIKE '".$Voz[$i]." -%' 
				   	    OR s.voces LIKE '%- ".$Voz[$i]." -%' 
				   	    OR s.voces LIKE '%- ".$Voz[$i]."')";	
			$re_aux = $db->Execute($sq_aux) or die("Error: $sq_aux. " . $db->ErrorMsg());
			//echo $sq; exit;
				
			if(isset($re_aux->fields['can_S'])){$can_S = $re_aux->fields['can_S']; }		
			$aux.= ' ('.$can_S.')';			
		}*/
		$aux.= '</a>';		
 		if ( $etiquetas == "" ) { $etiquetas = $aux; }
		else { $etiquetas.= ' - '.$aux; }
		
		
		
		
		//$etiquetas.= ' - <a href="javascript:void(0)">'.$Voz[$i].'</a>';		
	}
	return $etiquetas;

}


function procesarVoces($fallo,$vo,$tabla){
	
	$Vaux = $Vo = array();
	$e = ""; // enlace
	$vft = ""; // voz fallo tabla 
	if( $vo != "" ){
		$Vo = explode("-", $vo);	
		for ( $i = 0; $i < count($Vo); $i++ ){
			$aux = trim($Vo[$i]);
			$vft = "";
			
			if ( !in_array($aux,$Vaux) ){
				$vft = 'voz.php?vft='.base64_encode($aux.'&'.$fallo.'&'.$tabla);
				array_push($Vaux,$aux);
				if ($e == ""){
					$e = '<a class="e_voz" target="'.$aux.'" href="'.$vft.'">'.$aux.'</a>';
				} else { $e.= '<span class="separador">-</span><a class="e_voz" target="'.$aux.'" href="'.$vft.'">'.$aux.'</a>';
				}
			}
		}
	}
	return $e;
}
?>