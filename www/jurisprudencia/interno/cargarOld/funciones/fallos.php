<?php session_start(); ?>
<?php 
include("../../adodb/adodb.inc.php"); 
include("../../../Connections/conex.php");
include("php_basicas.php"); 
$db = NewADOConnection("mysql"); 
$db-> Connect("$hostname", "$username", "$password", "$database") or die ("No es posible conectar!"); 
?>

<?php
if($_GET[funcion]=="busFallo"){
	$id = $_GET[id];
	//if($id==""){$id=$_GET[hId];}
	$bd = $_GET[bd];
	//if($bd==""){$bd=$_GET[hBd];}
	$bd = strtoupper($bd);	
	
	switch($bd){
		case "SC":$tabla= "sc";break;
		case "CC":$tabla= "cc";break;
		case "JC":$tabla= "jc";break;
	}
	
	$ADODB_FETCH_MODE = ADODB_FETCH_ASSOC;
	$queFal = "SELECT * FROM ".$tabla."_fallos WHERE id = $id";
	$resFal = $db->Execute($queFal);
	if($resFal==true){
		$id = $resFal->fields['id'];
		$fallo = $resFal->fields['fallo'];
		$fecha = $resFal->fields['fecha'];
		$expediente = $resFal->fields['expediente'];
		$actor = $resFal->fields['actor'];
		$demandado = $resFal->fields['demandado'];
		$objeto = $resFal->fields['objeto'];
		$magistrados = $resFal->fields['magistrados'];
		$tribunal = $resFal->fields['tribunal'];
		$tipo = $resFal->fields['tipo'];
		$libro = $resFal->fields['libro'];
		$fojas = $resFal->fields['fojas'];
		echo $id."@".$fallo."@".$fecha."@".$expediente."@".$actor."@".$demandado."@".$objeto."@".$magistrados."@".$tribunal."@".$tipo."@".$libro."@".$fojas;

	}else{$mensaje="ERROR: No se ha podido leer la tabla fallos";}
	
}
?>

<?php
/*
foreach($_POST as $clave => $valor){	
	$_POST[$clave] = trim($valor);
	//echo $clave."=".$_POST[$clave];
}



//buscar en la tabla sumarios
if($bd=="SC"){
	$query = "SELECT * FROM sc_sumarios WHERE sc_sumarios.fallo LIKE '".$fallo."'";			
}else{
	if($bd=="CCI" OR $bd=="LAB" OR $bd=="CCR" OR $bd=="TPM" OR $bd=="JCO"){
		$query = "SELECT * FROM cc_sumarios WHERE cc_sumarios.fallo LIKE '".$fallo."'";		
	}else{
		if($bd=="JCI" OR $bd=="JC"){
			$query = "SELECT * FROM jc_sumarios WHERE jc_sumarios.fallo LIKE '".$fallo."'";			
		}else{
			//mensaje de error
		}
	}
}

$result = $db->Execute($query) or die("Error in query: $query. " . $db->ErrorMsg()); 

$totalSumario = $result->RecordCount();
//echo $query;
//echo $totalSumario;

if($result->RecordCount()!=0){
	// Iterar a través de resultset
	while (!$result->EOF){  	
		$materia = trim($result->fields['materia']);
			if($materia!=""){$materia = "<label>Materia:</label>".$materia;}
		$thesauro = strtoupper(trim($result->fields['thesauro']));
			if($thesauro!=""){$thesauro="<br><label>Voces:</label><br>".$thesauro;}
		$voces = strtoupper(trim($result->fields['voces']));
			if($voces!=""){$voces = " - ".$voces;}
		$texto = trim($result->fields['texto']);
			if($texto!=""){$texto="<br><label>Texto:</label><br>".$texto;}
		$sumario = "<p class='sumario'>Sumario: ".$result->fields['sumario']."</p>"; 	 
			//if($sumario!=""){$sumario="<br>".$sumario;}
		$linea = "<hr><br>";				
			//buscar posibles referencias normativas en la tabla referencias
			$esSumario = $result->fields['sumario']; 
			if($bd=="SC"){$queryReferencia = "SELECT * FROM sc_referencias WHERE sc_referencias.sumario LIKE '".$esSumario."'";}
			else{
				if($bd=="CCI" OR $bd=="LAB" OR $bd=="CCR" OR $bd=="TPM" OR $bd=="JCO"){$queryReferencia = "SELECT * FROM cc_referencias WHERE cc_referencias.sumario LIKE '".$esSumario."'";}
				else{
					if($bd=="JCI" OR $bd=="JC"){$queryReferencia = "SELECT * FROM jc_referencias WHERE jc_referencias.sumario LIKE '".$esSumario."'";}
					else{			//
					}
				}
			}
			//echo $queryReferencia;
			$resultReferencia = $db->Execute($queryReferencia) or die("Error in query: $query. " . $db->ErrorMsg());			
			if($resultReferencia->RecordCount()!=0){				
				while(!$resultReferencia->EOF){  	
					$descripcion = normalHtml($resultReferencia->fields['descripcion']);
					$numero = $resultReferencia->fields['numero'];
						if($numero!=""){$numero = " ".$numero;}					
					$articulo = $resultReferencia->fields['articulo'];
						if($articulo!=""){$articulo=" - art.: ".$articulo;}
					$aa = $resultReferencia->fields['ano'];
						if($aa!="" AND $aa!="0000"){$aa=" - año: ".$aa;}
						else{$aa="";}
					$inciso = $resultReferencia->fields['inciso'];
						if($inciso!=""){$inciso=" - inc.: ".$inciso;}
					//$provincia = $resultReferencia->fields['provincia'];
					$resultReferencia->MoveNext();  //siguiente referencia para el mismo sumario
					$ref = $ref."<li>".$descripcion.$numero.$articulo.$aa.$inciso."</li>";
				}//end while(!$resultReferencia->EOF)			
				$ref="<label>Normativa</label><ul>".$ref."</ul>";	
			}else{$ref="";}
			$sum = $sum."<div id='todo'><p>".$materia.$thesauro.$voces.$texto."</p>".$ref.$sumario.$linea."</div>";			
		$result->MoveNext();  //siguiente sumario para el mismo fallo
	}//end while(!$result->EOF)
}else{$sum=0;}
echo $totalSumario."@".normalHtml($sum);
$db->Close();
*/
?>