<?php
session_start();
error_reporting(E_ALL);
header('Content-Type: text/html; charset=UTF-8');
include('../../../adodb/adodb.inc.php');
include('../../../Connections/bibli.php');
include('sf.inc.php');
$db = NewADOConnection("mysql"); 
$db-> Connect("$hostname", "$username", "$password", "$database","charset=UTF8") or die ("No es posible conectar!");
?>



<?php
foreach($_POST AS $clave => $valor){
	${$clave} = utf8_decode($valor); 
	//${$clave} = $valor; 	
	//echo $clave."=".$valor."<br>";	
} //exit;

if ( $funcion == "verFal" ){
	// $fallo, $sumario, $tabla
	
	
	if ( strtolower($tabla) == "sc" ){
		$sql = "SELECT f.fallo, f.fecha, f.expediente, f.actor,  
				f.magistrados, f.instancia, f.circunscripcion, 
				f.sala, f.competencia, 
				f.tipo, f.libro, f.fojas, f.f_completo, f.web, 
				s.sumario, s.materia, s.voces, s.texto, 
				s.idem, s.idem_fecha, s.mantieneF, s.mantieneS, 
				s.voto, s.adhiereV, s.disidente, s.adhiereD, 
				s.minoria, s.adhiereM, s.ampliatorio, s.adhiereA, 
				s.otrovoto, s.adhiereO 
				FROM sc_fallos AS f 
				LEFT JOIN sc_sumarios AS s ON f.fallo = s.fallo 
				WHERE f.fallo LIKE '".$fallo."' ";
	}
	
	if ( strtolower($tabla) == "cor" ){		
		$sql = "SELECT f.id AS fallo, f.fecha, f.expediente, f.actor, 
				f.magistrados, f.instancia, f.circunscripcion, 
				f.sala, f.competencia, f.falloensc, 
				f.tipo, f.libro, f.fojas, f.f_completo, f.web, 
				s.sumario, s.materia, s.voces, s.texto, s.sumensc, 
				s.idem, s.idem_fecha, s.mantieneF, s.mantieneS, 
				s.voto, s.adhiereV, s.disidente, s.adhiereD, 
				s.minoria, s.adhiereM, s.ampliatorio, s.adhiereA, 
				s.otrovoto, s.adhiereO 
				FROM cor_fallos AS f 
				LEFT JOIN cor_sumarios AS s ON f.id = s.fallo 
				WHERE f.id LIKE '".$fallo."' ";	
	}
	
	if ( strtolower($tabla) == "cc" ){	
		$sql = "SELECT * FROM 
				cc_fallos AS f 
				LEFT JOIN cc_sumarios AS s ON f.fallo = s.fallo 
				WHERE f.fallo LIKE '".$fallo."' ";
	}
	
	$res = $db->Execute($sql) or die("Error: $sql. " . $db->ErrorMsg());		
	$can = $res->RecordCount(); //echo "<br>".$sql."<br>".$can; exit; 		

	if ( $can > 0 ) {
		list($pagTitulo,$celular,$contenedor,$iframe) = registros($db,$res,$can,$tabla);
	
		
		echo $pagTitulo."@@".$celular.$contenedor.$iframe;
	} // $can > 0
	


	/*
	$sale_fal = "";
	$sale_suc = ""; // Sucesores, pueden o no existir 
	$sale_pre = ""; // Precedentes, pueden exitir o no
	$tabla_citas = ""; */
	
//	$tabla_laCausa = "";
//	$celular = "";
//	
//	$pag_titulo = $caratula = $tri= $juez = $fec = $causa = $ubica = '';
//	$idem_sucede = $idem_precede = $enlace = '';
//	$texto_fallo = $es_iframe = '';
//	
//	$can_filas_laCausa = 4; 
/*
	$sale_sum = "";
	$texto_fallo = $es_iframe = "";
*/	
//	if ( strtoupper($tabla) == "SC" ){
//		$sql = "SELECT f.fallo, f.fecha, f.expediente, f.actor, 
//				f.magistrados, f.instancia, f.circunscripcion, 
//				f.sala, f.competencia, 
//				f.tipo, f.libro, f.fojas, f.f_completo, f.web 
//				FROM sc_fallos AS f 
//				WHERE f.fallo LIKE '".$fallo."' ";	
//	} else {
//		$sql = "SELECT * FROM cc_fallos AS f WHERE f.fallo LIKE '".$fallo."' ";
//		
//	}
//			
//	$res = $db->Execute($sql) or die("Error: $sql. " . $db->ErrorMsg());		
//	$can = $res->RecordCount(); //echo "<br>".$sql."<br>".$can; exit; 		
//			
//	if ( $can > 0 ){ 		
//		//return array($pagTitulo,$celular,$actor,$tri,ucwords(mb_strtolower($magistrados)),$idem_sucesores,$elTexto,$iFrame);
//		list($pag_titulo,$caratula,$trib,$juez,$fec,$causa,$ubica,$idem_sucede,$enlace,$texto_fallo,$es_iframe) = registros($db,$res,$can,"verF"); 
//		
//		if ( trim($idem_sucede) != '' ) { $can_filas_laCausa++; }
//		
//	}		
//		
//	if ( strtoupper($tabla) == "SC" ) {		
//		$sql = "SELECT s.sumario, s.materia, s.voces, s.texto, 
//				s.idem, s.idem_fecha, s.mantieneF, s.mantieneS, 
//				s.voto, s.adhiereV, s.disidente, s.adhiereD,
//				s.minoria, s.adhiereM, s.ampliatorio, s.adhiereA,
//				s.otrovoto, s.adhiereO 
//				FROM sc_fallos AS f
//				LEFT JOIN sc_sumarios AS s ON f.fallo = s.fallo 
//				WHERE f.fallo LIKE '".$fallo."' ";	
//	} else {
//		$sql = "SELECT * FROM cc_sumarios AS s WHERE s.fallo LIKE '".$fallo."' ";	
//		
//	}
//	
//	$res = $db->Execute($sql) or die("Error: $sql. " . $db->ErrorMsg());		
//	$can = $res->RecordCount(); //echo "<br>".$sql."<br>".$can; exit; 
//	
//	if ( $can > 0 ){
//		list($idem_precede, $sale_sum ) = registros($db,$res,$can,"verS"); //echo $pre; exit;
//		if ( trim($idem_precede) != '' ) { $can_filas_laCausa++; }
//			
//	}
//	
//	$celular = '<div id="paraCelular">';
//		$celular.= '<div class="row"><div class="c100 cen"><div id="qrcode2"></div></div></div>';
//		$celular.= '<div id="laCausaCelular">';
//			$celular.= '<p>'.$caratula.'</p>';
//			$celular.= '<p>'.$trib.'</p>';
//			$celular.= '<p><span class="eti">Jueces:</span> '.ucwords(strtolower($juez)).'</p>';
//			$celular.= '<p><span class="eti">Causa:</span> '.$causa.'</p>';
//			$celular.= '<p><span class="eti">Fecha:</span> '.$fec.'</p>';
//			if ( $ubica != "" ){ $celular.= '<p><span class="eti">Ubicaci&oacute;n:</span> '.$ubica.'</p>'; }	
//			if ( trim($idem_sucede) != '' ) { $celular.= '<p><span class="eti">Fallo citado por:</span> '.$idem_sucede.'</p>';	}	
//			if ( trim($idem_precede) != '' ) { $celular.= '<p><span class="eti">Este fallo cita a:</span> '.$idem_precede.'</p>';	}
//		$celular.= '</div>';
//	$celular.= '</div>';	
//	
//		
//	$tabla_laCausa = '<table id="laCausa">';
//		$tabla_laCausa.= '<tr>';
//			$tabla_laCausa.= '<td colspan="6" class="td_caratula">'.$caratula.'</td>';
//			$tabla_laCausa.= '<td rowspan="4" class="td_qr" ><div id="qrcode"></div></td>';
//		$tabla_laCausa.= '</tr>';
//		
//		$tabla_laCausa.= '<tr>';
//			$tabla_laCausa.= '<td class="td_uno"><span class="eti">Tribunal</span></td>';
//			$tabla_laCausa.= '<td colspan="5">'.$trib.'</td>';		
//		$tabla_laCausa.= '</tr>';	
//		
//		$tabla_laCausa.= '<tr>';
//			$tabla_laCausa.= '<td class="td_uno"><span class="eti">Jueces</span></td>';
//			$tabla_laCausa.= '<td colspan="5">'.$juez.'</td>';			
//		$tabla_laCausa.= '</tr>';
//		
//		$tabla_laCausa.= '<tr>';
//    		$tabla_laCausa.= '<td class="td_uno"><span class="eti">Fecha</span></td>';
//    		$tabla_laCausa.= '<td class="td_fecha">'.$fec.'</td>';
//    		$tabla_laCausa.= '<td class="td_eti_causa"><span class="eti">Causa</span></td>';
//    		$tabla_laCausa.= '<td class="td_causa">'.$causa.'</td>';
//			//$tabla_laCausa.= '<td colspan="2" class="td_causa"><span class="eti">Causa: </span> '.$causa.'</td>';
//    		$tabla_laCausa.= '<td class="td_eti_ubica"><span class="eti">Ubicaci&oacute;n</span></td>';
//    		$tabla_laCausa.= '<td class="td_ubica">'.$ubica.'</td>';
//			//$tabla_laCausa.= '<td colspan="2" class="td_ubica"><span class="eti">Ubicaci&oacute;n: </span> '.$ubica.'</td>';
//		$tabla_laCausa.= '</tr>';
//		
//		
//// Sucesores
//		if ( trim($idem_sucede) != '' ) {		
//			$tabla_laCausa.= '<tr>';
//				$tabla_laCausa.= '<td class="td_uno"><span class="eti">Fallo citado por:</span></td>';
//				$tabla_laCausa.= '<td colspan="6" class="citados">'.$idem_sucede.'</td>';
//			$tabla_laCausa.= '</tr>';	
//		}
//	
//// Precedentes
//		if ( trim($idem_precede) != '' ) {		
//			$tabla_laCausa.= '<tr>';
//				$tabla_laCausa.= '<td class="td_uno"><span class="eti">Este fallo cita a:</span></td>';
//				$tabla_laCausa.= '<td colspan="6" class="citados">'.$idem_precede.'</td>';						
//			$tabla_laCausa.= '</tr>';				
//		}
//		
//	$tabla_laCausa.= '</table>';
//	
//	
//	if ( $enlace != "" ){
//		$sale_sum.= '<a class="para_pdf" href="'.$enlace.'" target="_blank" title="Fallo">Fallo Completo</a>';
//	}
//		  
//  	echo utf8_encode($pag_titulo.'@@'.$celular.'<div id="contenedor">'.$tabla_laCausa.$sale_sum.'</div>'.$texto_fallo.$es_iframe);
}

?>