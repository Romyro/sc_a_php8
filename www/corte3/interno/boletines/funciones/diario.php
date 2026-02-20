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
if($funcion=="buscaDiario"){
	$fe = explode("/",$fecha);
	$fecha = $fe[2].$fe[1].$fe[0];
	//$ADODB_FETCH_MODE = ADODB_FETCH_ASSOC;
	$query = "SELECT * FROM bol_diarios WHERE dia_fecha = '".$fecha."'";
	$result = $db->Execute($query) or die("ERROR en consulta: $query." . $db->ErrorMsg());
	if($result){
		$cantidad = $result->RecordCount();
		if($cantidad==0){//no existe el registro
			$salida=0;
		}
		if($cantidad==1){//ya está el registro
			$salida=1;
		}
		if($cantidad > 1){//más de un registro
			$salida=2;
		}
		if($cantidad < 0){//error de lectura
			$salida="-1";
		}
	}else{//$result
		$salida="-1";
	}//$result
	
	echo $salida;
}

if($funcion=="grabaDia"){
	$fe = explode("/",$fecha);
	$fecha = $fe[2].$fe[1].$fe[0];
	$alta = date('YmdHis');
	
	$query = "INSERT INTO bol_diarios (dia_fecha, dia_alta) ";
	$query.= "VALUES ('$fecha', '$alta')";
	//echo "\n".$query."\n";
	$result = $db->Execute($query) or die("Error en consulta: $query. " . $db->ErrorMsg());
	if($result){echo 1;}
	else{echo 0;}	
}

?>
<?php
if($function == "verificaDia"){
	$fe = explode("/",$fecha);
	$fecha = $fe[2].$fe[1].$fe[0];
	
	$queryD = "SELECT * FROM bol_doctrinas WHERE doc_fecha = '".$fecha."'";
	$resultD= $db->Execute($queryD) or die("Error en consulta: $queryD. " . $db->ErrorMsg());
	$cantD = $resultD->RecordCount();
	$queryF = "SELECT * FROM bol_fallos WHERE fecha = '".$fecha."'";
	$resultF= $db->Execute($queryF) or die("Error en consulta: $queryF. " . $db->ErrorMsg());
	$cantF = $resultF->RecordCount();
	
	if($cantD==0 || $cantF==0){
		//Borrar de la tabla bol_diarios el único registro correspodiente al día
		$query = "DELETE FROM bol_doctrinas WHERE id_doctrina = '".$id."'";
		$result = $db->Execute($query) or die("ERROR en consulta: $query." . $db->ErrorMsg());
		$registros = $db->Affected_Rows();
		$diario ="0";
	}else{
		$diario = "1";
	}
	echo $diario."@".$registros;
}
?>


