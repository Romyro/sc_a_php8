<?php 
include("../../adodb/adodb.inc.php"); 
include('../../../../Connections/conex.php');?>
<?php
$db = NewADOConnection("mysql"); 
$db-> Connect("$hostname", "$username", "$password", "$database") or die ("No es posible conectar!"); 
?>
<?php
if($_GET[funcion]=="listaTrib"){
	$trib = $_GET[trib];	
	$ADODB_FETCH_MODE = ADODB_FETCH_ASSOC;
	
	if($trib!=""){
		if($trib!="sc"){
			$query = "SELECT * FROM tribunales WHERE tipo_trib LIKE '".$trib."' ORDER BY orden";
			$result = $db->Execute($query) or die("Error in query: $query. " . $db->ErrorMsg());
			//Armar Select
			$inicio = "<select name='sTribunal' id='sTribunal' class='texto' onchange='cbiaTribunal()' ><option value='0'>Seleccionar</option>";
			// Iterar a través de resultset	
			while (!$result->EOF){  
				//casa $tribunales = $tribunales."<option value='".$result->fields['id_tribunal']."'>".utf8_encode($result->fields['juzgado'])." - ".utf8_encode($result->fields['circ'])."</option>";
				$tribunales = $tribunales."<option value='".$result->fields['id_tribunal']."'>".$result->fields['juzgado']." - ".$result->fields['circ']."</option>";
				$result->MoveNext();			   
			}		
			$fin = "</select>";	
			$db->Close();	
			echo $inicio.$tribunales.$fin;
		}else{
			if($trib=="sc"){
				echo "Suprema Corte de Justicia";
			}
		}
	}else{echo "";}	
}
?>
<?php
if($_GET[funcion]=="todosTribunales"){
	//$trib = $_GET[trib];	
	$ADODB_FETCH_MODE = ADODB_FETCH_ASSOC;
	$query = "SELECT * FROM tribunales WHERE codigo IS NOT NULL ORDER BY orden";
	$result = $db->Execute($query) or die("Error in query: $query. " . $db->ErrorMsg());
	//Armar Select
	$inicio = "<select name='sTribunal' id='sTribunal' class='seleccion' onchange='cbiaTribunal()' ><option value='0'>Seleccionar</option>";
	// Iterar a través de resultset	
	while (!$result->EOF){  
		//casa $tribunales = $tribunales."<option value='".$result->fields['id_tribunal']."'>".utf8_encode($result->fields['juzgado'])." - ".utf8_encode($result->fields['circ'])."</option>";
		$tribunales = $tribunales."<option value='".$result->fields['id_tribunal']."'>".$result->fields['juzgado']." - ".$result->fields['circ']."</option>";
		$result->MoveNext();			   
	}		
	$fin = "</select>";	
	$db->Close();	
	echo $inicio.$tribunales.$fin;
}
?>
<?php
if($_GET[funcion]=="datoCompleto"){
	$id = $_GET[id];	
	$ADODB_FETCH_MODE = ADODB_FETCH_ASSOC;
	$query = "SELECT * FROM tribunales WHERE id_tribunal = ".$id;
	$result = $db->Execute($query) or die("Error in query: $query. " . $db->ErrorMsg());
	if($result->RecordCount()==1){
		$juzgado = utf8_encode($result->fields['juzgado']);
		$sala = $result->fields['sala'];
		$circunscripcion = $result->fields['circunscripcion'];
		$breve = $result->fields['breve'];
		$tipoTrib = $result->fields['tip_trib'];
		$tabla = $result->fields['bd'];
		echo $juzgado."@".$sala."@".$circunscripcion."@".$breve."@".$tipTrib."@".$tabla;
	}else{
		echo "";
	}
	$db->Close();	
}
?>