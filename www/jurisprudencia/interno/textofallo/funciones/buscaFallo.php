<?php
include("../../adodb/adodb.inc.php"); 
include("../../conex.php");
include("php_basicas.php"); 
$db = NewADOConnection("mysql"); 
$db-> Connect("$hostname", "$username", "$password", "$database") or die ("No es posible conectar!"); 
?>
<?php
//echo "hola";
foreach($_POST as $clave => $valor){	
	$_POST[$clave] = trim($valor);
	//echo $clave."=".$_POST[$clave]."\n";
	
}
if($tabla=="sc"){
	$queryFallo = "SELECT * FROM ".$tabla."_fallos WHERE fecha = '".$fecha."' AND expediente LIKE '".$numero."'";
}else{
	$queryFallo = "SELECT * FROM ".$tabla."_fallos WHERE fecha = '".$fecha."' AND
             	   expediente LIKE '".$numero."' AND
				   instancia LIKE '".$instancia."' AND
				   circunscripcion LIKE '".$circunscripcion."'";
}	
//echo $queryFallo;
$ADODB_FETCH_MODE = ADODB_FETCH_ASSOC;
$resultFallo = $db->Execute($queryFallo) or die("Error in query: $query. " . $db->ErrorMsg()); 
$totalFallo = $resultFallo->RecordCount();
//echo $totalFallo;
if($totalFallo==1){
	$expediente = trim($resultFallo->fields['expediente']);
	$resultado.= "<label>".$expediente;
	$actor= trim($resultFallo->fields['actor']);
	$resultado.= "&nbsp;&nbsp;-&nbsp;&nbsp;".$actor;
	$demandado= trim($resultFallo->fields['demandado']);
	if($demandado!=""){$resultado.= "&nbsp;".$demandado;}
	$objeto= trim($resultFallo->fields['objeto']);
	if($objeto!=""){$resultado.= "&nbsp;".$objeto."</label><br>";}
	$fecha= trim($resultFallo->fields['fecha']);
	$resultado.= "<label>Fecha:&nbsp;</label>".$fecha."&nbsp;&nbsp;&nbsp;";
	$libro= trim($resultFallo->fields['libro']);
	$resultado.= "<label>Ubicación:&nbsp;</label>L".$libro;
	$fojas= trim($resultFallo->fields['fojas']);
	$resultado.= "-".$fojas."<br>";		
	$magistrados= trim($resultFallo->fields['magistrados']);
	$resultado.= "<label>Magistrados:</label> ".$magistrados;
	$disidentes= trim($resultFallo->fields['disidentes']);
	$resultado.= "&nbsp;".$disidentes."<br>";
//	$instancia= trim($resultFallo->fields['instancia']);
//	$resultado.= "Instancia: ".$instancia."<br>";
//	$sala= trim($resultFallo->fields['sala']);
//	$resultado.= "Sala: ".$sala."<br>";
//	$circunscripcion= trim($resultFallo->fields['circunscripcion']);
//	$resultado.= "Circunscripcion: ".$circunscripcion."<br>";	
	$fallo= trim($resultFallo->fields['fallo']);
	$resultado.= "<label>Fallo:&nbsp;</label>".$fallo."&nbsp;&nbsp;&nbsp;&nbsp;";
	$id= trim($resultFallo->fields['id']);
	$resultado.= "<label>Id.:&nbsp;</label>".$id."<br>";
	$existefallo= trim($resultFallo->fields['existefallo']);
	if($existefallo == "s" OR $existefallo == "v" OR $existefallo == "m"){	
		//$resultado.= "<br><label>Fallo Completo:</label><br><hr>";
		$f_completo= trim($resultFallo->fields['f_completo']);
		$esTexto.= strip_tags($f_completo, '<p>')."<br>";		
	}else{
		$esTexto="";	
	}	
}else{
	if($totalFallo==0){
		$resultado = "";
		$esTexto = "";
	}else{
		$resultado = "2";
		$esTexto = "";
	}	
}
echo $resultado."@".$esTexto."@".$id."@".$existefallo;
$db->Close(); 


?>