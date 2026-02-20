<?php
error_reporting(E_ALL);
include("../../../biblioteca/adodb/adodb.inc.php"); 
include_once('../../funciones/adodb-paginar.inc.php');
include('../../../Connections/bibli.php');
include('../../funciones/formatos.php');
$db = NewADOConnection('mysql');
$db-> Connect("$hostname", "$username", "$password", "$database") or die ("No es posible conectar!"); 
//$db->debug = true;
?>
<?php
foreach($_POST AS $clave => $valor){
	${$clave} = utf8_decode($valor); //echo $clave."=".$valor;	
} //exit;

if($funcion=="buscarF"){
	$fallos = "";
	
	$sql = "SELECT * FROM cam_fallos ";
	$sql.= "WHERE tribunal LIKE '".$tribunal."' ";
	if(isset($fecha) AND $fecha!=""){
		$Fecha = explode('/', $fecha);
		$Y = $Fecha[2]; $M = $Fecha[1]; $D = $Fecha[0];
		$fecha = $Y.$M.$D;
		$sql.= "AND fecha = '".$fecha."' ";
	}
	if(isset($id_fallo)){
		$sql.="AND id_fallo LIKE '".$id_fallo."' ";
	}	
	
	$sql.= "ORDER BY fecha DESC "; 
	$res = $db->Execute($sql) or die("Error in sql: $sql. " . $db->ErrorMsg());	
	$encontrados = $res->RecordCount(); //echo $encontrados; exit;
	if($encontrados>0){
		$fallos = armarFallo($db,$res,$accion);	
	}
	echo utf8_encode($fallos);
}
?>