<?php error_reporting(E_ALL);
session_start();
include("../../../../biblioteca/adodb/adodb.inc.php"); 
include('../../../../Connections/bibli.php');
//include('ip.php');
include('formato.php');
//header("Cache-Control: no-store, no-cache, must-revalidate"); 
$db = NewADOConnection("mysql"); 
$db-> Connect("$hostname", "$username", "$password", "$database") or die ("No es posible conectar!"); 
?>
<?php
foreach($_POST AS $clave => $valor) {
	${$clave} = utf8_decode($valor); //echo $clave." = ".$valor."\n";	
} //exit;
?>
<?php
if($funcion=="altaF"){
	$d = ""; $msg="";
	//$ip = getRealIpAddr();
	//echo $ip; exit;
	$F = explode('/', $fecha);
	$fecha = $F[2].$F[1].$F[0];
	$alta = date('YmdHis');
	// Verificar existencia previa del fallo por las dudas
	$sql = "";
	$sql = "SELECT cam_fallos.*, cam_sumarios.id_sumario, cam_sumarios.materia, ";
	$sql.= "cam_sumarios.voces, cam_sumarios.sumario, cam_sumarios.sumencc, cam_sumarios.estado ";
	$sql.= "FROM cam_fallos cam_fallos ";
	$sql.= "LEFT JOIN cam_sumarios cam_sumarios ON cam_fallos.id_fallo = cam_sumarios.id_fallo ";
	$sql.= "WHERE cam_fallos.tribunal LIKE '".$tribunal."' ";
	$sql.= "AND cam_fallos.numero LIKE '".$numero."' ";
	$sql.= "AND cam_fallos.fecha = '".$fecha."' "; //echo $sql; exit;
	$res = $db->Execute($sql) or die("Error in: $sql. " . $db->ErrorMsg());
	$can = $res->RecordCount();
	if($can>0){//el Fallo ya existe
		$msg = "FALLO EXSISTENTE<br>";
		$d = armarFS($db,$res,"elige");		
	}
	if($can==0 AND $ip!=""){
		$sql = "INSERT INTO cam_fallos (tribunal, fecha, numero, caratula, juez, ubicacion, www, alta, ip) ";
		$sql.= "VALUES('$tribunal', '$fecha', '$numero', '$caratula', '$juez', '$ubicacion', '$www', '$alta', '$ip')";	
		$res = $db->Execute($sql) or die("ERROR en: $sql." . $db->ErrorMsg());
		$afe = $db->Affected_Rows();
		if($afe==1){
			//buscar fallo con id_fallo maximo
			$sql2 = "SELECT * FROM cam_fallos ";
			$sql2.= "WHERE id_fallo = (SELECT MAX(id_fallo) FROM cam_fallos)";
			$res2 = $db->Execute($sql2) or die("Error in: $sql2. " . $db->ErrorMsg());
			$d = armarFS($db,$res2,"elige");						
		}//($afe==1)	
	}//($can==0 AND $ip!="")
	if($ip==""){$msg = "ERROR: IP desconocida.";
	}
	$db->Close();
	echo $msg.$d; 
}


if($funcion=="modificaF"){
	$d="";
	$id_fallo = trim($idF);
//	$ip = getRealIpAddr();
	$F = explode('/', $fecha);
	$fecha = $F[2].$F[1].$F[0];
	$alta = date('YmdHis');
	
	if($ip!=""){	
		$sql = "UPDATE cam_fallos SET fecha = '$fecha', numero = '$numero', ";
		$sql.= "caratula = '$caratula', juez = '$juez', ubicacion = '$ubicacion', ";
		$sql.= "www = '$www', alta = '$alta', ipmodifica = '$ip' ";
		$sql.= "WHERE id_fallo = '$id_fallo'"; //echo $sql; exit;
		$res = $db->Execute($sql) or die("Error en consulta: $sql. " . $db->ErrorMsg());	
		$afe = $db->Affected_Rows();
		//Consultar el fallo para mostrarlo				
		$sql = "";
		$sql = "SELECT cam_fallos.*, cam_sumarios.id_sumario, cam_sumarios.materia, ";
		$sql.= "cam_sumarios.voces, cam_sumarios.sumario, cam_sumarios.sumencc, cam_sumarios.estado ";
		$sql.= "FROM cam_fallos cam_fallos ";
		$sql.= "LEFT JOIN cam_sumarios cam_sumarios ON cam_fallos.id_fallo = cam_sumarios.id_fallo ";
		$sql.= "WHERE cam_fallos.id_fallo LIKE '".$id_fallo."' ";
		$res = $db->Execute($sql) or die("Error in: $sql. " . $db->ErrorMsg());
		$can = $res->RecordCount(); //echo $can."<br>"; exit;			
		if($can>0){$d = armarFS($db,$res,"elige"); }				
	}//($ip!="")			
	$db->Close();
	echo $d;
}

if($funcion=="eliminaF"){
	$cS=0; $afe=0;
	//Consultar sumarios relacionados
	$sql = "SELECT COUNT(sumario) AS cS FROM cam_sumarios ";
	$sql.= "WHERE cam_sumarios.id_fallo LIKE '".$id_fallo."' "; //echo $sql; exit;
	$res = $db->Execute($sql) or die("ERROR en: $sql." . $db->ErrorMsg());
	$cS = $res->fields['cS']; 
	if($cS==0){
		$sql = "DELETE FROM cam_fallos WHERE id_fallo LIKE ".$id_fallo." ";
		$res = $db->Execute($sql) or die("ERROR en: $sql." . $db->ErrorMsg());
		$afe = $db->Affected_Rows(); 
	}
	$db->Close();
	echo $cS."@@".$afe;
}

?>
