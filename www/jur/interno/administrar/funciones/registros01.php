<?php
session_start();
error_reporting(E_ALL);
header('Content-Type: text/html; charset=UTF-8');
include('../../../../adodb/adodb.inc.php');
include('../../../../Connections/bibli.php');
include('adodb-paginar.inc.php');
$db = NewADOConnection("mysql"); 
$db-> Connect("$hostname", "$username", "$password", "$database","charset=UTF8") or die ("No es posible conectar!");
?>
<?php

function registros($db,$rs,$ca,$fuero,$acc){ 
//echo $acc."<br>"; //exit;
	if ( $acc == "altaS" ) {
		$externoS = array();
		
	}
	
	if ( $acc == "altaF" ){ 
		$externoF = array();
		$af = "";
		$f_ext = ""; 
	}
	
	if ( $acc == "listado" ){ $filas = ""; }

	while (!$rs->EOF) {
		// campos: fallo
		$id_fallo = $fallo_externo = $fecha = $numero = $caratula = $juez = "";
		$tribunal = $ubicacion = $tipo = $libro = $fojas = $www = $fal_alta = $ip_F = "";
		// campos: sumarios
		$id_sumario = $materia = $voces = $texto = $sum_externo = $estado = $sum_alta = "";
		
		if(isset($rs->fields['id_fallo'])){$id_fallo = $rs->fields['id_fallo']; }
		if(isset($rs->fields['fallo_externo'])){$fallo_externo = $rs->fields['fallo_externo']; }		
		if(isset($rs->fields['fecha'])){$fecha = date("d/m/Y",strtotime($rs->fields['fecha'])); }
		if(isset($rs->fields['numero'])){$numero = $rs->fields['numero']; }
		if(isset($rs->fields['caratula'])){$caratula = $rs->fields['caratula']; }
		if(isset($rs->fields['juez'])){$juez = $rs->fields['juez']; }		
		if(isset($rs->fields['tribunal'])){$tribunal = $rs->fields['tribunal']; }			
		if(isset($rs->fields['ubicacion'])){$ubicacion = $rs->fields['ubicacion']; }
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
		if(isset($rs->fields['sum_alta'])){$sum_alta = date("d/m/Y",strtotime($rs->fields['sum_alta'])); }
		if(isset($rs->fields['ip_S'])){$ip_S = $rs->fields['ip_S']; }
		
		//echo $acc; exit;
		
		if( $acc == "altaS" ) {
			//echo $fallo_externo; exit;
			if ( $fallo_externo > 0 ) {
				$externoF = falloExterno($db,$fallo_externo,'','','','',"verificar"); //print_r($externoF); exit;
				if( $externoF[0] == 1 && $externoF[1] > 0 ) {
					$externoS = abmS($db,$fuero,$fallo_externo,$materia,$voces,$texto,$sum_alta,$ip_S,$acc); //print_r($externoS); exit;
					if ( $externoS[0] == 1 && $externoS[1] > 0 ) {
						if( $fuero == "SC" ) {
							//$sq = "UPDATE SET falloencc = '".$fallo_e[1]."' WHERE cor_fallos.id = ".$id_fallo." ";
						} else { 
							$sq = "UPDATE cam_sumarios SET sumencc = '". $externoS[1]."', estado = 'S'  WHERE cam_sumarios.id_sumario = ".$id_sumario." ";
						} // echo $sq; exit;
						$re = $db->Execute($sq) or die("Error: $sq. " . $db->ErrorMsg());		
						$af = $db->Affected_Rows();
						
					}// $externoS[0] == 1 && $externoS[1] > 0
				} else { echo "error"; }
			}
		} // $acc == "altaS"
		
		if ( $acc == "altaF" ) {				
			// $externoF: es un vector. $externoF[0] = 0 si el fallo no exite en base externa y 1 si exite
			// Si $externoF[0] = 1 => $externoF[1] = valor del campo fallo en base externa que le corresponde
			$externoF = falloExterno($db,'',$fecha,$numero,$fuero,$tribunal,"verificar"); //print_r($externoF); exit;
			
			if( $externoF[0] == 0 ) { 
				// Si no existe en base externa. Dar de alta
				// $fallo_e: es un vector. $fallo_e[0] = no se dió de alta. $fallo_e[0] = 1 si se dió de alta				
				// abmF se refiere a fallos de la tabla externa
				$fallo_e =  abmF($db,$fuero,'',$fecha,$numero,$caratula,$juez,$tribunal,$tipo,$libro,$fojas,$www,$ip_F,'',$acc); //print_r ($fallo_e); exit;
				// Si $fallo_e[0] = 1 => $fallo_e[1] = valor del campo fallo en base externa que le correspondió al darle alta
				if ( $fallo_e[0] == 1 && $fallo_e[1] > 0 ){
					if( $fuero == "SC" ) {
						$sq = "UPDATE cor_fallos SET falloensc = '".$fallo_e[1]."' WHERE cor_fallos.id = ".$id_fallo." ";
					} else { 
						$sq = "UPDATE cam_fallos SET falloencc = '".$fallo_e[1]."'  WHERE cam_fallos.id_fallo = ".$id_fallo." ";
					} // echo $sq; exit;
					$re = $db->Execute($sq) or die("Error: $sq. " . $db->ErrorMsg());		
					$af = $db->Affected_Rows();
					$f_ext = $fallo_e[1];					
				}				
			} // $externoF[0] == 0 				
			if($externoF[0] == 1 ) { $f_ext = $externoF[1]; }
		} //  $acc == "altaF" 
		
		
		
		
		
		if ( $acc == "listado" ){			
			
			$filas.= '<div class="row">';
				$filas.= '<div class="c08 cen">'.$fecha.'</div>';
				$filas.= '<div class="c12">'.$numero.'</div>';
				$filas.= '<div class="c05">'.$tribunal.'</div>';
				$filas.= '<div class="c20">'.$caratula;
					if ( $fallo_externo > 0 ) { 
						$filas.= '<br>Subido a Base Externa: '.$fallo_externo;
					}
				$filas.= '</div>';
				$filas.= '<div class="c55">';
					$filas.= '<div class="der">'.$materia.'</div>';
					$filas.= '<div class="izq">'.$voces.'</div>';
					$filas.= '<div class="jus">'.$texto.'</div>';
					$filas.= '<div class="izq">';
						$filas.= 'Origen: '.$sum_alta;
						//<br>Subir: '.date('d/m/Y', strtotime($sum_alta. ' + 9 days')).' </div>';
						if ( $sum_externo > 0  ) {
							$filas.= '<br>Subido a Base Externa: '.$sum_externo;
						} else {
							$filas.= "<br>Subir desde el: ". date("d/m/Y",strtotime(($rs->fields['sum_alta'])."+ 9 days")); 
							$filas.= '<div class="botones">';
								$filas.= '<a href="javascript:void(0)" onclick="subirFS(\''.$fuero.'\',\''.$id_fallo.'\',\''.$id_sumario.'\',\'alta\')">Subir</a> ';
								$filas.= ' - <a href="javascript:void(0)">Ver</a>';
							$filas.= '</div>';
						}
					$filas.= '</div>';
					
				$filas.= '</div>';
			$filas.= '</div>';			
		} // $acc == "listado"
		
		
		
		
		$rs->MoveNext();
	} // while

	
	
	if ( $acc == "listado" ){ return $filas; }
	if ( $acc == "altaF" ) { return $f_ext; }
	if ( $acc == "altaS" ) { return  $externoS[1]; }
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