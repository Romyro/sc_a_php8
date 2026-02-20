<?php error_reporting(E_ALL);
//header('Content-Type: text/html; charset=UTF-8');
include("../../adodb/adodb.inc.php"); 
include('../../../../Connections/conex.php');
$db = NewADOConnection("mysql"); 
$db-> Connect("$hostname", "$username", "$password", "$database") or die ("No es posible conectar!"); 
?>
<?php
foreach($_POST AS $clave => $valor) {	
	${$clave} =utf8_decode($valor);
	//echo $clave." = ".$valor."\n";
} //exit;
?>
<?php

if($funcion=="consulta"){

	$meses = 13;
	$i=0;
	/*$mi=""; //mes inicio
	$mf= ""; //mes final*/
	$sale="";
	$salida="";
	
	$ini = $aaa."0101"; 
	$fin = ($aaa+1)."0101";
	
// PRESTAMO DE LIBROS
	$sql = "SELECT DAY(uni_prestamos.alta) as dd, MONTH(uni_prestamos.alta) as mm, DAYOFYEAR(uni_prestamos.alta) as ddaa, ";
	$sql.= "COUNT(DAY(uni_prestamos.alta)) as total ";
	$sql.= "FROM uni_prestamos ";
	$sql.= "WHERE ";
	$sql.= "uni_prestamos.alta >= '".$ini."' ";
	$sql.= "AND uni_prestamos.alta < '".$fin."' ";
	$sql.= "GROUP BY (ddaa) "; //echo $sql; exit;
	$res = $db->Execute($sql) or die("Error en consulta: $sql. " . $db->ErrorMsg());
	$can = $res->RecordCount(); // echo $can; exit;
	if($can>0){
		$sale = armaTR($db,$res,$can,"pr");			
		if($salida==""){$salida= $sale; }
		else{$salida.= "##".$sale; }
	}

// DEVOLUCIONES DE LIBROS
	$sql = "SELECT DAY(uni_historicos.alta) as dd, MONTH(uni_historicos.alta) as mm, DAYOFYEAR(uni_historicos.alta) as ddaa, ";
	$sql.= "COUNT(DAY(uni_historicos.alta)) as total ";
	$sql.= "FROM uni_historicos ";
	$sql.= "WHERE ";
	$sql.= "uni_historicos.alta >= '".$ini."' ";
	$sql.= "AND uni_historicos.alta < '".$fin."' ";
	$sql.= "GROUP BY (ddaa) "; //echo $sql; exit;
	$res = $db->Execute($sql) or die("Error en consulta: $sql. " . $db->ErrorMsg());
	$can = $res->RecordCount(); // echo $can; exit;
	if($can>0){
		$sale = armaTR($db,$res,$can,"de");			
		if($salida==""){$salida= $sale; }
		else{$salida.= "##".$sale; }
	}


echo $salida;
exit;	
// JURISPRUDENCIA CORTE
		
	
	$sql = "SELECT sc_fallos.sala, DAY(sc_sumarios.alta) as dd, MONTH(sc_sumarios.alta) as mm, DAYOFYEAR(sc_sumarios.alta) as ddaa, ";
	$sql.= "COUNT(DAY(sc_sumarios.alta)) as total "; 
	$sql.= "FROM sc_fallos, sc_sumarios ";
	$sql.= "WHERE sc_fallos.fallo = sc_sumarios.fallo ";
	$sql.= "AND sc_fallos.alta >= '".$ini."' ";
	$sql.= "AND sc_fallos.alta < '".$fin."' ";
	$sql.= "AND sc_fallos.sala LIKE '1' ";
	$sql.= "GROUP BY (ddaa) "; //echo $sql."<br>";
	$res = $db->Execute($sql) or die("Error en consulta: $sql. " . $db->ErrorMsg());
	$can = $res->RecordCount();// echo $can; exit;
	if($can>0){
		$sale = armaTR($db,$res,$can,"sc");
		if($salida==""){$salida= $sale; }
		else{$salida.= "##".$sale; }
	}//$can>0
		
// JURISPRUDENCIA CAMARAS	

	$sql = "SELECT cc_fallos.instancia, DAY(cc_sumarios.alta) as dd, MONTH(cc_sumarios.alta) as mm, DAYOFYEAR(cc_sumarios.alta) as ddaa, ";
	$sql.= "COUNT(DAY(cc_sumarios.alta)) as total ";
	$sql.= "FROM cc_fallos, cc_sumarios ";
	$sql.= "WHERE cc_fallos.fallo = cc_sumarios.fallo ";
	$sql.= "AND cc_sumarios.alta >= '".$ini."' ";
	$sql.= "AND cc_sumarios.alta < '".$fin."' ";
	$sql.= "AND (cc_fallos.instancia LIKE '%CC%' OR cc_fallos.instancia LIKE '%CF%' ) ";
	$sql.= "GROUP BY (ddaa) "; //echo $sql; exit;
	$res = $db->Execute($sql) or die("Error en consulta: $sql. " . $db->ErrorMsg());
	$can = $res->RecordCount(); // echo $can; exit;
	if($can>0){
		$sale = armaTR($db,$res,$can,"cc");
		if($salida==""){$salida= $sale; }
		else{$salida.= "##".$sale; }
	}
	
// DOCTRINA BIBLIOECA
	
	$sql = "SELECT DAY(unidades.alta) as dd, MONTH(unidades.alta) as mm, DAYOFYEAR(unidades.alta) as ddaa, ";
	$sql.= "COUNT(DAY(unidades.alta)) as total ";
	$sql.= "FROM unidades ";
	$sql.= "WHERE ";
	$sql.= "unidades.alta >= '".$ini."' ";
	$sql.= "AND unidades.alta < '".$fin."' ";
	$sql.= "GROUP BY (ddaa) "; //echo $sql; exit;
	$res = $db->Execute($sql) or die("Error en consulta: $sql. " . $db->ErrorMsg());
	$can = $res->RecordCount(); // echo $can; exit;
	if($can>0){
		$sale = armaTR($db,$res,$can,"bb");			
		if($salida==""){$salida= $sale; }
		else{$salida.= "##".$sale; }
	}
					
// DOCTRINA ANEXO
		
	$sql = "SELECT axo_indices.in_fealta, DAY(axo_ejemplares.ej_fealta) as dd, ";
	$sql.= "MONTH(axo_ejemplares.ej_fealta) as mm, DAYOFYEAR(axo_ejemplares.ej_fealta) as ddaa, ";
	$sql.= "COUNT(DAY(axo_ejemplares.ej_fealta)) as total ";
	$sql.= "FROM axo_ejemplares ";
	$sql.= "LEFT JOIN axo_indices ON axo_ejemplares.id_ejemplar = axo_indices.id_ejemplar ";
	$sql.= "WHERE ";
	$sql.= "axo_ejemplares.ej_fealta >= '".$ini."' ";
	$sql.= "AND axo_ejemplares.ej_fealta < '".$fin."' ";
	$sql.= "GROUP BY (ddaa) "; //echo $sql; exit;	
	$res = $db->Execute($sql) or die("Error en consulta: $sql. " . $db->ErrorMsg());
	$can = $res->RecordCount();  //echo $can; exit;
	if($can>0){
		$sale = armaTR($db,$res,$can,"ax");
		if($salida==""){$salida= $sale; }
		else{$salida.= "##".$sale; }
	}

	//echo $salida;
	
// BOLETINES parte de fallos

	$sql = "SELECT DAY(bol_fallo.fecha) AS dd, MONTH(bol_fallo.fecha) AS mm, DAYOFYEAR(bol_fallo.fecha) AS ddaa,
			COUNT(DAY(bol_fallo.fecha)) AS total 
			FROM bol_fallo 
			WHERE bol_fallo.fecha >= '".$ini."' ";
	$sql.= "AND bol_fallo.fecha <'".$fin."' ";
	$sql.= "GROUP BY (ddaa)";
	//echo $sql; exit;	
	$res = $db->Execute($sql) or die("Error en consulta: $sql. " . $db->ErrorMsg());
	$can = $res->RecordCount();  //echo $can; exit;
	if($can>0){
		$sale = armaTR($db,$res,$can,"bf");
		if($salida==""){$salida= $sale; }
		else{$salida.= "##".$sale; }
	}
	
// BOLETINES parte de doctrina

	$sql = "SELECT DAY(bol_doctrina.fecha) AS dd, MONTH(bol_doctrina.fecha) AS mm, DAYOFYEAR(bol_doctrina.fecha) AS ddaa,
			COUNT(DAY(bol_doctrina.fecha)) AS total 
			FROM bol_doctrina 
			WHERE bol_doctrina.fecha >= '".$ini."' ";
	$sql.= "AND bol_doctrina.fecha <'".$fin."' ";
	$sql.= "GROUP BY (ddaa)";
	//echo $sql; exit;	
	$res = $db->Execute($sql) or die("Error en consulta: $sql. " . $db->ErrorMsg());
	$can = $res->RecordCount();  //echo $can; exit;
	if($can>0){
		$sale = armaTR($db,$res,$can,"bd");
		if($salida==""){$salida= $sale; }
		else{$salida.= "##".$sale; }
	}

// BOLETINES parte de mendoza

	$sql = "SELECT DAY(bb_mza.fecha) AS dd, MONTH(bb_mza.fecha) AS mm, DAYOFYEAR(bb_mza.fecha) AS ddaa,
			COUNT(DAY(bb_mza.fecha)) AS total 
			FROM bb_mza 
			WHERE bb_mza.fecha >= '".$ini."' ";
	$sql.= "AND bb_mza.fecha <'".$fin."' ";
	$sql.= "GROUP BY (ddaa)";
	//echo $sql; exit;	
	$res = $db->Execute($sql) or die("Error en consulta: $sql. " . $db->ErrorMsg());
	$can = $res->RecordCount();  //echo $can; exit;
	if($can>0){
		$sale = armaTR($db,$res,$can,"bm");
		if($salida==""){$salida= $sale; }
		else{$salida.= "##".$sale; }
	}

	echo $salida;
}


function armaTR($db,$re,$ca,$ta){
	$rta = "";	
	while(!$re->EOF){
		$dd = $re->fields['dd'];
		$mm = $re->fields['mm'];
		$to = $re->fields['total'];
		
		if($rta==""){$rta = $ta.$mm."".$dd."|".$to; }
		else{$rta.= "##".$ta.$mm."".$dd."|".$to; }
		
		$re->MoveNext();
	}//while
	return $rta;
}





?>