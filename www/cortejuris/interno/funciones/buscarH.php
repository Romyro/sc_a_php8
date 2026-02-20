<?php
error_reporting(E_ALL);
include("../../../biblioteca/adodb/adodb.inc.php"); 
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

if($funcion=="buscarH"){
	$datos = "";
	$sql = "SELECT * FROM corte_indemniza ";
	$sql.= "WHERE id_fallo LIKE '".$id_fallo."' ";
	if(isset($id_indemniza)){
		$sql.= "AND id_indemniza LIKE '".$id_indemniza."' ";
	}	
	$res = $db->Execute($sql) or die("Error in sql: $sql. " . $db->ErrorMsg());	
	$encontrados = $res->RecordCount(); // echo $encontrados; exit;
	if($encontrados>0){
		if($accion=="editar" AND $encontrados==1){
			$he = $res->fields['hechos'];
			$fe = $res->fields['fecha']; $fe = date("d/m/Y",strtotime($fe)); 		
			$datos = $he."@@".$fe;		
		}
	}
	echo utf8_encode($datos);
}
?>