<?php
include("../../adodb/adodb.inc.php"); 
include('../../../../Connections/conex.php');
include("basicas.php"); 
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
if($funcion=="listaNor"){
	$ADODB_FETCH_MODE = ADODB_FETCH_ASSOC;
	$query = "SELECT * FROM tipoNorma";//echo $query; exit;
	$result = $db->Execute($query) or die("Error:  $query. " . $db->ErrorMsg());
	$cantidad = $result->RecordCount();
	if($cantidad > 0){
		while (!$result->EOF){
			$id_norma = $result->fields['id_norma'];	
			$codigo = $result->fields['codigo'];	
			$descripcion = $result->fields['descripcion'];	
			$registro = seleccion($id_norma,$codigo,$descripcion);	
			$mostrar.= $registro."";
			$result->MoveNext();
		}//while
		$inicio='<select name="normas" id="normas" onChange="verCargadas()" >';
		$inicio.='<option value="0">Seleccionar</option>';
		$fin='</select>';
		$resultado=$inicio.$mostrar.$fin;
	}else{$resultado="";}//($result->RecordCount()==0)
	echo $resultado;
}

function seleccion($id_norma,$codigo,$descripcion){
	$opcion='<option value="'.$codigo.'">'.$descripcion.'</option>';
	return $opcion;
}

if($funcion=="verCargadas"){
	//tipo;
/*	$ADODB_FETCH_MODE = ADODB_FETCH_ASSOC;
	$query = "SELECT * FROM Normativa ";
	$query.= "WHERE tipo LIKE '".$tipo."'";//echo $query; exit;
	$result = $db->Execute($query) or die("Error:  $query. " . $db->ErrorMsg());
	$cantidad = $result->RecordCount();
	if($cantidad > 0){
		while (!$result->EOF){
			$id_normativa = $result->fields['id_normativa'];	
			$titulo = $result->fields['titulo'];	
			$estandar = $result->fields['estandar'];	
			$numero = $result->fields['numero'];	
			$titulo = $result->fields['titulo'];	
			$registro = seleccion($id_norma,$codigo,$descripcion);	
			$mostrar.= $registro."";
			$result->MoveNext();
		}//while
		$inicio='<select name="normas" id="normas" onChange="verCargadas()" >';
		$inicio.='<option value="0">Seleccionar</option>';
		$fin='</select>';
		*/
}

$db->Close();

?>
