<?php
include("../../adodb/adodb.inc.php"); 
include('../../../Connections/conex.php');
header("Cache-Control: no-store, no-cache, must-revalidate"); 
$db = NewADOConnection("mysql"); 
$db-> Connect("$hostname", "$username", "$password", "$database") or die ("No es posible conectar!"); 
?>
<?php 
foreach($_POST AS $clave => $valor) {	
	${$clave} = utf8_decode($valor);
	//echo $clave." = ".$valor."\n";
}//exit;
?>
<?php
if($_GET[funcion]=="armaTopTabs"){
	$top = '<p>Servicio de Informaci&oacute;n Jur&iacute;dica:';
	$top.= '<a class="activetoptab" href="http://www.jus.mendoza.gov.ar">Inicio</a><span class="hide"> | </span>';
	$top.= '<a class="toptab" href="http://www.jus.mendoza.gov.ar/organismos/biblioteca/index.php">Biblioteca</a><span class="hide"> | </span>';
	$top.= '<a class="toptab" href="http://www.jus.mendoza.gov.ar/organismos/fallos_judiciales/index.htm">Fallos Judiciales</a><span class="hide"> | </span>';
	$top.= '<a class="toptab" href="http://www.jus.mendoza.gov.ar/documental/jurisprudencia/consultas/index.php">Jurisprudencia</a><span class="hide"> | </span>';
	$top.= '<a class="toptab" href="http://www.jus.mendoza.gov.ar/guia/oficina.php?param_oficina=11470000">Inform&aacute;tica Documental</a></p>';
	echo $top;
}


if($_GET[funcion]=="menuAntes"){
	$n = $_GET[n];
	$ADODB_FETCH_MODE = ADODB_FETCH_ASSOC;
	$query = "SELECT DISTINCT dia_fecha FROM bol_diarios ";
	$query.= "WHERE dia_fecha > DATE_SUB(CURDATE(), INTERVAL 7 DAY) ORDER BY dia_fecha DESC"; //echo $query; exit;
	$result = $db->Execute($query) or die("ERROR en consulta: $query." . $db->ErrorMsg());
	if($result){
		while(!$result->EOF){
			$dia = $result->fields['dia_fecha'];			
			$ddd = date('Ymd', strtotime($dia));			
			$fecha = date('d/m/Y', strtotime($dia));				
			$antes .= "<a class='sidelink' href='javascript:cbiaDia(".$ddd.")'>".$fecha."</a><span class='hide'> | </span>";			
			$result->MoveNext();
		}//end while (!$result->EOF)	
		$antes = '<p><div class="sidelink2">Disponibles</div>'.$antes;		
		$antes.= "</p>";
	}	
	echo $antes;
}
?>
