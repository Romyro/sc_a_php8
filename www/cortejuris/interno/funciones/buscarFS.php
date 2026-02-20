<?php
/*
error_reporting(E_ALL);
include("../../../biblioteca/adodb/adodb.inc.php"); 
//include_once('../../funciones/adodb-paginar.inc.php');
include('../../../Connections/bibli.php');
include('formatosJ.php');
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
	$sql = "SELECT * FROM corte_fallos ";
	$sql.= "WHERE id_fallo > 0 ";
	//$sql.= "WHERE tribunal LIKE '".$tribunal."' ";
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
		$fallos = armarFallo($db,$res,"alta");	//formatosJ.php
		//Buscar sumarios que corresponderían al fallo ya existente.		
		$sql2 = "SELECT * FROM corte_sumarios WHERE id_fallo LIKE '".$id_fallo."' ";
		$sql2.= "ORDER BY id_sumario DESC "; //echo $sql2;
		$res2 = $db->Execute($sql2) or die("Error in query: $sql2. " . $db->ErrorMsg());
		$can2 = $res2->RecordCount(); //echo $can2; exit;
		if($can2>0){$sumarios = armarSumarios($db,$res2,"alta"); }			
	}//($encontrados>0)
	echo utf8_encode($fallos)."@@".utf8_encode($sumarios);
}
*/
?>