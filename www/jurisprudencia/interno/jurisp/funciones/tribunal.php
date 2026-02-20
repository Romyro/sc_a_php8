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
} //exit;
?>
<?php

if($funcion=="eligeInst"){
	//sTribunal
	$tr = explode("@@",$sTribunal);		
	$breve = $tr[0];
	$circunscripcion = $tr[1];
	$ta = $tr[2];
	$query = "SELECT tipo_trib, nomtipo FROM tribunales WHERE breve LIKE '".$breve."' ";
	$query.= "AND circunscripcion LIKE '".$circunscripcion."' "; 
	$query.= "AND tipo_trib NOT LIKE 'CCI' ";
	// echo $query; exit;
	$result = $db->Execute($query) or die("Error:  $query. " . $db->ErrorMsg());
	$cantidad = $result->RecordCount();
	if($cantidad > 0){
		$tipo_trib = $result->fields['tipo_trib'];
		$nomtipo = $result->fields['nomtipo'];	
	}else{$tipo_trib=""; $nomtipo = "";}
	echo utf8_encode($tipo_trib."@@".$nomtipo);
}


if($funcion=="instancias"){
	$ADODB_FETCH_MODE = ADODB_FETCH_ASSOC;
	$query = "SELECT DISTINCT tipo_trib, nomtipo ";
	$query.= "FROM tribunales "; 
	$query.= "WHERE tipo_trib NOT LIKE 'JCI' ";
	$query.= "AND tipo_trib NOT LIKE 'JPA' ";
	$query.= "AND tipo_trib NOT LIKE 'JQU' ";
	$query.= "AND tipo_trib NOT LIKE 'JFA' ";
	$query.= "AND tipo_trib NOT LIKE 'PRO' ";
	$query.= "AND tipo_trib NOT LIKE 'JQU' ";
	$query.= "AND tipo_trib NOT LIKE 'JTR' ";
	//$query.= "AND tipo_trib NOT LIKE 'CCI' ";
	$query.= "ORDER BY nomtipo DESC ";
	//echo $query; exit;
	$result = $db->Execute($query) or die("Error:  $query. " . $db->ErrorMsg());
	$cantidad = $result->RecordCount();
	if($cantidad > 0){
		$opcion="";
		while (!$result->EOF){
			$tipo = $result->fields['tipo_trib'];	
			$nombre = $result->fields['nomtipo'];
			$opcion.= '<option value="'.$tipo.'" >'. $nombre .'</option>';			
			$result->MoveNext();			
		}//while
	}//($result->RecordCount()==0)
	$inicio = '<select name="sInstancia" id="sInstancia" onchange="cbiaInstancia()">';
	$cuerpo = "<option value='0'>Seleccionar...</option>".$opcion;	
	$fin = '</select>';	
	echo $inicio.$cuerpo.$fin;
}

if($funcion=="tribunal"){
	$ADODB_FETCH_MODE = ADODB_FETCH_ASSOC;
	$query = "SELECT * FROM tribunales WHERE tipo_trib LIKE '".$instancia."' ORDER BY orden";
	//echo $query; exit;
	$result = $db->Execute($query) or die("Error:  $query. " . $db->ErrorMsg());
	$cantidad = $result->RecordCount();
	if($cantidad > 0){
		$opc="";
		while (!$result->EOF){
			$id_tribunal = $result->fields['id_tribunal'];	
			$juzgado = $result->fields['juzgado'];
			$circunscripcion = $result->fields['circunscripcion'];
			$circ = $result->fields['circ'];
			$breve = $result->fields['breve'];
			$bd = $result->fields['bd'];
			$opcion = opciones($id_tribunal,$juzgado,$circunscripcion,$circ,$breve,$bd);
			$opc.= $opcion;
			$result->MoveNext();			
		}//while
	}//($result->RecordCount()==0)
	$inicio = '<select name="sTribunal" id="sTribunal" onchange="cbiaTribunal()" >';
	$cuerpo = "<option value='0'>Seleccionar</option>".$opc;	
	$fin = '</select>';	
	echo $inicio.$cuerpo.$fin;
}

function opciones($id_tribunal,$juzgado,$circunscripcion,$circ,$breve,$bd){
	$dato = $breve."@@".$circunscripcion."@@".$bd;//."@".$id_tribunal;
	$inicio = '<option value="'.$dato.'">';
	$tribunal = $juzgado." - ".$circ;
	$cierre = '</option>';
	$opcion = $inicio.$tribunal.$cierre;
	return $opcion;
}

if($funcion=="seleccionaTri"){	
	$tr = explode("@",$tri);		
	$instancia = $tr[0];
	$circunscripcion = $tr[1];
	$query = "SELECT * FROM tribunales WHERE breve LIKE '".$instancia."' ";
	$query.= "AND circunscripcion LIKE '".$circunscripcion."'"; //echo $query; exit;
	$result = $db->Execute($query) or die("Error:  $query. " . $db->ErrorMsg());
	$cantidad = $result->RecordCount();
	if($cantidad == 1){
		$id_tribunal = $result->fields['id_tribunal'];	
		$juzgado = $result->fields['juzgado'];
		$sala = $result->fields['sala'];
		$circunscripcion = $result->fields['circunscripcion'];
		$circ = $result->fields['circ'];
		$breve = $result->fields['breve'];
		$bd = $result->fields['bd'];
		$tribunal = $juzgado." - ".$circ;
	}else{$tribunal="";}
	echo utf8_encode($tribunal."@".$breve."@".$sala."@".$circunscripcion);
}

if($funcion=="esTribunal"){
	//sTribunal
	$tri = explode("@@",$sTribunal);
	$instancia = $tri[0];
	$circunscripcion = $tri[1];
	$ta = $tri[2];
	$query = "SELECT * FROM tribunales WHERE breve LIKE '".$instancia."' ";
	$query.= "AND circunscripcion LIKE '".$circunscripcion."'";//echo $query; exit;	
	$result = $db->Execute($query) or die("Error:  $query. " . $db->ErrorMsg());
	if($result->RecordCount()>0){
		$juzgado = $result->fields['juzgado'];
		$sala = $result->fields['sala'];
		$circunscripcion = $result->fields['circunscripcion'];
		$circ = $result->fields['circ'];
		$breve = $result->fields['breve'];
		$tipo_trib = $result->fields['tipo_trib'];
		$bd = $result->fields['bd'];
		//echo utf8_encode($juzgado."@@".$sala."@@".$circunscripcion."@@".$circ."@@".$breve."@@".$tipo_trib."@@".$bd);
		echo $juzgado."@@".$sala."@@".$circunscripcion."@@".$circ."@@".$breve."@@".$tipo_trib."@@".$bd;
	}else{echo "";}	
}

if($funcion=="buscaTri"){
	$ADODB_FETCH_MODE = ADODB_FETCH_ASSOC;
	$query = "SELECT * FROM tribunales WHERE tipo_trib LIKE '".$tipo."' ORDER BY orden";
 //echo $query; exit;
	$result = $db->Execute($query) or die("Error:  $query. " . $db->ErrorMsg());
	$cantidad = $result->RecordCount();
	if($cantidad > 0){
		while (!$result->EOF){
			$id_tribunal = $result->fields['id_tribunal'];	
			$juzgado = $result->fields['juzgado'];
			$circunscripcion = $result->fields['circunscripcion'];
			$circ = $result->fields['circ'];
			$breve = $result->fields['breve'];
			$bd = $result->fields['bd'];
			$opcion = opciones($id_tribunal,$juzgado,$circunscripcion,$circ,$breve,$bd);
			$opc.= $opcion;
			$result->MoveNext();			
		}//while
	}//($result->RecordCount()==0)
	$inicio = '<select name="sTribunal" id="sTribunal" onchange="esNombre()" style="width:86% ">';
	$cuerpo = "<option value='0'>Seleccionar</option>".$opc;	
	$fin = '</select>';	
	echo utf8_encode($inicio.$cuerpo.$fin);
}
/*
function opciones($id_tribunal,$juzgado,$circunscripcion,$circ,$breve,$bd){
	// <option value="JCI">Juzgados Civiles</option>
	$dato = $breve."@".$circunscripcion;//."@".$id_tribunal;
	$inicio = '<option value="'.$dato.'">';
	$tribunal = $juzgado." - ".$circ;
	$cierre = '</option>';
	$opcion = $inicio.$tribunal.$cierre;
	return $opcion;
}

if($funcion=="seleccionaTri"){	
	$tr = explode("@",$tri);		
	$instancia = $tr[0];
	$circunscripcion = $tr[1];
	//echo $instancia."<br>".$circunscripcion;
	$query = "SELECT * FROM tribunales WHERE breve LIKE '".$instancia."' ";
	$query.= "AND circunscripcion LIKE '".$circunscripcion."'"; echo $query; exit;
	$result = $db->Execute($query) or die("Error:  $query. " . $db->ErrorMsg());
	$cantidad = $result->RecordCount();
	if($cantidad == 1){
		$id_tribunal = $result->fields['id_tribunal'];	
		$juzgado = $result->fields['juzgado'];
		$circunscripcion = $result->fields['circunscripcion'];
		$circ = $result->fields['circ'];
		$breve = $result->fields['breve'];
		$bd = $result->fields['bd'];
		$tribunal = $juzgado." - ".$circ;
	}else{$tribunal="";}
	echo utf8_encode($tribunal);
}
*/
?>
