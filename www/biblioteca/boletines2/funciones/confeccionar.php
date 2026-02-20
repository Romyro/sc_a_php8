<?php
error_reporting(E_ALL);
include("../../../adodb/adodb.inc.php"); 
include('../../../Connections/conex.php');
header('Content-Type: text/html; charset=UTF-8'); 
//("Cache-Control: no-store, no-cache, must-revalidate"); 
$db = NewADOConnection("mysql"); 
$db-> Connect("$hostname", "$username", "$password", "$database") or die ("No es posible conectar!"); 
mysql_query("SET NAMES 'utf8'");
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

if($funcion=="buscar2"){
	$can=0; $salida="";
	$ADODB_FETCH_MODE = ADODB_FETCH_ASSOC;	

	$long=""; $circ="";	$inst=""; $t="";
	$tribunal="";
	
	if($tabla!="SC1"){
		$t = "cc";
		$long = strlen($tabla) - 1;	
		$circ = substr($tabla, 0, 1);
		$inst = substr($tabla, 1, $long);	
	}else{
		$t="sc"; 	
		$inst= $tabla;
	}
	
	switch($inst){
		case "SC1": $tribunal = "Suprema Corte - Sala Uno. Mendoza"; break;
		case "SC2": $tribunal = "Suprema Corte - Sala Dos"; break;
		case "CC1": $tribunal = "Primera C&aacute;mara en lo Civil"; break;
		case "CC2": $tribunal = "Segunda Cámara en lo Civil"; break;
		case "CC3": $tribunal = "Tercera Cámara en lo Civil"; break;
		case "CC4": $tribunal = "Cuarta Cámara en lo Civil"; break;
		case "CC5": $tribunal = "Quinta Cámara en lo Civil"; break;
		case "CF1": $tribunal = "Cámara de Apelaciones de Familia"; break;
		
	}//end switch
	
	
	switch($circ){
		case "1": $tribunal.= ". Mendoza"; break;
		case "2": $tribunal.= ". San Rafael. Mendoza"; break;		
	}//end switch
		
	$sql = "SELECT * FROM ".$t."_fallos, ".$t."_sumarios ";
	$sql.= "WHERE ".$t."_fallos.fallo = ".$t."_sumarios.fallo ";
	$sql.= "AND ".$t."_fallos.expediente LIKE '".$num."' "; 
	if($t!="sc"){
		$sql.= "AND ".$t."_fallos.instancia LIKE '".$inst."' ";
		$sql.= "AND ".$t."_fallos.circunscripcion LIKE '".$circ."' ";
	}
	
	//echo $sql; exit;
	$res = $db->Execute($sql) or die("ERROR en $sql." . $db->ErrorMsg());	
	$can = $res->RecordCount(); //echo $can; exit;
	
	if($can==0){exit;}
	$fecha = date('d/m/Y',strtotime($res->fields['fecha']));//echo $fecha; exit;
	$caratula = proper($res->fields['actor']);
	$instancia = $res->fields['instancia'];
	$circ = $res->fields['circunscripcion'];
	$web = $res->fields['web'];
	while(!$res->EOF){
		//echo $res->fields['voces']; exit;
		//$voces =  proper($res->fields['voces']); //echo "voces: ".$voces; exit;
		$voces = " &lt;div class='sum'&gt;".$res->fields['voces'];
		$texto = " &lt;div class='text'&gt;";
		$texto.= $res->fields['texto'];
		$texto.= " &lt;/div&gt;";
		$salida.= $voces.$texto." &lt;/div&gt;";
		$res->MoveNext();
	}//end while (!$result->EOF)


	echo $salida."<br> <br>".$fecha."<br>".$caratula."<br>".utf8_encode($tribunal)."<br>".$web;
	/**/
}



if($funcion=="buscar"){
	$can=0; $salida="";
	$ADODB_FETCH_MODE = ADODB_FETCH_ASSOC;	

	$long=""; $circ="";	$inst=""; $t="";
	$tribunal="";
	
	if($tabla!="SC1"){
		$t = "cc";
		$long = strlen($tabla) - 1;	
		$circ = substr($tabla, 0, 1);
		$inst = substr($tabla, 1, $long);	
	}else{
		$t="sc"; 	
		$inst= $tabla;
	}
	
	switch($inst){
		case "SC1": $tribunal = "Suprema Corte - Sala Uno. Mendoza"; break;
		case "SC2": $tribunal = "Suprema Corte - Sala Dos"; break;
		case "CC1": $tribunal = "Primera C&aacute;mara en lo Civil"; break;
		case "CC2": $tribunal = "Segunda Cámara en lo Civil"; break;
		case "CC3": $tribunal = "Tercera Cámara en lo Civil"; break;
		case "CC4": $tribunal = "Cuarta Cámara en lo Civil"; break;
		case "CC5": $tribunal = "Quinta Cámara en lo Civil"; break;
		case "CF1": $tribunal = "Cámara de Apelaciones de Familia"; break;
		
	}//end switch
	
	
	switch($circ){
		case "1": $tribunal.= ". Mendoza"; break;
		case "2": $tribunal.= ". San Rafael. Mendoza"; break;		
	}//end switch
		
	$sql = "SELECT * FROM ".$t."_fallos, ".$t."_sumarios ";
	$sql.= "WHERE ".$t."_fallos.fallo = ".$t."_sumarios.fallo ";
	$sql.= "AND ".$t."_fallos.expediente LIKE '".$num."' "; 
	if($t!="sc"){
		$sql.= "AND ".$t."_fallos.instancia LIKE '".$inst."' ";
		$sql.= "AND ".$t."_fallos.circunscripcion LIKE '".$circ."' ";
	}
	
	//echo $sql; exit;
	$res = $db->Execute($sql) or die("ERROR en $sql." . $db->ErrorMsg());	
	$can = $res->RecordCount(); //echo $can; exit;
	
	if($can==0){exit;}
	$fecha = date('d/m/Y',strtotime($res->fields['fecha']));//echo $fecha; exit;
	$caratula = proper($res->fields['actor']);
	$instancia = $res->fields['instancia'];
	$circ = $res->fields['circunscripcion'];
	$web = $res->fields['web'];
	while(!$res->EOF){
		//echo $res->fields['voces']; exit;
		//$voces =  proper($res->fields['voces']); //echo "voces: ".$voces; exit;
		$voces =  $res->fields['voces'];
		//$texto = " &lt;div style='font-size:12px; font-weight:normal; margin:10px 0 25px 0; font-style:italic; '&gt;";
		$texto = " &lt;br&gt;";
		$texto.= $res->fields['texto'];
		//$texto.= " &lt;/div&gt;";
		$texto.= " &lt;br&gt;";
		$texto.= "&lt;br&gt;";
		$salida.= $voces.$texto;
		$res->MoveNext();
	}//end while (!$result->EOF)


	echo $salida."<br> <br>".$fecha."<br>".$caratula."<br>".utf8_encode($tribunal)."<br>".$web;
	/**/
}


function proper($cadena){	
	//echo $cadena; exit;
	//echo utf8_encode($cadena); exit;
	//https://www.sitepoint.com/title-case-in-php/
	//http://php.net/manual/es/function.mb-strtolower.php
	//$cadena = utf8_encode($cadena);
	$cadena = mb_strtolower($cadena,'UTF-8'); //echo $cadena; exit;//return $cadena; exit;//
	//$cadena = strtolower($cadena);
	//$cadena =  mb_strtolower($cadena); echo $cadena; exit;
	$minusculas = array('a','ante','con','contra','de','desde','antes','para','por','sin','sobre','tras', 'del', 'la', 'las', 'lo', 'los', 'y', 'en', 'entre', 'al');
	$cadena = explode(' ', $cadena);
	foreach ($cadena as $key => $c){		
		if ($key == 0 OR !in_array($c, $minusculas)){
			$cadena[$key] = ucwords($c); // echo $cadena[$key]; exit;
			/*$mal = array('Interes','Indemnizacion','Computo','Interes','Codigo','Nacion');
			$bien = array('Interés','Indemnización','Cómputo','Interés','Código','Nación');
			$cadena = str_replace($mal,$bien,$cadena[$key]);*/
			//$cadena[$key] = mb_convert_case($c, MB_CASE_TITLE, "UTF-8");
		}
	}
	$salida = implode(' ', $cadena);
	/*$mal = array('Interes','Indemnizacion','Computo','Interes','Codigo','Nacion');
	$bien = array('Interés','Indemnización','Cómputo','Interés','Código','Nación');
	$sale = str_replace($mal,$bien,$salida);*/
//echo $sale; exit;
	return $salida;
/**/
}

?>
<?php
/*
$mal=array('Interes','Indemnizacion','Computo','Interes','Codigo','Nacion');
$bien=array('Interés','Indemnización','Cómputo','Interés','Código','Nación');
$sale = str_replace($mal,$bien,$voces;);
echo $sale; exit;*/
?>
