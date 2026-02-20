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
} //exit;
?>
<?php
if($funcion=="materia"){
	$ADODB_FETCH_MODE = ADODB_FETCH_ASSOC;
	$query = "SELECT * FROM materias ORDER BY materia";
	$result = $db->Execute($query) or die("Error:  $query. " . $db->ErrorMsg());
	$cantidad = $result->RecordCount();
	if($cantidad > 0){
		$cuerpo="";
		while (!$result->EOF){
			$id_materia = $result->fields['id_materia'];	
			$materia = $result->fields['materia'];
			$mat = strtoupper($materia);
			$cuerpo.= "<option value='".$mat."'>".$mat."</option>";
			$result->MoveNext();			
		}//while
	}//($result->RecordCount()==0)
	$inicio = '<select name="sMateria" id="sMateria" onchange="cbiaMat()" >';
	$cuerpo = "<option value='0'>Seleccionar...</option>".$cuerpo;
	$fin = '</select>';
	//echo $cuerpo;exit;
	echo utf8_encode($inicio.$cuerpo.$fin);
}

?>
