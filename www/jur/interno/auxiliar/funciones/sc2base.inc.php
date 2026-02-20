<?php
error_reporting(E_ALL);
ini_set('session.gc_maxlifetime', 14400);
session_set_cookie_params(14400); // 4 horas
header('Content-Type: text/html; charset=UTF-8');
include('../../../../adodb/adodb.inc.php');
include('../../../../Connections/bibli.php');
//include('adodb-paginar.inc.php');
$db = NewADOConnection("mysql"); 
$db-> Connect("$hostname", "$username", "$password", "$database","charset=UTF8") or die ("No es posible conectar!");
?>
<?php

function registros($db, $re, $ca, $expte_sin_barra, $fallo_cor_neo, $accion){
	
	$registros = "";
	
	if ( $accion == "verF" ){ } // $accion == "verF"
	if ( $accion == "verS" ){ 
		$orden_sum = 0;
		$registros.= '<div>Sumarios: '.$ca.'</div>';
	} // $accion == "verS"
	
	if ( $accion == "grabarF_en_cor" ){}
	
	if ( $accion == "grabarS_en_cor" ){$can_sum_grabados = 0;}
	
	while (!$re->EOF) {
		
		$fallo_en_cor = "";	
		$si_subir = "";
		$no_subir = "";
		
		// campos: sc_fallos
		$fallo_sc = $relacionados_sc = $fecha_sc = "";
		$expediente_sc = $actor_sc = $magistrados_sc = $web_sc = "";
		
		if ( isset($re->fields['fallo_sc']) ) { $fallo_sc = $re->fields['fallo_sc']; }
		if ( isset($re->fields['relacionados_sc']) ) { $relacionados_sc = $re->fields['relacionados_sc']; }
		if ( isset($re->fields['fecha_sc']) ) { $fecha_sc = date("d/m/Y",strtotime($re->fields['fecha_sc'])); }
		if ( isset($re->fields['expediente_sc']) ) { $expediente_sc = $re->fields['expediente_sc']; }
		if ( isset($re->fields['actor_sc']) ) { $actor_sc = $re->fields['actor_sc']; }
		if ( isset($re->fields['magistrados_sc']) ) { $magistrados_sc = $re->fields['magistrados_sc']; }
		if ( isset($re->fields['web_sc']) ) { $web_sc = $re->fields['web_sc']; }
		
		// campos sc_sumarios
		$sumario_sc = $materia_sc = $voces_sc = $texto_sc = "";
		$voto_sc = $adhiereV_sc = $disidente_sc = $adhiereD_sc = "";
		$minoria_sc = $adhiereM_sc = $ampliatorio_sc = $adhiereA_sc = "";
		$otrovoto_sc = $adhiereO_sc = "";
				
		if ( isset($re->fields['sumario_sc']) ) { $sumario_sc = $re->fields['sumario_sc']; }
		if ( isset($re->fields['materia_sc']) ) { $materia_sc = $re->fields['materia_sc']; }
		if ( isset($re->fields['voces_sc']) ) { $voces_sc = $re->fields['voces_sc']; }
		if ( isset($re->fields['texto_sc']) ) { $texto_sc = $re->fields['texto_sc']; }
		if ( isset($re->fields['voto_sc']) ) { $voto_sc = $re->fields['voto_sc']; }
		if ( isset($re->fields['adhiereV_sc']) ) { $adhiereV_sc = $re->fields['adhiereV_sc']; }
		if ( isset($re->fields['disidente_sc']) ) { $disidente_sc = $re->fields['disidente_sc']; }
		if ( isset($re->fields['adhiereD_sc']) ) { $adhiereD_sc = $re->fields['adhiereD_sc']; }
		if ( isset($re->fields['minoria_sc']) ) { $minoria_sc = $re->fields['minoria_sc']; }
		if ( isset($re->fields['adhiereM_sc']) ) { $adhiereM_sc = $re->fields['adhiereM_sc']; }
		if ( isset($re->fields['ampliatorio_sc']) ) { $ampliatorio_sc = $re->fields['ampliatorio_sc']; }
		if ( isset($re->fields['adhiereA_sc']) ) { $adhiereA_sc = $re->fields['adhiereA_sc']; }
		if ( isset($re->fields['otrovoto_sc']) ) { $otrovoto_sc = $re->fields['otrovoto_sc']; }
		if ( isset($re->fields['adhiereO_sc']) ) { $adhiereO_sc = $re->fields['adhiereO_sc']; }


		// campos cor_base_fallos
		$fallo_cor = $relacionados_cor = $fecha_cor = "";
		$expediente_cor = $actor_cor = $magistrados_cor = $web_cor = "";

		if ( isset($re->fields['fallo_cor']) ) { $fallo_cor = $re->fields['fallo_cor']; }
		if ( isset($re->fields['relacionados_cor']) ) { $relacionados_cor = $re->fields['relacionados_cor']; }
		if ( isset($re->fields['fecha_cor']) ) { $fecha_cor = $re->fields['fecha_cor']; }
		if ( isset($re->fields['expediente_cor']) ) { $expediente_cor = $re->fields['expediente_cor']; }
		if ( isset($re->fields['actor_cor']) ) { $actor_cor = $re->fields['actor_cor']; }
		if ( isset($re->fields['magistrados_cor']) ) { $magistrados_cor = $re->fields['magistrados_cor']; }
		if ( isset($re->fields['web_cor']) ) { $web_cor = $re->fields['web_cor']; }

		// campos: cor_base_sumarios
		$sumario_cor = $materia_cor = $voces_cor = $texto_cor = "";
		$voto_cor = $adhiereV_cor = $disidente_cor = $adhiereD_cor = "";
		$minoria_cor = $adhiereM_cor = $ampliatorio_cor = $adhiereA_cor = "";
		$otrovoto_cor = $adhiereO_cor = "";

		if ( isset($re->fields['sumario_cor']) ) { $sumario_cor = $re->fields['sumario_cor']; }
		if ( isset($re->fields['materia_cor']) ) { $materia_cor = $re->fields['materia_cor']; }
		if ( isset($re->fields['voces_cor']) ) { $voces_cor = $re->fields['voces_cor']; }
		if ( isset($re->fields['texto_cor']) ) { $texto_cor = $re->fields['texto_cor']; }
		if ( isset($re->fields['voto_cor']) ) { $voto_cor = $re->fields['voto_cor']; }
		if ( isset($re->fields['adhiereV_cor']) ) { $adhiereV_cor = $re->fields['adhiereV_cor']; }
		if ( isset($re->fields['disidente_cor']) ) { $disidente_cor = $re->fields['disidente_cor']; }
		if ( isset($re->fields['adhiereD_cor']) ) { $adhiereD_cor = $re->fields['adhiereD_cor']; }
		if ( isset($re->fields['minoria_cor']) ) { $minoria_cor = $re->fields['minoria_cor']; }
		if ( isset($re->fields['adhiereM_cor']) ) { $adhiereM_cor = $re->fields['adhiereM_cor']; }
		if ( isset($re->fields['ampliatorio_cor']) ) { $ampliatorio_cor = $re->fields['ampliatorio_cor']; }
		if ( isset($re->fields['adhiereA_cor']) ) { $adhiereA_cor = $re->fields['adhiereA_cor']; }
		if ( isset($re->fields['otrovoto_cor']) ) { $otrovoto_cor = $re->fields['otrovoto_cor']; }
		if ( isset($re->fields['adhiereO_cor']) ) { $adhiereO_cor = $re->fields['adhiereO_cor']; }
		
		
		$web_sc_enlace = "";
		if ( $web_sc != "" ){
			$web_sc_enlace = '<a title="Fallo" target="_blank" href="'.$web_sc.'">Fallo</a>';
		}
		
		if ( $accion == "verF" ) {
			
			// Verifciar si ya está cargado en cor_base_fallos
			$fallo_en_cor = "";
			$fallo_en_cor = buscar_en_cor($db,$expediente_sc,$expte_sin_barra,$fecha_sc); // echo "<br>fallo_en_cor = ".$fallo_en_cor; exit;
				
			if ( $fallo_en_cor > 0 ){
				$no_subir = 'FALLO EXISTENTE EN tabla: cor_base_fallos';
			} else {
				$si_subir = '<button onClick="grabarCOR('.$fallo_sc.')">GRABAR</button>';
			}
			
						
			if ( $ca == 1 ) {
				$registros = '<tr>';
					$registros.= '<td>'.$expediente_sc.'</td>';
					$registros.= '<td>'.$actor_sc.'</td>';
				$registros.= '</tr>';
				
				$registros.= '<tr>';
					$registros.= '<td>Fecha</td>';
					$registros.= '<td>'.$fecha_sc.'</td>';
				$registros.= '</tr>';
				
				$registros.= '<tr>';
					$registros.= '<td>Jueces</td>';
					$registros.= '<td>'.$magistrados_sc.'</td>';
				$registros.= '</tr>';
				
				$registros.= '<tr>';
					$registros.= '<td></td>';
					$registros.= '<td>'.$web_sc_enlace.'</td>';
				$registros.= '</tr>';
				
				$registros.= '<tr>';
					$registros.= '<td>'.$si_subir.'</td>';
					$registros.= '<td>'.$no_subir.'</td>';
				$registros.= '</tr>';				
			} // $ca == 1			
			
			if ($ca > 1 ){				
				$registros.= '<tr>';
					$registros.= '<td>'.$expediente_sc.'</td>';
					$registros.= '<td>'.$actor_sc.'</td>';
					$registros.= '<td>'.$si_subir.'</td>';
					$registros.= '<td>'.$no_subir.'</td>';					
				$registros.= '</tr>';
			}
		} // $accion == "verF"
		
		
		if ( $accion == "verS" ) {
			$orden_sum++;
			$registros.= '<div id="'.$fallo_sc.'_'.$sumario_sc.'" class="sum">';
				$registros.='<div>Sum '.$orden_sum.' / '.$ca.'</div>';
				$registros.= '<div>'.$magistrados_sc.'</div>';
				$registros.= '<div>'.$voces_sc.'</div>';
				$registros.= '<div>'.$texto_sc.'</div>';
				$registros.= '<div>Sumario: '.$sumario_sc.'</div>';
			$registros.= '</div>';
		} // $accion = "verS"
///
		
		if ( $accion == "grabarF_en_cor" ){
			
			$F = explode('/', $fecha_sc);	
			$fecha_aux = $F[2].$F[1].$F[0];
				
			$f_alta =  date('YmdHis');
			$ipF = getRealIpAddr();
			
			$sq_aux = "INSERT INTO cor_base_fallos (fecha, expediente, 
					   actor, magistrados, web, 
					   alta, ip, usuario) ";
					   
			$sq_aux.= "VALUES('$fecha_aux', '$expediente_sc', 
					   '$actor_sc', '$magistrados_sc', '$web_sc', 
					   '$f_alta', '$ipF', 'aeluani') "; // echo $sq_aux; exit;
			
			$re_aux = $db->Execute($sq_aux) or die("Error: $sq_aux. " . $db->ErrorMsg());		
			$af_aux = $db->Affected_Rows();
			if ( $af_aux == 1 ){
				
				$sq_aux = "SELECT Max(f.fallo) AS fallo_cor 
						   FROM cor_base_fallos AS f 
						   WHERE f.alta = '".$f_alta."' ";
				
				$re_aux = $db->Execute($sq_aux) or die("Error: $sq_aux. " . $db->ErrorMsg());	
				$ca_aux = $re_aux->RecordCount();
				$fallo_cor = ""; 		   
				if ( isset($re_aux->fields['fallo_cor']) ) { $fallo_cor = $re_aux->fields['fallo_cor']; }
				$registros = $fallo_cor;
			}
		} // $accion == "grabarF_en_cor" 
		
///		
			
		if ( $accion == "grabarS_en_cor" ){
			
			$s_alta =  date('YmdHis');
			$ipS = getRealIpAddr();
			
			$sq_aux = "INSERT INTO cor_base_sumarios (
					   materia, voces, texto, 
					   voto, adhiereV, disidente, adhiereD, 
					   minoria, adhiereM, ampliatorio, adhiereA, 
					   otrovoto, adhiereO, 
					   fallo, ip, alta
					  ) ";
			$sq_aux.= "VALUES (
					   '$materia_sc', '$voces_sc', '$texto_sc', 
					   '$voto_sc', '$adhiereV_sc', '$disidente_sc', '$adhiereD_sc', 
					   '$minoria_sc', '$adhiereM_sc', '$ampliatorio_sc', '$adhiereA_sc', 
					   '$otrovoto_sc', '$adhiereO_sc',
					   '$fallo_cor_neo', '$ipS', '$s_alta'
					   )"; //echo $sq_aux; exit;
			$re_aux = $db->Execute($sq_aux) or die("Error: $sq_aux. " . $db->ErrorMsg());		
			$af_aux = $db->Affected_Rows();
			if ( $af_aux == 1 ){ 			
				$can_sum_grabados++;
				$sq_aux = "SELECT Max(s.sumario) AS sumario_cor 
						   FROM cor_base_sumarios AS s 
						   WHERE s.alta = '".$s_alta."' ";
				
				$re_aux = $db->Execute($sq_aux) or die("Error: $sq_aux. " . $db->ErrorMsg());	
				$ca_aux = $re_aux->RecordCount();
				$sumario_cor = ""; 		   
				if ( isset($re_aux->fields['sumario_cor']) ) { $sumario_cor = $re_aux->fields['sumario_cor']; }
				if ( $sumario_cor > 0){
					$actualizar_fallos_relacionados = actualizar_relacionados($db,$fallo_cor_neo,$sumario_cor);					
				}
			}
			else { $registros.= "<br>Sumario: ".$sumario_sc." NO GRABADO"; }
		} //  $accion == "grabarS_en_cor" 
		
		
		
		/*
		if ( $accion == "buscar" ){
			$registros.= '<div class="row">';
				$registros.= '<div class="c08 cen">'.$fecha.'</div>';
				$registros.= '<div class="c12">'.$numero.'</div>';
				$registros.= '<div class="c05">Sala</div>';
				$registros.= '<div class="c20">'.$caratula.'</div>';
				$registros.= '<div class="c55">';
					$registros.= '<div class="c100 der">'.$materia.'</div>';
					$registros.= '<div class="c100">'.$voces.'</div>';
					$registros.= '<div class="c100">'.$texto.'</div>';
					//$registros.= '<div class="row c100">';
					$registros.= '<div class="c33">Sumario: '.$id_sumario.'</div>';
					$registros.= '<div class="c33">Cargado: '.$alta_sum.'</div>';
					$registros.= '<div class="c34">';
						if ( $sum_externo > 0 ) {$registros.= "Subido el: ".$alta_sum; }
						else {
							$registros.= "Subir desde el: ". date("d/m/Y",strtotime(($re->fields['alta_sum'])."+ 9 days")); 
						}
					$registros.= '</div>';						
					//$registros.= '</div>';
				if ( $sum_externo == "" || $sum_externo == 0 ) { 
					$registros.= '<div class="c100 botones">';
						$registros.= '<a href="javascript:void(0)" onclick="subirFS(\''.$fuero.'\',\''.$fallo.'\',\''.$id_sumario.'\',\'alta\')">Subir</a> ';
						$registros.= ' - <a href="javascript:void(0)" onclick="irCarga(\''.$fallo.'\',\''.$id_sumario.'\',\'verFS\')" >Ver</a>';							
					$registros.= '</div>';
				}
				$registros.= '</div>';
			$registros.= '</div>';		
		} // $accion == "buscar"
		
		*/
		$re->MoveNext();
	} // while
	
	if ( $accion == "buscar" ){ } // $accion == "buscar"
	
	if ( $accion == "grabarS_en_cor" ){
		
		$registros.= "<br>Sumarios Grabados: ".$can_sum_grabados." de ".$ca;
	}
	
	return $registros;

}



function actualizar_relacionados($db,$fallo_cor,$sumario_cor){
	
	$afF = "";
	$sqF = "SELECT f.relacionados AS relacionados_cor 
			FROM cor_base_fallos AS f
			WHERE f.fallo LIKE '".$fallo_cor."' ";
	$reF = $db->Execute($sqF) or die("Error: $sqF. " . $db->ErrorMsg());		
	$caF = $reF->RecordCount(); //echo "<br>".$sqF."<br>".$caF; exit;
	
	$relacionados_cor = "";
	if ( isset($reF->fields['relacionados_cor']) ) { $relacionados_cor = $reF->fields['relacionados_cor']; }
	if ( $relacionados_cor != "" ) { $relacionados_cor.= "-"; }
	$relacionados_cor.= $sumario_cor;
	
	if ( $relacionados_cor != "") {
		$sqF = "UPDATE cor_base_fallos SET relacionados = '$relacionados_cor' 
				WHERE cor_base_fallos.fallo LIKE '".$fallo_cor."' ";
		$reF = $db->Execute($sqF) or die("Error: $sqF. " . $db->ErrorMsg()); 
		$afF = $db->Affected_Rows();
	}
	return $afF;
}


function buscar_en_cor($db,$expediente,$expte_sin_barra,$fecha_sc){
	
	$fallo_cor_aux = "";
	$F = explode('/', $fecha_sc);
	
	$fecha_aux = $F[2].$F[1].$F[0];	
	
	$sq_aux = "SELECT f.fallo AS fallo_cor 
		   	   FROM cor_base_fallos AS f 
		   	   WHERE f.fecha = '".$fecha_aux."' ";
		
	if ( $expte_sin_barra == "" ) {
		$sq_aux.= "AND f.expediente LIKE '".$expediente."' ";
	} else 	{
		$sq_aux.= "AND (f.expediente LIKE '".$expediente."' OR f.expediente LIKE '".$expte_sin_barra."') ";				
	}
	$re_aux = $db->Execute($sq_aux) or die("Error: $sq_aux. " . $db->ErrorMsg());		
	$ca_aux = $re_aux->RecordCount(); //echo "<br>".$sq_aux."<br>".$ca_aux; exit;
	if ( $ca_aux > 0 ) {
		if ( isset($re_aux->fields['fallo_cor']) ) { $fallo_cor_aux = $re_aux->fields['fallo_cor']; }
	}
	
	return $fallo_cor_aux;
}


function getRealIpAddr(){
	$ip = ""; 
  	if(!empty($_SERVER['HTTP_CLIENT_IP'])) {
    	$ip=$_SERVER['HTTP_CLIENT_IP']; // share internet
  	} elseif(!empty($_SERVER['HTTP_X_FORWARDED_FOR'])) {
    	$ip=$_SERVER['HTTP_X_FORWARDED_FOR']; // pass from proxy
  	} else {$ip=$_SERVER['REMOTE_ADDR']; }
	
	//return $ip; exit;
  	if($ip!=""){
  		$Ip = explode('.', $ip);
  		if($Ip[0]==10){return $ip; }
		else{return ""; }
	}else{return ""; }
}
?>