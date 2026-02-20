<?php
include("../../adodb/adodb.inc.php"); 
include('../../../../Connections/bibli.php');
header("Cache-Control: no-store, no-cache, must-revalidate"); 
$db = NewADOConnection("mysql"); 
$db-> Connect("$hostname", "$username", "$password", "$database") or die ("No es posible conectar!"); 
?>

<?php
foreach($_POST AS $clave => $vale) {
	//${$clave} = $vale;
	${$clave} = utf8_decode($vale);
	//echo $clave." = ".$vale."\n";
} //exit;	
?>

<?php
if($funcion=="datosIni"){
	//Buscar mayor mfn cargado
	$query = "SELECT mfn FROM unidades ";
	$query.= "WHERE mfn = (SELECT MAX(mfn) FROM unidades)";
	$result = $db->Execute($query) or die("ERROR en: $query." . $db->ErrorMsg());
	$mfn = $result->fields['mfn'];	
	if($mfn>0){
		//Buscar mayor inventario cargado
		$query = "SELECT inventario FROM unidades ";
		$query.= "WHERE inventario = (SELECT MAX(inventario) FROM unidades)";
		$result = $db->Execute($query) or die("ERROR en: $query." . $db->ErrorMsg());
		$inventario = $result->fields['inventario'];
		$result = $db->Execute($query) or die("ERROR en: $query." . $db->ErrorMsg());
		if($inventario>0){
			echo $mfn."@@".$inventario;
		}else{//($inventaro>0)
			echo "ERROR@@Error en consulta de inventario, función: datosIni";
		}//($inventaro>0)
	}else{//(mfn>0)
		echo "ERROR@@Error en consulta de mfn, función: datosIni";
	}//(mfn>0)	
	$db->Close();
}

?>