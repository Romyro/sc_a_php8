<?php
header('Content-Type: text/html; charset=UTF-8');


function cor_voces_antes($db,$sumario){
	// Buscar las voces antes de modificar o eliminar un sumario
	
	$voces_antes = "";
	$sq = "SELECT s.voces AS voces_antes 
		   FROM cor_sumarios AS s 
		   WHERE s.sumario LIKE '".$sumario."' ";
	$re = $db->Execute($sq) or die("Error en: $sq. " . $db->ErrorMsg());	
	$ca = $re->RecordCount();				   
	
	if ( $ca == 1 ){
		if(isset($re->fields["voces_antes"])){$voces_antes = $re->fields["voces_antes"]; } 	 
	} 
	
	return $voces_antes;  

}


function cor_voces_comparar($db,$voces_antes,$voces_ahora,$accion){

	$V_antes = array();
	$V_ahora = array();
	$Igual = $Sale = $Entra = array(); 
	
	$msg_entra = $msg_sale = "";
	// Vectorizar
	if ( trim($voces_antes) !== "") { $V_antes = vectorizar_cadena($voces_antes); }
	if ( trim($voces_ahora) !== "") { $V_ahora = vectorizar_cadena($voces_ahora); }
	
	
	
	if ( $accion == "altaS" ){
		$Entra = $V_ahora;
		if ( count($Entra) > 0 ){ $msg_entra = cor_voces_agregar($db,$Entra); } 
	}
	
	
	if ( $accion == "modificaS" ){
		// Comparar	
		$Igual = array_intersect($V_antes, $V_ahora); // Elementos comunes
		$Sale = array_diff($V_antes, $V_ahora); // Elementos que estaban en V_antes pero no en V_ahora
		$Entra = array_diff($V_ahora, $V_antes); // Elementos que están en V_ahora pero no en V_antes
		
		$Igual = array_values($Igual); // arregla los indices 
		$Sale = array_values($Sale); // arregla los indices 
		$Entra = array_values($Entra); // arregla los indices 
		//print_r( array("Igual" => $Igual, "Sale" => $Sale, "Entra" => $Entra) ); exit;		
	
		if ( count($Entra) > 0 ){ $msg_entra = cor_voces_agregar($db,$Entra); } 
		
		if ( count($Sale) > 0 ) { $msg_sale = cor_voces_sacar($db,$Sale); } 
	} // $accion == "ModificaS"
	
	
	if ( $accion == "eliminaS" ) {
		$Sale = $V_antes;
		if ( count($Sale) > 0 ) { $msg_sale = cor_voces_sacar($db,$Sale); }		
	}	
	
	return $msg_entra.$msg_sale;
}


function cor_voces_agregar($db, array $V){
	//echo "count Entra = ".count($V)."<br>"; //exit;
	$ms = "";
	$i = 0;
	for ( $i = 0; $i < count($V); $i++ ){
		$v = $V[$i]; 
		if ( $v != "" ){
			$sq = "SELECT voz FROM cor_voces WHERE voz LIKE '".$v."' ";
			$re = $db->Execute($sq) or die("Error: $sq. " . $db->ErrorMsg());		
			$ca = $re->RecordCount(); //echo "sq: ".$sq."<br>ca: ".$ca."<br>"; exit;
			if ( $ca == 0 ) {
				$sq2 = "INSERT INTO cor_voces (voz) VALUES('".$v."') ";   //echo $sq2; exit;	
				$re2 = $db->Execute($sq2) or die("Error: $sq2. " . $db->ErrorMsg());		
				$af2 = $db->Affected_Rows();	
				if ( $af2 == 1 ) { 
					$ms.= "Se agregó en cor_voces: ".$v."<br>";
				}
			} else {
				$ms.= $v." existía anteriormente.<br>";
			}// $ca2 == 0 
			
		} // $v != ""
		
	} // for $i

	return $ms;

}


function cor_voces_sacar($db, array $V){
	//echo "countSale = ".count($V)."<br>"; //exit;
	$ms = "";
	$veces_usada = 0;
	$i = 0;	
	for ( $i = 0; $i < count($V); $i++ ){
		$v = $V[$i];  
		if ( $v != "" ){
			// Antes de sacar cor_voces verificar cuantas veces se ha usado en cor_sumarios.voces
			$sq = "SELECT COUNT(*) AS veces_usada 
				   FROM cor_sumarios 
				   WHERE voces = '".$v."'  
				   OR voces LIKE '".$v." - %' 
				   OR voces LIKE '% - ".$v." - %' 
				   OR voces LIKE '% - ".$v."' ";
			$re = $db->Execute($sq) or die("Error: $sq. " . $db->ErrorMsg());		
			$ca = $re->RecordCount(); 
			
			if( isset($re->fields["veces_usada"]) ){ $veces_usada = $re->fields["veces_usada"]; } 	
			// echo "sq: ".$sq."<br>ca: ".$ca."<br>veces usada ".$veces_usada; exit;
			
			if ( $ca > 0 ){
								
				if ( $veces_usada == 0 ) { 
					$ms.= $v. " Borrar de cor_voces, ya no está en cor_sumarios.voces. <br>"; 			
					$sq2 = "DELETE FROM cor_voces WHERE voz LIKE '".$v."' "; //echo $sql; exit;	
					$re2 = $db->Execute($sq2) or die("Error: $sq2. " . $db->ErrorMsg());		
					$af2 = $db->Affected_Rows();	
					if ( $af2 == 1 ) { $ms.= $v." se eliminó de cor_voces:<br>"; } 
					else { $ms.= "Error: ".$v." no se eliminó<br>";	}					
				}
				
				/*if ( $veces_usada == 1 ) {					
					$ms.= $v." se debe eliminar, existe solo una vez en cor_sumarios, o sea que es esta<br>";	
				}*/
				
				if ( $veces_usada > 0 ) {
					$ms.= $v." No se debe eliminar, usada en: ".$veces_usada." sumarios.<br>";
				}
				 
	
			} else { $ms.= 'La Consulta sql arrojo 0 resultados.<br>'; }
		} //  $v != ""
	} // for
	
	return $ms;	

}


function vectorizar_cadena($cadena){
	$Cadena = array();
	if ( !empty($cadena) ){
		if ( strpos($cadena, '-') !== false ){
			$Cadena = array_map('trim', explode('-', $cadena)); 
		} else {
			array_push($Cadena,trim($cadena)); // Si no hay guiones, el array tendrá solo la cadena original
		}
	}
	return $Cadena;
}

?>