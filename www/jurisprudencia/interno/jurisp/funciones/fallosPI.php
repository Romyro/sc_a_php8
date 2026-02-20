<?php
//FALLOS PRIMERA INSTANCIA

include("../../adodb/adodb.inc.php"); 
include('../../../../Connections/conex.php');
header("Cache-Control: no-store, no-cache, must-revalidate"); 
$db = NewADOConnection("mysql"); 
$db-> Connect("$hostname", "$username", "$password", "$database") or die ("No es posible conectar!"); 
?>
<?php

foreach($_POST AS $clave => $valor) {
	//${$clave} = $valor;
	${$clave} = utf8_decode($valor);
	//echo $clave." = ".$valor."\n";
}
?>
<?php
if($funcion=="buscaFal"){
	//fecha; numero; tribunal=$breve."@@".$circunscripcion."@@".$id;
	$fe = explode("/",$fecha);
	$fecha = $fe[2].$fe[1].$fe[0];
	$tri = explode("@@",$tribunal);
	$instancia = $tri[0];
	$circunscripcion = $tri[1];
	$id_tribunal = $tri[2];
	$query = "SELECT id_fallo FROM jc_fallos WHERE ";
	$query.= "numero LIKE '".$numero."' ";
	$query.= "AND fecha = '".$fecha."' ";
	$query.= "AND instancia LIKE '".$instancia."' ";
	$query.= "AND circunscripcion LIKE '".$circunscripcion."' "; //echo $query; exit;
	$result = $db->Execute($query) or die("Error:  $query. " . $db->ErrorMsg());
	$cant = $result->RecordCount();
	$id_fallo = $result->fields['id_fallo'];
	echo utf8_encode($cant."@@".$id_fallo);	
}

if($funcion=="grabaFal"){
	//fecha;tribunal;numero;caratula;juez;tipo;materia;voces;web;
	$fe = explode("/",$fecha);
	$fecha = $fe[2].$fe[1].$fe[0];
	$tri = explode("@@",$tribunal);
	$instancia = $tri[0];
	$circunscripcion = $tri[1];
	$id_tribunal = $tri[2];
	$alta = date('YmdHis');
	$query = "INSERT INTO jc_fallos (fecha, numero, caratula, ";
	$query.= "juez, instancia, circunscripcion, tipo, ";
	$query.= "materia, voces, web, alta) ";
	$query.= "VALUES ('$fecha', '$numero', '$caratula', ";
	$query.= "'$juez', '$instancia', '$circunscripcion', '$tipo', ";
	$query.= "'$materia', '$voces', '$web', '$alta')";
	//echo $query; exit;
	$result = $db->Execute($query) or die("ERROR en: $query." . $db->ErrorMsg());
	$afectados = $db->Affected_Rows(); //(devuelve el total de filas afectadas por un insert o un delete) 
	if($afectados==1){
		//consulto el id del nuevo fallo grabado,
		$query = "SELECT id_fallo FROM jc_fallos ";
		$query.= "WHERE id_fallo = (SELECT MAX(id_fallo) FROM jc_fallos)";
		$result = $db->Execute($query) or die("ERROR en: $query." . $db->ErrorMsg());
		$id_fallo = $result->fields['id_fallo'];	
	}else{$id_fallo="";}
	echo utf8_encode($afectados."@@".$id_fallo);	
}

if($funcion=="verFal"){
	//id_fallo;
	$query = "SELECT * FROM jc_fallos WHERE ";
	$query.= "id_fallo = $id_fallo";
	//echo $query;exit;
	$result = $db->Execute($query) or die("Error:  $query. " . $db->ErrorMsg());
	$cant = $result->RecordCount();
	if($cant > 0){
		$id = $result->fields['id_fallo'];
		$fecha = $result->fields['fecha'];
		$numero = $result->fields['numero'];
		$caratula = $result->fields['caratula'];
		$juez = $result->fields['juez'];
		$instancia = $result->fields['instancia'];
		$circunscripcion = $result->fields['circunscripcion'];
		$materia = $result->fields['materia'];
		$voces = $result->fields['voces'];
		$tipo = $result->fields['tipo'];
		$web = $result->fields['web'];
		
		//CONSULTAR NOMBRE DEL JUZGADO
			$sql = "SELECT * FROM tribunales WHERE ";
			$sql.= "breve LIKE '".$instancia."' ";
			$sql.= "AND circunscripcion LIKE '".$circunscripcion."'";
			$res = $db->Execute($sql) or die("Error:  $sql. " . $db->ErrorMsg());
			if($res->RecordCount()==1){
				$juzgado = $res->fields['juzgado'];
				$circ = $res->fields['circ'];
			}else{
				$breve = "";
				$circ = "";
			}
			
			$resultado = armaFallo($id,$fecha,$numero,$caratula,$juez,$juzgado,$circ,$materia,$voces,$tipo,$web);		
	}else{$resultado="";}
	echo utf8_encode($resultado);
}


if($funcion=="editaFal"){
	//id_fallo;
	$query = "SELECT * FROM jc_fallos WHERE ";
	$query.= "id_fallo = $id_fallo";
	//echo $query;exit;
	$result = $db->Execute($query) or die("Error:  $query. " . $db->ErrorMsg());
	$cant = $result->RecordCount();
	if($cant > 0){
		$id = $result->fields['id_fallo'];
		$fecha = $result->fields['fecha'];
		$numero = $result->fields['numero'];
		$caratula = $result->fields['caratula'];
		$juez = $result->fields['juez'];
		$instancia = $result->fields['instancia']; //echo $instancia; exit;
		$circunscripcion = $result->fields['circunscripcion'];
		$materia = $result->fields['materia'];
		$voces = $result->fields['voces'];
		$tipo = $result->fields['tipo'];
		$web = $result->fields['web'];
				
		$resultado = $id."@@".date('d/m/Y', strtotime($fecha))."@@".$numero."@@";
		$resultado.= $caratula."@@".$juez."@@".$instancia."@@".$circunscripcion."@@".$materia."@@";
		$resultado.= $voces."@@".$tipo."@@".$web;
		
	}else{$resultado="";}
	echo utf8_encode($resultado);
}

function armaFallo($id,$fecha,$numero,$caratula,$juez,$juzgado,$circ,$materia,$voces,$tipo,$web){
	$fecha = date('d/m/Y', strtotime($fecha));
	$expte = "<span class='expte'>".$numero." - ".$caratula."</span>";
	switch($tipo){
		case "A": $ti = "Auto"; break;
		case "S": $ti = "Sentencia"; break;		
	}
	$link = '<a href="'.$web.'" target="_blank">Ver Fallo</a>';
	
	$resulta = '<div id="link">'.$materia.'</div><br>';
	$resulta.= '<p class="voces">'.$voces.'</p><br>';
	$resulta.= '<p>';
	$resulta.= $expte."<br>";
	$resulta.= '<span class="eti">Fecha: </span><span class="dato">'.$fecha;
	$resulta.= '&nbsp;&nbsp;-&nbsp;&nbsp;'.$ti."</span><br>";
	$resulta.= '<span class="eti">Juez: </span><span class="dato">'.$juez."</span><br>";	
	$resulta.= '<span class="eti">Tribunal:&nbsp;&nbsp;</span><span class="dato">'.$juzgado." - ".$circ.'</span><br>';	
	$resulta.= '</p>';
	$resulta.= '<div id="link">'.$link.'</div>';
	return $resulta;
}

if($funcion=="buscaFallos"){
	$query = "SELECT * FROM jc_fallos WHERE ";
	if($fecha!=""){
		$fe = explode("/",$fecha);		
		$fecha = $fe[2].$fe[1].$fe[0];
		$query.= "fecha = '".$fecha."'";
	}
	if($numero!=""){
		$query.= "numero LIKE '".$numero."'";
	}
	$ADODB_FETCH_MODE = ADODB_FETCH_ASSOC;
	//echo $query;exit;
	$result = $db->Execute($query) or die("Error:  $query. " . $db->ErrorMsg());
	$cant = $result->RecordCount();
	if($cant > 0){
		while (!$result->EOF){
			$id = $result->fields['id_fallo'];
			$fecha = $result->fields['fecha'];
			$numero = $result->fields['numero'];
			$caratula = $result->fields['caratula'];
			$juez = $result->fields['juez'];
			$instancia = $result->fields['instancia'];
			$circunscripcion = $result->fields['circunscripcion'];
			$materia = $result->fields['materia'];
			$voces = $result->fields['voces'];
			$tipo = $result->fields['tipo'];
			$web = $result->fields['web'];
			
			//CONSULTAR NOMBRE DEL JUZGADO
			$sql = "SELECT * FROM tribunales WHERE ";
			$sql.= "breve LIKE '".$instancia."' ";
			$sql.= "AND circunscripcion LIKE '".$circunscripcion."'"; //echo $sql; exit;
			$res = $db->Execute($sql) or die("Error:  $sql. " . $db->ErrorMsg());
			if($res->RecordCount()==1){
				$juzgado = $res->fields['juzgado'];
				$circ = $res->fields['circ'];
			}else{
				$breve = "";
				$circ = "";
			}
			
			$resultado = armaFallo($id,$fecha,$numero,$caratula,$juez,$juzgado,$circ,$materia,$voces,$tipo,$web);
			$editar = '<a href="falloEdita.php?id_fallo='.$id.'">Editar</a>';
			$mostrar.= "<hr><br>".$editar.$resultado."<br>";
			$result->MoveNext();
		}//while
	}//($result->RecordCount()==0)
	echo utf8_encode($cant."@@".$mostrar);
}


if($funcion=="valeModiFal"){
	//fecha; numero; id_fallo; tribunal=$breve."@@".$circunscripcion."@@".$id;
	$fe = explode("/",$fecha);
	$fecha = $fe[2].$fe[1].$fe[0];
	$tri = explode("@@",$tribunal);
	$instancia = $tri[0];
	$circunscripcion = $tri[1];
	$id_tribunal = $tri[2];
	$query = "SELECT * FROM jc_fallos WHERE ";
	$query.= "numero LIKE '".$numero."' ";
	$query.= "AND instancia LIKE '".$instancia."' ";
	$query.= "AND circunscripcion LIKE '".$circunscripcion."' ";
	$query.= "AND id_fallo NOT LIKE '".$id_fallo."' ";//echo $query;exit;
	$result = $db->Execute($query) or die("Error:  $query. " . $db->ErrorMsg());
	$cant = $result->RecordCount();
	echo utf8_encode($cant);
	//si cant = 0 no hay ninguna coincidencia, puedo modificar tranquilamente
	//si cant > 0 debo avisar que ya existe el fallo; entonces debería borrar este y modificar aquel
}
if($funcion=="modificaFal"){
	//id_fallo;fecha;tribunal;numero;caratula;juez;tipo;materia;voces;web;
	$fe = explode("/",$fecha);
	$fecha = $fe[2].$fe[1].$fe[0];
	$tri = explode("@@",$tribunal);
	$instancia = $tri[0];
	$circunscripcion = $tri[1];
	$id_tribunal = $tri[2];
	$alta = date('YmdHis');
	$query = "UPDATE jc_fallos SET fecha = '$fecha', ";
	$query.= "numero = '$numero', ";
	$query.= "caratula = '$caratula', ";
	$query.= "juez = '$juez', ";
	$query.= "instancia = '$instancia', ";
	$query.= "circunscripcion = '$circunscripcion', ";
	$query.= "tipo = '$tipo', ";
	$query.= "materia = '$materia', ";
	$query.= "voces = '$voces', ";
	$query.= "web = '$web', ";
	$query.= "alta = '$alta' ";		  
	$query.="WHERE id_fallo = '$id_fallo'";
	//echo $query; exit;
	$result = $db->Execute($query) or die("Error en consulta: $query. " . $db->ErrorMsg());	
	$afectados = $db->Affected_Rows(); //(devuelve el total de filas afectadas por un insert o un delete) 
	echo utf8_encode($afectados."@@".$id_fallo);
}

if($funcion=="eliminaFal"){
	//echo $id_fallo; 
	$query = "DELETE FROM jc_fallos WHERE id_fallo = '".$id_fallo."'";
	//echo $query; exit;
	$result = $db->Execute($query) or die("ERROR en: $query." . $db->ErrorMsg());
	$registros = $db->Affected_Rows(); //(filas afectadas por un insert o un delete ) 
	echo $registros;
}

?>
