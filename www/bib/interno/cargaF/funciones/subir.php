<?php error_reporting(E_ALL);
session_start();
header('Content-Type: text/html; charset=UTF-8');
include("../../../../biblioteca/interno/adodb/adodb.inc.php"); 
include('../../../../Connections/bibli.php');
//include('ip.php');
//include('funciones.php');
include('jurisF_reg.php');
$db = NewADOConnection("mysql"); 
$db-> Connect("$hostname", "$username", "$password", "$database") or die ("No es posible conectar!"); 

?>

<?php 
foreach($_POST AS $clave => $valor) {
	${$clave} = $valor;
	${$clave} = utf8_decode($valor); 
	//echo $clave." = ".$valor."\n";
} //exit;
?>

<?php

if($funcion == "subirF"){//Subir a base externa
	//idF, accion
	
	$salida = "";
		
	$sql = "SELECT f.id_fallo, f.fecha, f.numero, f.caratula, f.juez, f.instancia, f.sala, f.circunscripcion, 
			f.tipo, f.libro, f.fojas, f.materia, f.voces, f.texto, f.web, f.subido, f.usuario 
			FROM jc2_fallos AS f 
			WHERE f.id_fallo LIKE '".$idF."' "; 
	
	//echo $sql; exit;
	$res = $db->Execute($sql) or die("ERROR en: $sql." . $db->ErrorMsg());
	$can = $res->RecordCount();
	
	
	if($can==1){
		$salida= sonRegistros($db,$res,$can,$accion); //inicio.php
	}
	
	
	echo utf8_encode($salida); //exit;
}



function subirFallo($db,$idF,$materia,$voces,$texto,$numero,$caratula,$fecha,$tipo,$instancia,$cir,$juez,$web,$subido,$usuario,$accion){
	
	$ip = $_COOKIE['Bib']['ip'];
	if($_COOKIE['Bib']['ip']===""){echo "Ip invállida"; exit; }
	else{
		$ip = $_COOKIE['Bib']['ip']; 
		$usuario = $_COOKIE['Bib']['uname'];
	}
	
	$salida = "";
	$externo = 0; 
	$alta = date('YmdHis');
		
	if($fecha != ""){	
		$F = explode("/",$fecha);
		$fecha = $F[2].$F[1].$F[0];
	}  //echo $fecha; exit;
	
	$afe = $afe2 = 0;
	
	$sqlF = "INSERT INTO jc_fallos(fecha, numero, caratula, juez, 
			instancia, circunscripcion, tipo, materia,
			voces, texto, web, alta, ip) ";	
	
	$sqlF.= "VALUES('$fecha', '$numero', '$caratula', '$juez', 
			'$instancia', '$cir', '$tipo', '$materia', 
			'$voces', '$texto', '$web', '$alta', '$ip') "; 
	
	$resF = $db->Execute($sqlF) or die("ERROR en: $sqlF." . $db->ErrorMsg());
	$afeF = $db->Affected_Rows(); //echo $afe;
	if($afeF == 1){
		$sqm = "SELECT MAX(jc_fallos.id_fallo) AS externo FROM jc_fallos ";
		$rem = $db->Execute($sqm) or die("ERROR en: $sqm." . $db->ErrorMsg());
		$cam = $rem->RecordCount();
		if($cam==1){
			if(isset($rem->fields['externo'])){$externo = $rem->fields['externo']; }
			if($externo > 0){
				$sql2 = "UPDATE jc2_fallos SET subido = '$externo' 
						 WHERE id_fallo = '$idF'"; //echo $sql."<br>"; exit;
				$res2 = $db->Execute($sql2) or die("Error in: $sql2. " . $db->ErrorMsg());		
				$afe2 = $db->Affected_Rows();	//echo $afe.'<br>'; exit;
			}
			
			
		}
	}//$afe == 1		
	
	
	return $afeF."_".$afe2;
	

}

?>