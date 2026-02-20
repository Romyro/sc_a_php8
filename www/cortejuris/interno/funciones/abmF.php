<?php error_reporting(E_ALL);
include("../../../biblioteca/adodb/adodb.inc.php"); 
include('../../../Connections/bibli.php');
include('formatosJ.php');
include('terminos2.php');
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
	$esFallo = ""; 
	$sonSumarios = "";
	$Fecha = explode('/', $fecha);
	$Y = $Fecha[2]; $M = $Fecha[1]; $D = $Fecha[0];
	$fecha = $Y.$M.$D;
	if($ip!=""){
		//VEMOS SI EL FALLO YA ESTÁ CARGADO
		$sql1 = "SELECT * FROM corte_fallos WHERE fecha = '".$fecha."' ";
		$sql1.= "AND numero LIKE '".$numero."' "; //echo $sql1; exit;
		$res1 = $db->Execute($sql1) or die("Error in query: $sql1. " . $db->ErrorMsg());
		$cant = $res1->RecordCount(); //echo $cant; exit;
		if($cant>0){//el fallo ya existía
			$id_fallo = $res1->fields['id_fallo'];	
			$esFallo = armarF($db,$res1,"ver");
			//Buscar los sumarios que le corresponderían al fallo ya existente.
			$sql2 = "SELECT * FROM cam_sumarios WHERE id_fallo LIKE '".$id_fallo."' ";
			$sql2.= "ORDER BY id_sumario DESC ";
			$res2 = $db->Execute($sql2) or die("Error in query: $sql2. " . $db->ErrorMsg());
			$can2 = $res2->RecordCount(); //echo $can2; exit;
			if($can2>0){
				$sonSumarios = armarSumarios($db,$res2,"ver");	
		    }			
			$esFallo = $esFallo."@@".$sonSumarios;
		}else{//no existe el fallo 
			$alta = date('YmdHis');				
			$query = "INSERT INTO corte_fallos (tribunal, fecha, numero, caratula, juez, ubicacion, www, alta, ip) ";
			$query.= "VALUES('$tribunal', '$fecha', '$numero', '$caratula', '$juez', '$ubicacion', '$www', '$alta', '$ip')";	
			$result = $db->Execute($query) or die("ERROR en: $query." . $db->ErrorMsg());
			$afectados = $db->Affected_Rows();
			
			if($afectados==1){
				//buscar fallo con id_fallo maximo
				$que = "SELECT * FROM corte_fallos ";
				$que.= "WHERE id_fallo = (SELECT MAX(id_fallo) FROM corte_fallos)";
				$res = $db->Execute($que) or die("Error in query: $que. " . $db->ErrorMsg());
				$esFallo = armarF($db,$res,"ver");
				$esFallo = $esFallo."@@".$sonSumarios;
			}else{//($afectados==1)
				$id = ""; $tribunal = ""; $fecha = ""; $numero = ""; $caratula = "";
				$juez = ""; $ubicacion = ""; $www = ""; $alta = ""; 	$ip = ""; $fallo = "";			
			}	
			
		}//($can1>0) 
	}//($ip!="")
	echo utf8_encode($esFallo);
}


if($funcion=="modificar"){
	$esFallo="";
	$ip = getRealIpAddr();
	if($ip!=""){
		$alta = date('YmdHis');		
		$Fecha = explode('/', $fecha);
		$Y = $Fecha[2]; $M = $Fecha[1]; $D = $Fecha[0];
		$fecha = $Y.$M.$D;
		$query = "UPDATE corte_fallos SET fecha = '$fecha',
										numero = '$numero',
										caratula = '$caratula',
										juez = '$juez',
										ubicacion = '$ubicacion',
										www = '$www', 
										alta = '$alta',
										ip = '$ip' ";
		$query.="WHERE id_fallo = '$id_fallo'";	//echo $query; exit;
		$result = $db->Execute($query) or die("Error en consulta: $query. " . $db->ErrorMsg());	
		$afectados = $db->Affected_Rows();
	}
	if($afectados == 1){	
		$que = "SELECT * FROM corte_fallos ";
		$que.= "WHERE id_fallo = '".$id_fallo."' ";
		$res = $db->Execute($que) or die("Error in query: $que. " . $db->ErrorMsg());
		$esFallo = armarF($db,$res,"ver");		
	}//($afectados == 1)	
	echo utf8_encode($esFallo."@@");
}

if($funcion=="eliminar"){
	$afectaF = 0; $encuentraS = 0;
	$query = "DELETE FROM corte_fallos WHERE id_fallo = ".$id_fallo." ";
	$result = $db->Execute($query) or die("ERROR en: $query." . $db->ErrorMsg());
	$afectaF = $db->Affected_Rows(); //(filas afectadas) 	
	if($afectaF==1){
		//Buscar Sumarios del Fallo 
		$sql = "SELECT id_sumario FROM cam_sumarios WHERE id_fallo = ".$id_fallo." ";
		$res = $db->Execute($sql) or die("ERROR en: $sql." . $db->ErrorMsg());
		$encuentraS = $res->RecordCount(); 
		if($encuentraS > 0){
			while(!$res->EOF){	
				$id_sumario = $res->fields['id_sumario'];	
				//Poner en blanco el campo de modificados por este sumario
				$sql2 = "UPDATE corte_sumarios SET modifica = 0 ";
				$sql2.= "WHERE modifica = '$id_sumario'";	//echo $query; exit;
				$res2 = $db->Execute($sql2) or die("Error en consulta: $sql2. " . $db->ErrorMsg());	
				$afe2 = $db->Affected_Rows();
				//Poner en blanco el campo de mantiene de este sumario
				$sql3 = "UPDATE corte_sumarios SET mantiene = 0 ";
				$sql3.= "WHERE mantiene = '$id_sumario'";	//echo $query; exit;
				$res3 = $db->Execute($sql3) or die("Error en consulta: $sql3. " . $db->ErrorMsg());	
				$afe3 = $db->Affected_Rows();
				//Busca y Borrar las Voces del Sumario de Terminos2
				$sql22 = "SELECT voces FROM corte_sumarios WHERE id_sumario = ".$id_sumario." ";
				$res22 = $db->Execute($sql22) or die("ERROR en: $sql22." . $db->ErrorMsg());
				$can22 = $res22 ->RecordCount(); 		
				if($can22>0){
					$voces = $res22->fields['voces'];
					if($voces!=""){
							$vv = abmTerminos2($db,$voces,"borra",$id_sumario); 
					}
				}	
				//Ahora sí borrar los sumarios que ya buscamos.
				$sql4 = "DELETE FROM corte_sumarios WHERE id_sumario = ".$id_sumario." ";
				$res4 = $db->Execute($sql4) or die("ERROR en: $sql4." . $db->ErrorMsg());				
				$res->MoveNext();
			}//while(!$res->EOF)			
		}//($encuentraS > 0)	
	}//($afectaF==1)
	echo $afectaF."@@".$encuentraS;
}

?>