<?php
include("../../adodb/adodb.inc.php"); 
include("../../conex.php");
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
	//$tribunal = $result->fields['juzgado']." - ".$result->fields['circ'];
	$bd = $result->fields['bd'];
	echo $instancia."@".$sala."@".$circunscripcion."@".$bd;
	return;
}
?>
<?php
$bd = $_GET[bd];
$query="";
$ADODB_FETCH_MODE = ADODB_FETCH_ASSOC;
if($bd!=""){
	$query = "SELECT * FROM tribunales WHERE tipo_trib LIKE '".$bd."' ORDER BY orden";	
}

if($bd==""){
//	$query = "SELECT * FROM tribunales ORDER BY id_tribunal";
	$query = "";
}

if($query!=""){
	$result = $db->Execute($query) or die("Error in query: $query. " . $db->ErrorMsg());
	//Armar Select
	$inicio = "<select name='sTribunal' id='sTribunal' class='seleccion' onchange='cbiaTribunal()' ><option value='0'>Seleccionar</option>";
	// Iterar a través de resultset	
	while (!$result->EOF){  
		$tribunales = $tribunales."<option value='".$result->fields['id_tribunal']."'>".$result->fields['juzgado']." - ".$result->fields['circ']."</option>";
		$result->MoveNext();   
	}
	$fin = "</select>";
	echo $inicio.$tribunales.$fin;
}else{echo "";}	
$db->Close();
?>