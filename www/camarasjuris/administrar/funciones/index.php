<?php
error_reporting(E_ALL);
include("../../../biblioteca/adodb/adodb.inc.php"); //<a href="../../../biblioteca/adodb/adodb.inc.php">adodb.inc.php</a>
include('../../../Connections/conex.php');//<a href="../../../Connections/conex.php">conex.php</a>
include_once('adodb-listar.inc.php');
header("Cache-Control: no-store, no-cache, must-revalidate"); 
$db = NewADOConnection("mysql"); 
$db-> Connect("$hostname", "$username", "$password", "$database") or die ("No es posible conectar!"); 

?>
<?php
foreach($_POST AS $clave => $valor){
	${$clave} = utf8_decode($valor); //echo $clave."=".$valor;	
}// exit;
?>
<?php
if($funcion=="mostrarFS"){
	$can = 0; $sql=""; $fs="";//$f=""; $s=""; 
	$sql = "SELECT cam_fallos.*, cam_sumarios.id_sumario, cam_sumarios.materia, cam_sumarios.voces, ";
	$sql.= "cam_sumarios.sumario, cam_sumarios.sumencc, cam_sumarios.estado ";
	$sql.= "FROM cam_fallos, cam_sumarios ";
	$sql.= "WHERE cam_fallos.id_fallo = cam_sumarios.id_fallo ";
	$sql.= "AND cam_fallos.id_fallo LIKE '".$idF."' ";
	$sql.= "AND cam_sumarios.id_sumario LIKE '".$idS."' ";
	//echo $sql; exit;
	/*$sql = "SELECT cam_fallos.id_fallo FROM cam_fallos, cam_sumarios ";
	$sql.= "WHERE cam_fallos.id_fallo = cam_sumarios.id_fallo ";
	$sql.= "AND cam_fallos.id_fallo LIKE '".$idF."' ";
	$sql.= "AND cam_sumarios.id_sumario LIKE '".$idS."' "; */
	$res = $db->Execute($sql) or die("Error in sql: $sql. " . $db->ErrorMsg());	
	$can = $res->RecordCount(); //echo $can; exit;	
	if($can==1){
		include_once('formatoL.inc.php');
		$fs = armarFS($db,$res,"veFS");  //echo $fs; exit;
		//$f = armarFS($db,$res,"veF");
		//$s = armarFS($db,$res,"veS");
		/*$sql = "SELECT * FROM cam_fallos WHERE cam_fallos.id_fallo LIKE '".$idF."' ";
		$res = $db->Execute($sql) or die("Error in sql: $sql. " . $db->ErrorMsg());	
		$f = armarFallo($db,$res,"alta");			
		$sql = "SELECT * FROM cam_sumarios WHERE cam_sumarios.id_sumario LIKE '".$idS."' ";
		$res = $db->Execute($sql) or die("Error in sql: $sql. " . $db->ErrorMsg());	
		$s = armarSumarios($db,$res,"alta"); 
		*/
	}	
	
	//echo utf8_encode($can)."@@".utf8_encode($sql)."@@".utf8_encode($f)."@@".utf8_encode($s);
	$res->Close();
	echo utf8_encode($can)."@@".utf8_encode($sql)."@@".utf8_encode($fs);
}


if($funcion=="armarSql"){
	$fecha1=""; $fecha2=""; $can=0; $f=""; $s=""; $fs=""; $sql="";
	$sql = "SELECT * FROM cam_fallos, cam_sumarios ";
	$sql.= "WHERE cam_fallos.id_fallo = cam_sumarios.id_fallo "; 
	if(isset($estado)){
		if($estado=="1"){$sql.= "AND cam_sumarios.estado LIKE 'S' "; }//subidos
		if($estado=="2"){$sql.= "AND cam_sumarios.estado LIKE 'N' "; }//rechazados no cumplen requisitos
		if($estado=="3"){$sql.= "AND (cam_sumarios.estado IS NULL OR cam_sumarios.estado LIKE '') "; }//subidos
	}
	if(isset($camara) AND $camara!="" AND $camara!=0){$sql.= "AND cam_fallos.tribunal LIKE '".$camara."' "; }
	if(isset($numero) AND $numero>0){$sql.="AND cam_fallos.numero LIKE '".$numero."' "; }	
	if(isset($mes) AND isset($aaaa)){
		if($mes!="0" AND $aaaa!=""){
			$fecha1 = $aaaa.$mes.'01';
			$fecha2 = $aaaa.$mes.'31';
			$sql.= "AND cam_fallos.fecha >= '".$fecha1."' ";
			$sql.= "AND cam_fallos.fecha < '".$fecha2."'  ";
		}else{
			$aa_actual = date("Y");     
			if($aaaa>1930 AND $aaaa<$aa_actual+1){
				$fecha1 = $aaaa.'0101';
				$fecha2 = $aaaa.'1231';
				$sql.= "AND cam_fallos.fecha >= '".$fecha1."' ";
				$sql.= "AND cam_fallos.fecha < '".$fecha2."'  ";
			}
		}
	}	
	$sql.= "ORDER BY cam_fallos.fecha DESC "; //echo $sql; exit;
	$res = $db->Execute($sql) or die("Error in sql: $sql. " . $db->ErrorMsg());	
	$can = $res->RecordCount(); //echo $can; exit;	
	$res->Close();
	echo utf8_encode($can)."@@".utf8_encode($sql);
	//exit;
}


if($funcion=="buscar"){	//echo $clave."=".$valor;	
	if (0) {
	$rs = &$db->Execute($sql);
	}
		
	$sql = stripslashes($sql);
	$sql = str_replace("&gt;",">", $sql);
	$sql = str_replace("&lt;","<", $sql); 	
	$pager = new ADODB_Pager($db,$sql,$next_p,$encontrados);
	//$pager->showPageLinks = false;
	//$pager->linksPerPage = 10;
	//$pager->cache = 60;
	$pager->Render($rows=10);
}


?>