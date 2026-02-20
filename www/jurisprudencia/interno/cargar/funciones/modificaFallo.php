<?php session_start(); ?>
<?php 
include("../../adodb/adodb.inc.php"); 
include("../../../../Connections/conex.php");
include("php_basicas.php"); 
$db = NewADOConnection("mysql"); 
$db-> Connect("$hostname", "$username", "$password", "$database") or die ("No es posible conectar!"); 
?>
<?php
/*
if($_GET[funcion]=="busFallo"){
	$id = $_GET[id];
	$bd = $_GET[bd];
	//echo $id;
	//echo $bd;
	if($bd=="SC"){$queryFallo = "SELECT * FROM sc_fallos WHERE id = $id";}
	else{
		if($bd=="CCI"){$queryFallo = "SELECT * FROM cc_fallos WHERE id = $id";}
		else{
			if($bd=="JCI"){$queryFallo = "SELECT * FROM jci_fallos WHERE id = $id";}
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
*/
?>
<?php
foreach($_POST as $clave => $valor){	
	$_POST[$clave] = trim($valor);
	//echo $clave."=".$_POST[$clave]."\n";
}

$fecha = convertirFecha($fecha);
$alta= date("Ymdhis");
$libro = completarCeros($libro);
if($tipo=="1"){$libro="A".$libro;}
else{$libro="S".$libro;}
switch($tipo){
		case "0": $aux = ""; break;
		case "1": $aux = "A"; break;
		case "2": $aux = "S"; break;
		case "3": $aux = "P"; break;
		case "4": $aux = "CP"; break;
}
$tipo = $aux;
	
$fojas = completarCeros($fojas);
//Según la bd hace el query
$ADODB_FETCH_MODE = ADODB_FETCH_ASSOC;

if($bd=="sc" OR $bd=="SC"){	
	//$queryFallo = "SELECT * FROM sc_fallos WHERE id = '$id_fallo'"; 
	
	$queryModifica = "UPDATE sc_fallos SET fecha = '$fecha', expediente = '$expediente', actor = '$actor', demandado = '$demandado', objeto = '$objeto', magistrados = '$magistrados', instancia = 'SC', sala = '$sala', circunscripcion = '$circunscripcion', tipo = '$tipo', libro = '$libro', fojas = '$fojas' WHERE id = '$id_fallo'";
}else{
	if($bd=="CCI" OR $bd=="cci" OR $bd=="CC" OR $bd=="cc"){
		//$queryFallo = "SELECT * FROM cc_fallos WHERE id = '$id_fallo'";
		
		$queryModifica = "UPDATE cc_fallos SET fecha = '$fecha', expediente = '$expediente', actor = '$actor', demandado = '$demandado', objeto = '$objeto', magistrados = '$magistrados', instancia = $instancia, sala = '$sala', circunscripcion = '$circunscripcion', tipo = '$tipo', libro = '$libro', fojas = '$fojas' WHERE id = '$id_fallo'";
	}else{
		if($bd=="JCI" OR $bd=="jci" OR $bd=="JC" OR $bd=="jc"){
		//$queryFallo = "SELECT * FROM jci_fallos WHERE id = $id";				
		$queryModifica = "UPDATE jc_fallos SET fecha = '$fecha', expediente = '$expediente', actor = '$actor', demandado = '$demandado', objeto = '$objeto', magistrados = '$magistrados', instancia = '$instancia', sala = '$sala', circunscripcion = '$circunscripcion', tipo = '$tipo', libro = '$libro', fojas = '$fojas' WHERE id = '$id_fallo'";
		}
	}
}
//echo $queryModifica;

$resultModifica = $db->Execute($queryModifica) or die("Error in query: $query. " . $db->ErrorMsg()); 

if($resultModifica == false){
	$mensaje = "Error al Modificar"; 
	//$id = 0;
}
else{$mensaje = "";//$queryModifica;	
}

echo $mensaje;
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