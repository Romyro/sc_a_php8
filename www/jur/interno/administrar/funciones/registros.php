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

function registros($db,$rs,$ca,$fuero,$acc){ 
	//echo $acc."<br>"; //exit;
	// $acc: "listado" | "alta"
	
	if ( $acc == "listado" ){ $filas = ""; }
	
	if ( $acc == "alta" ) {
		$F_ext = array();
		$S_ext = array();
		$alta_F_ext = $modificaF_ext = $alta_S_ext = $modificaF_int = $modificaS_int = "";
	}

	while (!$rs->EOF) {
		// campos: fallo
		$fallo = $fallo_externo = $relacionados = $fecha = $numero = $caratula = $juez = "";
		$tribunal = $competencia = $instancias = $circ = $ubicación = $tipo = $libro = $fojas = "";
		$www = $fal_alta = $ip_F = "";
		// campos: sumarios
		$id_sumario = $materia = $voces = $texto = $sum_externo = $estado = $ip_S = $alta_sum = $origen = "";
		$idem = $mantieneF = $mantieneS = "";
		$voto = $adhiereV = $disidente = $adhiereD = $minoria = $adhiereM = "";
		$ampliatorio = $adhiereA = $otrovoto = $adhiereO  = "";
			
		if(isset($rs->fields['fallo'])){$fallo = $rs->fields['fallo']; }
		if(isset($rs->fields['fallo_externo'])){$fallo_externo = $rs->fields['fallo_externo']; }
		if(isset($rs->fields['relacionados'])){$relacionados = $rs->fields['relacionados']; }
		if(isset($rs->fields['fecha'])){$fecha = date("d/m/Y",strtotime($rs->fields['fecha'])); }
		if(isset($rs->fields['numero'])){$numero = $rs->fields['numero']; }
		if(isset($rs->fields['caratula'])){$caratula = $rs->fields['caratula']; }
		if(isset($rs->fields['juez'])){$juez = $rs->fields['juez']; }
		if(isset($rs->fields['tribunal'])){$tribunal = $rs->fields['tribunal']; }
		if(isset($rs->fields['competencia'])){$competencia = $rs->fields['competencia']; }
		if(isset($rs->fields['instancias'])){$instancias = $rs->fields['instancias']; }
		if(isset($rs->fields['circ'])){$circ = $rs->fields['circ']; }
		if(isset($rs->fields['ubicación'])){$ubicación = $rs->fields['ubicación']; }
		if(isset($rs->fields['tipo'])){$tipo = $rs->fields['tipo']; }
		if(isset($rs->fields['libro'])){$libro = $rs->fields['libro']; }
		if(isset($rs->fields['fojas'])){$fojas = $rs->fields['fojas']; }
		if(isset($rs->fields['www'])){$www = $rs->fields['www']; }
		if(isset($rs->fields['fal_alta'])){$fal_alta = date("d/m/Y",strtotime($rs->fields['fal_alta'])); }
		if(isset($rs->fields['ip_F'])){$ip_F = $rs->fields['ip_F']; }
		
		if(isset($rs->fields['id_sumario'])){$id_sumario = $rs->fields['id_sumario']; }
		if(isset($rs->fields['materia'])){$materia = $rs->fields['materia']; }
		if(isset($rs->fields['voces'])){$voces = $rs->fields['voces']; }
		if(isset($rs->fields['texto'])){$texto = $rs->fields['texto']; }
		if(isset($rs->fields['sum_externo'])){$sum_externo = $rs->fields['sum_externo']; }
		if(isset($rs->fields['estado'])){$estado = $rs->fields['estado']; }
		if(isset($rs->fields['ip_S'])){$ip_S = $rs->fields['ip_S']; }
		if(isset($rs->fields['alta_sum'])){$alta_sum = date("d/m/Y",strtotime($rs->fields['alta_sum'])); }
		if(isset($rs->fields['origen'])){$origen = $rs->fields['origen']; }

		if(isset($rs->fields['idem'])){$mantieneF = $rs->fields['idem']; }
		if(isset($rs->fields['mantieneF'])){$mantieneF = $rs->fields['mantieneF']; }
		if(isset($rs->fields['mantieneS'])){$mantieneS = $rs->fields['mantieneS']; }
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
	
// enlace idem 
		$enlace_idem = "";
		if ( $mantieneF != "" && $idem != "" ) {
			$enlace_idem = '<a class="menlace" target="_blank" ';
			$enlace_idem.= 'href="sumfal.php?fallo='.base64_encode($mantieneF);
			if ( $mantieneS > 0 ){ $enlace_idem.= '&sumario='.base64_encode($mantieneS); }
			$enlace_idem.= '&tabla='.base64_encode("sc").'">'.$idem.'</a>';
		}
		
// $acc = "alta		
		if ( $acc == "alta" ) {
			if ( $fallo_externo == "" ) { 
				$F_ext = altaF_ext($db,$fuero,$fecha,$numero,$caratula,$juez,$tribunal,$instancias,$circ,$ubicación,$tipo,$libro,$fojas,$www,$ip_F,$competencia);
				if ( $F_ext[0] == 1 && $F_ext[1] > 1 ){ 
					$alta_F_ext = $F_ext[0];
					$fallo_externo = $F_ext[1]; 
					$modificaF_int = modificarF_int($db,$fuero,$fallo,$fallo_externo);
				}
			} 
			
			if ( $fallo_externo > 1 ){
				$S_ext = altaS_ext($db,$fuero,$fallo_externo,$materia,$voces,$texto,$ip_S,$origen,$mantieneF,$mantieneS,$voto, $adhiereV,$disidente,$adhiereD, $minoria, $adhiereM,$ampliatorio,$adhiereA,$otrovoto,$adhiereO);
				
				if ( $S_ext[0] == 1 && $S_ext[1] > 1 ){
					$alta_S_ext = $S_ext[0];
					$sum_externo = $S_ext[1]; 
					$modificaF_ext = modificarF_ext($db,$fuero,$fallo_externo,$sum_externo);
					$modificaS_int = modificarS_int($db,$fuero,$fallo,$id_sumario,$sum_externo);
				}
			}				
		} // $acc == "alta" 
	
		
// $acc = "listado"		
		if ( $acc == "listado" ){				
			$filas.= '<div class="row">';
				$filas.= '<div class="c08 cen">'.$fecha.'</div>'; 
				$filas.= '<div class="c12">'.$numero.'</div>';
				$filas.= '<div class="c05">'.$tribunal.'</div>';
				$filas.= '<div class="c20">'.$caratula;
					if ( $fallo_externo > 0 ) { $filas.= '<br>Subido a Base Externa: '.$fallo_externo; }
				$filas.= '</div>';
				$filas.= '<div class="c55">';
					$filas.= '<div class="der">'.$materia.'</div>';
					$filas.= '<div class="izq">'.$voces.'</div>';
					
					$filas.= '<div class="jus">'.$texto;
						if ( $enlace_idem != "" ) { $filas.= '<span style="color: #06F">Idem </span>'.$enlace_idem; }							
					$filas.='</div>';
					
					$filas.= '<div class="izq">';
						$filas.= 'Sumario: '.$id_sumario.'<br>';
						$filas.= 'Origen: '.$alta_sum;
						
						if ( $sum_externo > 0  ) {
							$filas.= '<br>Subido a Base Externa: '.$sum_externo;
						} else {
							$filas.= "<br>Subir desde el: ". date("d/m/Y",strtotime(($rs->fields['alta_sum'])."+ 9 days")); 
							$filas.= '<div class="botones">';
								$filas.= '<a href="javascript:void(0)" onclick="subirFS(\''.$fuero.'\',\''.$fallo.'\',\''.$id_sumario.'\',\'alta\')">Subir</a> ';
								$filas.= ' - <a href="javascript:void(0)" onclick="irCarga(\''.$fallo.'\',\''.$id_sumario.'\',\'verFS\')" >Ver</a>';
							$filas.= '</div>';
						}
					$filas.= '</div>'; //  class="izq"					
				$filas.= '</div>'; // class="c55"
			$filas.= '</div>';	//  class="row"	
			
		} // $acc == "listado"
		
		$rs->MoveNext();
	} // while

	
	
	if ( $acc == "listado" ){ return $filas; }
	if ( $acc == "alta" ) { return array( $alta_F_ext, $modificaF_ext, $alta_S_ext, $modificaF_int, $modificaS_int ); }
	/*if ( $acc == "altaF" ) { return $f_ext; }
	if ( $acc == "altaS" ) { return  $externoS[1]; }*/
}





function altaF_ext($db,$fuero,$fecha,$numero,$caratula,$juez,$tribunal,$instancias,$circ,$ubicación,$tipo,$libro,$fojas,$www,$ip_F,$competencia){
	$f_alta =  date('YmdHis');
	$fe = str_replace('/', '-', $fecha);
	$fe = date('Ymd', strtotime($fe)); 
	$maximo = "";	
	
	$sq_e = "SELECT MAX( CAST(fallo AS UNSIGNED)) AS maximo FROM ";
	if ( $fuero == "SC" ) { $sq_e.= "sc_fallos"; }
	else {$sq_e.= "cc_fallos"; }	  
	$re_e = $db->Execute($sq_e) or die("Error: $sq_e. " . $db->ErrorMsg());	
	$ca_e = $re_e->RecordCount();	
	if ( $ca_e == 1 ){ 
		if( isset($re_e->fields['maximo']) && $re_e->fields['maximo'] > 0 ){$maximo = $re_e->fields['maximo']; }
		$maximo ++;
	}
	
	if ( $fuero == "SC" ){	
		if ($competencia==""){$competencia = "S".$tribunal; }
	
		$sq_e = "INSERT INTO sc_fallos (fallo, fecha, expediente, actor, magistrados, instancia, sala, circunscripcion, 
				 tipo, libro, fojas, web, alta, ip, permiso, competencia) ";
		$sq_e.= "VALUES('$maximo', '$fe', '$numero', '$caratula', '$juez', 'SC', '$tribunal', '1', 
				 '$tipo', '$libro', '$fojas', '$www', '$f_alta', '$ip_F','$tribunal','$competencia')";  
	} else {
		$circ = $tribunal[0];
		$inst = substr($tribunal,1,strlen($tribunal));		
		$sq_e = "INSERT INTO cc_fallos (fallo, fecha, expediente, actor, magistrados, instancia, circunscripcion, 
				 tipo, libro, fojas, web, alta, ip) ";
		$sq_e.= "VALUES('$maximo', '$fe', '$numero', '$caratula', '$juez', '$inst', '$circ', 
				 '$tipo', '$libro', '$fojas', '$www', '$f_alta', '$ip_F')";  		
	}
	//echo $sq_e; exit;
	$re_e = $db->Execute($sq_e) or die("Error: $sq_e. " . $db->ErrorMsg());		
	$af_e = $db->Affected_Rows();	
	
	return array( $af_e, $maximo );
}


function modificarF_int($db,$fuero,$fallo,$fallo_externo){
	if ( $fuero == "SC" ){	
		$sq_e = "UPDATE cor_fallos SET falloensc = '$fallo_externo' WHERE cor_fallos.id LIKE '".$fallo."' "; 
	} else { 
		$sq_e = "UPDATE cam_fallos SET falloencc = '$fallo_externo' WHERE cam_fallos.id_fallo LIKE '".$fallo."' "; 
	}
	$re_e = $db->Execute($sq_e) or die("Error: $sq_e. " . $db->ErrorMsg());		
	$af_e = $db->Affected_Rows();
	
	return $af_e;
}


function modificarF_ext($db,$fuero,$fallo_externo,$sum_externo) {
	$relacionados_e = "";
	$sq_e = "SELECT f.relacionados AS rel_ext FROM ";
	if ( $fuero == "SC" ) { $sq_e.= "sc_fallos AS f "; }
	else { $sq_e.= "cc_fallos AS f "; }
	$sq_e.= "WHERE f.fallo LIKE '".$fallo_externo."'";
	//echo $sq_e."<br>";
	$re_e = $db->Execute($sq_e) or die("Error: $sq_e. " . $db->ErrorMsg());	
	$ca_e = $re_e->RecordCount();		
	if ( $ca_e == 1 ){ 
		if( isset($re_e->fields['rel_ext'])){$relacionados_e = $re_e->fields['rel_ext']; }
	}
	//echo "0 ". $re_e->fields['rel_ext']."<br>";
	//echo "1 ".$relacionados_e."<br>";
	
	if ( $relacionados_e == "" ){ $relacionados_e = $sum_externo; }
	else { $relacionados_e.= '-'.$sum_externo; }
	
	//echo "2 ".$relacionados_e."<br>";
	
	if ( $fuero == "SC" ){	
		$sq_e = "UPDATE sc_fallos SET relacionados = '$relacionados_e' WHERE sc_fallos.fallo LIKE '".$fallo_externo."' "; 
	} else { 
		$sq_e = "UPDATE cc_fallos SET relacionados = '$relacionados_e' WHERE cc_fallos.fallo LIKE '".$fallo_externo."' "; 
	}
	//echo $sq_e; exit;
	$re_e = $db->Execute($sq_e) or die("Error: $sq_e. " . $db->ErrorMsg());		
	$af_e = $db->Affected_Rows();
	
	return $af_e;
	
}



function altaS_ext($db,$fuero,$fallo_externo,$materia,$voces,$texto,$ip_S,$origen,$mantieneF,$mantieneS,$voto, $adhiereV,$disidente,$adhiereD, $minoria, $adhiereM,$ampliatorio,$adhiereA,$otrovoto,$adhiereO){
	$s_alta =  date('YmdHis');
	$sumario_e = "";
	/*$mantieneF = $mantieneS = "";
	$voto = $adhiereV = $disidente = $adhiereD = $minoria = $adhiereM = "";
	$ampliatorio = $adhiereA = $otrovoto = $adhiereO  = "";*/
	$texto = str_replace("'", '"', $texto);
	if ( $fuero == "SC" ){		
		  $sq_e = "INSERT INTO sc_sumarios (fallo, materia, voces, texto, ip, alta, 
		  		   mantieneF, mantieneS, voto, adhiereV, 
				   disidente, adhiereD, minoria, adhiereM, 
				   ampliatorio, adhiereA, otrovoto, adhiereO) ";
		  $sq_e.= "VALUES('$fallo_externo','$materia', '$voces', '$texto', '$ip_S', '$s_alta', 
		  		  '$mantieneF', '$mantieneS', '$voto', '$adhiereV', 
				  '$disidente', '$adhiereD', '$minoria', '$adhiereM', 
				  '$ampliatorio', '$adhiereA', '$otrovoto', '$adhiereO') ";   //echo $sq_e; exit;
	} else {			
		  $sq_e = "INSERT INTO cc_sumarios (fallo, materia, voces, texto, ip, alta) ";
		  $sq_e.= "VALUES('$fallo_externo', '$materia', '$voces', '$texto', '$ip_S', '$s_alta')";  			
	} // $fuero == "SC"
	
	//echo $sq_e; exit;
	$re_e = $db->Execute($sq_e) or die("Error: $sq_e. " . $db->ErrorMsg());		
	$af_e = $db->Affected_Rows();	//  
	
	if ( $af_e == 1 ){		
	
	
	
		  $sq_e = "SELECT s.sumario AS sumario_e 
				   FROM ";
				   if ( $fuero == "SC" ) { $sq_e.= "sc_sumarios AS s "; }
				   else { $sq_e.= "cc_sumarios AS s "; }
		  $sq_e.= "WHERE s.fallo LIKE '".$fallo_externo."'
				   AND s.alta = '".$s_alta."' ";		
	}
	$re_e = $db->Execute($sq_e) or die("Error: $sq_e. " . $db->ErrorMsg());		
	$ca_e = $re_e->RecordCount();
	if ( $ca_e == 1 ) {
		if( isset($re_e->fields['sumario_e']) && $re_e->fields['sumario_e'] > 0 ){$sumario_e = $re_e->fields['sumario_e']; }
	}
	
	return array( $af_e, $sumario_e ); 
}



function modificarS_int($db,$fuero,$fallo,$id_sumario,$sum_externo) {
	
	if ( $fuero == "SC" ) {
		$sq_e = "UPDATE cor_sumarios SET sumensc = '$sum_externo', 
				 estado = 'S' 	 
				 WHERE cor_sumarios.fallo LIKE '".$fallo."' 
				 AND cor_sumarios.sumario LIKE '".$id_sumario."' ";
	} else {
		$sq_e = "UPDATE cam_sumarios SET sumencc = '$sum_externo', 
				 estado = 'S' 	 
				 WHERE cam_sumarios.id_fallo LIKE '".$fallo."' 
				 AND cam_sumarios.id_sumario LIKE '".$id_sumario."' ";	
	}
	$re_e = $db->Execute($sq_e) or die("Error: $sq_e. " . $db->ErrorMsg());		
	$af_e = $db->Affected_Rows();
	
	return $af_e;
}



function abmF($db,$fuero,$fallo_externo,$fecha,$numero,$caratula,$juez,$tribunal,$tipo,$libro,$fojas,$www,$ip_F,$sum_e,$ac){
	
	$f_alta =  date('YmdHis');
	//$ip = $_SESSION['jur_ip'];
	//if ( !isset($_SESSION['jur_ip']) ||  $_SESSION['jur_ip'] == "") {
//		echo "error"; exit; 
//	}
	$fe = str_replace('/', '-', $fecha);
	$fe = date('Ymd', strtotime($fe)); 
	$maximo = "";
	$relacionados = "";
	
	if ( $ac == "altaF" ) {
		// Buscar max fallo en sc_fallos o en cc_fallos
		
		$sq_aux = "SELECT MAX( CAST(fallo AS UNSIGNED)) AS maximo FROM ";
		if ( $fuero == "SC" ) { $sq_aux.= "sc_fallos"; }
		else {$sq_aux.= "cc_fallos"; }
		
		$re_aux = $db->Execute($sq_aux) or die("Error: $sq_aux. " . $db->ErrorMsg());	
		$ca_aux = $re_aux->RecordCount();	
		if ( $ca_aux > 0 ){ 
			if(isset($re_aux->fields['maximo'])){$maximo = $re_aux->fields['maximo']; }
			$maximo ++;
		}
					
		if ( $fuero == "SC" ){	
			$sq_e = "INSERT INTO sc_fallos (fallo, fecha, expediente, actor, magistrados, instancia, sala, circunscripcion, 
					 tipo, libro, fojas, web, alta, ip, permiso) ";
			$sq_e.= "VALUES('$maximo', '$fe', '$numero', '$caratula', '$juez', 'SC', '$tribunal', '1', 
					 '$tipo', '$libro', '$fojas', '$www', '$f_alta', '$ip_F','$tribunal')";  	
		} else {
			$circ = $tribunal[0];
			$inst = substr($tribunal,1,strlen($tribunal));
			
			$sq_e = "INSERT INTO cc_fallos (fallo, fecha, expediente, actor, magistrados, instancia, circunscripcion, 
					 tipo, libro, fojas, web, alta, ip) ";
			$sq_e.= "VALUES('$maximo', '$fe', '$numero', '$caratula', '$juez', '$inst', '$circ', 
					 '$tipo', '$libro', '$fojas', '$www', '$f_alta', '$ip_F')";  	
		
		} // $fuero == "SC"
		
		
	} // $ac == "altaF"

	if ( $ac == "altaS" ){
		
		if ( $fuero == "SC" ){	
			$sq_aux = "SELECT f.relacionados FROM sc_fallos AS f WHERE f.fallo LIKE '".$fallo_externo."' ";
		} else {			
			$sq_aux = "SELECT f.relacionados FROM cc_fallos AS f WHERE f.fallo LIKE '".$fallo_externo."' ";		
		} // $fuero == "SC"
		$re_aux = $db->Execute($sq_aux) or die("Error: $sq_aux. " . $db->ErrorMsg());	
		$ca_aux = $re_aux->RecordCount();
		$relacionados = $relacionados_aux = ""; 
		if ( isset($re_aux->fields['relacionados']) ){ $relacionados = $re_aux->fields['relacionados']; }
		
		if ( $relacionados == "" ) { $relacionados = $sum_e; }
		else { $relacionados.= "-".$sum_e; }
		//echo $relacionados; exit;
		if ( $fuero == "SC" ){	
			$sq_e = "UPDATE sc_fallos SET relacionados = '$relacionados' WHERE sc_fallos.fallo LIKE '".$fallo_externo."' "; 
		} else { 
			$sq_e = "UPDATE cc_fallos SET relacionados = '$relacionados' WHERE cc_fallos.fallo LIKE '".$fallo_externo."' "; 
		}
				
		
		
	} // $ac == "altaS" 


	//echo "sq_e: ".$sq_e; exit;
	$re_e = $db->Execute($sq_e) or die("Error: $sq_e. " . $db->ErrorMsg());		
	$af_e = $db->Affected_Rows();	//  
	
	if ( $ac == "altaF" ) {return array($af_e,$maximo);	} 
	if ( $ac == "altaS" ) {return array($af_e,$fallo_externo);	} 
	
	
}


function abmS($db,$fuero,$fallo_externo,$materia,$voces,$texto,$sum_alta,$ip_S,$acc){
	$s_alta =  date('YmdHis');
	$af_e = $sum_e = "";
	$actualizaF_Ext = array();
	if ( $acc == "altaS" ) {
		if ( $fuero == "SC" ){		
			$sq_e = "INSERT INTO sc_sumarios (fallo, materia, voces, texto, ip, alta) ";
    		$sq_e.= "VALUES('$fallo_externo','$materia', '$voces', '$texto', '$ip_S', '$s_alta')";   //echo $sq_e; exit;
		} else {			
			$sq_e = "INSERT INTO cc_sumarios (fallo, materia, voces, texto, ip, alta) ";
			$sq_e.= "VALUES('$fallo_externo', '$materia', '$voces', '$texto', '$ip_S', '$s_alta')";  			
		} // $fuero == "SC"
	} //  $ac == "altaS" 
	$re_e = $db->Execute($sq_e) or die("Error: $sq_e. " . $db->ErrorMsg());		
	$af_e = $db->Affected_Rows();	//  
	
	if ( $af_e == 1 ){
		if ( $fuero == "SC" ){			
			$sq_aux = "SELECT s.sumario AS sum_e  FROM sc_sumarios AS s ";
		} else {
			$sq_aux = "SELECT s.sumario AS sum_e  FROM cc_sumarios AS s ";					  	   
		}		
		$sq_aux.= " WHERE s.fallo LIKE '".$fallo_externo."' 
					AND s.materia LIKE '".$materia."' 
					AND s.voces LIKE '".$voces."' 
					AND s.texto LIKE '".$texto."' 
					AND s.ip LIKE '".$ip_S."'  
					AND s.alta = '".$s_alta."' "; 	
		// echo $sq_aux; exit;		
		$re_aux = $db->Execute($sq_aux) or die("Error: $sq_aux. " . $db->ErrorMsg());	
		$ca_aux = $re_aux->RecordCount();	
		if(isset($re_aux->fields['sum_e'])){$sum_e = $re_aux->fields['sum_e']; }
		
		$actualizaF_Ext = abmF($db,$fuero,$fallo_externo,'','','','','','','','','','',$sum_e,$acc); 
		//print_r ($actualizaF_Ext); // return;
		
	}
	
	if ( $acc == "altaS" ) {return array($af_e,$sum_e,$actualizaF_Ext[0]);	} 
	
}




function falloExterno($db,$fallo_externo,$fecha,$numero,$fuero,$tribunal,$ac){ // $ac = accion
	
	$sq_e = "";

	$fe = str_replace('/', '-', $fecha);
	$fe = date('Ymd', strtotime($fe)); 
	
	if ( $ac == "verificar" ) {
		
		if ( $fallo_externo == "" ) {
			$fa_e = "";
			$long_e = strlen($tribunal);
			$instancia_e = substr($tribunal,1,$long_e);
			
			if ( $fuero == "SC" ) { 
				$sq_e = "SELECT f.fallo FROM sc_fallos AS f 
						 WHERE f.fecha = '".$fe."' 
						 AND f.expediente LIKE '".$numero."' ";
				
			} else {
				$sq_e = "SELECT f.fallo FROM cc_fallos AS f
						 WHERE f.fecha = '".$fe."' 
						 AND f.expediente LIKE '".$numero."' 
						 AND f.instancia LIKE '".$instancia_e."' 
						 AND f.circunscripcion LIKE '". $tribunal[0]."' ";	
			}		
		} else {
			if ( $fallo_externo > 0 ){
				if ( $fuero == "SC" ) { 
					$sq_e = "SELECT f.fallo FROM sc_fallos AS f 
							 WHERE f.fallo LIKE '".$fallo_externo."' ";	echo $sq_e; exit;	
					
				} else { $sq_e = "SELECT f.fallo FROM cc_fallos AS f WHERE f.fallo LIKE '".$fallo_externo."' ";	}
					
			} // $fallo_externo > 0
			
			
		} // $fallo_externo == "" 
		
	} //  $ac == "verificar" 

	$re_e = $db->Execute($sq_e) or die("Error: $sq_e. " . $db->ErrorMsg());		
	$ca_e = $re_e->RecordCount();	
	
	if ( $ac == "verificar" ) {
		if(isset($re_e->fields['fallo'])){$fa_e = $re_e->fields['fallo']; }	
		
	}
	return array($ca_e,$fa_e); exit;
	
}


?>