<?php session_start(); ?>
<?php 
include("../../adodb/adodb.inc.php"); 
include("../../../../Connections/conex.php");
include("php_basicas.php"); 
$db = NewADOConnection("mysql"); 
$db-> Connect("$hostname", "$username", "$password", "$database") or die ("No es posible conectar!"); 
?>
<?php
if($_GET[funcion]=="grabaSumario"){
	$materia=$_GET[materia];
	$thesauro=$_GET[voces];
	$texto=$_GET[texto];
	$voces = "";
	$bd=$_GET[bd];
	$id=$_GET[id];
	$fallo=$_GET[fallo];
	
	
	switch($bd){
		case "SC":$tabla = "sc";break;
		case "CC":$tabla= "cc";break;
		case "JC":$tabla= "jc";break;
	}

	$ADODB_FETCH_MODE = ADODB_FETCH_ASSOC;
	
	$query = "INSERT INTO ".$tabla."_sumarios (materia, thesauro, voces, texto, fallo) ";
	$query=$query."VALUES ('$materia', '$thesauro', '$voces', '$texto', '$fallo')";
	$result = $db->Execute($query);// or die("Error in query: $query. " . $db->ErrorMsg()); 
	if($result == false){
		$mensaje = "Error al Grabar en Tabla Sumario"; 
		$id = 0;
	}else{	
		//consultar sumario del último grabado
		$queSum="SELECT * FROM ".$tabla."_sumarios WHERE sumario =(SELECT MAX(sumario) FROM ".$tabla."_sumarios)";
		//echo $queSum;
		$reSum= $db->Execute($queSum);
		$sumario = $reSum->fields['sumario'];
		//echo $reSum;
		
		
		//grabar en tabla relaciones
		$queRel="INSERT INTO ".$tabla."_relaciones (fallo, sumario) VALUES ('$fallo', '$sumario')";
		//echo $queRel;
		
		$reRel= $db->Execute($queRel);
		if($reRel=="false"){
			$mensaje = "Error al Grabar en Tabla Relaciones"; 
		}else{
			//Consultar el campo relacionados de la tabla fallos
			$queFal = "SELECT * FROM ".$tabla."_fallos WHERE fallo LIKE '".$fallo."'";
			//echo $queFal."<br>";
			$resultado = $db->Execute($queFal);
			//echo $resFal;
			if($resultado=="false"){$mensaje = "Error al Consultar en Tabla Fallos";}
			else{
				//echo $resultado;
				$cantidad = $resultado->RecordCount();
				//echo $cantidad;
				//echo $resFal;
				$relacionado = $resultado->fields['relacionados'];
				//echo $resFal->fields['fallo'];
				//echo $relacionados;
				
				if($relacionados!=""){$relacionados = $relacionados."-".$sumario;}
				else{$relacionados = $sumario;}
				//grabar tabla fallo con la modificacion en relacionados
				$queGFa="UPDATE ".$tabla."_fallos SET relacionados = '$relacionados' WHERE id=".$id;
				$reGFa=$db->Execute($queGFa);
				if($reGFa=="false"){$mensaje = "Error al Grabar en Tabla Fallos";}
				else{echo "1@Grabación Exitosa";}				
			}			
		}		
	}	
}
?>
<?php
/*
echo $id."@".$mensaje; //devolver el id del nuevo registro y/o el mensaje de error
$db->Close();
return;
*/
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