<?php error_reporting(E_ALL);
include("../../../biblioteca/adodb/adodb.inc.php"); 
include('../../../Connections/bibli.php');
include('formatosJ.php');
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
	$Fecha = explode('/', $fecha);
	$Y = $Fecha[2]; $M = $Fecha[1]; $D = $Fecha[0];
	$fecha = $Y.$M.$D;
	$alta = date('YmdHis');	
	$esH = "";
	if($ip!=""){					
		$sql = "INSERT INTO corte_indemniza (id_fallo, tribunal, fecha, hechos, ip, alta) ";
		$sql.= "VALUES('$id_fallo', '$tribunal', '$fecha', '$hechos', '$ip', '$alta')";	//echo $sql; exit;
		$res = $db->Execute($sql) or die("ERROR en: $sql." . $db->ErrorMsg());
		$afe = $db->Affected_Rows();
		if($afe==1){
			//buscar hecho grabado
			$sql2 = "SELECT * FROM corte_indemniza ";
			$sql2.= "WHERE alta = '".$alta."' ";			
			$res2 = $db->Execute($sql2) or die("Error in: $sql2. " . $db->ErrorMsg());
			$esH = armarH($db,$res2,"ver"); 
		}
	}
	echo utf8_encode($esH);
}

if($funcion=="modifica"){	
	$ip = getRealIpAddr();
	$Fecha = explode('/', $fecha);
	$Y = $Fecha[2]; $M = $Fecha[1]; $D = $Fecha[0];
	$fecha = $Y.$M.$D;
	$alta = date('YmdHis');	
	$esH = "";
	if($ip!=""){					
		$alta = date('YmdHis');				
		$query = "UPDATE corte_indemniza SET hechos = '$hechos', ";
		$query.= "fecha = '$fecha', alta = '$alta',	ip = '$ip' ";
		$query.= "WHERE id_indemniza = '$id_indemniza'";	//echo $query; exit;
		$result = $db->Execute($query) or die("Error en consulta: $query. " . $db->ErrorMsg());	
		$afectados = $db->Affected_Rows();
	}
	if($afectados == 1){	
		$que = "SELECT * FROM corte_indemniza ";
		$que.= "WHERE id_indemniza = '".$id_indemniza."' ";		
		$res = $db->Execute($que) or die("Error in query: $que. " . $db->ErrorMsg());
		$esH = armarH($db,$res,"ver"); 
	}//($afectados == 1)	
	echo utf8_encode($esH);	
}		

if($funcion=="elimina"){
	$afectaI = 0; $encontrados=0; 
	$query = "DELETE FROM corte_indemniza WHERE id_indemniza = ".$id_indemniza." "; //echo $query; exit;
	
	$result = $db->Execute($query) or die("ERROR en: $query." . $db->ErrorMsg());
	$afectaI = $db->Affected_Rows(); 
	if($afectaI==1){
		//BUSCAR LAS INDEMNIZACIONES QUE QUEDAN
		/*if(isset($id_fallo)){		
			$sql = "SELECT * FROM corte_indemniza ";
			$sql.= "WHERE id_fallo LIKE '".$id_fallo."' ";
			$sql.= "ORDER BY alta DESC ";
			$res = $db->Execute($sql) or die("Error in sql: $sql. " . $db->ErrorMsg());	
			$encontrados = $res->RecordCount(); //echo $encontrados; exit;
			if($encontrados>0){
				$indemniza = armarI($db,$res,"ver");	
			}else{$indemniza=""; }
		}*/
	}//($afectaI==1)
	echo utf8_encode($afectaI);
	
}

?>