<?php
include("../../adodb/adodb.inc.php"); 
include('../../../Connections/conex.php');
header("Cache-Control: no-store, no-cache, must-revalidate"); 
$db = NewADOConnection("mysql"); 
$db-> Connect("$hostname", "$username", "$password", "$database") or die ("No es posible conectar!"); 
?>
<?php
if($_GET["funcion"]=="normativa"){
    $ADODB_FETCH_MODE = ADODB_FETCH_ASSOC;
	$query = "SELECT * FROM referencias ORDER BY descripcion";
	$result = $db->Execute($query) or die("Error:  $query. " . $db->ErrorMsg());
	$cantidad = $result->RecordCount();
	$opc="";
	if($cantidad > 0){
		while (!$result->EOF){
			$id_normativa = $result->fields['id_referencia'];	
			$norma = $result->fields['norma'];
			$descripcion = $result->fields['descripcion'];
			$numero = $result->fields['numero'];
			$opcion = opciones($norma,$descripcion,$numero);
			$opc.= $opcion;
			$result->MoveNext();			
		}//while
	}
	$inicio = '<select name="sNorma" id="sNorma" onchange="cbiaNorma()">';
	$cuerpo = "<option value='0'>Seleccionar...</option>".$opc;	
	$fin = '</select>';	
	echo utf8_encode($inicio.$cuerpo.$fin);
}

function opciones($norma,$descripcion,$numero){
	$dato = $norma."@@".$descripcion."@@".$numero;//."@".$id_tribunal;
	$inicio = '<option value="'.$dato.'">';
	if($numero!=0){
		$n = $descripcion;
	}else{$n=$descripcion;}
	$cierre = '</option>';
	$opcion = $inicio.$n.$cierre;
	return $opcion;
}
?>