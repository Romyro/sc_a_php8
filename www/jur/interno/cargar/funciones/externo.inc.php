<?php
header('Content-Type: text/html; charset=UTF-8');

function registros($db,$re,$ca,$accion){
	$registros = "";
	
	if ( $accion == "mantieneFS" ) {			
		$f_anterior = ""; // fallo anterior	
			
	}
	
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
		$sumario = $materia = $voces = $texto = $mantieneF = $mantieneS = "";
		$voto = $adhiereV = $disidente = $adhiereD = $minoria = $adhiereM = $ampliatorio = $adhiereA = $otrovoto = "";
		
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
		
		$ubi = "";
		if( $libro != "" && $fojas != "" ){
			$ubi = 'L'.substr(trim($libro),0,1).' '.substr(trim($libro),1,4).'-'.$fojas; }
		else {
			$A = explode(" ",$actor);
			$ubi = ucfirst(mb_strtolower($A[0]))."..., ". $fecha;
		}
		
		
		if ( $accion == "mantieneFS" ) {
			
			if ( $f_anterior != $fallo ) {
				
				  $registros.= '<div id="mf'.$fallo.'" class="mantieneF">';
					  
					  $registros.= '<div class="row">';
						  $registros.= '<div class="c100 m_causa">';
								$registros.=  $expediente.' &nbsp;-&nbsp; '.$actor; 
						  $registros.= '</div>';
					  $registros.= '</div>';
					
					 
					  $registros.= '<div class="row">';
					  	   $registros.= '<div class="c100"><span class="eti">Jueces:</span>'.$magistrados.'</div>';
					  $registros.= '</div>';
					
					 
					  $registros.= '<div class="row">';
					  	   $registros.= '<div class="c25"><span class="eti">Fecha:</span><span class="m_fecha">'.$fecha.'</span></div>';
						   $registros.= '<div class="c50 cen"><span class="m_cita">';
						   		 $registros.= $ubi;
						   $registros.= '</span></div>';
						   
						   $registros.= '<div class="c25 der">';
						   		if ( $web != "" ) {
									$registros.= '<a title="Fallo" target="_blank" href="'.$web.'">Fallo</a>';
								} else {
									$registros.= '<span>Sin Fallo</span>';
								}
						   $registros.= '</div>';
					  $registros.= '</div>';
					  
					  
					$registros.= '<a id="idem_'.$fallo.'_0" class="m_enlace" href="javascript:void(0)" ';
						$registros.= 'onclick="idemFS(\''.$fallo.'\',\'0\',\''.$fecha.'\')">';
						$registros.= 'Sin Sumario';
					$registros.= '</a>';
					  
				  $registros.= '</div>'; //echo $registros; exit;
				  
				  $registros.= '<div class="cantS">';
					  $registros.= '<div class="row">';
					  	   $registros.= '<div class="c100">Sumarios: '.$ca.'</div>';
					  $registros.= '</div>';				  
				  $registros.= '</div>';
		
				 
					 
			} 			
			
			$registros.= '<div id="ms'.$sumario.'" class="mantieneS">';
				$registros.= '<div class="m_materia der">'.$materia.'</div>';
				$registros.= '<div class="m_voces">'.$voces.'</div>';
				$registros.= '<div class="m_texto">'.strip_tags($texto).'</div>';
				$registros.= '<a id="idem_'.$fallo.'_'.$sumario.'" class="m_enlace" href="javascript:void(0)" ';
				$registros.= 'onclick="idemFS(\''.$fallo.'\',\''.$sumario.'\',\''.date("Ymd",strtotime($re->fields['fecha'])).'\')">';
					$registros.= 'Seleccionar';
				$registros.= '</a>';
			$registros.= '</div>';
			
			$f_anterior = $fallo;
			
		} // $accion == "mantieneFS"

		$re->MoveNext();		
	} // while
	
	if ( $accion == "mantieneFS" ) {}

	return $registros;	
}

?>