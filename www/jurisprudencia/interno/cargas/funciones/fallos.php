<?php // include("../../adodb/adodb.inc.php"); //casa?>
<?php // include('conex.php'); //casa?>
<?php  include('basicas.php'); ?>
<?php
include("../../adodb/adodb.inc.php"); //trabajo
include('../../../../Connections/conex.php');//trabajo

$db = NewADOConnection("mysql"); 
$db-> Connect("$hostname", "$username", "$password", "$database") or die ("No es posible conectar!"); 
?>
<?php //header("Content-Type: text/html; charset=iso-8859-1"); ?>
<?php

foreach($_POST AS $clave => $valor) {
	${$clave} = $valor;
	//echo $clave." = ".$valor."\n";
}
?>
<?php

if($funcion == "grabaFallo"){
	//Consultar el nº de fallo que corresponde
	$queryMaximo = "SELECT * FROM ".$tabla."_fallos WHERE id =(SELECT MAX(id) FROM ".$tabla."_fallos)";
	$resultMaximo = $db->Execute($queryMaximo) or die("Error in query: $queryMaximo. " . $db->ErrorMsg()); 	
	$fallo = $resultMaximo->fields['fallo'];	
	$fallo = $fallo + 1;
	//armar el query para insertar
	$alta=date('Ymd');
	$fecha=convertirFecha($fecha);
	$queryFallo = "INSERT INTO ".$tabla."_fallos (fallo, fecha, expediente, actor, demandado, objeto, magistrados, instancia, sala, circunscripcion, tipo, libro, fojas, alta) ";
	$queryFallo = $queryFallo."VALUES ('$fallo', '$fecha', '$expediente', '$actor', '$demandado', '$objeto', '$magistrados', '$instancia', '$sala', '$circunscripcion', '$tipo', '$libro', '$fojas', '$alta')";
	//echo $queryMaximo."\n".$queryFallo;
	$resultFallo = $db->Execute($queryFallo) or die("Error in query: $queryFallo. " . $db->ErrorMsg());
	//armar query para la consulta del nuevo fallo
	$query = "SELECT * FROM ".$tabla."_fallos WHERE fallo = ".$fallo;
	if($resultFallo){echo $query;}
	else{echo 0;}
}

?>
<?php
if($_GET[funcion]=="estaFallo"){
//tabla=cc&sala=0&instancia=CC2&circunscripcion=1&fecha=22/09/2008&expediente=65
	$tabla=$_GET[tabla];
	//echo $tabla."\n";
	$sala=$_GET[sala];
	//echo $sala."\n";
	$instancia=$_GET[instancia];
	//echo $instancia."\n";
	$circunscripcion=$_GET[circunscripcion];
	//echo $circunscripcion."\n";
	$juzgado= utf8_encode($_GET[juzgado]);
	//echo $juzgado."\n";
	$fecha=$_GET[fecha];
	//echo $fecha."\n";
	$expediente=$_GET[expediente];
	//echo $expediente."\n";
	$fecha = convertirFecha($fecha);
	//echo $fecha."\n";
		
	switch($tabla){
		case "sc":
			$query = "SELECT * FROM sc_fallos WHERE fecha = '".$fecha."' AND expediente LIKE '".$expediente."'";
			break;
		case "cc":
			$query = "SELECT * FROM cc_fallos WHERE fecha = '".$fecha."' AND expediente LIKE '".$expediente."' AND instancia LIKE '".$instancia."' AND circunscripcion LIKE '".$circunscripcion."'";
			break;
		case "jc":
			$query = "SELECT * FROM jc_fallos WHERE fecha = '".$fecha."' AND expediente LIKE '".$expediente."' AND instancia LIKE '".$instancia."' AND circunscripcion LIKE '".$circunscripcion."'";
			break;
	}
	
	//echo $query."\n";
	
	$result = $db->Execute($query);
	
	if($result){
		$cant = $result->RecordCount();
		echo $cant."@".$query."@";
	}else{echo "error";}
}
?>
<?php
if($_GET[funcion]=="buscarFallo"){
//tabla=cc&sala=0&instancia=CC2&circunscripcion=1&fecha=22/09/2008&expediente=65
	$query = $_GET[query];
	$query =  str_replace("\\","",$query);
	
	$result = $db->Execute($query);
	if($result==true){
		$cant = $result->RecordCount();
		if($cant==1){
			$id=$result->fields['id'];
			$fallo=$result->fields['fallo'];
			$fecha=$result->fields['fecha'];
			$fecha = date('d/m/Y', strtotime($fecha));
			$expediente=$result->fields['expediente'];
			$actor=$result->fields['actor'];
			$demandado=$result->fields['demandado'];
			$objeto=$result->fields['objeto'];
			$magistrados=$result->fields['magistrados'];
			
			$instancia=$result->fields['instancia'];
			//echo $instancia;
			$sala=$result->fields['sala'];
			$circunscripcion=$result->fields['circunscripcion'];
			if($instancia=="SC"){
				$tribunal="Suprema Corte de Justicia";
				if($sala=="1"){$tribunal.= " - Sala Uno";}
				if($sala=="2"){$tribunal.= " - Sala Dos";}
			}else{
				//consultar que tribunal es
				$queTri = "SELECT * FROM tribunales WHERE breve LIKE '".$instancia."' AND circunscripcion LIKE '".$circunscripcion."'";
				//echo $queTri;
				
				$resTri = $db->Execute($queTri);
				$cant = $resTri->RecordCount();
				//echo $cant;
				if($cant==1){
					$tribunal = utf8_encode($resTri->fields['juzgado']);
					switch($circunscripcion){
						case "1": $circ="Primera Circunscripci&oacute;n Judicial"; break;
						case "2": $circ="Segunda Circunscripci&oacute;n Judicial"; break;
						case "3": $circ="Tercera Circunscripci&oacute;n Judicial"; break;
						case "4": $circ="Cuarta Circunscripci&oacute;n Judicial"; break;
					}
					$tribunal .= " - ".$circ; 
				}else{$tribunal="ERROR AL LEER TABLA TRIBUNALES";}				
			}
			
			$tipo=$result->fields['tipo'];
				switch($tipo){
					case "A":$t="Auto"; break;
					case "S":$t="Sentencia"; break;
					case "P":$t="Plenario"; break;
					case "CP":$t="Corte en Pleno"; break;
					default: $t="Desconocido"; break;
				}
			
			$libro=$result->fields['libro'];
			$fojas=$result->fields['fojas'];
			
			$existefallo=$result->fields['existefallo'];
			$f_completo=$result->fields['f_completo'];
			//echo $f_completo;
			$mensaje="";
				switch($existefallo){
					case "s":
						$fcompleto = strip_tags($f_completo, "<p>");
					break;
					case "m":
						$fcompleto = strip_tags($f_completo, "<p>");
						$mensaje = "CAUSA CON MENORES - El fallo se encuentra oculto.";
					break;
					case "v":
						$fcompleto = strip_tags($f_completo, "<p>");
						$mensaje = "CAUSA PENAL - El fallo se encuentra oculto.";
					break;
					default:
						$fcompleto = "";
						$mensaje = "";
					break;				
				}
			
			echo $id."@".$fallo."@".$fecha."@".$expediente."@".$actor."@".$demandado."@".$objeto."@".$magistrados."@".$tribunal."@".$t."@".$libro."@".$fojas."@".$existefallo."@".utf8_encode($fcompleto)."@".$mensaje."@";	
		}
		echo "0@0";
	}	
	echo "00@0";
}
?>

