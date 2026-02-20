<?php
error_reporting(E_ALL);
include("../../../biblioteca/adodb/adodb.inc.php"); 
//include_once('../../funciones/adodb-paginar.inc.php');
include('../../../Connections/bibli.php');
include('formatosI.php');
$db = NewADOConnection('mysql');
$db-> Connect("$hostname", "$username", "$password", "$database") or die ("No es posible conectar!"); 
//$db->debug = true;
?>
<?php
foreach($_POST AS $clave => $valor){
	${$clave} = utf8_decode($valor); //echo $clave."=".$valor;	
} //exit;

if($funcion=="buscaI"){
	$indemniza = "";
	//if(!isset($accion)){$accion="ver"; }
	
	$sql = "SELECT * FROM corte_indemniza ";
	$sql.= "WHERE tribunal LIKE '".$tribunal."' ";
	if(isset($id_indemniza)){
		$sql.= "AND id_indemniza LIKE '".$id_indemniza."' ";
	}	
	if(isset($id_fallo)){
		$sql.= "AND id_fallo LIKE '".$id_fallo."' ";
	}	
		$sql.= "ORDER BY alta DESC ";
	$res = $db->Execute($sql) or die("Error in sql: $sql. " . $db->ErrorMsg());	
	$encontrados = $res->RecordCount(); //echo $encontrados; exit;
	if($encontrados>0){
		$indemniza = armarI($db,$res,$accion);	
	}
	if($indemniza==""){echo utf8_encode(""); }
	else{echo utf8_encode($accion."@@".$indemniza); }
}
?>