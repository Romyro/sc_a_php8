<?php error_reporting(E_ALL);
include("../../adodb/adodb.inc.php");
include('../../Connections/bibli.php');
header("Cache-Control: no-store, no-cache, must-revalidate"); 
$db = NewADOConnection("mysql"); 
$db-> Connect("$hostname", "$username", "$password", "$database") or die ("No es posible conectar!"); 
?>
<?php 
	$sql = "SELECT * FROM cor_fallos, cor_sumarios ";
	$sql.= "WHERE cor_fallos.fallo = cor_sumarios.fallo ";
	//$sql.= "AND cor_sumarios.voces LIKE '.%' ";
	$sql.= "AND sala LIKE '1' ";
	$sql.= "AND relacionados IS NOT NULL ";	
	$sql.= "AND relacionados NOT LIKE '' ";
	$res = $db->Execute($sql) or die("Error in: $sql. " . $db->ErrorMsg());
	$can = $res->RecordCount(); echo $can; exit;	
	if($can==1){$f = armarFallo($db,$res,$accion); }//($can==1)	
	echo utf8_encode($f);
?>