<?php error_reporting(E_ALL);
header('Content-Type: text/html; charset=UTF-8'); 
include("../../../adodb/adodb.inc.php"); 
//include("../../../adodb/tohtml.inc.php"); 
include('../../../../Connections/bibli.php');
include('formatos.php');
//include('ip.php');
$db = NewADOConnection("mysql"); 
$db-> Connect("$hostname", "$username", "$password", "$database") or die ("No es posible conectar!"); 
?>
<?php
foreach($_POST AS $clave => $valor) {
	${$clave} = utf8_decode($valor); //echo $clave." = ".$valor."\n";
}//exit;
?>
<?php
if($funcion=="buscarUs"){
	// Parametros de entrada: $id_usuario, $apellido, $nombre, $dni, $accion
	
	$u = ""; //usuario
	$can = 0;	
	
	if($accion=="paraPrestar" OR $accion=="listarDevolver"){
		$sql = "SELECT * FROM uni_clientes WHERE apellido LIKE '".$apellido."%' "; 
		if($accion=="paraPrestar"){$sql.= "AND categoria NOT LIKE 'I' "; }//I=invisible como la Angélica  Correa		
	}//$accion=="paraPrestar"
	
	$res = $db->Execute($sql) or die("ERROR en: $sql." . $db->ErrorMsg());
	$can = $res->RecordCount(); //echo $can; exit;
	if($can > 0){$u = armarUsuarios($db,$res,$accion); }
	
	$db->Close();
	echo $can."@@".$u;
	
}


?>