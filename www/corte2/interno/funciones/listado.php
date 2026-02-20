<?php
error_reporting(E_ALL);
include("../../../adodb/adodb.inc.php"); 
include_once('adodb-pager.inc.php');
include('../../../Connections/bibli.php');
//include('formatos.php');
$db = NewADOConnection('mysql');
$db-> Connect("$hostname", "$username", "$password", "$database") or die ("No es posible conectar!"); 
//$db->debug = true;
?>
<?php
foreach($_POST AS $clave => $valor){
	${$clave} = utf8_decode($valor); //echo $clave."=".$valor;	
} //exit;

if($funcion="buscaFS"){
	$fecha1=""; $fecha2=""; $can=0; $f=""; $s=""; $fs=""; $sql="";
	$sql = "SELECT * FROM cor_fallos, cor_sumarios ";
	$sql.= "WHERE cor_fallos.id = cor_sumarios.fallo ";
	if(isset($estado)){
		if($estado=="1"){$sql.= "AND cor_sumarios.sumensc > 0 "; }//subidos
		if($estado=="2"){$sql.= "AND cor_sumarios.fichero LIKE 'N' "; }//subidos
		if($estado=="3"){$sql.= "AND cor_sumarios.fichero NOT LIKE 'N' "; }//subidos
	}
	if(isset($sala) AND $sala >0){$sql.= "AND cor_fallos.sala LIKE '".$sala."' "; }
	if(isset($expediente) AND $expediente>0){$sql.="AND cor_fallos.expediente LIKE '".$expediente."' "; }	
	if(isset($mes) AND isset($aaaa)){
		if($mes!="0" AND $aaaa!=""){
			$fecha1 = $aaaa.$mes.'01';
			$fecha2 = $aaaa.$mes.'32';
			$sql.= "AND cor_fallos.fecha >= '".$fecha1."' ";
			$sql.= "AND cor_fallos.fecha < '".$fecha2."'  ";
		}	
	}	
	$sql.= "ORDER BY cor_fallos.fecha DESC "; //echo $sql; exit;
	$res = $db->Execute($sql) or die("Error in sql: $sql. " . $db->ErrorMsg());	
	$can = $res->RecordCount(); //echo $can; exit;	
	echo utf8_encode($can)."@@".utf8_encode($sql);
}


if($funcion=="armaLista"){
	
	if (0) {
	$rs = &$db->Execute($sql);
	include_once('../../adodb/toexport.inc.php');
	print "<pre>";
	print rs2csv($rs); # return a string
	
	print '<hr />';
	$rs->MoveFirst(); # note, some databases do not support MoveFirst
	print rs2tab($rs); # return a string
	
	print '<hr />';
	$rs->MoveFirst();
	rs2tabout($rs); # send to stdout directly
	print "</pre>";
	}
	
	$pager = new ADODB_Pager($db,$sql);
	$pager->showPageLinks = true;
	$pager->linksPerPage = 10;
	$pager->cache = 60;
	$pager->Render($rows=7);
	}
?>