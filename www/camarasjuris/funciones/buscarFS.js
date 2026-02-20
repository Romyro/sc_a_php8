<?php error_reporting(E_ALL);
include("../../biblioteca/adodb/adodb.inc.php"); 
include('../../Connections/bibli.php');
include('formatos.php');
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
	if($ip!=""){
		$alta = date('YmdHis');	
		$Fecha = explode('/', $fecha);
		$Y = $Fecha[2]; $M = $Fecha[1]; $D = $Fecha[0];
		$fecha = $Y.$M.$D;
		$query = "INSERT INTO cam_fallos (tribunal, fecha, numero, caratula, juez, www, alta, ip) ";
		$query.= "VALUES('$tribunal', '$fecha', '$numero', '$caratula', '$juez', '$www', '$alta', '$ip')";	
		//echo $query; //exit;
		$result = $db->Execute($query) or die("ERROR en: $query." . $db->ErrorMsg());
		$afectados = $db->Affected_Rows(); //echo $afectados; exit;
		if($afectados==1){
			//buscar fallo con id_fallo maximo
			$que = "SELECT * FROM cam_fallos ";
			$que.= "WHERE id_fallo = (SELECT MAX(id_fallo) FROM cam_fallos)";
			$res = $db->Execute($que) or die("Error in query: $que. " . $db->ErrorMsg());
			$esFallo = armarFallo($db,$res,"alta");
		}else{//($afectados==1)
			$id = ""; $tribunal = ""; $fecha = ""; $numero = ""; $caratula = "";
			$juez = "";	$www = ""; $alta = ""; 	$ip = ""; $fallo = "";
		}
		echo $esFallo;
	
	}else{echo ""; }
	
	
}
/*

if($funcion=="modifica"){
	$fealta = date('YmdHis');	
	$query = "UPDATE bib_clientes SET apellido = '$apellido',
									  nombre = '$nombre',
									  tipodoc = '$tipo',
									  dni = '$dni',
									  cargo = '$cargo', 
									  categoria = '$categoria',
									  dom_lab = '$dom_lab',
									  tel_lab = '$tel_lab',
									  mail_lab = '$mail_lab',
									  dom_part = '$dom_part',
									  telf_part = '$telf_part', 
									  telm_part = '$telm_part', 						  
									  mail_part = '$mail_part', 
									  observaciones = '$observaciones',
									  fealta = '$fealta' ";
	$query.="WHERE id_usuario = '$id'";	//echo $query; exit;
	$result = $db->Execute($query) or die("Error en consulta: $query. " . $db->ErrorMsg());	
	$afectados = $db->Affected_Rows();
	echo $id;
}
*/
?>