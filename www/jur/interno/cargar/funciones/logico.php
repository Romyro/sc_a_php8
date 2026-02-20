<?php
header('Content-Type: text/html; charset=UTF-8');



function logico($db,$fallo,$sumario,$accion){

	$ahora = date('YmdHis');
	$usuario = $_SESSION['Jur[usuario]'];
	$ip = getRealIpAddr2();
	
	
	switch($accion){
		case "modificaF": $tarea = "M"; break;
		case "eliminaF": $tarea = "B"; break;
		case "modificaS": $tarea = "M"; break;
		case "eliminaS": $tarea = "B"; break;
	} // switch
	
	if ( $accion == "modificaF" || $accion == "eliminaF" ){		
		$sq = "SELECT f.id AS fallo, f.falloensc, f.relacionados, 
			   f.fecha, f.expediente, f.actor, 
			   f.magistrados, f.sala, f.competencia, 
			   f.tipo, f.libro, f.fojas, f.f_completo AS web, 
			   f.alta AS altaF, f.ip AS ipF, f.usuario 
			   FROM cor_fallos AS f 
			   WHERE f.id LIKE '".$fallo."' ";
	}
	
	if ( $accion == "modificaS" || $accion == "eliminaS" ){		
		$sq = "SELECT s.sumario, s.materia, s.voces, s.texto, s.fallo, 
			   s.sumensc, s.ip AS ipS, s.alta AS altaS, s.estado AS estadoS, 
			   s.mantieneF, s.mantieneS, s.voto, s.adhiereV, s.disidente, 
			   s.adhiereD, s.minoria, s.adhiereM, s.ampliatorio, s.adhiereA, 
			   s.otrovoto, s.adhiereO, s.usuario
			   FROM cor_sumarios AS s 
			   WHERE s.sumario LIKE '".$sumario."' ";
	}
	
	$re = $db->Execute($sq) or die("Error en: $sq. " . $db->ErrorMsg());	
	$ca = $re->RecordCount();
	
	if ( $ca == 1 ){	
		
		$usuario_antes = "" ;
		if(isset($re->fields["usuario"])){$usuario_antes = $re->fields["usuario"]; } 
		
		// corte_fallos
		$fallo = $falloensc = $relacionados = $fecha = $expediente = $actor = "";
		$magistrados = $sala = $competencia = $tipo = $libro = $fojas = $web = "";	
		$altaF = $ipF = "";
		
		if(isset($re->fields["fallo"])){$fallo = $re->fields["fallo"]; } 
		if(isset($re->fields["falloensc"])){$falloensc = $re->fields["falloensc"]; } 
		if(isset($re->fields["relacionados"])){$relacionados = $re->fields["relacionados"]; }	
		//if(isset($re->fields['fecha'])){$fecha = date("d/m/Y",strtotime($re->fields['fecha'])); };
		if(isset($re->fields['fecha'])){$fecha = $re->fields['fecha']; };
		if(isset($re->fields["expediente"])){$expediente = $re->fields["expediente"]; } 
		if(isset($re->fields["actor"])){$actor = $re->fields["actor"]; } 
		if(isset($re->fields["magistrados"])){$magistrados = $re->fields["magistrados"]; }		
		if(isset($re->fields["sala"])){$sala = $re->fields["sala"]; }  		
		if(isset($re->fields["competencia"])){$competencia = $re->fields["competencia"]; } 
		if(isset($re->fields["tipo"])){$tipo = $re->fields["tipo"]; } 
		if(isset($re->fields["libro"])){$libro = $re->fields["libro"]; } 
		if(isset($re->fields["fojas"])){$fojas = $re->fields["fojas"]; } 
		if(isset($re->fields["web"])){$web = $re->fields["web"]; } 
		
		if(isset($re->fields["altaF"])){$altaF = $re->fields["altaF"]; } 
		if(isset($re->fields["ipF"])){$ipF = $re->fields["ipF"]; } 
		
		// corte_sumarios 
		$sumario = $materia = $voces = $texto = $sumensc = $estadoS = "";
		$mantieneF = $mantieneS = "";
		$voto = $adhiereV = $disidente = $adhiereD = $minoria = $adhiereM = "";
		$ampliatorio = $adhiereA = $otrovoto = $adhiereO = "";
		$altaS = $ipS = "" ;
		
		if(isset($re->fields["sumario"])){$sumario = $re->fields["sumario"]; } 
		if(isset($re->fields["materia"])){$materia = $re->fields["materia"]; } 
		if(isset($re->fields["voces"])){$voces = $re->fields["voces"]; } 
		if(isset($re->fields["texto"])){$texto = $re->fields["texto"]; } 
		if(isset($re->fields["sumensc"])){$sumensc = $re->fields["sumensc"]; } 		
		if(isset($re->fields["estadoS"])){$estadoS = $re->fields["estadoS"]; }  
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
		if(isset($re->fields["altaS"])){$altaS = $re->fields["altaS"]; } 
		if(isset($re->fields["ipS"])){$ipS = $re->fields["ipS"]; } 
		
// Fallo		
		// cor_fallos_abm
		if ( $accion == "modificaF" || $accion == "eliminaF" ){	
			
			$sqI = "INSERT INTO cor_fallos_abm (
					fechaF, usuarioF, ipF, tareaF, 
					id, falloensc, relacionados, 
					fecha, expediente, actor, 
					magistrados, sala, competencia, 
					tipo, libro, fojas, altaOld, 
					f_completo, ipOld 
					) ";
			$sqI.= "VALUES (
					'$ahora', '$usuario', '$ip', '$tarea', 
					'$fallo', '$falloensc', '$relacionados', 
					'$fecha', '$expediente', '$actor', 
					'$magistrados', '$sala', '$competencia', 
					'$tipo', '$libro', '$fojas', '$altaF', 
					'$web', '$ipF' 			
					) ";
					//echo $sqI; //exit;
		} // $accion == "modificaF" || $accion == "eliminaF"
		
// Sumario		
		//cor_sumarios_abm		
		if ( $accion == "modificaS" || $accion == "eliminaS" ){
			
			$texto = str_replace("'", '"', $texto);
			$sqI = "INSERT INTO cor_sumarios_abm ( 
					fechaS, usuarioS, ipS, tareaS, 
					sumario, materia, voces, texto, 
					fallo, sumensc, ipOld, alta, estado, 
					mantieneF, mantieneS, 
					voto, adhiereV, disidente, adhiereD, 
					minoria, adhiereM, ampliatorio, adhiereA, 
					otrovoto, adhiereO, usuarioOld  
					) ";
			$sqI.= "VALUES ( 
					'$ahora', '$usuario', '$ip', '$tarea', 
					'$sumario', '$materia', '$voces', '$texto', 
					'$fallo', '$sumensc', '$ipS', '$altaS', '$estadoS', 
					'$mantieneF', '$mantieneS', 
					'$voto', '$adhiereV', '$disidente', '$adhiereD', 
					'$minoria', '$adhiereM', '$ampliatorio', '$adhiereA', 
					'$otrovoto', '$adhiereO', '$usuario_antes' 				   
					) ";
					//echo $sqI; //exit;
		} //  $accion == "modificaS" || $accion == "eliminaS"
		
		$reI = $db->Execute($sqI) or die("Error en: $sqI. " . $db->ErrorMsg());	
		
		
	} // $ca == 1
	return;

}




?>