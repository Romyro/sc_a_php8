<?php error_reporting(E_ALL);
session_start();
header('Content-Type: text/html; charset=UTF-8'); 
include("../../../../biblioteca/adodb/adodb.inc.php"); 
include('../../../../Connections/bibli.php');
include('terminos2.php');
include('formato.php');
//include('ip.php');
//header("Cache-Control: no-store, no-cache, must-revalidate"); 
$db = NewADOConnection("mysql"); 
$db-> Connect("$hostname", "$username", "$password", "$database") or die ("No es posible conectar!"); 
?>
<?php
foreach($_POST AS $clave => $valor){
	${$clave} = utf8_decode($valor); //echo $clave." = ".$valor."\n";
} //exit;
?>
<?php
if($funcion=="altaS"){
	//$ip = getRealIpAddr(); 
	echo $ip; exit;
	$d=""; $afe=0; $afe2=1;
	if(isset($sumario) AND $sumario!=""){$sumario = trim($sumario); }
	if($ip!=""){
		$alta = date('YmdHis');	
		$sql = "INSERT INTO cam_sumarios(id_fallo, materia, voces, sumario, mantiene, modifica, alta, ip) ";
		$sql.= "VALUES('$id_fallo', '$materia', '$voces', '$sumario', '$mantiene', '$modifica', '$alta', '$ip')";
		$res = $db->Execute($sql) or die("ERROR en: $sql." . $db->ErrorMsg());
		$afe = $db->Affected_Rows(); //echo $afe; exit;
		if($afe==1){
			//actualizar terminos2 con las voces de tesauro usadas			
			if($voces!=""){$vv = abmTerminos2($db,$voces,"alta",""); }			
			//Consultar el fallo y sumarios para mostrarlo				
			$sql = "";
			$sql = "SELECT cam_fallos.*, cam_sumarios.id_sumario, cam_sumarios.materia, ";
			$sql.= "cam_sumarios.voces, cam_sumarios.sumario, cam_sumarios.sumencc, cam_sumarios.estado ";
			$sql.= "FROM cam_fallos cam_fallos ";
			$sql.= "LEFT JOIN cam_sumarios cam_sumarios ON cam_fallos.id_fallo = cam_sumarios.id_fallo ";
			$sql.= "WHERE cam_fallos.id_fallo LIKE '".$id_fallo."' ";
			$res = $db->Execute($sql) or die("Error in: $sql. " . $db->ErrorMsg());
			$can = $res->RecordCount(); //echo $can."<br>"; exit;			
			if($can>0){$d = armarFS($db,$res,"elige"); }				
		}else{//($afe==1)
			$id_fallo = ""; $tribunal = ""; $fecha = ""; $numero = ""; $caratula = "";
			$juez = "";	$www = ""; $alta = ""; 	$ip = ""; $falloencc = "";
		}//($afe==1)
	}//($ip!="")
	
	$db->Close();
	echo $afe."@@".$d;
}
		
		
if($funcion=="modificaS"){
//	$ip = getRealIpAddr(); 
	$d=""; $afe=0; $afe2=0;
	if($ip!=""){
		$alta = date('YmdHis');
		if(isset($sumario) AND $sumario!=""){$sumario = trim($sumario); }
		$sql = "UPDATE cam_sumarios SET materia = '$materia', voces = '$voces', ";
		$sql.= "sumario = '$sumario', alta = '$alta', ipmodifica = '$ip', estado = '' ";
		$sql.= "WHERE id_sumario = '$id_sumario' ";			//echo $sql; exit;
		$res = $db->Execute($sql) or die("Error en: $sql. " . $db->ErrorMsg());	
		$afe = $db->Affected_Rows();
	}//($ip!="")
	$sql = "";
	$sql = "SELECT cam_fallos.*, cam_sumarios.id_sumario, cam_sumarios.materia, ";
	$sql.= "cam_sumarios.voces, cam_sumarios.sumario, cam_sumarios.sumencc, cam_sumarios.estado ";
	$sql.= "FROM cam_fallos cam_fallos ";
	$sql.= "LEFT JOIN cam_sumarios cam_sumarios ON cam_fallos.id_fallo = cam_sumarios.id_fallo ";
	$sql.= "WHERE cam_fallos.id_fallo LIKE '".$id_fallo."' ";
	$res = $db->Execute($sql) or die("Error in: $sql. " . $db->ErrorMsg());
	$can = $res->RecordCount();
	if($can>0){
		$d = armarFS($db,$res,"elige");
	}//$can>0

	$db->Close();
	echo $afe."@@".utf8_encode($d);
}

if($funcion=="eliminaS"){
	//$ip = getRealIpAddr(); 
	$afe=0; $afe2=0; $rela=""; $relacionados=""; $d=0; 
	if($ip!=""){
		$sql = "DELETE FROM cam_sumarios WHERE id_sumario = ".$id_sumario." "; //echo $sql; exit;
		$res = $db->Execute($sql) or die("ERROR en: $sql." . $db->ErrorMsg());
		$afe = $db->Affected_Rows();		
	}//($ip!="")
	$sql = "";
	$sql = "SELECT cam_fallos.*, cam_sumarios.id_sumario, cam_sumarios.materia, ";
	$sql.= "cam_sumarios.voces, cam_sumarios.sumario, cam_sumarios.sumencc, cam_sumarios.estado ";
	$sql.= "FROM cam_fallos cam_fallos ";
	$sql.= "LEFT JOIN cam_sumarios cam_sumarios ON cam_fallos.id_fallo = cam_sumarios.id_fallo ";
	$sql.= "WHERE cam_fallos.id_fallo LIKE '".$id_fallo."' ";	
	$res = $db->Execute($sql) or die("Error in: $sql. " . $db->ErrorMsg());
	$can = $res->RecordCount();
	if($can>0){$d = armarFS($db,$res,"elige");	}	

	$db->Close();
	echo $afe."@@".$d;
	
}
?>