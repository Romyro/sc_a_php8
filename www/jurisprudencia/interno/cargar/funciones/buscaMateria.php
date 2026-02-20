<?php session_start(); ?>
<?php 
include("../../adodb/adodb.inc.php"); 
include("../../../../Connections/conex.php");
$db = NewADOConnection("mysql"); 
$db-> Connect("$hostname", "$username", "$password", "$database") or die ("No es posible conectar!"); 
?>
<?php
/*if($_GET[funcion]=="busTribunal"){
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
*/
?>
<?php
//$tri = $_POST[tri];
//echo $tri;
$ADODB_FETCH_MODE = ADODB_FETCH_ASSOC;
$query = "SELECT  * FROM materias ORDER BY materias.materia ASC";
$inicio = "<select name='sMateria' id='sMateria' class='seleccion' onchange='' ><option value='0'>Seleccionar</option>";
$fin = "</select>";
$result = $db->Execute($query) or die("Error in query: $query. " . $db->ErrorMsg()); 
while (!$result->EOF){  
   $resultado = $resultado."<option value='".$result->fields['materia']."'>".$result->fields['materia']."</option>";
   $result->MoveNext();   
}
echo $inicio.$resultado.$fin;
$db->Close();
?>