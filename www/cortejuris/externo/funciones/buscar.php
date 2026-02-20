<?php error_reporting(E_ALL);
include("../../../biblioteca/adodb/adodb.inc.php"); 
include('../../../Connections/bibli.php');
include('adodb-paginar.inc.php');
include('basicas.php');
header("Cache-Control: no-store, no-cache, must-revalidate"); 
$db = NewADOConnection("mysql"); 
$db-> Connect("$hostname", "$username", "$password", "$database") or die ("No es posible conectar!"); 

//$db->debug = true;

?>
<?php
foreach($_POST AS $clave => $valor){
	${$clave} = utf8_decode($valor); //echo $clave."=".$valor;	
} //exit;
//$funcion="sqlJ";

if($funcion=="sqlJ"){ 
	//ARMAR SQL SECUNDARIO SOLO PARA CONOCER CANTIDAD TOTAL DE REGISTROS DE LA CONSULTA $sqlSec		
	$can="0";
	$sql = "SELECT ";
	$sql.= "cam_fallos.id_fallo, cam_fallos.tribunal, cam_fallos.fecha, cam_fallos.numero, ";
	$sql.= "cam_fallos.caratula, cam_fallos.juez, cam_fallos.www, cam_fallos.ubicacion, ";
	$sql.= "cam_sumarios.id_sumario, cam_sumarios.voces, cam_sumarios.sumario, cam_sumarios.mantiene, cam_sumarios.modifica ";
	$sql.= "FROM cam_fallos, cam_sumarios ";	
	$sql.= "WHERE cam_fallos.id_fallo = cam_sumarios.id_fallo ";
	if(isset($libre) AND ($libre!="")){
		$li = explode(" ",$libre);
		$longL = count($li);		
		for($i=0;$i<$longL;$i++){
			$sql.= ' AND CONCAT(cam_fallos.numero, cam_fallos.caratula, cam_fallos.juez, cam_sumarios.voces, cam_sumarios.sumario) LIKE "%'.$li[$i].'%" '; 
		}
	}
	if(isset($tesauro) AND ($tesauro!="")){
		$te = explode("-",$tesauro);
		$longT = count($te);		
		for($i=0;$i<$longT;$i++){
			$sql.= " AND (cam_sumarios.voces LIKE '".trim($te[$i])."%' "; 			
			$sql.= "OR cam_sumarios.voces LIKE '%-".trim($te[$i])."%') "; 
		}	
	} 
	
	if(isset($tribunal) AND ($tribunal!="")){
		$sql.= "AND tribunal LIKE '".$tribunal."' ";
	}
	
	
	
	//echo $sql; // exit;
	
	$sql.= "ORDER BY cam_fallos.fecha DESC ";
	
	$res = $db->Execute($sql) or die("Error in query: $sql. " . $db->ErrorMsg());
	$can = $res->RecordCount(); //echo $can2; exit;
	
	$sql = normalHtml($sql);
	echo utf8_encode($sql)."@@".utf8_encode($can);
}

if($funcion=="buscaJ"){
	//echo "hola";
	if(0){
	$rs = &$db->Execute($sql);
	include_once('toexport.inc.php');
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
	
	$sql = stripslashes($sql);
	$sql = str_replace("&gt;",">", $sql);
	$sql = str_replace("&lt;","<", $sql); //echo $t; exit;
	$pager = new ADODB_Pager($db,$sql,$next_p,$encontrados,$tesauro,$libre);
	$pager->showPageLinks = false;
	$pager->linksPerPage = 10;
	//$pager->cache = 600;
	$pager->Render($mostrar);
}


?>