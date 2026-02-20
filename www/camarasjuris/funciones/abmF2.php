<?php error_reporting(E_ALL);
include("../../biblioteca/adodb/adodb.inc.php"); 
include('../../Connections/bibli.php');
include('formatos.php');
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
	$falloj2 = "0";
	$Fecha = explode('/', $fecha);
	$Y = $Fecha[2]; $M = $Fecha[1]; $D = $Fecha[0];
	$fecha = $Y.$M.$D;
	if($ip!=""){	
		//VERIFICAR LA EXISTENCIA DEL FALLO en cc_fallos
		/*
		$sqlj = "SELECT * FROM cc_fallos WHERE fecha = '".$fecha."' ";
		$sqlj.= "AND expediente LIKE '".$numero."' "; //echo $sqlj; exit;
		$resj = $db->Execute($sqlj) or die("Error in: $sqlj. " . $db->ErrorMsg());
		$canj = $resj->RecordCount(); //echo $canj; exit;
		if($canj==0){//el fallo no existía
			//Restringir la grabación a los que fichan bien
			if($tribunal!="2CC2" AND $tribunal!="1CC3"){	//echo "entro"; exit;
				//Al no existir lo grabamos en cc_fallos
				//Buscar fallo mayor
				$sqlj2 = "SELECT * FROM cc_fallos ";
				$sqlj2.= "WHERE id = (SELECT MAX(id) FROM cc_fallos)";
				$resj2 = $db->Execute($sqlj2) or die("Error in query: $sqlj2. " . $db->ErrorMsg());
				$canj2 = $resj2->RecordCount();
				$falloj2 = $resj2->fields['fallo'];	
				$falloj2++;			
				$circunscripcion = $tribunal[0];
				$instancia = substr($tribunal, 1);
				$ef = "";
				if($www!=""){$ef="w"; }
				$alta = date('YmdHis');				
				$quej = "INSERT INTO cc_fallos (fallo, fecha, expediente, actor, magistrados, instancia, circunscripcion, ubicacion, web, alta, ip, existefallo) ";
				$quej.= "VALUES('$falloj2', '$fecha', '$numero', '$caratula', '$juez', '$instancia', '$circunscripcion', '$ubicacion', '$www', '$alta', '$ip', '$ef')";	
				$resultj = $db->Execute($quej) or die("ERROR en: $quej." . $db->ErrorMsg());
				$afectadosj = $db->Affected_Rows();		
			}//($tribunal!="2CC1" AND $tribunal!="2CC2" AND $tribunal!="1CC5")			
		}else{//($canj==0)//si existía
			$falloj2 = $resj->fields['fallo'];				
		}//($canj==0)
	*/
		//VEMOS SI EL FALLO YA ESTÁ CARGADO en cam_fallos
		$sql1 = "SELECT * FROM cam_fallos WHERE fecha = '".$fecha."' ";
		$sql1.= "AND numero LIKE '".$numero."' "; //echo $sql1; exit;
		$res1 = $db->Execute($sql1) or die("Error in query: $sql1. " . $db->ErrorMsg());
		$cant = $res1->RecordCount(); //echo $cant; exit;
		if($cant>0){//el fallo ya existía
			$id_fallo = $res1->fields['id_fallo'];	
			$esFallo = armarFallo($db,$res1,"alta");
			//Buscar los sumarios que le corresponderían al fallo ya existente.
			$sql2 = "SELECT * FROM cam_sumarios WHERE id_fallo LIKE '".$id_fallo."' ";
			$sql2.= "ORDER BY id_sumario DESC ";
			$res2 = $db->Execute($sql2) or die("Error in query: $sql2. " . $db->ErrorMsg());
			$can2 = $res2->RecordCount(); //echo $can2; exit;
			if($can2>0){
				$sonSumarios = armarSumarios($db,$res2,"alta");	
		    }			
			$esFallo = $esFallo."@@".$sonSumarios;
		}else{//no existe el fallo 
			$alta = date('YmdHis');				
			$query = "INSERT INTO cam_fallos (tribunal, fecha, numero, caratula, juez, ubicacion, www, alta, ip, falloencc) ";
			$query.= "VALUES('$tribunal', '$fecha', '$numero', '$caratula', '$juez', '$ubicacion', '$www', '$alta', '$ip', '$falloj2')";	
			$result = $db->Execute($query) or die("ERROR en: $query." . $db->ErrorMsg());
			$afectados = $db->Affected_Rows();
			
			if($afectados==1){			
				//buscar fallo con id_fallo maximo
				$que = "SELECT * FROM cam_fallos ";
				$que.= "WHERE id_fallo = (SELECT MAX(id_fallo) FROM cam_fallos)";
				$res = $db->Execute($que) or die("Error in query: $que. " . $db->ErrorMsg());
				$esFallo = armarFallo($db,$res,"alta");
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
		$query = "UPDATE cam_fallos SET fecha = '$fecha',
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
		$que = "SELECT * FROM cam_fallos ";
		$que.= "WHERE id_fallo = '".$id_fallo."' ";
		$res = $db->Execute($que) or die("Error in query: $que. " . $db->ErrorMsg());
		$falloencc = $res->fields['falloencc'];	
		$esFallo = armarFallo($db,$res,"alta");				
		//MODIFICAR TABLA cc_fallos
		/*
		$query = "UPDATE cc_fallos SET fecha = '$fecha', expediente = '$numero', actor = '$caratula', ";
		$query.= "magistrados = '$juez', ubicacion = '$ubicacion', alta = '$alta', web = '$www', ";
		$query.= "ip = '$ip' ";
		$query.= "WHERE fallo = '$falloencc'";	//echo $query; exit;
		$result = $db->Execute($query) or die("Error en consulta: $query. " . $db->ErrorMsg());	
		*/
	}//($afectados == 1)	
	echo utf8_encode($esFallo."@@");
}

if($funcion=="eliminar"){
	//Buscar en la tabla cam_fallos el id que corresponde	
	$que = "SELECT falloencc FROM cam_fallos WHERE id_fallo = ".$id_fallo." ";
	$res = $db->Execute($que) or die("ERROR en: $que." . $db->ErrorMsg());
	$falloencc = $res->fields['falloencc'];	$falloencc=(int)$falloencc; //echo $falloencc; exit;
	/*
	if($falloencc>20000001000){ //echo "borra"; exit;
		
		$query = "DELETE FROM cc_fallos WHERE fallo LIKE ".$falloencc." ";
		$result = $db->Execute($query) or die("ERROR en: $query." . $db->ErrorMsg());
		//Eliminar los sumarios que tiene
		$query = "DELETE FROM cc_sumarios WHERE fallo LIKE ".$falloencc." ";
		$result = $db->Execute($query) or die("ERROR en: $query." . $db->ErrorMsg());
	}//echo "no borra"; exit;
	//$afectaF = $db->Affected_Rows(); 
	*/
	$afectaF = 0; $encuentraS = 0;
	$query = "DELETE FROM cam_fallos WHERE id_fallo = ".$id_fallo." ";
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
				$sql2 = "UPDATE cam_sumarios SET modifica = 0 ";
				$sql2.= "WHERE modifica = '$id_sumario'";	//echo $query; exit;
				$res2 = $db->Execute($sql2) or die("Error en consulta: $sql2. " . $db->ErrorMsg());	
				$afe2 = $db->Affected_Rows();
				//Poner en blanco el campo de mantiene de este sumario
				$sql3 = "UPDATE cam_sumarios SET mantiene = 0 ";
				$sql3.= "WHERE mantiene = '$id_sumario'";	//echo $query; exit;
				$res3 = $db->Execute($sql3) or die("Error en consulta: $sql3. " . $db->ErrorMsg());	
				$afe3 = $db->Affected_Rows();
				//Busca y Borrar las Voces del Sumario de Terminos2
				$sql22 = "SELECT voces FROM cam_sumarios WHERE id_sumario = ".$id_sumario." ";
				$res22 = $db->Execute($sql22) or die("ERROR en: $sql22." . $db->ErrorMsg());
				$can22 = $res22 ->RecordCount(); 		
				if($can22>0){
					$voces = $res22->fields['voces'];
					if($voces!=""){
							$vv = abmTerminos2($db,$voces,"borra",$id_sumario); 
					}
				}	
				//Ahora sí borrar los sumarios que ya buscamos.
				$sql4 = "DELETE FROM cam_sumarios WHERE id_sumario = ".$id_sumario." ";
				$res4 = $db->Execute($sql4) or die("ERROR en: $sql4." . $db->ErrorMsg());				
				$res->MoveNext();
			}//while(!$res->EOF)			
		}//($encuentraS > 0)	
	}//($afectaF==1)
	echo $afectaF."@@".$encuentraS;
}




?>