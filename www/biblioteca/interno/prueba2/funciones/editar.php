<?php
include("../../adodb/adodb.inc.php"); 
include('../../../../Connections/bibli.php');
header("Cache-Control: no-store, no-cache, must-revalidate"); 
$db = NewADOConnection("mysql"); 
$db-> Connect("$hostname", "$username", "$password", "$database") or die ("No es posible conectar!"); 
?>

<?php
foreach($_POST AS $clave => $vale) {
	//${$clave} = $vale;
	${$clave} = utf8_decode($vale);
	//echo $clave." = ".$vale."\n";
}
//exit;	
?>

<?php
if($funcion=="editarU"){
	$datos = "";
	$query = "SELECT * FROM unidades ";
	$query.= "WHERE mfn=(SELECT MIN(mfn)FROM unidades ";
	$query.= "WHERE inventario LIKE '".$inventario."') ";	//echo $query; exit;
	//$query.= "ORDER BY mfn DESC "; 
	
	$result = $db->Execute($query) or die("ERROR en: $query." . $db->ErrorMsg());
	$cant = $result->RecordCount();
	if($cant>0){
		$mfn = $result->fields['mfn'];
		   $datos.= $mfn;
		$inventario = $result->fields['inventario'];
		   $datos.= "@@".$inventario;
		$autor = $result->fields['autor'];
		   $datos.= "@@".$autor;		
		$titulo = $result->fields['titulo'];
		   $datos.= "@@".$titulo;		
		$editorial = $result->fields['editorial'];
		   $datos.= "@@".$editorial;		
		$aaaa = $result->fields['aaaa'];
		   $datos.= "@@".$aaaa;		
		$observaciones = $result->fields['observaciones'];
		   $datos.= "@@".$observaciones;		
		$tomo = $result->fields['tomo'];
		   $datos.= "@@".$tomo;		
		$revista = $result->fields['revista'];
		   $datos.= "@@".$revista;		
		$ubicacion = $result->fields['ubicacion'];
		   $datos.= "@@".$ubicacion;		
		$tema_referencia = $result->fields['tema_referencia'];
		   $datos.= "@@".$tema_referencia;		
		$pagina = $result->fields['pagina'];
		   $datos.= "@@".$pagina;		
		$repetido = $result->fields['repetido'];
		   $datos.= "@@".$repetido;		
		$relaciona_a = $result->fields['relaciona_a'];
		   $datos.= "@@".$relaciona_a;		
		$paginas = $result->fields['paginas'];
		   $datos.= "@@".$paginas;		
		$observacion = $result->fields['observacion'];
		   $datos.= "@@".$observacion;		
		$edicion = $result->fields['edicion'];
		   $datos.= "@@".$edicion;		
		$isbn = $result->fields['isbn'];
		   $datos.= "@@".$isbn;		
		$origen = $result->fields['origen'];
		   $datos.= "@@".$origen;
		$valor = $result->fields['valor'];
		   $datos.= "@@".$valor;		
		$estado = $result->fields['estado'];
		   $datos.= "@@".$estado;				
	}//($cant>0)
	echo utf8_encode($datos);
}

if($funcion=="modifica"){
	if(!isset($autor)){$autor=""; }
	if(!isset($titulo)){$titulo=""; }
	if(!isset($editorial)){$editorial=""; }
	if(!isset($aaaa)){$aaaa=""; }			
	if(!isset($tomo)){$tomo=""; }
	if(!isset($revista)){$revista=""; }
	if(!isset($baja)){$baja=""; }
	if(!isset($ubicacion)){$ubicacion=""; }
	if(!isset($tema_referencia)){$tema_referencia=""; }
	if(!isset($pagina)){$pagina=""; }
	if(!isset($observaciones)){$observaciones=""; }
	if(!isset($repetido)){$repetido=""; }
	if(!isset($relaciona_a)){$relaciona_a=""; }
	if(!isset($paginas)){$paginas=""; }
	if(!isset($observacion)){$observacion=""; }
	if(!isset($edicion)){$edicion=""; }
	if(!isset($isbn)){$isbn=""; }
	if(!isset($origen)){$origen=""; }
	if(!isset($valor)){$valor=""; }
	if(!isset($estado)){$estado=""; }
	
//Todos los campos de la tabla unidades:
//mfn, inventario, autor, titelo, editorial, aaaa, 
//observaciones, tomo, revista, ubicacion, tema_referencia,
//pagina, repetido, relaciona_a, paginas, observacion, 
//edicion, isbn, origen, valor, estado
	
	$query = "UPDATE unidades SET inventario = '$inventario' ";
	if($autor!=""){$query.= ", autor = '$autor' "; }
	if($titulo!=""){$query.= ", titulo = '$titulo' "; }
	if($editorial!=""){$query.= ", editorial = '$editorial' "; }
	if($aaaa !=""){$query.= ", aaaa = '$aaaa' ";	 }	
	if($observaciones !=""){$query.= ", observaciones = '$observaciones' "; }
	if($tomo !=""){$query.= ", tomo = '$tomo' ";	 }
	if($revista !=""){$query.= ", revista = '$revista' ";	 }
	if($ubicacion !=""){$query.= ", ubicacion = '$ubicacion' "; }
	if($tema_referencia !=""){$query.= ", tema_referencia = '$tema_referencia' "; }
	if($pagina !=""){$query.= ", pagina = '$pagina' ";	 }
	if($repetido !=""){$query.= ", repetido = '$repetido' ";	 }
	if($relaciona_a !=""){$query.= ", relaciona_a = '$relaciona_a' "; }
	if($paginas !=""){$query.= ", paginas = '$paginas' ";	 }
	if($observacion !=""){$query.= ", observacion = '$observacion' "; }		
	if($edicion !=""){$query.= ", edicion = '$edicion' "; }
	if($isbn !=""){$query.= ", isbn = '$isbn' ";	 }
	//if($origen !=""){$query.= ", origen = '$origen' "; }
	$query.= ", origen = '$origen' ";
	//if($valor !=""){$query.= ", valor = '$valor' "; }
	$query.= ", valor = '$valor' ";
	if($estado !=""){$query.= ", estado = '$estado' "; }	
	$query.= "WHERE mfn = '$mfn'";
	//echo $query; exit;
	$result = $db->Execute($query) or die("Error en consulta: $query. " . $db->ErrorMsg());	
	$afectados = $db->Affected_Rows(); //(filas afectadas por un insert o un delete) 
	echo $afectados;
}
?>