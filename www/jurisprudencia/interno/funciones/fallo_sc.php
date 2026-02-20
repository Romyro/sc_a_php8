<?php require_once('../../../Connections/juris_carga.php'); ?>
<?php require_once('php_basicas.php'); ?>
<?php header("Content-Type: text/html; charset=iso-8859-1"); ?>
<?php
foreach($_POST as $clave => $valor){	
	$_POST[$clave] = trim($valor);
	//echo $clave."=".$_POST[$clave]."\n";
}
/*
$tFecha = convertirFecha($tFecha);
$tActor = strtoupper(sinBlancos($tActor));
$tDemandado = strtoupper(sinBlancos($tDemandado));
$tObjeto = strtoupper(sinBlancos($tObjeto));
$tMagistrados = strtoupper(sinBlancos($tMagistrados));
switch($sFallo){
	case 1:
		$sFallo = "A";
		$libro = "A";
		break;
	case 2:
		$sFallo = "S";
		$libro = "S";
		break;
	case 3:
		$sFallo = "P";
		$libro = "S";
		break;
	case 4:
		$sFallo = "CP";
		$libro = "S";
		break;
}
//echo"\nlong.: ".strlen($tLibro)."\n";
$dif = 3 - strlen($tLibro);
//echo "dif: ".$dif."\n";
if(strlen($tLibro)<3){
	//echo "menor.\n";
	$i=0;
	//echo"i: ".$i."\n";
	while ($i < $dif){
		$tLibro = "0".$tLibro;
		$i++;	
		//echo"i: ".$i."\n";	
	}
}
$diff = 3 - strlen($tFojas);
if(strlen($tFojas)<3){
	$j=0;
	while($j < $diff){
		$tFojas = "0".$tFojas;
		$j++;
	}
}
//echo $tLibro."\n";
$tLibro=$libro.$tLibro;
//echo $tLibro."\n";
switch($tBd){
	case "sc":
		//Deteminar el valor de sc_fallos.fallo
		//Grabar
		$alta= date("Ymdhis");
		//echo $alta;
		$sql = "INSERT INTO sc_fallos (fallo, fecha, expediente, actor, demandado, objeto, magistrados, instancia, sala, circunscripcion, tipo, libro, fojas, alta)
		values ('07199350', '$tFecha', '$tExpediente', '$tActor', '$tDemandado', '$tObjeto', '$tMagistrados', 'SC', '$sSala', '1', '$sFallo', '$tLibro', '$tFojas', '$alta')";
		mysql_select_db($database_juris_carga, $juris_carga);
		$result = mysql_query($sql, $juris_carga);
		if(!mysql_error()){
			$grabo = "1";
			$mensaje = "GRABACIÓN EXITOSA";}
		else{
			$grabo="0";
			$mensaje = "ERROR: Al Agregar El Fallo - ".mysql_errno().": ".mysql_error()."<br>";}
		break;
}
echo $grabo."@".$mensaje;
*/
?>
