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

if($funcion=="buscarR"){
	$datos = "";
	$sql = "SELECT * FROM corte_reclamantes ";
	$sql.= "WHERE id_reclamante LIKE '".$id_reclamante."' ";	
	$res = $db->Execute($sql) or die("Error in sql: $sql. " . $db->ErrorMsg());	
	$encontrados = $res->RecordCount(); // echo $encontrados; exit;
	if($encontrados>0){
		if($accion=="editar" AND $encontrados==1){
			$idR = $res->fields['id_reclamante'];
			$idF = $res->fields['id_fallo']; 
			$rec = $res->fields['reclamante'];	$rec = trim($rec);
			$car = $res->fields['caracter'];	$car = trim($car);
			$eda = $res->fields['edad'];	
			$sex = $res->fields['sexo'];	
			$cap = $res->fields['capacitacion']; 
			$ocu = $res->fields['ocupacion']; $ocu = trim($ocu);
			$eci = $res->fields['e_civil']; //echo $eci; exit;
			$les = $res->fields['lesion']; //echo $les; exit;
			
			
			
			
			$lug = $res->fields['lugar'];
			$rub = $res->fields['rubroL'];
			$obs = $res->fields['observaciones']; $obs = trim($obs);
			
			$datos = $car."@@".$rec."@@".$eda."@@".$sex."@@".$cap."@@".$ocu."@@".$eci."@@".$les."@@".$lug."@@".$rub."@@".$obs;		
		}
	}
	echo utf8_encode($datos);
}
?>