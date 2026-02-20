<?php
include("../../adodb/adodb.inc.php"); 
include('../../../../Connections/conex.php');
header("Cache-Control: no-store, no-cache, must-revalidate"); 
$db = NewADOConnection("mysql"); 
$db-> Connect("$hostname", "$username", "$password", "$database") or die ("No es posible conectar!"); 
?>
<?php
foreach($_POST AS $clave => $valor) {
	${$clave} = utf8_decode($valor);
	//echo $clave." = ".$valor."\n";
}
?>
<?php
if($funcion=="buscaTri"){
	$ADODB_FETCH_MODE = ADODB_FETCH_ASSOC;
	$query = "SELECT * FROM tribunales WHERE tipo_trib LIKE '".$tipo."' ORDER BY orden";
	//echo $query; exit;
	$result = $db->Execute($query) or die("Error:  $query. " . $db->ErrorMsg());
	$cantidad = $result->RecordCount();
	if($cantidad > 0){
		while (!$result->EOF){
			$id_tribunal = $result->fields['id_tribunal'];	
			$juzgado = $result->fields['juzgado'];
			$circunscripcion = $result->fields['circunscripcion'];
			$circ = $result->fields['circ'];
			$breve = $result->fields['breve'];
			$bd = $result->fields['bd'];
			$opcion = opciones($id_tribunal,$juzgado,$circunscripcion,$circ,$breve,$bd);
			$opc.= $opcion;
			$result->MoveNext();			
		}//while
	}//($result->RecordCount()==0)
	$inicio = '<select name="sTribunal" id="sTribunal" onchange="esNombre()">';
	$cuerpo = "<option value='0'>Seleccionar</option>".$opc;	
	$fin = '</select>';	
	echo utf8_encode($inicio.$cuerpo.$fin);
}

function opciones($id_tribunal,$juzgado,$circunscripcion,$circ,$breve,$bd){
	// <option value="JCI">Juzgados Civiles</option>
	$dato = $breve."@".$circunscripcion;//."@".$id_tribunal;
	$inicio = '<option value="'.$dato.'">';
	$tribunal = $juzgado." - ".$circ;
	$cierre = '</option>';
	$opcion = $inicio.$tribunal.$cierre;
	return $opcion;
}

if($funcion=="seleccionaTri"){	
	$tr = explode("@",$tri);		
	$instancia = $tr[0];
	$circunscripcion = $tr[1];
	//echo $instancia."<br>".$circunscripcion;
	$query = "SELECT * FROM tribunales WHERE breve LIKE '".$instancia."' ";
	$query.= "AND circunscripcion LIKE '".$circunscripcion."'"; //echo $query; exit;
	$result = $db->Execute($query) or die("Error:  $query. " . $db->ErrorMsg());
	$cantidad = $result->RecordCount();
	if($cantidad == 1){
		$id_tribunal = $result->fields['id_tribunal'];	
		$juzgado = $result->fields['juzgado'];
		$circunscripcion = $result->fields['circunscripcion'];
		$circ = $result->fields['circ'];
		$breve = $result->fields['breve'];
		$bd = $result->fields['bd'];
		$tribunal = $juzgado." - ".$circ;
	}else{$tribunal="";}
	echo utf8_encode($tribunal);
}
		
	//$query = "SELECT * FROM tribunales WHERE tipo_trib LIKE '".$tipo."' ORDER BY orden";
	//echo $query; exit;
	//$result = $db->Execute($query) or die("Error:  $query. " . $db->ErrorMsg());
	//$cantidad = $result->RecordCount();
	//if($cantidad > 0){
?>
<?php
/*
<select name="dd">
  <option value="dd">dd</option>
</select>
*/
?>