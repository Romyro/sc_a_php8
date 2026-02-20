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
if($funcion=="buscaMat"){
	$ADODB_FETCH_MODE = ADODB_FETCH_ASSOC;
	$query = "SELECT * FROM materias ORDER BY materia";
	$result = $db->Execute($query) or die("Error:  $query. " . $db->ErrorMsg());
	$cantidad = $result->RecordCount();
	if($cantidad > 0){
		while (!$result->EOF){
			$id_materia = $result->fields['id_materia'];	
			$materia = $result->fields['materia'];
			$mat = strtoupper($materia);
			$cuerpo.= "<option value='".$mat."'>".$mat."</option>";
			//$cuerpo.= '<option value="'.$mat.'>"'.$mat.'</option>';				
			//'<option value="'..'">'..''
			$result->MoveNext();			
		}//while
	}//($result->RecordCount()==0)
	$inicio = '<select name="materia" id="materia" class="materia">';
	$cuerpo = "<option value='0'>&nbsp;</option>".$cuerpo;
	$fin = '</select>';
	//echo $cuerpo;exit;
	echo $inicio.$cuerpo.$fin;
}

function formaSum($sumario,$materia,$thesauro,$voces,$texto){
	$materia = "<span>Materia: ".$materia."</span>";
	$voces = "<p class='block'>".$voces."</p><br>";
	$texto = "<p class='block'>".$texto."</p><br>";
	$sumario = $materia.$voces.$texto;
	echo $sumario;
}
?>
<?php
/*
<select name="dd">
  <option value="dd">dd</option>
</select>
*/
?>