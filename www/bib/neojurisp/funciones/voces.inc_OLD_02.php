<?php
header('Content-Type: text/html; charset=UTF-8');

//$Tv = array("preopinante","minoria","disidente","adhiereD","adhiereM","ampliatorio","otrovoto","adhiereP");

function votoJuez($db, $tabla, $sql_a, $apeJ, $juez,$minoria,$adhiereP,$disidente,$adhiereD,$ampliatorio,$adhiereA,$otroVoto) {
		
	// $juez,$minoria,$adhiereP,$disidente,$adhiereD,$ampliatorio,$adhiereA,$otroVoto
	
	//$minoria = "Gomez";
	//$Tv = array("preopinante","minoria","disidente","adhiereD","adhiereM","ampliatorio","otrovoto","adhiereP");
	
	//echo "<br>apeJ: $apeJ"; exit;
	$salida = $salida_j = "";	
	$ejecutar = 0;
	$cantVotos = 0;
	
	$clase_0 = 'nested';
	
	$AdP = array();	
	
	if ( $adhiereP != "" ){ 
		$pos = strpos($adhiereP, "|");
		if ( $pos === false ) { array_push($AdP,trim($adhiereP)); }
		else { $AdP = explode("|",$adhiereP); } 
	}
	
	
	
	$Tv = array("preopinante","minoria","adhiereP","disidente","ampliatorio","otrovoto");
			
	for ( $j = 0; $j < count($Tv); $j++ ){		
		
		$sq = $sql_a;
		
		switch($Tv[$j]){
			case "preopinante": 
				$tipo_filtro = "filtroPreopinante";					
				
				if ( $juez != "" ) {
					if ( $apeJ == $juez ) {
						$sq.= "AND f.magistrados LIKE '".$juez."%' ";							
						$sq.= "AND (s.minoria LIKE '' OR s.minoria IS NULL) ";
						if ( $ampliatorio != "" ) { $sq.= "AND s.ampliatorio LIKE '%".$ampliatorio."%' "; }
						else { $sq.= "AND (s.ampliatorio LIKE '' OR s.ampliatorio IS NULL) "; }
						
						if ( $disidente != "" ) { $sq.= "AND s.disidente LIKE '%".$disidente."%' "; }
						else { $sq.= "AND (s.disidente LIKE '' OR s.disidente IS NULL) "; }
						
						if ( $otroVoto != "" ) { $sq.= "AND s.otrovoto LIKE '%".$otroVoto."%' "; }
						else { $sq.= "AND (s.otrovoto LIKE '' OR s.otrovoto IS NULL) "; }	
						
						if ($ampliatorio == "" && $disidente == "" && $otroVoto == "" ){
							$sq.= "AND (s.voto LIKE '%".$juez."%' OR s.voto LIKE '' OR s.voto IS NULL) ";
						} //echo $sq; exit;
						
						if ( $adhiereP != "" ){ 												
							for ( $ap = 0; $ap < count($AdP); $ap++ ) {
								$sq.= "AND f.magistrados LIKE '%- ".$AdP[$ap]."%' ";
								$sq.= "AND (s.adhiereV LIKE '%".$AdP[$ap]."%' OR s.adhiereV LIKE '' OR s.adhiereV IS NULL) ";
							} // for $ap
						}
						$ejecutar = 1;
					} else { $ejecutar = 0; }
				} else {
					if ( $minoria == ""){
					
					
						$sq.= "AND f.magistrados LIKE '".$apeJ."%' ";
						$sq.= "AND (s.voto LIKE '%".$apeJ."%' OR s.voto LIKE '' OR s.voto IS NULL) ";
						//if( $minoria != "") { $sq.= "AND s.minoria LIKE '%".$minoria."%' "; }
						$sq.= "AND (s.minoria LIKE '' OR s.minoria IS NULL) "; 
						if ( $ampliatorio != "" ) { $sq.= "AND s.ampliatorio LIKE '%".$ampliatorio."%' "; }
						else { $sq.= "AND (s.ampliatorio LIKE '' OR s.ampliatorio IS NULL) "; }
						if ( $disidente != "" ) { $sq.= "AND s.disidente LIKE '%".$disidente."%' "; }
						else { $sq.= "AND (s.disidente LIKE '' OR s.disidente IS NULL) "; }
						if ( $otroVoto != "" ) { $sq.= "AND s.otrovoto LIKE '%".$otroVoto."%' "; }	
						else { $sq.= "AND (s.otrovoto LIKE '' OR s.otrovoto IS NULL) "; }
						if ($ampliatorio == "" && $disidente == "" && $otroVoto == "" ){
							$sq.= "AND (s.voto LIKE '%".$apeJ."%' OR s.voto LIKE '' OR s.voto IS NULL) ";						
						}
						$ejecutar = 1;
					} else { $ejecutar = 0; }
				}
//echo "<br>".$apeJ." - ".$ejecutar;
//					$sq.= "AND f.magistrados LIKE '".$apeJ."%' "; 
//					$sq.= "AND (s.voto LIKE '".$apeJ."' OR s.voto LIKE '' OR s.voto IS NULL) ";
//					$sq.= "AND (s.ampliatorio LIKE '' OR s.ampliatorio IS NULL) ";
//					$sq.= "AND (s.otrovoto LIKE '' OR s.otrovoto IS NULL) "; 
//					$sq.= "AND (s.minoria LIKE '' OR s.minoria IS NULL) "; 
//					$sq.= "AND (s.disidente LIKE '' OR s.disidente IS NULL) ";
				
				//echo $sq; exit;
			break;				
		
			case "minoria": 
				$tipo_filtro = "filtroMinoria";					
				if ( $minoria != "" ) {
					if ( $apeJ == $minoria && $juez == "") {
						$sq.= "AND f.magistrados LIKE '".$minoria."%' ";							
						$sq.= "AND s.minoria LIKE '%".$minoria."%' ";
						if ( $ampliatorio != "" ) { $sq.= "AND s.ampliatorio LIKE '%".$ampliatorio."%' "; }
						else { $sq.= "AND (s.ampliatorio LIKE '' OR s.ampliatorio IS NULL) "; }
						if ( $disidente != "" ) { $sq.= "AND s.disidente LIKE '%".$disidente."%' "; }
						else { $sq.= "AND (s.disidente LIKE '' OR s.disidente IS NULL) "; }
						if ( $otroVoto != "" ) { $sq.= "AND s.otrovoto LIKE '%".$otroVoto."%' "; }
						else { $sq.= "AND (s.otrovoto LIKE '' OR s.otrovoto IS NULL) "; }	
						//if ($ampliatorio == "" && $disidente == "" && $otroVoto == "" ){
//								$sq.= "AND (s.voto LIKE '%".$juez."%' OR s.voto LIKE '' OR s.voto IS NULL) ";
//							}
						$ejecutar = 1;
					} else { $ejecutar = 0; }					} 
				else {
					if( $juez == "" ){
						$sq.= "AND f.magistrados LIKE '".$apeJ."%' "; 
						$sq.= "AND s.minoria LIKE '%".$apeJ."%' "; 
						if ( $ampliatorio != "" ) { $sq.= "AND s.ampliatorio LIKE '%".$ampliatorio."%' "; }
						else { $sq.= "AND (s.ampliatorio LIKE '' OR s.ampliatorio IS NULL) "; }
						if ( $disidente != "" ) { $sq.= "AND s.disidente LIKE '%".$disidente."%' "; }
						else { $sq.= "AND (s.disidente LIKE '' OR s.disidente IS NULL) "; }
						if ( $otroVoto != "" ) { $sq.= "AND s.otrovoto LIKE '%".$otroVoto."%' "; }	
						else { $sq.= "AND (s.otrovoto LIKE '' OR s.otrovoto IS NULL) "; }
						$ejecutar = 1;
					} else { $ejecutar = 0; }
				}										
			break;
			
			case "adhiereP":
				$tipo_filtro = "filtroAdhiereP"; 				
				if ( $adhiereP != "" ){ 
					for ( $ap = 0; $ap < count($AdP); $ap++ ) {
						if ( $AdP[$ap] == $apeJ ){
							if ( $apeJ != $juez ) {
								if ( $juez != "" ) { $sq.= "AND f.magistrados LIKE '".$juez."%' "; }
								for ($ap = 0; $ap < count($AdP); $ap++ ){
									$sq.= "AND (s.adhiereV LIKE '%".$AdP[$ap]."%' OR s.adhiereV LIKE '' OR s.adhiereV IS NULL) ";
								}
								$sq.= "AND (s.disidente LIKE '' OR s.disidente IS NULL) ";			
								$sq.= "AND (s.ampliatorio LIKE '' OR s.ampliatorio IS NULL) ";
								$sq.= "AND (s.otrovoto LIKE '' OR s.otrovoto IS NULL) "; 
								$sq.= "AND (s.minoria LIKE '' OR s.minoria IS NULL) "; 
								$ejecutar = 1;
							} else { $ejecutar = 0; }
						} else { }// $AdP[$ap] == $apeJ
					} // for $ap
				}else {//echo "<br>adhiereP: $adhiereP - juez: $juez <br>"; 
					  if ( $apeJ != $juez && $apeJ != $minoria && $apeJ != $disidente && $apeJ != $ampliatorio ){
					 
						  if ( $juez != "" ) { $sq.= "AND f.magistrados LIKE '".$juez."%' "; }
						  if ( $minoria != "" ) { 
						  	$sq.= "AND f.magistrados LIKE '%- ".$minoria."%' "; 
							$sq.= "AND s.minoria LIKE '%".$minoria."%' ";
						  } else{ $sq.= "AND (s.minoria LIKE '' OR s.minoria IS NULL) ";  }
						 
						  $sq.= "AND f.magistrados LIKE '%- ".$apeJ."%' ";
						  $sq.= "AND (s.adhiereV LIKE '%".$apeJ."%' OR s.adhiereV LIKE '' OR s.adhiereV IS NULL) ";	
						  $sq.= "AND (s.disidente LIKE '' OR s.disidente IS NULL) ";			
						  $sq.= "AND (s.ampliatorio LIKE '' OR s.ampliatorio IS NULL) ";
						  $sq.= "AND (s.otrovoto LIKE '' OR s.otrovoto IS NULL) "; 
						 
						  $ejecutar = 1;
						  
					  } else { $ejecutar = 0; }
				}
				
				/*
				if ( $adhiereP != "" ){
					if ( $adhiereP == $apeJ ){
						if ($apeJ != $juez ) {
							if ( $juez != "" ) { $sq.= "AND f.magistrados LIKE '".$juez."%' "; }
							$sq.= "AND f.magistrados LIKE '%- ".$adhiereP."%' ";
							$sq.= "AND (s.adhiereV LIKE '%".$adhiereP."%' OR s.adhiereV LIKE '' OR s.adhiereV IS NULL) ";	
							$sq.= "AND (s.disidente LIKE '' OR s.disidente IS NULL) ";			
							$sq.= "AND (s.ampliatorio LIKE '' OR s.ampliatorio IS NULL) ";
							$sq.= "AND (s.otrovoto LIKE '' OR s.otrovoto IS NULL) "; 
							$sq.= "AND (s.minoria LIKE '' OR s.minoria IS NULL) "; 
							$ejecutar = 1;
						} else { $ejecutar = 0; }
					} else { 
						
						//if ($apeJ != $juez ) {
//							if ( $juez != "" ) { $sq.= "AND f.magistrados LIKE '".$juez."%' "; }
//							$sq.= "AND f.magistrados LIKE '%- ".$adhiereP."%' ";
//							$sq.= "AND f.magistrados LIKE '%- ".$apeJ."%' ";
//							$sq.= "AND (s.adhiereV LIKE '%".$adhiereP."%' OR s.adhiereV LIKE '' OR s.adhiereV IS NULL) ";	
//							$sq.= "AND (s.disidente LIKE '' OR s.disidente IS NULL) ";			
//							$sq.= "AND (s.ampliatorio LIKE '' OR s.ampliatorio IS NULL) ";
//							$sq.= "AND (s.otrovoto LIKE '' OR s.otrovoto IS NULL) "; 
//							$sq.= "AND (s.minoria LIKE '' OR s.minoria IS NULL) "; 
//							$ejecutar = 1;
//						} else { $ejecutar = 0; }
					}
				
				} else {//echo "<br>adhiereP: $adhiereP - juez: $juez <br>"; 
					  if ( $apeJ != $juez && $apeJ != $minoria && $apeJ != $disidente && $apeJ != $ampliatorio ){
					 
						  if ( $juez != "" ) { $sq.= "AND f.magistrados LIKE '".$juez."%' "; }
						  if ( $minoria != "" ) { 
						  	$sq.= "AND f.magistrados LIKE '%- ".$minoria."%' "; 
							$sq.= "AND s.minoria LIKE '%".$minoria."%' ";
						  } else{ $sq.= "AND (s.minoria LIKE '' OR s.minoria IS NULL) ";  }
						 
						  $sq.= "AND f.magistrados LIKE '%- ".$apeJ."%' ";
						  $sq.= "AND (s.adhiereV LIKE '%".$apeJ."%' OR s.adhiereV LIKE '' OR s.adhiereV IS NULL) ";	
						  $sq.= "AND (s.disidente LIKE '' OR s.disidente IS NULL) ";			
						  $sq.= "AND (s.ampliatorio LIKE '' OR s.ampliatorio IS NULL) ";
						  $sq.= "AND (s.otrovoto LIKE '' OR s.otrovoto IS NULL) "; 
						 
						  $ejecutar = 1;
						  
					  } else { $ejecutar = 0; }
				}
				*/
				
				//echo "<br>adhiereP: $adhiereP - apeJ: $apeJ - juez: $juez <br>$sq<br>"; 
				
				
				
//					$sq.= "AND f.magistrados LIKE '%- ".$apeJ."%' ";	
//					$sq.= "AND (s.adhiereV LIKE '%".$apeJ."%' OR s.adhiereV LIKE '' OR s.adhiereV IS NULL) "; //echo $sq; exit;
//					$sq.= "AND (s.disidente LIKE '' OR s.disidente IS NULL) ";
//					$sq.= "AND (s.ampliatorio LIKE '' OR s.ampliatorio IS NULL) ";
//					$sq.= "AND (s.otrovoto LIKE '' OR s.otrovoto IS NULL) "; 
//					$sq.= "AND (s.minoria LIKE '' OR s.minoria IS NULL) "; 
//					$ejecutar = 1;
//echo "<br>". $sq;  //exit;
			break;	
			
			case "disidente": 
				$tipo_filtro = "filtroDisidente";
				if ( $disidente != "" ) {
					if ( $apeJ == $disidente  && ( $juez == "" && $minoria == "" ) ) {							
						if ( $juez != "" && $apeJ != $juez && $apeJ != $minoria) { $sq.= "AND f.magistrados LIKE '".$juez."%' "; }
						$sq.= "AND f.magistrados LIKE '%- ".$disidente."%' ";
						$sq.= "AND s.disidente LIKE '%".$disidente."%' ";
						$ejecutar = 1;
					} else { $ejecutar = 0; }
				} else {
					if ( $juez != $apeJ && $minoria=="" && $adhiereP == ""  ){ 
						if ( $juez != "" ) { $sq.= "AND f.magistrados LIKE '".$juez."%' "; }
						if ( $minoria != "" ) { $sq.= "AND f.magistrados LIKE '".$minoria."%' "; }
						$sq.= "AND f.magistrados LIKE '%- ".$apeJ."%' ";	
						$sq.= "AND s.disidente LIKE  '%".$apeJ."%' ";
						$ejecutar = 1;
					} else { $ejecutar = 0; }
					
				}
				
				
					//
//					$sq.= "AND f.magistrados LIKE '%- ".$apeJ."%' ";
//					$sq.= "AND s.disidente LIKE  '%".$apeJ."%' ";
//					$ejecutar = 1;
			break;  					
	
			case "ampliatorio": 
				$tipo_filtro = "filtroAmpliatorio"; 
				
				if ( $ampliatorio != "" ) {
					if ( $ampliatorio == $apeJ ){
						if ( $ampliatorio != $juez && $ampliatorio != $minoria && $ampliatorio != $disidente ) {
							if ( $juez != "" ) { $sq.= "AND f.magistrados LIKE '".$juez."%' "; }
							$sq.= "AND f.magistrados LIKE '%- ".$apeJ."%' "; 
							$sq.= "AND s.ampliatorio LIKE '%".$apeJ."%' ";
							$ejecutar = 1;
						} else { $ejecutar = 0; }
					} else { $ejecutar = 0; }
					
				
				} else {
					
					if ( $apeJ != $juez && $minoria == "" && $disidente == "" && $adhiereP == "" ){
						if ( $juez != "" ) { $sq.= "AND f.magistrados LIKE '".$juez."%' "; }
						$sq.= "AND f.magistrados LIKE '%- ".$apeJ."%' "; 
						$sq.= "AND s.ampliatorio LIKE '%".$apeJ."%' ";
						$ejecutar = 1;
					} else { $ejecutar = 0; }					}
					
			break;
		
			case "otrovoto": 
				$tipo_filtro = "filtroOtroVoto";
				if ( $otroVoto != "" ) {
					if ( $apeJ == $otroVoto  && ( $otroVoto != $juez && $otroVoto != $minoria && $otroVoto != $disidente) ) {
						if ( $juez != "" ) { $sq.= "AND f.magistrados LIKE '".$juez."%' "; }
						
						if ( $disidente != "" ) { $sq.= "AND s.disidente LIKE '%".$disidente."%' "; }
						else { $sq.= "AND (s.disidente LIKE '' OR s.disidente IS NULL) "; }
						
						$sq.= "AND f.magistrados LIKE '%".$otroVoto."%' ";
						$sq.= "AND s.otrovoto LIKE '%".$otroVoto."%' ";
						$ejecutar = 1;
					} else { $ejecutar = 0; }
				} else {
					if ( $apeJ != $juez && $minoria == "" && $apeJ != $disidente && $apeJ != $adhiereP ) {
						if ( $juez != "" ) { $sq.= "AND f.magistrados LIKE '".$juez."%' "; }
						
						if ( $adhiereP != "" ){ 
							$sq.= "AND f.magistrados LIKE '%- ".$adhiereP."%' "; 
							$sq.= "AND (s.adhiereV LIKE '' OR s.adhiereV IS NULL) "; 
						}
						
						if ( $disidente != "" ) { $sq.= "AND s.disidente LIKE '%".$disidente."%' "; }
						else { $sq.= "AND (s.disidente LIKE '' OR s.disidente IS NULL) "; }
						
						$sq.= "AND f.magistrados LIKE '%- ".$apeJ."%' ";	
						$sq.= "AND s.otrovoto LIKE '%".$apeJ."%' ";
						$ejecutar = 1; //echo $sq; exit;
					}else { $ejecutar = 0; }
				}
				//
//					$sq.= "AND f.magistrados LIKE '%- ".$apeJ."%' ";
//					$sq.= "AND s.otrovoto LIKE  '%".$apeJ."%' "; 									
//					$ejecutar = 1;					
			break;			
		
		} // switch
		
		$ca = 0;
		if ($ejecutar == 1){
			$re = $db->Execute($sq) or die("Error: $sq. " . $db->ErrorMsg());		
			$ca = $re->RecordCount(); echo "<br>sq: ".$sq."<br>".$ca; //exit;	
		}
		$cS = 0;
		if ( $ca > 0 ) {				
			if( isset($re->fields['cS'])){$cS = $re->fields['cS']; } 
			
			 echo "<br>cS: $cS"; 
			
			if ( $cS > 0 ) { 
				 
				$cantVotos = $cantVotos + $cS;
				$salida.= '<a class="panel_enlace" href="javascript:void(0)" ';
				
				if ( $tipo_filtro == "filtroAdhiereP" ) {
					$salida.='onclick="filtraV(\''.$tabla.'\',\''.$apeJ.'\',\''.$tipo_filtro.'\')" >';
				} else {
					$salida.='onclick="filtraVoto(\''.$tabla.'\',\''.$apeJ.'\',\''.$tipo_filtro.'\')" >';
				}
				
				switch($tipo_filtro){
					case "filtroPreopinante": $salida.= 'Preopinante '; break;
					case "filtroPreopinanteMas": $salida.= 'Preopinante '; break;
					case "filtroMinoria": $salida.='Preopinante en Minor&iacute;a '; break;
					case "filtroDisidente": $salida.= 'Disidencia '; break;
					case "filtroAdhiereD": $salida.= 'Adhiere a Disidencia '; break;
					case "filtroAmpliatorio": $salida.= 'Voto Ampliatorio '; break;
					case "filtroOtroVoto": $salida.= 'Por su voto '; break;
					case "filtroAdhiereP": $salida.= 'Adhiere al Preopinante '; break;
					case "filtroDisidenteMas": $salida.= 'Preopinante '; break;
				}
				$salida.= '('.$cS.')</a>';
			}
			echo "<br>cantVotos: $cantVotos";
		} 
			
	} // for $j
	if ( $cantVotos == 0 ){ 
		$clase = "caret";
		$clase_0 = "nested"; 
	}
	
	if ( $cantVotos > 0 ){ 
		$clase = "caret caret-down";
		$clase_0 = "nested active"; 
	}
	
	
	
	$sale_j = '<li onclick="elArbol()">';
		$sale_j.= '<span class="'.$clase.'">'.$apeJ.'</span>';
		$sale_j.= '<div class="'.$clase_0.'">';
		$sale_j.= $salida;
		$sale_j.= '</div>';
	$sale_j.= '</li>';/**/
	
	//echo $sale_j; exit;
	return $sale_j;

}



function voto_sq($db, $tabla, $sql_a, $apeJ, $tipo_filtro){
	$salida = "";
	//**************************************************************************************************
	// PREOPINANTE cuando NO es en minoría. Pueden o no existir votos en disidencia
	//**************************************************************************************************
	$sq = $sql_a; //echo "sq: ". $sq; exit;
	
	switch($tipo_filtro){
		case "filtroPreopinante": 
			$sq.= "AND f.magistrados LIKE '".$apeJ."%' ";  
			$sq.= "AND (s.minoria LIKE '' OR s.minoria IS NULL) ";
			$sq.= "AND (s.disidente LIKE '' OR s.disidente IS NULL) ";
			$sq.= "AND (s.ampliatorio LIKE '' OR s.ampliatorio IS NULL) ";
			$sq.= "AND (s.otrovoto LIKE '' OR s.otrovoto IS NULL) "; //echo $sq; exit;
			break;
		case "filtroPreopinanteMas": 
			$sq.= "AND f.magistrados LIKE '".$apeJ."%' ";  
			$sq.= "AND (s.minoria LIKE '' OR s.minoria IS NULL) ";
			break;
		case "filtroMinoria": $sq.= "AND s.minoria LIKE '%".$apeJ."%' "; break; 
		case "filtroDisidente": $sq.= "AND s.disidente LIKE '%".$apeJ."%' "; break;  	
		case "filtroAdhiereD": $sq.= "AND s.adhiereD LIKE '%".$apeJ."%' "; 
		break;  		
		case "filtroAmpliatorio": $sq.= "AND s.ampliatorio LIKE '%".$apeJ."%' "; break;
		case "filtroOtroVoto": $sq.= "AND s.otrovoto LIKE '%".$apeJ."%' "; break;
		case "filtroAdhiereP":
			$sq.= "AND f.magistrados LIKE '%- ".$apeJ."%' ";
			$sq.= "AND (s.adhiereV LIKE '%".$apeJ."%' OR s.adhiereV LIKE '' OR s.adhiereV IS NULL) ";
			$sq.= "AND (s.minoria LIKE '' OR s.minoria IS NULL)  ";
			$sq.= "AND (s.disidente LIKE '' OR s.disidente IS NULL) ";
			$sq.= "AND (s.adhiereD LIKE '' OR s.adhiereD IS NULL)  ";
			$sq.= "AND (s.ampliatorio LIKE '' OR s.ampliatorio IS NULL) ";
			$sq.= "AND (s.otrovoto LIKE '' OR s.otrovoto IS NULL) "; //echo $sq; exit;//		
			break;
		
		case "filtroDisidenteMas": $sq.= "AND f.magistrados LIKE '".$apeJ."%' ";  break; 
	} 
	$re = $db->Execute($sq) or die("Error: $sq. " . $db->ErrorMsg());		
	$ca = $re->RecordCount(); //echo "<br>sq: ".$sq."<br>".$ca; exit;	
	$cS = 0;
	if ( $ca > 0 ) {				
		if( isset($re->fields['cS'])){$cS = $re->fields['cS']; }
		if ( $cS > 0 ) { 
			$salida.= '<a class="panel_enlace" href="javascript:void(0)" ';
			$salida.='onclick="filtraVoto(\''.$tabla.'\',\''.$apeJ.'\',\''.$tipo_filtro.'\')" >';
			switch($tipo_filtro){
				case "filtroPreopinante": $salida.= 'Preopinante '; break;
				case "filtroPreopinanteMas": $salida.= 'Preopinante '; break;
				case "filtroMinoria": $salida.='Preopinante en Minor&iacute;a '; break;
				case "filtroDisidente": $salida.= 'Disidencia '; break;
				case "filtroAdhiereD": $salida.= 'Adhiere a Disidencia '; break;
				case "filtroAmpliatorio": $salida.= 'Voto Ampliatorio '; break;
				case "filtroOtroVoto": $salida.= 'Por su voto '; break;
				case "filtroAdhiereP": $salida.= 'Adhiere al Preopinante '; break;
				case "filtroDisidenteMas": $salida.= 'Preopinante '; break;
			}
			$salida.= '('.$cS.')</a>';
		}
	} 
	
	return $salida."##".$cS;
}



function buscarBase($voz,$tabla,$materia,$asociadas,$aaaa,$juez,$minoria,$adhiereP,$disidente,$adhiereD,$ampliatorio,$adhiereA,$otroVoto){
	//echo "<br>voz: ".$voz;
//		echo "<br>tabla: ".$tabla;
//		echo "<br>materia: ".$materia;
//		echo "<br>asociadas: ".$asociadas;
//		echo "<br>aaaa: ".$aaaa;
//		echo "<br>adhiereP: ".$adhiereP;
//		echo "<br>disidente: ".$disidente;
//		echo "<br>adhiereD: ".$adhiereD;
//		echo "<br>ampliatorio: ".$ampliatorio;
//		echo "<br>adhiereA: ".$adhiereA;
//		echo "<br>otroVoto: ".$otroVoto;
	//	exit;
	
	$base = "FROM sc_fallos AS f 
			 LEFT JOIN sc_sumarios AS s ON f.fallo = s.fallo "; 
	// $voz
	if ( $voz != "" && $voz != "%" ){
		$base.= "WHERE ( 
					s.voces LIKE '".$voz."' 
					OR s.voces LIKE '".$voz." -%' 
					OR s.voces LIKE '%- ".$voz." -%' 
					OR s.voces LIKE '%- ".$voz."'
				) ";
	} else { $base.= "WHERE s.voces LIKE '%' "; } 
	// $materia
	
	
	if ( $materia != "" ) { $base.= "AND s.materia LIKE '".$materia."%' "; }	
	// voces asociadas
	$A = array(); 
	if ( trim($asociadas) != "" ){
		$pos = strpos($asociadas, "-");
		if ( $pos === false ) { array_push($A,trim($asociadas)); }
		else { $A = explode("-",$asociadas); } 
	}	
	if ( count($A) > 0 ){
		for ( $i = 0; $i < count($A); $i++ ) {
			$aso = trim($A[$i]);
			$base.= "AND (
						s.voces LIKE '".$aso."' 
						OR s.voces LIKE '".$aso." -%' 
						OR s.voces LIKE '%- ".$aso." -%' 
						OR s.voces LIKE '%- ".$aso."') ";				
		} // for
	} 
	// año	
	if ( $aaaa != "" ){ $base.= "AND YEAR(f.fecha) = ".$aaaa." "; }	
	// votos de los jueces
	
	if ( $juez != "" ){		
		$base.= "AND f.magistrados LIKE '".$juez."%' "; 						
		$base.= "AND (s.minoria LIKE '' OR s.minoria IS NULL) ";		
		
		if ( $ampliatorio != "" ) { $base.= "AND s.ampliatorio LIKE '%".$ampliatorio."%' "; }
		else { $base.= "AND (s.ampliatorio LIKE '' OR s.ampliatorio IS NULL) "; }
		
		if ( $disidente != "" ) { $base.= "AND s.disidente LIKE '%".$disidente."%' "; }
		else { $base.= "AND (s.disidente LIKE '' OR s.disidente IS NULL) "; }
		
		if ( $otroVoto != "" ) { $base.= "AND s.otrovoto LIKE '%".$otroVoto."%' "; }
		else { $base.= "AND (s.otrovoto LIKE '' OR s.otrovoto IS NULL) "; }	
		
		if ($ampliatorio == "" && $disidente == "" && $otroVoto == "" ){
			$base.= "AND (s.voto LIKE '%".$juez."%' OR s.voto LIKE '' OR s.voto IS NULL) ";
		} //echo $base; exit;	
	}
	
	
	if ( $minoria != "" ) {		
		$base.= "AND f.magistrados LIKE '".$minoria."%' ";							
		$base.= "AND s.minoria LIKE '".$minoria."%' ";
		
		if ( $ampliatorio != "" ) { $base.= "AND s.ampliatorio LIKE '%".$ampliatorio."%' "; }
		else { $base.= "AND (s.ampliatorio LIKE '' OR s.ampliatorio IS NULL) "; }
		
		if ( $disidente != "" ) { $base.= "AND s.disidente LIKE '%".$disidente."%' "; }
		else { $base.= "AND (s.disidente LIKE '' OR s.disidente IS NULL) "; }
		
		if ( $otroVoto != "" ) { $base.= "AND s.otrovoto LIKE '%".$otroVoto."%' "; }
		else { $base.= "AND (s.otrovoto LIKE '' OR s.otrovoto IS NULL) "; }	
	}
	
	
	if ( $adhiereP != "" ) {		
		$base.= "AND f.magistrados LIKE '%- ".$adhiereP."%' ";
		$base.= "AND (s.adhiereV LIKE '%".$adhiereP."%' OR s.adhiereV LIKE '' OR s.adhiereV IS NULL) ";	
		$base.= "AND (s.disidente LIKE '' OR s.disidente IS NULL) ";
		$base.= "AND (s.ampliatorio LIKE '' OR s.ampliatorio IS NULL) ";
		$base.= "AND (s.otrovoto LIKE '' OR s.otrovoto IS NULL) "; 
		$base.= "AND (s.minoria LIKE '' OR s.minoria IS NULL) "; 	
	}
	
	
	if ( $disidente != "" ){
		$base.= "AND f.magistrados LIKE '%- ".$disidente."%' ";
		$base.= "AND s.disidente LIKE '%".$disidente."%' ";
	} 
	
	if ( $ampliatorio != "" ){
		$base.= "AND f.magistrados LIKE '%".$ampliatorio."%' ";
		$base.= "AND s.ampliatorio LIKE '%".$ampliatorio."%' ";
	}
	
	if ( $otroVoto != "" ){
		$base.= "AND f.magistrados LIKE '%- ".$otroVoto."%' ";
		$base.= "AND s.otrovoto LIKE '%".$otroVoto."%' "; 	
	} else { 
		//$base.= "AND (s.otrovoto LIKE '' OR s.otrovoto IS NULL) ";
	}
	
/**/	
	/*
	if ( $juez != "" ) { 
		$base.= "AND f.magistrados LIKE '".$juez."%' ";  
		$base.= "AND (s.minoria LIKE '' OR s.minoria IS NULL) ";
		
		$base.= "AND (s.disidente LIKE '' OR s.disidente IS NULL) ";
		$base.= "AND (s.ampliatorio LIKE '' OR s.ampliatorio IS NULL) ";
		$base.= "AND (s.otrovoto LIKE '' OR s.otrovoto IS NULL) ";		
	}			
	if ( $minoria != "" ) {$base.= "AND s.minoria LIKE '%".$minoria."%' "; }		
	if ( $disidente != "" ){ $base.= "AND s.disidente LIKE '%".$disidente."%' "; }	
	if ( $adhiereD != "" ){ $base.= "AND s.adhiereD LIKE '%".$adhiereD."%' "; }	
	if ( $ampliatorio != "" ){ $base.= "AND s.ampliatorio LIKE '%".$ampliatorio."%' "; }			
	//if ( $adhiereA != "" ){ $base.= "AND s.adhiereA LIKE '%".$adhiereA."%' "; }		
	if ( $otroVoto != "" ){ $base.= "AND s.otrovoto LIKE '%".$otroVoto."%' "; }		
	if ( $adhiereP != "" ) {
		$base.= "AND f.magistrados LIKE '%- ".$adhiereP."%' ";
		$base.= "AND (s.adhiereV LIKE '%".$adhiereP."%' OR s.adhiereV LIKE '' OR s.adhiereV IS NULL) ";
		$base.= "AND (s.minoria LIKE '' OR s.minoria IS NULL)  ";
		$base.= "AND (s.disidente LIKE '' OR s.disidente IS NULL) ";
		$base.= "AND (s.adhiereD LIKE '' OR s.adhiereD IS NULL) ";
		$base.= "AND (s.ampliatorio LIKE '' OR s.ampliatorio IS NULL) ";
		$base.= "AND (s.otrovoto LIKE '' OR s.otrovoto IS NULL) ";
	}	
	*/	
	return $base;
}


function registros($db,$rs,$ca,$tabla,$accion){
	
	$registros = "";
	$suma = 0;
	
	if ( $accion == "losSumarios") { $is = 0; }
	
	if ( $accion == "losVotos" ) {
		$Pr = $Ad = $Di = $AdD = $Mi = $Am = $Vo = array();
	}
	
	if ( $accion == "losPreopinantes" ) {
		$P = array();
	}
	
	if ( $accion == "lasCausas" ) {}
	if ( $accion == "buscaCausaF" ) { } // Buscar los datos del fallo solamente
	if ( $accion == "buscaCausaS" ) { } // Buscar los datos del sumario solamente
	if ( $accion == "losDisidentes") {}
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
		$voto = $adhiereV = $disidente = $adhiereD = $ampliatorio = $adhiereA = $otrovoto = $minoria = $adhiereM = $adhiere = "";
		
		if(isset($rs->fields['sumario'])){$sumario = $rs->fields['sumario']; }
		if(isset($rs->fields['materia'])){$materia = $rs->fields['materia']; } //echo $materia; exit;
		if(isset($rs->fields['thesauro'])){$thesauro = $rs->fields['thesauro']; }
		if(isset($rs->fields['voces'])){$voces = $rs->fields['voces']; }
		if(isset($rs->fields['texto'])){$texto = $rs->fields['texto']; }
		if(isset($rs->fields['origen'])){$origen = $rs->fields['origen']; } //echo "origen: ".$origen; exit;
		if(isset($rs->fields['mantieneF'])){$mantieneF = $rs->fields['mantieneF']; }
		if(isset($rs->fields['mantieneS'])){$mantieneS = $rs->fields['mantieneS']; }
		if(isset($rs->fields['voto'])){$voto = $rs->fields['voto']; }
		if(isset($rs->fields['adhiereV'])){$adhiereV = $rs->fields['adhiereV']; }
		if(isset($rs->fields['disidente'])){$disidente = $rs->fields['disidente']; } 
		if(isset($rs->fields['adhiereD'])){$adhiereD = $rs->fields['adhiereD']; } 
		if(isset($rs->fields['ampliatorio'])){$ampliatorio = $rs->fields['ampliatorio']; } 
		if(isset($rs->fields['adhiereA'])){$adhiereA = $rs->fields['adhiereA']; } 
		if(isset($rs->fields['minoria'])){$minoria = $rs->fields['minoria']; } 		
		if(isset($rs->fields['adhiereM'])){$adhiereM = $rs->fields['adhiereM']; } 		
		if(isset($rs->fields['adhiere'])){$adhiere = $rs->fields['adhiere']; } 
		
		// Campo para $accion = lasMaterias
		$cS = "";		
		if(isset($rs->fields['cS'])){$cS = $rs->fields['cS']; }
		
		// campo para $acción = losDisidentes
		$all_disidente = "";
		if(isset($rs->fields['all_disidente'])){$all_disidente = $rs->fields['all_disidente']; }
		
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
		
		
		// Tipo de voto: Disidente - Minoria - Ampliatorio - Otro voto - Adhiere 
		$firma = "";
		$magistrados = trim($magistrados);
		$pos = strpos($magistrados,"(");	
		if ( $pos === false ) {
			//$firma = mb_strtolower($magistrados, 'UTF-8');
			$firma = mb_strtolower($magistrados);
			$firma = "Votos: ".ucwords($firma);
			
		} else {
			if ( $voto != "" ){
				$firma.= "Preopinante";
				if ( $minoria != "" ){ 
					$firma.= " en minor&iacute;a: ". $minoria; 
					if ( $adhiereM != "" ) { $firma.= "<br>Adhiere: ". $adhiereM;   }
				} else { 
					$firma.= ": ".$voto; 
					if ( $adhiereV != "" ){ $firma.= "<br>Adhiere: ".$adhiereV; }
				}
			}
			
			if ( $disidente != "" ){ 
				$firma.= " Voto en Disidencia: ".$disidente; 
				if ( $adhiereD != "" ){ $firma.= "<br>Adhiere: ".$adhiereD; }
			}
			
			if ( $ampliatorio != "" ){ 
				$firma.= " Voto Ampliatorio: ".$ampliatorio; 
				if ( $adhiereA != "" ){ $firma.= "<br>Adhiere: ".$adhiereA; }
			}
			
			if ( $otrovoto != "" ){ 
				$firma.= "Por su voto: ".$otrovoto; 
			}
			
			
		}
		
		
			
///////////////////////////////////////////////////////////////////////////////////////////		
		
		
		if ( $accion == "losSumarios" ) { $is++;
			$registros.= '<div id="f_'.$fallo.'|s_'.$sumario.'" class="sumario">';
				$registros.= '<div class="materia der">'.$is." / ".$ca.'</div>';
				$registros.= '<div class="materia der">'.$materia.'</div>';
				$registros.= '<div class="voces">'.$voces.'</div>';
				$registros.= '<div class="texto">'.$texto.'</div>';				
				//$registros.= '<div class="jueces"><span>Firmantes: </span>'.$magistrados.'</div>';			
				$registros.= '<div class="jueces">'.$firma.'</div>';
				$registros.= '<div class="fe_ubi"><span>Fecha: </span>'.$fecha;
					if ( $ubi != "" ){ $registros.= ' - '.$ubi; }
				$registros.= '</div>';
				$registros.= '<a href="javascript:void(0)" onclick="examinar(\''.$fallo.'\',\''.$tabla.'\')" class="causa">';
					$registros.= $expediente.' - ';
					$registros.= $caratula;				
				$registros.= '</a>';
			$registros.= '</div>'; 
		}
		
///////////////////////////////////////////////////////////////////////////////////////////			
		
		if($accion == "lasMaterias") {
			$registros.= '<a class="panel_enlace" href="javascript:void(0)" onclick="filtraMateria(\''.$tabla.'\',\''.$materia.'\')" >'.$materia.' ( '.$cS.' )</a>';
  			$suma = $suma + $cS;		
		}
		
///////////////////////////////////////////////////////////////////////////////////////////					
		
	
		if ( $accion == "losVotos" ) {
			$mag = trim($magistrados); // echo $mag; exit;
			$pos = strpos($mag,"-");			
			if ( $pos !== "" ) {
				$mag = str_replace(" -","-",$mag);
				$mag = str_replace("- ","-",$mag);
				$Vo = explode("-",$mag);
			} else { array_push($Vo,$mag); }
			
			$pos = strpos($mag,"(");	
			if ( $pos === false ) {
				for ( $i = 0; $i < count($Vo); $i++ ) {	
					if ( $i == 0 ) { array_push($Pr,$Vo[$i]); }
					else { array_push($Ad,$Vo[$i]); }
				} // for
				
			} else {
				
				for ( $i = 0; $i < count($Vo); $i++ ) {	
					
					if ( $i==0 ){
						$pos_aux =stripos($Vo[$i],"("); 
						if ( $pos_aux === false ) {array_push($Pr,$Vo[$i]);}
					}
					
					$posMi = stripos($Vo[$i],"(MINORIA)");
					if ( $posMi !== false ) {  //echo $Vo[$i]; exit;
						$ape = substr($Vo[$i],0,($posMi-1));  //echo " ape: ".$ape." "; //exit;
						$pos2 = stripos($minoria,$ape); //echo "minoria: ".$minoria. "pos2: ".$pos2; //exit;
						if ( $pos2 !== false ) {  //echo "<br>sumario: ".$sumario." pos2: ".$pos2." ".$Vo[$i]; exit; 
							array_push($Pr,$Vo[$i]);
						} else{
							$pos3 = stripos($voto,$ape);
							if ( $pos3 !== false ) { 
								array_push($Pr,$ape); 
								if ( $adhiereV != "") {array_push($Ad,$adhiereV); }
							}							
						}
					}
					
					$posDi = strpos($Vo[$i],"(DISIDENCIA)");
					if ( $posDi !== false ) { //echo $Vo[$i]; 
						$ape = substr($Vo[$i],0,($posDi-1));// echo " ape: ".$ape." ";//exit;
						$pos2 = stripos($disidente,$ape);
						if ( $pos2 !== false ) { //echo " ape: ".$ape." sumario: ".$sumario." pos2: ".$pos2." ".$Vo[$i]; exit; 
							array_push($Di,$Vo[$i]);
						} else {
							$pos3 = stripos($adhiereD,$ape);
							if ( $pos3 !== false ) {
								//array_push($AdD,$Vo[$i]);
								array_push($Di,$ape." ADHIERE A DISIDENCIA");
							}
						}
					}
					$posAm = strpos($Vo[$i],"(AMPLIATORIO)");
					if ( $posAm !== false ) { //echo $Vo[$i]; 
						$ape = substr($Vo[$i],0,($posAm-1));// echo " ape: ".$ape." ";//exit;
						$pos2 = stripos($ampliatorio,$ape);
						if ( $pos2 !== false ) { //echo " ape: ".$ape." sumario: ".$sumario." pos2: ".$pos2." ".$Vo[$i]; exit; 
							array_push($Am,$Vo[$i]);
						} else {
							$pos3 = stripos($adhiereA,$ape);
							if ( $pos3 !== false ) {
								//array_push($AdD,$Vo[$i]);
								array_push($Am,$ape." ADHIERE A AMPLIATORIO");
							}
						}
					}
				} // for 
				
				
				
				
			} // $pos === false
			
			
			
			
			
			
			
			
			
			
			
			
			
		} // $accion == "losVotos"
		
///////////////////////////////////////////////////////////////////////////////////////////			
			
		
		if ( $accion == "losPreopinantes" ) {
			$pos = strpos($magistrados, "-");
			if ( $pos === false ) {  
				//$registros.= '<a href="javascript:void(0)" >'.$magistrados.'</a>';
				//array_push($M,$magistrados);
			} else { 
				$Pr = explode("-",strtoupper($magistrados)); 				
				//$registros.= '<a href="javascript:void(0)" >'.trim($P[0]).'</a>';
				array_push($P,strtoupper(trim($Pr[0])));
			} 
		} //print_r($P);
		
///////////////////////////////////////////////////////////////////////////////////////////	
		
		if ( $accion == "lasCausas" ){
			
			$aux = $fecha.' - '.substr($caratula, 0, 20)."...";
			$registros.= '<a class="panel_enlace" title="'.$caratula.'" href="javascript:void(0)" ';
			$registros.= 'onclick="buscaCausa(\''.$fallo.'\',\''.$tabla.'\')">';
				$registros.= $aux;						
			$registros.= '</a>';
		}
		
///////////////////////////////////////////////////////////////////////////////////////////	
		
		if ( $accion == "buscaCausaF" ) { 
			$registros = '<div class="row">';
				$registros.= '<div class="c100"><div id="caratula">'.$caratula.'</div></div>';
			$registros.= '</div>';
			$registros.= '<div class="row">';
				$registros.= '<div class="c15"><span class="eti">Tribunal</span></div>';
				$registros.= '<div class="c85"><div id="tribunal">Suprema Corte de Justicia</div></div>'; 
			$registros.= '</div>';
			$registros.= '<div class="row">';
				$registros.= '<div class="c15"><span class="eti">Firmantes:</span></div>';
				$registros.= '<div class="c85"><div id="jueces">'.$magistrados.'</div></div>';
			$registros.= '</div>';
			$registros.= '<div class="row">';
				$registros.= '<div class="c15"><span class="eti">Fecha:</span></div>';
				$registros.= '<div class="c18"><div id="fecha">'.$fecha.'</div></div>';
				$registros.= '<div class="c15 der"><span class="eti">Causa:</span></div> ';
				$registros.= '<div class="c19"><div id="causa">'.$expediente.'</div></div>';
				if( $ubi != "" ){
					$registros.= '<div class="c15 der"><span id="eti_ubi" class="eti">Ubicaci&oacute;n:</span></div>';
					$registros.= '<div class="c18"><div id="ubi">'.$ubi.'</div></div>';
				}
			$registros.= '</div>';
        	
		}
		
///////////////////////////////////////////////////////////////////////////////////////////					
		
		if ( $accion == "buscaCausaS" ) {
			$registros.= '<div id="f_'.$fallo.'|s_'.$sumario.'" class="sumario">';
				$registros.= '<div class="materia der">'.$materia.'</div>';
				$registros.= '<div class="voces">'.etiquetarVoces($fallo,$voces,$tabla).'</div>';
				$registros.= '<div class="texto">'.$texto.'</div>';
			$registros.= '</div>'; 
		}
		
///////////////////////////////////////////////////////////////////////////////////////////			
		
		
		$rs->MoveNext();		
	} // while
	
	
	
	if ( $accion == "lasMaterias" ){ 
		//$re = '<a class="panel_enlace" href="javascript:void(0)" onclick="filtraMateria(\''.$tabla.'\',\'\')">TODAS ( '.$suma.' )</a>';
		
	}
	
	
	if ( $accion == "losVotos" ) { 
		$registros.= "@@";
		if ( count($Pr) > 0 ) {//1
			sort($Pr);
			$Pr_aux = array_count_values($Pr);
			$registros.= '<a class="panel_enlace" href="javascript:void(0)"><strong>PREOPINANTE</strong></a>';
			foreach ($Pr_aux as $x => $val) {
  				$registros.= '<a class="panel_enlace" href="javascript:void(0)" ';
				$registros.= 'onclick="filtraPreopinante(\''.$tabla.'\',\''.$x.'\')" >'.$x.' ( '.$val.' )</a>';		
			}
		} else { $registros.='';}
		
		$registros.= "@@";
		if ( count($Ad) > 0 ) { //2 
			sort($Ad);
			$Ad_aux = array_count_values($Ad);
			$registros.= '<a class="panel_enlace" href="javascript:void(0)"><strong>ADHIERE AL PREOPINANTE</strong></a>';
			foreach ($Ad_aux as $x => $val) {
  				$registros.= '<a class="panel_enlace" href="javascript:void(0)" ';
				$registros.= 'onclick="filtraAdhiereP(\''.$tabla.'\',\''.$x.'\')" >'.$x.' ( '.$val.' )</a>';		
			}
		} else { $registros.=''; }
		
		$registros.= "@@";
		if ( count($Di) > 0 ) { // 3
			sort($Di);
			$Di_aux = array_count_values($Di);
			$registros.= '<a class="panel_enlace" href="javascript:void(0)"><strong>DISIDENCIA</strong></a>';
			foreach ($Di_aux as $x => $val) {
  				$registros.= '<a class="panel_enlace" href="javascript:void(0)" ';
				$registros.= 'onclick="filtraDisidente(\''.$tabla.'\',\''.$x.'\')" >'.$x.' ( '.$val.' )</a>';		
			}
		} else { $registros.=''; }
		/*
		$registros.= "@@";
		if ( count($AdD) > 0 ) {
			sort($AdD);
			$AdD_aux = array_count_values($AdD);
			//$registros.= "@@";
			$registros.= '<a class="panel_enlace" href="javascript:void(0)"><strong>ADHIERE A DISIDENCIA</strong></a>';
			foreach ($AdD_aux as $x => $val) {
  				$registros.= '<a class="panel_enlace" href="javascript:void(0)" ';
				$registros.= 'onclick="filtraDisidente(\''.$tabla.'\',\''.$x.'\')" >'.$x.' ( '.$val.' )</a>';		
			}
		} else { $registros.=''; } 
		*/
		
		$registros.= "@@";
		if ( count($Am) > 0 ) { //4
			sort($Am);
			$Am_aux = array_count_values($Am);
			$registros.= '<a class="panel_enlace" href="javascript:void(0)"><strong>AMPLIATORIO</strong></a>';
			foreach ($Am_aux as $x => $val) {
  				$registros.= '<a class="panel_enlace" href="javascript:void(0)" ';
				$registros.= 'onclick="filtraAmpliatorio(\''.$tabla.'\',\''.$x.'\')" >'.$x.' ( '.$val.' )</a>';		
			}
		} else { $registros.=''; }
		//print_r($Pr); exit;
		//print_r(array_count_values($Pr)); exit;
		//print_r($Di); exit;
		//print_r(array_count_values($Di)); exit;
		//print_r($Am); exit;
		//print_r(array_count_values($Am)); exit;	
		//print_r($Ad); exit;
		//print_r(array_count_values($Ad)); exit;
		
	}
	if ( $accion == "losPreopinantes" ) {
		$registros = procesarMagistrados($P,$tabla);
	}
	
	if ( $accion == "losDisidentes" ) {
		//$registros = 22;
		if ( $all_disidente != "" ){ $registros.= procesarDisidente($tabla,$all_disidente); }
			
		
	}
		
		
	if ( $accion == "lasCausas" ){}
	
	return $registros;	
}




function  procesarDisidente($tabla,$all_disidente) {
	
	$voto = "";
	
	$d = trim($all_disidente);
	$d = str_replace(' -', '-', $d);	
	$d = str_replace('- ', '-', $d);	
	$D = $Di = array();
	
	$pos = strpos($d, "-"); 	
	
	if ( $pos === false ) { array_push($D,$d); } 		
	else { $D = explode("-",$d); }
	sort($D);
	$Di = array_count_values($D);
	//$Aux = 
	//print_r(array_count_values($D)); exit;
	foreach ($Di as $x => $val) {
  		//echo "$x = $val<br>";
		$voto.= '<a class="panel_enlace" href="javascript:void(0)" onclick="filtraDisidente(\''.$tabla.'\',\''.$x.'\')" >'.$x.' ( '.$val.' )</a>';
		
	}
	/*for ($i = 0; $i < count(array_count_values($D)); $i++ ){
		
		$voto.= '<a class="panel_enlace" href="javascript:void(0)" onclick="filtraDisidente(\''.$tabla.'\',\''.trim($D[$i]).'\')">'.trim($D[$i]).'</a>';
	}*/
	return count(array_count_values($D))."@@".$voto;
	
}





function procesarMagistrados($J,$tabla){
	$mags = "";
	sort($J);
	$Ma = array_count_values($J);
	
	foreach ($Ma as $x => $val) {
  		//echo "$x = $val<br>";
		
		$mags.= '<a class="panel_enlace" href="javascript:void(0)" onclick="filtraJuez(\''.$tabla.'\',\''.$x.'\')" >'.$x.' ( '.$val.' )</a>';
		
	}
	return $mags;
}


function etiquetarVoces($fallo,$voces,$tabla){
	//echo $voces; exit;
	$etiquetas = "";
	$Vo = array();
	$pos =  strpos($voces, "-"); //echo $pos; exit;
	if ( $pos === false ) { array_push($Vo,$voces); } 		
	else { $Vo = explode("-",$voces); }
	//print_r($Vo); exit;
	for ( $i = 0; $i < count($Vo); $i++ ) {
		$vo = trim($Vo[$i]);
		$enlace = '<a href="javascript:void(0)" ';
		$enlace.= 'onclick="elegirVoz(\''.$vo.'\',\''.$tabla.'\')"';
		$enlace.= '>'.$vo.'</a>';
		if ( $etiquetas == "" ) { $etiquetas.= $enlace;  }
		else { $etiquetas.= ' - '.$enlace; }		
	} // for
	return $etiquetas;	 	
}



/*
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

*/

/*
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
		
		$aux.= '</a>';		
 		if ( $etiquetas == "" ) { $etiquetas = $aux; }
		else { $etiquetas.= ' - '.$aux; }
		
		
		
		
		//$etiquetas.= ' - <a href="javascript:void(0)">'.$Voz[$i].'</a>';		
	}
	return $etiquetas;

}
*/

/*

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
*/
?>