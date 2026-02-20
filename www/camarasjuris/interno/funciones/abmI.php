<?php error_reporting(E_ALL);
include("../../../biblioteca/adodb/adodb.inc.php"); 
include('../../../Connections/bibli.php');
include('formatosI.php');
include('ip.php');
header("Cache-Control: no-store, no-cache, must-revalidate"); 
$db = NewADOConnection("mysql"); 
$db-> Connect("$hostname", "$username", "$password", "$database") or die ("No es posible conectar!"); 
?>
<?php
foreach($_POST AS $clave => $valor) {
	${$clave} = utf8_decode($valor); //echo $clave." = ".$valor."\n";
} //exit;
?>
<?php

if($funcion=="alta"){
	$ip = getRealIpAddr();
	//$Fecha = explode('/', $fecha);
	//$Y = $Fecha[2]; $M = $Fecha[1]; $D = $Fecha[0];
	//$fecha = $Y.$M.$D;
	$alta = date('YmdHis');	
	$esI = "";
	if($ip!=""){					
		$sql = "INSERT INTO cam_indemniza (id_fallo, tribunal, edad, sexo, capacitacion, ocupacion, e_civil, hijos, monto, porcentaje, lesion, secuela, lugar, especifico, observaciones, ip, alta) ";
		$sql.= "VALUES('$id_fallo', '$tribunal', '$edad', '$sexo', '$capacitacion', '$ocupacion', '$e_civil', '$hijos', '$monto', '$porcentaje', '$lesion', '$secuela', '$lugar', '$especifico', '$observaciones', '$ip', '$alta')";	//echo $sql; exit;
		$res = $db->Execute($sql) or die("ERROR en: $sql." . $db->ErrorMsg());
		$afe = $db->Affected_Rows();
		if($afe==1){
			//buscar indemnizaciones
			$sql2 = "SELECT * FROM cam_indemniza ";
			$sql2.= "WHERE id_fallo LIKE '".$id_fallo."' ";
			$sql2.= "ORDER BY alta DESC ";
			$res2 = $db->Execute($sql2) or die("Error in: $sql2. " . $db->ErrorMsg());
			$esI = armarI($db,$res2,"ver");
		}else{//($afe==1)
				//$id = ""; $tribunal = ""; $fecha = ""; $numero = ""; $caratula = "";
				//$juez = ""; $ubicacion = ""; $www = ""; $alta = ""; 	$ip = ""; $fallo = "";			
				
		}//($afe==1)
		
		
	}
	echo utf8_encode($esI);
}

if($funcion=="modifica"){	
	$esI="";
	$ip = getRealIpAddr();
	if($ip!=""){
		$alta = date('YmdHis');				
		$query = "UPDATE cam_indemniza SET tribunal = '$tribunal',
										edad = '$edad',
										sexo = '$sexo',
										capacitacion = '$capacitacion',
										ocupacion = '$ocupacion', 										
										e_civil = '$e_civil',
										hijos = '$hijos',
										monto = '$monto',
										porcentaje = '$porcentaje',
										lesion = '$lesion', 
										secuela = '$secuela', 
										lugar = '$lugar', 
										especifico = '$especifico', 
										observaciones = '$observaciones', 										
										alta = '$alta',
										ip = '$ip' ";
		$query.="WHERE id_indemniza = '$id_indemniza'";	//echo $query; exit;
		$result = $db->Execute($query) or die("Error en consulta: $query. " . $db->ErrorMsg());	
		$afectados = $db->Affected_Rows();
	}
	if($afectados == 1){	
		$que = "SELECT * FROM cam_indemniza ";
		$que.= "WHERE id_fallo = '".$id_fallo."' ";
		$que.= "ORDER BY alta DESC ";
		$res = $db->Execute($que) or die("Error in query: $que. " . $db->ErrorMsg());
		$esI = armarI($db,$res,"ver");		
	}//($afectados == 1)	
	echo utf8_encode($esI);	
}		

if($funcion=="eliminar"){
	$afectaI = 0; $encontrados=0; 
	$query = "DELETE FROM cam_indemniza WHERE id_indemniza = ".$id_indemniza." "; //echo $query; exit;
	
	$result = $db->Execute($query) or die("ERROR en: $query." . $db->ErrorMsg());
	$afectaI = $db->Affected_Rows(); 
	if($afectaI==1){
		//BUSCAR LAS INDEMNIZACIONES QUE QUEDAN
		if(isset($id_fallo)){		
			$sql = "SELECT * FROM cam_indemniza ";
			$sql.= "WHERE id_fallo LIKE '".$id_fallo."' ";
			$sql.= "ORDER BY alta DESC ";
			$res = $db->Execute($sql) or die("Error in sql: $sql. " . $db->ErrorMsg());	
			$encontrados = $res->RecordCount(); //echo $encontrados; exit;
			if($encontrados>0){
				$indemniza = armarI($db,$res,"ver");	
			}else{$indemniza=""; }
		}
	}//($afectaI==1)
	echo utf8_encode($afectaI."@@".$indemniza);
	
}

?>