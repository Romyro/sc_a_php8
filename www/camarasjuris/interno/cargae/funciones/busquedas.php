<?php 
error_reporting(E_ALL);
header('Content-Type: text/html; charset=UTF-8'); 
include("../../../../biblioteca/adodb/adodb.inc.php"); 
include('../../../../Connections/bibli.php');
include('formato.php');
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
$d = ""; 
	
	if($tribunal!=""){
		$sql = "SELECT * FROM cam_fallos ";
		$sql.= "WHERE cam_fallos.tribunal LIKE '".$tribunal."' ";
	}else{echo $d; exit; }
	
//editaS	
	if($accion=="editaS"){
		$sql = "SELECT * FROM cam_sumarios ";
		if(isset($idS) AND $idS>0){
			$sql.= "WHERE cam_sumarios.id_sumario LIKE '".$idS."' "; 	}
		else{echo $d; exit; } //echo $sql; //exit;
	}
	
//editaF u
//otraFecha
	if($accion=="editaF" OR $accion=="otraFecha"){
			if(isset($idF) AND $idF>0){
			$sql.= "AND cam_fallos.id_fallo LIKE '".$idF."' "; 	}
		else{echo $d;  exit;} 
	}

//antes
	if($accion=="antes"){		
		if(isset($numero)){
			$sql.= "AND cam_fallos.numero LIKE '".$numero."' ORDER BY cam_fallos.fecha"; 	}
		else{echo $d; } //echo $sql; exit;
	}//$accion=="antes"

//elige
	if($accion=="elige"){
		$sql = "";
		$sql = "SELECT cam_fallos.*, cam_sumarios.id_sumario, cam_sumarios.materia, ";
		$sql.= "cam_sumarios.voces, cam_sumarios.sumario, cam_sumarios.sumencc, cam_sumarios.estado ";
		$sql.= "FROM cam_fallos cam_fallos ";
		$sql.= "LEFT JOIN cam_sumarios cam_sumarios ON cam_fallos.id_fallo = cam_sumarios.id_fallo ";
		$sql.= "WHERE cam_fallos.id_fallo LIKE '".$idF."' ";
	}//$accion=="elige"

//listado	
	if($accion=="listado"){	
		
		$sql = "SELECT cam_fallos.id_fallo, cam_fallos.tribunal, cam_fallos.fecha, cam_fallos.numero, ";
		$sql.= "cam_fallos.caratula, cam_sumarios.id_sumario, ";
		$sql.= "COUNT(cam_sumarios.id_sumario) AS fichados, ";
		$sql.= "COUNT(cam_sumarios.sumencc) AS subidos ";
		$sql.= "FROM cam_fallos ";
		$sql.= "LEFT JOIN cam_sumarios ON cam_fallos.id_fallo = cam_sumarios.id_fallo ";
		$sql.= "WHERE cam_fallos.tribunal LIKE '".$tribunal."' ";
		if(trim($fecha)!="" AND trim($fecha)!= "todo"){
			$sql.= "AND YEAR(cam_fallos.fecha) = '".trim($fecha)."' "; 
		}else{
			if(trim($fecha)== "todo"){$sql.= "AND YEAR(cam_fallos.fecha) >= '2014' "; }
		}
		$sql.= "GROUP BY cam_fallos.id_fallo ";
		$sql.= "ORDER BY cam_fallos.fecha DESC ";
		//echo $sql; exit;
	}//$accion=="listado"
	
	
	//echo $sql; exit;
	$res = $db->Execute($sql) or die("Error in: $sql. " . $db->ErrorMsg());
	$can = $res->RecordCount(); //echo $can; exit;
	//if($accion=="editaS"){echo $sql."<br>";  print $res; exit;}


	
	
	if($can>0){
		$d = armarFS($db,$res,$accion);
	}//$can>0
	
		
	$db->Close();
	echo utf8_encode($d);	
}

?>