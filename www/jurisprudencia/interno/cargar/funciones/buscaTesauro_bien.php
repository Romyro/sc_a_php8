<?php session_start(); ?>
<?php 
include("../../adodb/adodb.inc.php"); 
include("../../../../Connections/conex.php");
include("php_basicas.php");
$db = NewADOConnection("mysql"); 
$db-> Connect("$hostname", "$username", "$password", "$database") or die ("No es posible conectar!"); 
?>
<?php

if($_GET[funcion]=="busTesauro"){
	$voz = $_GET[voz];
	$query = "SELECT * FROM thesauro WHERE thesauro.Termino LIKE '".$voz."' ORDER BY thesauro.Termino";	
	$result = $db->Execute($query) or die("Error in query: $query. " . $db->ErrorMsg()); 
	while (!$result->EOF){  	
		$termino = $result->fields['SecTermino'];
		$codRelacion = $result->fields['CodRelacion'];
		$funcion = 'javascript:buscaSeleccion("'.$termino.'")';
		$seleccion = 'javascript:terminoElegido("'.$termino.'")';
		switch($codRelacion){
			case "MA":  $ma = $ma."<a href='".$funcion."' class='ampliar'>+</a><a href='".$seleccion."' style='text-decoration: underline; font-weight: bold;'>$termino</a><br>"; break;				
			case "TG": $tg = $tg."<a href='".$funcion."' class='ampliar'>+</a><a href='".$seleccion."' style='text-decoration: underline; font-weight: bold;'>$termino</a><br>"; break;
			case "DT": $dt = "<blockquote><a href='".$seleccion."' style='text-decoration: underline; font-weight: bold;'>$termino</a></blockquote>"; break;	
			case "UP": $up = $up."<strong>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Usado Por:&nbsp;&nbsp;&nbsp;<strong><a href='".$seleccion."' style='text-decoration: underline; font-weight: bold;'>$termino</a><br>"; $j++;break;		
			case "TE": $te = $te."<a href='".$funcion."' class='ampliar'>+</a><a href='".$seleccion."' style='text-decoration: underline; font-weight: bold;'>$termino</a><br>"; break;	
			case "TRD": $trd = $trd."<a href='".$funcion."' class='ampliar'>+</a><a href='".$seleccion."' style='text-decoration: underline; font-weight: bold;'>$termino</a><br>"; break;					
			case "DA": $da = $da."<a href='".$funcion."' class='ampliar'>+</a><a href='".$seleccion."' style='text-decoration: underline; font-weight: bold;'>$termino</a><br>"; break;
			case "TR": $tr = $tr."<a href='".$funcion."' class='ampliar'>+</a><a href='".$seleccion."' style='text-decoration: underline; font-weight: bold;'>$termino</a><br>"; $i++;break;	
			case "USE": $use = $use."<a href='".$funcion."' class='ampliar'>+</a><a href='".$seleccion."' style='text-decoration: underline; font-weight: bold;'>$termino</a><br>"; $u++;break;
						
		}		
		$result->MoveNext();		
	}//end while(!$result->EOF)		
	if($j!=0){$usadoPor="<strong>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Usado Por: <strong>".$up;}	
	if($i!=0){$relacionados="<strong>Temas Relacionados<strong><br><ul>".$tr."</ul>";}	
	if($u!=0){$usar="<strong>Ver:  <strong>".$use;}
	echo "<p>".$ma."</p><ul>".$tg.$dt."<ul>".$up.$te.$trd.$da.$relacionados.$usar."</ul></ul>";
	return;
}

?>
<?php
foreach($_POST as $clave => $valor){	
	$_POST[$clave] = trim($valor);
	//echo $clave."=".$_POST[$clave];
}
// 1- sacar espacios demás de voz
$voz = sinBlancos($voz);
// 2- hacer la busqueda según el metodo
if($busqueda==1){//la busqueda es al comienzo de la voz
	$query = "SELECT DISTINCT thesauro.Termino FROM thesauro WHERE thesauro.Termino LIKE '".$voz."%'
ORDER BY thesauro.Termino";
	$valor=1;
}else{
	if($busqueda==2){//la búsqueda es en cualquier parte de la voz
		$query = "SELECT DISTINCT thesauro.Termino FROM thesauro WHERE thesauro.Termino LIKE '%".$voz."%'
ORDER BY thesauro.Termino";
	$valor=1;
	}else{$valor=0;}//error en la opcion}	
}

$ADODB_FETCH_MODE = ADODB_FETCH_ASSOC;
// 3- hacer consulta
$result = $db->Execute($query) or die("Error in query: $query. " . $db->ErrorMsg()); 
if($result->RecordCount()!=0){		
	// Iterar a través de resultset
	while (!$result->EOF){  
		$termino = $result->fields['Termino'];
		$funcion = 'javascript:buscaSeleccion("'.$termino.'")';
		$link = "<a href='".$funcion."' style='text-decoration:underline;font-weight:bold;'>$termino</a><br>";
		$encontrado = $encontrado.$link;
		$result->MoveNext();
	}//end while(!$result->EOF)			
}else{$encontrado=0;}
$db->Close();
echo $valor."@".$voz."@".$encontrado;
?>