<?php error_reporting(E_ALL);
session_start();
header('Content-Type: text/html; charset=UTF-8'); 
include("../../adodb/adodb.inc.php"); 
include('../../../../Connections/conex.php');
include('formato.php');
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

if($funcion=="buscaFS"){
	$sql = "";
	//echo "sala: ".$_SESSION["sala"]." - "; //exit;
	if($_SESSION["sala"]!="1" AND $_SESSION["sala"]!="2"){exit;}
	
		
	$d = ""; 
	if($accion=="editaS"){
		$sql = "SELECT * FROM cor_sumarios ";
		if(isset($idS) AND $idS>0){
			$sql.= "WHERE cor_sumarios.sumario LIKE '".$idS."' "; 	}
		else{echo $d; exit; } //echo $sql; exit;
	}
	if($accion=="editaF"){
		$sql = "SELECT * FROM cor_fallos ";
		if(isset($idF) AND $idF>0){
			$sql.= "WHERE cor_fallos.id LIKE '".$idF."' "; 	}
		else{echo $d;  exit;} //echo $sql; exit;
	}
	
	if($accion=="listado"){	
		$sql = "SELECT cor_fallos.id, cor_fallos.relacionados, cor_fallos.fecha, ";
		$sql.= "cor_fallos.expediente, cor_fallos.actor, cor_fallos.sala, cor_fallos.tipo, ";
		$sql.= "cor_sumarios.sumensc, COUNT(cor_sumarios.sumensc) AS subidos ";
		$sql.= "FROM cor_fallos ";		
		$sql.= "LEFT JOIN cor_sumarios ON cor_fallos.id = cor_sumarios.fallo ";
		$sql.= "WHERE cor_fallos.sala LIKE '".trim($_SESSION["sala"])."' ";
		if(trim($fecha)!="" AND trim($fecha)!= "todo"){
			$sql.= "AND YEAR(cor_fallos.fecha) = '".trim($fecha)."' "; 
		}else{
			if(trim($fecha)== "todo"){$sql.= "AND YEAR(cor_fallos.fecha) >= '2014' "; }
		}
		$sql.= "GROUP BY cor_fallos.id ";
		$sql.= "ORDER BY cor_fallos.fecha DESC ";
	}//$accion=="listado"
//echo $sql; exit;
	if($accion=="antes"){
		$sql = "SELECT * FROM cor_fallos WHERE cor_fallos.sala  LIKE '".trim($_SESSION["sala"])."' ";
		if(isset($numero) AND $numero>0){
			$sql.= "AND cor_fallos.expediente LIKE '".$numero."' ORDER BY cor_fallos.fecha"; 	}
		else{echo $d; } //echo $sql; exit;
	}//$accion=="antes"
	if($accion=="elige"){
		$sql = "SELECT cor_fallos.id, cor_fallos.falloensc, cor_fallos.relacionados, cor_fallos.fecha, ";
		$sql.= "cor_fallos.expediente, cor_fallos.actor, cor_fallos.magistrados, cor_fallos.sala, "; 
		$sql.= "cor_fallos.tipo, cor_fallos.libro, cor_fallos.fojas, cor_fallos.f_completo, ";
		$sql.= "cor_fallos.existefallo, ";
		$sql.= "cor_sumarios.sumario, cor_sumarios.materia, cor_sumarios.voces, cor_sumarios.texto, ";
		$sql.= "cor_sumarios.fallo, cor_sumarios.sumensc, cor_sumarios.estado ";
		$sql.= "FROM cor_fallos cor_fallos ";
		$sql.= "LEFT JOIN cor_sumarios cor_sumarios ON cor_fallos.id = cor_sumarios.fallo ";
		$sql.= "WHERE cor_fallos.id LIKE '".$idF."' ";
	}//$accion=="elige"
//echo $sql; //exit;
	$res = $db->Execute($sql) or die("Error in: $sql. " . $db->ErrorMsg());
	$can = $res->RecordCount();	// echo $can; exit;
	if($can>0){ 
		$d = armarFS($db,$res,$accion);
	}//$can>0
	
		
	$db->Close();
	echo $d;	
}
?>