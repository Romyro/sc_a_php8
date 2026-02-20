<?php error_reporting(E_ALL);
header('Content-Type: text/html; charset=UTF-8'); 
include("../../adodb/adodb.inc.php"); 
include('../../../../Connections/conex.php');
include('formato.php');
include('ip.php');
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
	$d = "";
	$ip = getRealIpAddr();
	$Fecha = explode('/', $fecha);
	$Y = $Fecha[2]; $M = $Fecha[1]; $D = $Fecha[0];
	$fecha = $Y.$M.$D;
	$alta = date('YmdHis');
	if($tribunal=="SC1"){$sala="1"; }		
	if($tribunal=="SC2"){$sala="2"; }	
	if(isset($libro) AND $libro>0){
		if(isset($tipo)){
			if($tipo=="A"){$libro = "A".$libro; }
			else{$libro = "S".$libro; }		
		}
	}
	if($ip!=""){	
		$sql = "INSERT INTO cor_fallos (fecha, expediente, actor, magistrados, instancia, sala, circunscripcion, tipo, libro, fojas, f_completo, web, alta, ip, competencia) ";
		$sql.= "VALUES('$fecha', '$numero', '$actor', '$magistrados', 'SC', '$sala', '1', '$tipo', '$libro', '$fojas', '$web', '$web', '$alta', '$ip','$competencia')";	//echo $sql; exit;
		$res= $db->Execute($sql) or die("ERROR en: $sql." . $db->ErrorMsg());
		$afecta = $db->Affected_Rows();
		if($afecta==1){	
			//buscar fallo con id_fallo maximo
			$sql2 = "SELECT * FROM cor_fallos ";
			$sql2.= "WHERE id = (SELECT MAX(id) FROM cor_fallos)";
			$res2 = $db->Execute($sql2) or die("Error en: $sql2. " . $db->ErrorMsg());
			$d = armarFS($db,$res2,"elige");
		}else{$d = "Error Al Grabar Fallo"; }//($afecta==1)					
	}//($ip!="")
	$db->Close();
	echo $d;
}


if($funcion=="modificaF"){
	$d="";
	$id_fallo = trim($idF);
	$ip = getRealIpAddr();
	$sala="";
	if($tribunal=="SC1"){$sala="1"; }		
	if($tribunal=="SC2"){$sala="2"; }	
	$Fecha = explode('/', $fecha);
	$Y = $Fecha[2]; $M = $Fecha[1]; $D = $Fecha[0];
	$fecha = $Y.$M.$D;
	$alta = date('YmdHis');
	if(isset($libro) AND $libro>0){
		if(isset($tipo)){
			if($tipo=="A"){$libro = "A".$libro; }
			else{$libro = "S".$libro; }		
		}
	}
	if($ip!=""){	
		$sql = "UPDATE cor_fallos SET fecha = '$fecha', expediente = '$numero', actor = '$actor', ";
		$sql.= "magistrados = '$magistrados', tipo = '$tipo', libro = '$libro', fojas = '$fojas', ";
		$sql.= "f_completo = '$web', web = '$web', ipmodifica = '$ip', competencia='$competencia' "; 
		$sql.= "WHERE id = '$id_fallo'"; //echo $sql."<br>"; exit;
		$res = $db->Execute($sql) or die("Error in: $sql. " . $db->ErrorMsg());		
		$afe = $db->Affected_Rows();	//echo $afe.'<br>'; exit;
		//Consultar el fallo para mostrarlo				
		$sql = "SELECT cor_fallos.id, cor_fallos.falloensc, cor_fallos.relacionados, cor_fallos.fecha, ";
		$sql.= "cor_fallos.expediente, cor_fallos.actor, cor_fallos.magistrados, cor_fallos.sala, "; 
		$sql.= "cor_fallos.tipo, cor_fallos.libro, cor_fallos.fojas, cor_fallos.f_completo, ";
		$sql.= "cor_fallos.existefallo, cor_fallos.competencia, ";
		$sql.= "cor_sumarios.sumario, cor_sumarios.materia, cor_sumarios.voces, cor_sumarios.texto, ";
		$sql.= "cor_sumarios.fallo, cor_sumarios.sumensc, cor_sumarios.estado, cor_sumarios.alta  ";
		$sql.= "FROM cor_fallos cor_fallos ";
		$sql.= "LEFT JOIN cor_sumarios cor_sumarios ON cor_fallos.id = cor_sumarios.fallo ";
		$sql.= "WHERE cor_fallos.id LIKE '".$id_fallo."' ";		
		$res = $db->Execute($sql) or die("Error in: $sql. " . $db->ErrorMsg());
		$can = $res->RecordCount(); //echo $can2."<br>"; exit;			
		if($can>0){$d = armarFS($db,$res,"elige"); }				
	}//($ip!="")			
	$db->Close();
	echo $d;
}

if($funcion=="eliminaF"){
	$cS=0; $afe=0;
	//Consultar sumarios relacionados
	$sql = "SELECT COUNT(sumario) AS cS FROM cor_sumarios ";
	$sql.= "WHERE cor_sumarios.fallo LIKE '".$id_fallo."' "; //echo $sql; exit;
	$res = $db->Execute($sql) or die("ERROR en: $sql." . $db->ErrorMsg());
	$cS = $res->fields['cS']; //echo $cS; exit;
	if($cS==0){
		$sql = "DELETE FROM cor_fallos WHERE id LIKE ".$id_fallo." ";
		$res = $db->Execute($sql) or die("ERROR en: $sql." . $db->ErrorMsg());
		$afe = $db->Affected_Rows(); 
	}
	$db->Close();
	echo $cS."@@".$afe;
}

?>
