<?php
error_reporting(E_ALL);
include('../../../Connections/bibli.php');
include("../../../adodb/adodb.inc.php"); 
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

if($funcion=="muestraFS"){
	$can = 0; $sql=""; $f=""; $s="";
	$sql = "SELECT cor_fallos.id FROM cor_fallos, cor_sumarios ";
	$sql.= "WHERE cor_fallos.id = cor_sumarios.fallo ";
	$sql.= "AND cor_fallos.id LIKE '".$idF."' ";
	$sql.= "AND cor_sumarios.sumario LIKE '".$idS."' ";
	$res = $db->Execute($sql) or die("Error in sql: $sql. " . $db->ErrorMsg());	
	$can = $res->RecordCount(); //echo $can; exit;	
	if($can==1){
		include_once('formatoL.inc.php');
		$sql = "SELECT * FROM cor_fallos WHERE cor_fallos.id LIKE '".$idF."' ";
		$res = $db->Execute($sql) or die("Error in sql: $sql. " . $db->ErrorMsg());	
		$f = armarFallo($db,$res,"alta");			
		$sql = "SELECT * FROM cor_sumarios WHERE cor_sumarios.sumario LIKE '".$idS."' ";
		$res = $db->Execute($sql) or die("Error in sql: $sql. " . $db->ErrorMsg());	
		$s = armarSumarios($db,$res,"alta"); 
	}
	
	echo utf8_encode($can)."@@".utf8_encode($sql)."@@".utf8_encode($f)."@@".utf8_encode($s);
	$res->Close();

}

if($funcion=="armarSql"){
	$fecha1=""; $fecha2=""; $can=0; $f=""; $s=""; $fs=""; $sql="";
	//$sql = "SELECT * FROM cor_fallos, cor_sumarios ";
	$sql= "SELECT *, cor_sumarios.alta AS sum_alta "; //parche para visualizar fecha de alta del sumario
	$sql.= "FROM cor_fallos, cor_sumarios ";
	$sql.= "WHERE cor_fallos.id = cor_sumarios.fallo ";
	if(isset($estado)){
		if($estado=="1"){$sql.= "AND cor_sumarios.estado LIKE 'S' "; }//subidos
		if($estado=="2"){$sql.= "AND cor_sumarios.estado LIKE 'N' "; }//rechazados no cumplen requisitos
		if($estado=="3"){$sql.= "AND (cor_sumarios.estado IS NULL OR cor_sumarios.estado LIKE '') "; }//subidos
	}
	if(isset($sala) AND $sala >0){$sql.= "AND cor_fallos.sala LIKE '".$sala."' "; }
	if(isset($expediente) AND $expediente>0){$sql.="AND cor_fallos.expediente LIKE '".$expediente."' "; }	
	if(isset($mes) AND isset($aaaa)){
		if($mes!="0" AND $aaaa!=""){
			$fecha1 = $aaaa.$mes.'01';
			$fecha2 = $aaaa.$mes.'31';
			$sql.= "AND cor_fallos.fecha >= '".$fecha1."' ";
			$sql.= "AND cor_fallos.fecha < '".$fecha2."'  ";
		}else{
			$aa_actual = date("Y");     
			if($aaaa>1930 AND $aaaa<$aa_actual+1){
				$fecha1 = $aaaa.'0101';
				$fecha2 = $aaaa.'1231';
				$sql.= "AND cor_fallos.fecha >= '".$fecha1."' ";
				$sql.= "AND cor_fallos.fecha < '".$fecha2."'  ";
			}
		}
	}	
	$sql.= "ORDER BY cor_fallos.fecha DESC "; //echo $sql; exit;
	$res = $db->Execute($sql) or die("Error in sql: $sql. " . $db->ErrorMsg());	
	$can = $res->RecordCount(); //echo $can; exit;	
	echo utf8_encode($can)."@@".utf8_encode($sql);
	$res->Close();
	//exit;
}

if($funcion=="buscar"){	//echo $clave."=".$valor;	
	if (0) { echo $sql;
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