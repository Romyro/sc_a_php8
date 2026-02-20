<?php
include("../../../adodb/adodb.inc.php"); 
include('../../../../../Connections/bibli.php');
header("Cache-Control: no-store, no-cache, must-revalidate"); 
$db = NewADOConnection("mysql"); 
$db-> Connect("$hostname", "$username", "$password", "$database") or die ("No es posible conectar!"); 
?>

<?php
foreach($_POST AS $clave => $vale) {
	//${$clave} = $vale;
	${$clave} = utf8_decode($vale);
	//echo $clave." = ".$vale."\n";
}
?>
<?php
if($funcion=="datosIni"){
	//Buscar último inventario cargado en bib_obras
	$query = "SELECT inventario FROM bib_obras ";
	$query.= "WHERE inventario = (SELECT MAX(inventario) FROM bib_obras)"; //echo $query; exit;
	$result = $db->Execute($query) or die("ERROR en: $query." . $db->ErrorMsg());
	$inventario = $result->fields['inventario'];	
	$estado = $result->fields['estado'];	
	if($inventario > 0){
		$query = "SELECT mfn FROM bib_temas ";
		$query.= "WHERE mfn = (SELECT MAX(mfn) FROM bib_temas)"; //echo $query; exit;
		$result = $db->Execute($query) or die("ERROR en: $query." . $db->ErrorMsg());
		$mfn = $result->fields['mfn'];			
	}else{//($inventario > 0)
		$inventario = "ERROR";
		$mfn = "ERROR";
		$estado = "ERROR";
	}//($inventario > 0)
	
	echo $inventario."@@".$mfn;
}	
	
?>
