<?php
error_reporting(E_ALL);
include("../../../adodb/adodb.inc.php"); 
include_once('adodb-paginar.inc.php');
include('../../../Connections/bibli.php');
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
	$sql = "SELECT * FROM cor_fallos ";
	if(isset($tribunal) AND $tribunal=="SC1"){$sql.= "WHERE sala LIKE '1' "; }
	else{exit; }
	if(isset($fecha) AND $fecha!=""){
		$Fecha = explode('/', $fecha);
		$Y = $Fecha[2]; $M = $Fecha[1]; $D = $Fecha[0];
		$fecha = $Y.$M.$D;
		$sql.= "AND fecha = '".$fecha."' ";
	}
	//if(isset($id)){$sql.="AND id LIKE '".$id."' "; }	
	if(isset($expediente)){$sql.="AND expediente LIKE '".$expediente."' "; }	
	$sql.= "ORDER BY fecha DESC "; //echo $sql; exit;
	$res = $db->Execute($sql) or die("Error in sql: $sql. " . $db->ErrorMsg());	
	$can = $res->RecordCount(); //echo $can; exit;
	if($can==1){
		
		
		
		$fallo = $res->fields['id'];	//echo $id;
		$fallos = armarFallo($db,$res,"alta");	
		//Buscar los sumarios que le corresponderían al fallo ya existente.		
		$sql2 = "SELECT * FROM cor_sumarios WHERE fallo LIKE '".$fallo."' ";
		$sql2.= "ORDER BY sumario DESC "; //echo $sql2;
		$res2 = $db->Execute($sql2) or die("Error in query: $sql2. " . $db->ErrorMsg());
		$can2 = $res2->RecordCount(); //echo $can2; exit;
		if($can2>0){$sumarios = armarSumarios($db,$res2,"alta"); }			
	}//($encontrados>0)
	echo utf8_encode($fallos)."@@".utf8_encode($sumarios);
}


if($funcion=="armarFS"){
}
?>