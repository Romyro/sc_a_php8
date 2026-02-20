<?php
//include("../adodb/adodb.inc.php"); //casa
//include("../../Connections/conex.php"); //casa
//include("../../../adodb/adodb.inc.php"); 
//include('../../../Connections/conex.php');
include("../../adodb/adodb.inc.php"); 
include('../../../../Connections/conex.php');

$db = NewADOConnection("mysql"); 
$db-> Connect("$hostname", "$username", "$password", "$database") or die ("No es posible conectar!"); 
?>
<?php
if($_GET[funcion]=="listaMaterias"){
	$ADODB_FETCH_MODE = ADODB_FETCH_ASSOC;
	$query = "SELECT * FROM materias ORDER BY materia";
	$result = $db->Execute($query) or die("Error in query: $query. " . $db->ErrorMsg());
	//Armar Select
	$inicio = "<select name='sMateria' id='sMateria' class='seleccion'><option value='0'>Seleccionar</option>";
	// Iterar a través de resultset	
	while (!$result->EOF){  
		$materias = $materias."<option value='".$result->fields['materia']."'>".$result->fields['materia']."</option>";
		$result->MoveNext();   
	}
	$fin = "</select>";	
	$db->Close();	
	echo $inicio.$materias.$fin;
	
}
?>