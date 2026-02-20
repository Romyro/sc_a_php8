<?php
error_reporting(E_ALL);
include("../../biblioteca/adodb/adodb.inc.php"); 
include_once('adodb-paginar.inc.php');
include('../../Connections/bibli.php');
include('formatos.php');
$db = NewADOConnection('mysql');
$db-> Connect("$hostname", "$username", "$password", "$database") or die ("No es posible conectar!"); 
//$db->debug = true;
?>
<?php
foreach($_POST AS $clave => $valor){
	${$clave} = utf8_decode($valor); //echo $clave."=".$valor;	
} //exit;

if($funcion="buscaFS"){
	$fallos = ""; $sumarios = "";	
	$sql = "SELECT * FROM cam_fallos ";
	$sql.= "WHERE tribunal LIKE '".$tribunal."' ";
	if(isset($fecha) AND $fecha!=""){
		$Fecha = explode('/', $fecha);
		$Y = $Fecha[2]; $M = $Fecha[1]; $D = $Fecha[0];
		$fecha = $Y.$M.$D;
		$sql.= "AND fecha = '".$fecha."' ";
	}
	if(isset($id_fallo)){$sql.="AND id_fallo LIKE '".$id_fallo."' "; }	
	if(isset($numero)){$sql.="AND numero LIKE '".$numero."' "; }	
	$sql.= "ORDER BY fecha DESC "; //echo $sql; //exit;
	$res = $db->Execute($sql) or die("Error in sql: $sql. " . $db->ErrorMsg());	
	$encontrados = $res->RecordCount(); //echo $encontrados; exit;
	if($encontrados==1){
		$id_fallo = $res->fields['id_fallo'];	
		$fallos = armarFallo($db,$res,"alta");	
		//Buscar los sumarios que le corresponderían al fallo ya existente.		
		$sql2 = "SELECT * FROM cam_sumarios WHERE id_fallo LIKE '".$id_fallo."' ";
		$sql2.= "ORDER BY id_sumario DESC "; //echo $sql2;
		$res2 = $db->Execute($sql2) or die("Error in query: $sql2. " . $db->ErrorMsg());
		$can2 = $res2->RecordCount(); //echo $can2; exit;
		if($can2>0){$sumarios = armarSumarios($db,$res2,"alta"); }			
	}//($encontrados>0)
	echo utf8_encode($fallos)."@@".utf8_encode($sumarios);
}



if($funcion=="armarFS"){
	if(!isset($sql)){//!isset($sql)
		$sql = "SELECT * FROM cam_fallos, cam_sumarios ";
		$sql.= "WHERE cam_fallos.id_fallo = cam_sumarios.id_fallo ";
		$sql.= "AND cam_fallos.tribunal LIKE '".$tribunal."' ";
		if($caratula!=""){$sql.= "AND cam_fallos.caratula LIKE '%".$caratula."%' "; }
		if($voces!=""){$sql.= "AND cam_sumarios.voces LIKE '%".$voces."%' "; }
		$sql.= "ORDER BY fecha DESC "; 
		/*$sql = "SELECT * FROM cam_fallos WHERE tribunal LIKE '".$tribunal."' ";
		if($caratula!=""){$sql.= "AND caratula LIKE '%".$caratula."%' "; }
		$sql.= "ORDER BY fecha DESC ";		 
		if($voces!=""){
			$sql = "SELECT * FROM cam_fallos, cam_sumarios ";
			$sql.= "WHERE cam_fallos.id_fallo = cam_sumarios.id_fallo ";
			$sql.= "AND cam_fallos.tribunal LIKE '".$tribunal."' ";
			$sql.= "AND cam_sumarios.voces LIKE '%".$voces."%' ";
			if($caratula!=""){$sql.= "AND cam_fallos.caratula LIKE '%".$caratula."%' "; }
			$sql.= "ORDER BY fecha DESC "; 
		}*/
		$res = $db->Execute($sql) or die("Error in sql: $sql. " . $db->ErrorMsg());	
		$encontrados = $res->RecordCount(); //echo $encontrados; exit;
	}//!isset($sql))
	
	
	
	
	
	
	
	
	if (0) {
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
	$sql = str_replace("&lt;","<", $sql);
	$pager = new ADODB_Pager($db,$sql,$next_p,$encontrados);
	$pager->showPageLinks = false;
	$pager->linksPerPage = 10;
	$pager->cache = 0;
	$pager->Render($rows=2);
}
?>