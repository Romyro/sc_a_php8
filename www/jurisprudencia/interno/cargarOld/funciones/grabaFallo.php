<?php session_start(); ?>
<?php 
include("../../adodb/adodb.inc.php"); 
include("../../../Connections/conex.php");
include("php_basicas.php"); 
$db = NewADOConnection("mysql"); 
$db-> Connect("$hostname", "$username", "$password", "$database") or die ("No es posible conectar!"); 
?>

<?php

?>


<?php

if($_GET[funcion]=="busFallo"){
	$id = $_GET[id];
	$bd = $_GET[bd];
	//echo $id;
	//echo $bd;
	if($bd=="SC"){$queryFallo = "SELECT * FROM sc_fallos WHERE id = $id";}
	else{
		if($bd=="CCI"){$queryFallo = "SELECT * FROM cc_fallos WHERE id = $id";}
		else{
			if($bd=="JCI" OR $bd=="JC"){$queryFallo = "SELECT * FROM jc_fallos WHERE id = $id";}
		}
	}
	$ADODB_FETCH_MODE = ADODB_FETCH_ASSOC;
	$resultFallo = $db->Execute($queryFallo) or die("Error in query: $query. " . $db->ErrorMsg());
	if($resultFallo->RecordCount()==1){
	
		$datos = $resultFallo->fields['id']."@";
		$datos = $datos.$resultFallo->fields['fallo']."@";
//		$datos = $datos.$resultFallo->fields['fecha']."@";
		$fecha = $resultFallo->fields['fecha'];
		$fecha = date("d/m/Y", strtotime($fecha));
		$datos = $datos.$fecha."@";
		$datos = $datos.$resultFallo->fields['expediente']."@";
		$datos = $datos.$resultFallo->fields['actor']."@";
		$datos = $datos.$resultFallo->fields['demandado']."@";
		$datos = $datos.$resultFallo->fields['objeto']."@";
		$datos = $datos.$resultFallo->fields['magistrados']."@";
		
		$instancia = $resultFallo->fields['instancia'];
		$circunscripcion = $resultFallo->fields['circunscripcion'];
		if($bd!="SC"){
			//Buscar el Nombre del Tribunal de acuerdo a la instancia
			$queryTribunal = "SELECT * FROM tribunales WHERE tribunales.breve LIKE '".$instancia."' AND tribunales.circunscripcion LIKE '".$circunscripcion."'";
			$resultTribunal = $db->Execute($queryTribunal) or die("Error in query: $query. " . $db->ErrorMsg());
			if($resultTribunal->RecordCount()==1){
				$juzgado = $resultTribunal->fields['juzgado'];
				$circ = $resultTribunal->fields['circ'];
			}		
			$datos = $datos.$juzgado." - ".$circ."@";
		}else{
			$datos=$datos."Suprema Corte de Justicia";
			if($resultFallo->fields['sala']!=""){$datos = $datos." - Sala: ".$resultFallo->fields['sala']." - Primera Circunscripción@";}
		}
		
		$tipo = $resultFallo->fields['tipo'];
		if($tipo == "S"){$datos = $datos."Sentencia@";}
		else{
			if($tipo == "A"){$datos = $datos."Auto@";}
			else{
				if($tipo == "P"){$datos = $datos."Plenario@";}
				else{
					if($tipo == "CP"){$datos = $datos."Corte en Pleno@";}
				}
			}
		}
		
		$datos = $datos.$resultFallo->fields['libro']."@";
		$datos = $datos.$resultFallo->fields['fojas']."@";
		$linkFallo = $resultFallo->fields['existefallo'];
		if($linkFallo=="s" OR $linkFallo=="v" OR $linkFallo=="m"){$datos = $datos."1@";}
		else{$datos = $datos."0@";}				
		$datos = $datos.$bd;
		
	}
	echo $datos;
	
	return;
}

?>

<?php
foreach($_POST as $clave => $valor){	
	$_POST[$clave] = trim($valor);
	//echo $clave."=".$_POST[$clave]."\n";
}

$fecha = convertirFecha($fecha);
$alta= date("Ymdhis");
$libro = completarCeros($libro);
if($tipo=="A"){$libro="A".$libro;}
else{$libro="S".$libro;}
$fojas = completarCeros($fojas);

//Según la bd hace el query
$ADODB_FETCH_MODE = ADODB_FETCH_ASSOC;
if($bd=="sc" OR $bd=="SC"){
	//calcular el campo $fallo
	$queryMaximo = "SELECT * FROM sc_fallos WHERE id =(SELECT MAX(id) FROM sc_fallos)";
	$resultMaximo = $db->Execute($queryMaximo) or die("Error in query: $query. " . $db->ErrorMsg()); 	
	$fallo = $resultMaximo->fields['fallo'];	
	$fallo = $fallo + 1;
	//armar el query para insertar
	$queryFallo = "INSERT INTO sc_fallos (fallo, fecha, expediente, actor, demandado, objeto, magistrados, instancia, sala, circunscripcion, tipo, libro, fojas, alta) ";
	$queryFallo = $queryFallo."VALUES ('$fallo', '$fecha', '$expediente', '$actor', '$demandado', '$objeto', '$magistrados', '$instancia', '$sala', '$circunscripcion', '$tipo', '$libro', '$fojas', '$alta')";
}

if($bd=="cc" OR $bd=="CC"){
	//calcular el campo $fallo
	$queryMaximo = "SELECT * FROM cc_fallos WHERE id =(SELECT MAX(id) FROM cc_fallos)";
	$resultMaximo = $db->Execute($queryMaximo) or die("Error in query: $query. " . $db->ErrorMsg()); 	
	$fallo = $resultMaximo->fields['fallo'];	
	$fallo = $fallo + 1;
	//armar el query para insertar
	$queryFallo = "INSERT INTO cc_fallos (fallo, fecha, expediente, actor, demandado, objeto, magistrados, instancia, circunscripcion, tipo, libro, fojas, alta) ";
	$queryFallo = $queryFallo."VALUES ('$fallo', '$fecha', '$expediente', '$actor', '$demandado', '$objeto', '$magistrados', '$instancia', '$circunscripcion', '$tipo', '$libro', '$fojas', '$alta')";
}

if($bd=="jc" OR $bd=="JC"){
	//calcular el campo $fallo
	$queryMaximo = "SELECT * FROM jc_fallos WHERE id =(SELECT MAX(id) FROM jc_fallos)";
	$resultMaximo = $db->Execute($queryMaximo) or die("Error in query: $query. " . $db->ErrorMsg()); 	
	$fallo = $resultMaximo->fields['fallo'];	
	$fallo = $fallo + 1;
	//armar el query para insertar
	$queryFallo = "INSERT INTO jc_fallos (fallo, fecha, expediente, actor, demandado, objeto, magistrados, instancia, circunscripcion, tipo, libro, fojas, alta) ";
	$queryFallo = $queryFallo."VALUES ('$fallo', '$fecha', '$expediente', '$actor', '$demandado', '$objeto', '$magistrados', '$instancia', '$circunscripcion', '$tipo', '$libro', '$fojas', '$alta')";	
}
//echo $queryFallo;

$resultFallo = $db->Execute($queryFallo);// or die("Error in query: $query. " . $db->ErrorMsg()); 
if($resultFallo == false){
	$mensaje = "Error al Grabar"; 
	$id = 0;
}
else{	
	//nuevamente ejecuta la consulta para saber el valor del id asignado al registro grabado
	$resultMaximo = $db->Execute($queryMaximo);
	if($resultMaximo == false){
		$mensaje = "ERROR: Se Grabó Pero NO Se Puede Consultar.";
		$id=0;
	}else{
		$mensaje = "Grabación Exitosa";		
		$mensaje =trim($mensaje);
		$id = $resultMaximo->fields['id'];		
		
	}
}
echo $id."@".$mensaje; //devolver el id del nuevo registro y/o el mensaje de error
$db->Close();
return;

?>
<?php
function completarCeros($cadena){
	settype($cadena,"string");
	$long = strlen($cadena);
	$i = $long;
	for($i; $i<=2; $i++){	
		$cadena = "0".$cadena;		
	}
	return $cadena;
}
?>