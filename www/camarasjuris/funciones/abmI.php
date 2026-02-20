<?php
include("../../biblioteca/adodb/adodb.inc.php"); 
include('../../Connections/bibli.php');
include('formatosI.php');
include('ip.php');
header("Cache-Control: no-store, no-cache, must-revalidate"); 
$db = NewADOConnection("mysql"); 
$db-> Connect("$hostname", "$username", "$password", "$database") or die ("No es posible conectar!"); 
?>
<?php
foreach($_POST AS $clave => $valor) {
	${$clave} = utf8_decode($valor);
	//echo $clave." = ".$valor."\n";
}
//exit;
?>
<?php

if($funcion=="alta"){
	$ip = getRealIpAddr();
	$Fecha = explode('/', $fecha);
	$Y = $Fecha[2]; $M = $Fecha[1]; $D = $Fecha[0];
	$fecha = $Y.$M.$D;
	$alta = date('YmdHis');	
	$esI = "";
	if($ip!=""){					
		$sql = "INSERT INTO cam_indemniza (id_fallo, tribunal, edad, sexo, capacitacion, ocupacion, e_civil, hijos, monto, porcentaje, lesion, secuela, lugar, especifico, observaciones, ip, alta) ";
		$sql.= "VALUES('$id_fallo', '$tribunal', '$edad', '$sexo', '$capacitacion', '$ocupacion', '$e_civil', '$hijos', '$monto', '$porcentaje', '$lesion', '$secuela', '$lugar', '$especifico', '$observaciones', '$ip', '$alta')";	
		$res = $db->Execute($sql) or die("ERROR en: $sql." . $db->ErrorMsg());
		$afe = $db->Affected_Rows();
		if($afe==1){
			//buscar indemniza con id_indemniza maximo
			$sql2 = "SELECT * FROM cam_indemniza ";
			$sql2.= "WHERE id_indemniza = (SELECT MAX(id_indemniza) FROM cam_indemniza)";
			$res2 = $db->Execute($sql2) or die("Error in: $sql2. " . $db->ErrorMsg());
			$esI = armarI($db,$res,"ver");
			}else{//($afe==1)
				//$id = ""; $tribunal = ""; $fecha = ""; $numero = ""; $caratula = "";
				//$juez = ""; $ubicacion = ""; $www = ""; $alta = ""; 	$ip = ""; $fallo = "";			
			}//($afe==1)
		}
	}
	echo utf8_encode($esI);
}
?>