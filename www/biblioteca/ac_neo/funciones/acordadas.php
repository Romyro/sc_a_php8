<?php
error_reporting(E_ALL);

include("../../adodb/adodb.inc.php"); 
include('../../../Connections/conex.php');
include("basicas.php"); 
include("adodb-paginador.inc.php");
$db = NewADOConnection("mysql"); 
$db-> Connect("$hostname", "$username", "$password", "$database") or die ("No es posible conectar!"); 
?>
<html>
<head>
	<link href="/biblioteca/ac_neo/css/acordadas.css" rel="stylesheet" type="text/css" media="screen" />
</head>
</html>
<?php
/*foreach($_POST AS $clave => $valor) {	
	${$clave} =utf8_decode($valor);
	//echo $clave." = ".$valor."\n";
} //exit;*/
$funcion ="buscarTodo";
if(isset($_GET['total'])){$total = $_GET['total']; }
else{$total=0; }
//echo $total; exit;
?>
<?php
if($funcion=="buscarTodo"){
	$voces = "";
	$sql = "SELECT * FROM acres "; //$sql.= "WHERE numero LIKE '13333'"; 		
	if($total==0){
		$result = $db->Execute($sql) or die("Error en consulta: $sql. " . $db->ErrorMsg());
		$total = $result->RecordCount(); 
	}
//echo $total; exit;
	
	//$db->debug = true;	

	if (0) {
	$rs = &$db->Execute($sql);
	include_once('../toexport.inc.php');
	print "<pre>";
	print rs2csv($rs); # return a string
	
	print '<hr />';
	$rs->MoveFirst(); # note, some databases do not support MoveFirst
	print rs2tab($rs); # return a string
	
	print '<hr />';
	$rs->MoveFirst();
	rs2tabout($rs); # send to stdout directly
	print "</pre>";
	}

	$pager = new ADODB_Pager($db,$sql,$total,$voces);
	$pager->showPageLinks = false;
	$pager->linksPerPage = 10;
	$pager->cache = 0; //valor 0, entonces no usa cache
	$pager->Render($rows=1);
}
	
?>