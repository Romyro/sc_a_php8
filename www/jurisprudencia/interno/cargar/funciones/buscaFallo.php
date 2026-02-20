<?php session_start(); ?>
<?php 
include("../../adodb/adodb.inc.php"); 
include("../../../../Connections/conex.php");
include("php_basicas.php"); 
$db = NewADOConnection("mysql"); 
$db-> Connect("$hostname", "$username", "$password", "$database") or die ("No es posible conectar!"); 
?>
<?php

if($_GET[funcion]=="busFallo"){
	$id = $_GET[id];
	if($id==""){$id=$_GET[hId];}
	$bd = $_GET[bd];
	if($bd==""){$bd=$_GET[hBd];}
	$bd = strtoupper($bd);	
	//$formato = $_GET[formato];
	switch($bd){
		case "SC": $aux = "SC"; break;
		case "CC": $aux = "CCI"; break;
		case "CCI": $aux = "CCI"; break;
		case "CCR": $aux = "CCI"; break;
		case "TPM": $aux = "CCI"; break;
		case "LAB": $aux = "CCI"; break;
		case "JCO": $aux = "CCI"; break;
		case "JC": $aux = "JC"; break;
		case "JCI": $aux = "JC"; break;
	}
	//echo "id: ".$id;
	
	$bd = $aux; 
	//echo "bd: ".$bd;
	if($bd=="SC"){$queryFallo = "SELECT * FROM sc_fallos WHERE id = $id";}
	else{
		if($bd=="CCI" OR $bd=="cc"){$queryFallo = "SELECT * FROM cc_fallos WHERE id = $id";
		//echo $queryFallo;
		}
		else{
			if($bd=="JC"){$queryFallo = "SELECT * FROM jc_fallos WHERE id = $id";}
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
		if($bd!="SC" AND $bd!="sc"){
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
		//echo "tipo: ".$tipo;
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
		
		$datos = $datos.$resultFallo->fields['instancia']."@";
		if($bd=="SC"){$datos = $datos.$resultFallo->fields['sala']."@";}
		else{$datos = $datos."0@";}
		$datos = $datos.$resultFallo->fields['circunscripcion']."@";
		$fallo = $datos.$resultFallo->fields['fallo'];
		$datos = $datos.$bd;
	}
	echo $datos;
	
	return;
}

?>
<?php
foreach($_POST as $clave => $valor){	
	$_POST[$clave] = trim($valor);
	//echo $clave."=".$_POST[$clave]."<br>";
}

$fecha = convertirFecha($fecha);

if($bd=="SC"){$queryFallo = "SELECT * FROM sc_fallos WHERE fecha = '".$fecha."' AND expediente LIKE '".$expediente."'";}
if($bd!="JCI"){}
if($bd!="SC" AND $bd!="JCI"){ //base de datos cc_fallos
	$ADODB_FETCH_MODE = ADODB_FETCH_ASSOC;
	//buscar que instancia y circunscripción corresponde a id_tribunal
	$queryTribunal = "SELECT * FROM tribunales WHERE id_tribunal = $id_tribunal";
	$resultTribunal = $db->Execute($queryTribunal) or die("Error in query: $query. " . $db->ErrorMsg()); 
	$instancia = $resultTribunal->fields['breve'];
	$circunscripcion = $resultTribunal->fields['circunscripcion'];
	$queryFallo = "SELECT * FROM cc_fallos WHERE fecha = '".$fecha."' AND expediente LIKE '".$expediente."' AND instancia LIKE '".$instancia."' AND circunscripcion LIKE '".$circunscripcion."'";		
	//echo $queryFallo;
}
if($bd=="JCI" OR $bd=="JC"){$queryFallo="SELECT * FROM jc_fallos WHERE fecha = '".$fecha."' AND expediente LIKE '".$expediente."' AND instancia LIKE '".$instancia."' AND circunscripcion LIKE '".$circunscripcion."'";}


$resultFallo = $db->Execute($queryFallo) or die("Error in query: $query. " . $db->ErrorMsg()); 
$id = $resultFallo->fields['id'];

if($resultFallo->RecordCount()==1){echo $id."@".$bd;}
else if($resultFallo->RecordCount()==0){echo '0';}
else{echo 'error';}

$db->Close();
//echo $instancia."  ".$circunscripcion;
?>