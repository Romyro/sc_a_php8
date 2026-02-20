<?php  error_reporting(E_ALL);
header('Content-Type: text/html; charset=UTF-8'); 
include("../../adodb/adodb.inc.php"); 
include('../../../../Connections/conex.php');
include("formato.php"); 
//header("Cache-Control: no-store, no-cache, must-revalidate"); 
$db = NewADOConnection("mysql"); 
$db-> Connect("$hostname", "$username", "$password", "$database") or die ("No es posible conectar!"); 
?>
<?php
foreach($_POST AS $clave => $valor) {	
	${$clave} =utf8_decode($valor);
	//echo $clave." = ".$valor."\n";
}//exit;
?>
<?php

if($funcion=="baja"){
	$sql = "DELETE FROM bol_doctrina WHERE id_doctrina = '".$id."'"; //echo $sql; exit;
	$result = $db->Execute($sql) or die("ERROR en consulta: $sql." . $db->ErrorMsg());
	$registros = $db->Affected_Rows(); 
	echo $registros;
}

if($funcion=="modifica"){//fecha,titulo,autor,editorial,enlace,texto,modifica
 	$fe = explode("/",$fecha);
	$modifica = date('YmdHis');
	$fecha = $fe[2].$fe[1].$fe[0];	
	$sql = "UPDATE bol_doctrina SET fecha = '$fecha',
									titulo = '$titulo',
									autor = '$autor',
									editorial = '$editorial',
									enlace = '$enlace',
	                                texto = '$texto',
									modifica = '$modifica' ";
	$sql.="WHERE id_doctrina = '$id'";	
	$result = $db->Execute($sql) or die("Error en consulta: $sql. " . $db->ErrorMsg());
	$registros = $db->Affected_Rows();
	if($registros>0){	
		$fila = armaDoctrina($id,$fecha,$titulo,$autor,$texto,$editorial,$enlace,$publicado,"mb");		
	}
	echo $registros."@@".utf8_encode($fila);
	//echo $registros."@@".$fila;
}

if($funcion=="alta"){//fecha,titulo,autor,editorial,enlace,texto,alta
	$fe = explode("/",$fecha);
	$alta = date('YmdHis');
	$fecha = $fe[2].$fe[1].$fe[0];	
	$query = "INSERT INTO bol_doctrina (fecha, titulo, autor, editorial, enlace, texto, alta) ";
	$query.= "VALUES ('$fecha', '$titulo', '$autor', '$editorial', '$enlace', '$texto', '$alta')";	
	$result = $db->Execute($query) or die("Error en consulta: $query. " . $db->ErrorMsg());
	$registros = $db->Affected_Rows();
	echo $registros;
}

if($funcion=="buscarTodos"){//por fecha
	if($fecha!=""){
		$fe = explode("/",$fecha);
		$fecha = $fe[2].$fe[1].$fe[0];
	}
	$cant=0; $filas = ""; 
	$ADODB_FETCH_MODE = ADODB_FETCH_ASSOC;
	$sql = "SELECT id_doctrina, fecha, titulo, autor, editorial, enlace ";
	if($fecha=="" AND $accion=="mb"){
		$sql.= "FROM bol_doctrina WHERE fecha > '20000101' ";
	}else{
		$sql.= "FROM bol_doctrina WHERE fecha = '".$fecha."' ";	//
	}
	if(isset($titulo) AND $titulo!=""){$sql.= "AND titulo LIKE '%".$titulo."%' "; }
	if(isset($autor) AND $autor!=""){$sql.= "AND autor LIKE '%".$autor."%' "; }
	$sql.= "ORDER BY id_doctrina DESC "; //echo $sql; exit;
	$result = $db->Execute($sql) or die("ERROR en consulta: $sql." . $db->ErrorMsg());	
	$cant = $result->RecordCount();	
	if($cant > 0){
		while (!$result->EOF){
			$id = $result->fields['id_doctrina']; settype($id, "integer");
			//if(!empty($fecha)){$fecha = date("d/m/Y",strtotime($fecha)); }
			$titulo = $result->fields['titulo']; 
			$autor = $result->fields['autor']; 
			$editorial = $result->fields['editorial']; 
			$enlace = $result->fields['enlace'];
			$publicado = date("d/m/Y",strtotime($result->fields['fecha']));
			$fila = armaDoctrina($id,$fecha,$titulo,$autor,"",$editorial,$enlace,$publicado,$accion);
			$filas.= $fila.$subir;
			$result->MoveNext();
		}//end while (!$result->EOF)		
		$filas = '<div class="verlista"><label>DOCTRINA ENCONTRADA: '.$cant.'</label></div>'.$filas;
	}//($cant > 0)
	echo $cant."@@".utf8_encode($filas);
	//echo $cant."@@".$filas;
}

if($funcion=="editar"){
	$cant = 0; $campos = "";
	$sql = "SELECT * FROM bol_doctrina WHERE id_doctrina = ".$id;	//echo $sql; exit;
	$result = $db->Execute($sql) or die("ERROR en consulta: $sql." . $db->ErrorMsg());	
	$cant = $result->RecordCount(); //echo $cant;	
	if($cant==1){		
		$id = $result->fields['id_doctrina']; settype($id, "integer");
		$campos = $id."@@";
		$fecha = $result->fields['fecha'];
		if(!empty($fecha)){$fecha = date("d/m/Y",strtotime($fecha)); }
		$campos.= $fecha."@@";
		$titulo = $result->fields['titulo'];  
		$campos.= $titulo."@@";
		$autor = $result->fields['autor'];  
		$campos.= $autor."@@";			
		$editorial = $result->fields['editorial'];  
		$campos.= $editorial."@@";			
		$enlace = $result->fields['enlace'];  
		$campos.= $enlace."@@";			
		$texto = $result->fields['texto'];  
		$campos.= $texto;
	}
	echo $cant."@@".utf8_encode($campos);			
}

 

?>