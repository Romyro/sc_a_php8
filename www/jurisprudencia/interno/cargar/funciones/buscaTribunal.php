<?php session_start(); ?>
<?php 
include("../../adodb/adodb.inc.php"); 
include("../../../../Connections/conex.php");
$db = NewADOConnection("mysql"); 
$db-> Connect("$hostname", "$username", "$password", "$database") or die ("No es posible conectar!"); 
?>
<?php
if($_GET[funcion]=="busTribunal"){
	$id = $_GET[id];
	$query = "SELECT * FROM tribunales WHERE tribunales.id_tribunal LIKE '".$id."'";
	$result = $db->Execute($query) or die("Error in query: $query. " . $db->ErrorMsg()); 
	$instancia = $result->fields['breve'];
	$sala = $result->fields['sala'];
	$circunscripcion = $result->fields['circunscripcion'];
	$tribunal = $result->fields['juzgado']." - ".$result->fields['circ'];
	$tabla = $result->fields['bd'];
	echo $tribunal."@".$instancia."@".$sala."@".$circunscripcion."@".$tabla;
	return;
}
?>
<?php
$tri = $_POST[tri];
//echo $tri;
$ADODB_FETCH_MODE = ADODB_FETCH_ASSOC;
if($tri!="0"){
	if($tri=="JC"){$tri="JCI";}
	$query = "SELECT * FROM tribunales WHERE tipo_trib LIKE '".$tri."' ORDER BY orden";
	$inicio = "<select name='sTribunal' id='sTribunal' class='seleccion' onchange='cbiaTribunal()' ><option value='0'>Seleccionar</option>";
}
if($tri=="0"){
	$query = "SELECT * FROM tribunales ORDER BY id_tribunal";
	$inicio = "<select name='sTribunal' id='sTribunal' class='seleccion' onchange='cbiaTribunal()' ><option value='0'>Seleccionar</option>";
}
$fin = "</select>";

$result = $db->Execute($query) or die("Error in query: $query. " . $db->ErrorMsg()); 
// Iterar a través de resultset

while (!$result->EOF){  
   $tribunales = $tribunales."<option value='".$result->fields['id_tribunal']."'>".$result->fields['juzgado']." - ".$result->fields['circ']."</option>";
   $result->MoveNext();   
}
	echo $inicio.$tribunales.$fin;
$db->Close();
?>