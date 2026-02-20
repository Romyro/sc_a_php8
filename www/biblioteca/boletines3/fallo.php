<?php
include("../adodb/adodb.inc.php"); 
include('../../Connections/conex.php');		
include('../interno/boletines2/funciones/formato.php');
header("Cache-Control: no-store, no-cache, must-revalidate"); 
$db = NewADOConnection("mysql"); 
$db-> Connect("$hostname", "$username", "$password", "$database") or die ("No es posible conectar!"); 
?>
<?php 
$id = $_GET[id];
$fila = "";
$query = "SELECT * FROM bol_fallo WHERE id_fallo = $id";		
$result = $db->Execute($query) or die("ERROR en: $query." . $db->ErrorMsg());
if($result->RecordCount()==0){
	$datos = "";		
	$texto = "";
}else{//$result->RecordCount()=0
	$id = $result->fields['id_fallo'];  settype($id, "integer");
	$fecha = $result->fields['fecha'];
	$fecha = date("d/m/Y",strtotime($fecha)); 
	$voces = $result->fields['voces'];
	$numero = $result->fields['numero'];  		
	$caratula = $result->fields['caratula']; 
	$origen = $result->fields['origen'];		
	$editorial = $result->fields['editorial']; 
	$enlace = $result->fields['enlace']; 
	$texto = $result->fields['texto'];
	$fila = armaFallo($id,$fecha,$numero,$caratula,$origen,$voces,$texto,$editorial,$enlace,"tc"); //tc = texto completo
			
			
			
	
	
		
}//$result->RecordCount()=0		
$db->Close();
/*
function bien($cadena){
$que = array('ñ','Ñ','á','é','í','ó','ú','Á','É','Í','Ó','Ú','â','Â','ä','Ä','ê','Ê','ë','Ë','î','Î','ï','Ï','ô','Ô','ö','Ö','û','Û','ü','Ü','"','¿','¡','º','°','ª');
$por = array('&ntilde;','&Ntilde;','&aacute;','&eacute;','&iacute;','&oacute;','&uacute;','&Aacute;','&Eacute;','&Iacute;','&Oacute;','&Uacute;','&acirc;','&Acirc;','&auml;','&Auml;','&ecirc;','&Ecirc;','&euml;','&Euml;','&icirc;','&Icirc;','&iuml;','&Iuml;','&ocirc;','&Ocirc;','&ouml;','&Ouml;','&ucirc;','&Ucirc;','&uuml;','&Uuml;','&quot;','&iquest;','&iexcl;','&ordm;','&deg;','&ordf;');	
 return  str_replace($que,$por,$cadena);
}
function verFal($numero,$caratula,$origen,$voces,$fuente){	
	$voc= '<ul style="position:relative; margin-left:1px;" ><strong>'.strtoupper($voces)."</strong>";
	$car= strtoupper($caratula);
	if($numero!=""){
		$num= strtoupper($numero);
		$car= $num." - ".$car;
	}	
	$car= '<li type="circle" style="position:relative; margin-left:30px; "><span style="color:#666666; " >'.$car.'</span>';
	$ori= strtoupper($origen);
	$ori= '<li type="circle" style="position:relative; margin-left:30px; "><span style="color:#666666; " >'.$ori.'</span>';
	$fue= strtoupper($fuente);
	if($fue!=""){
		$fue= '<li type="circle" style="position:relative; margin-left:30px; "><span style="color:#666666; " >'.$fue.'</span>';	
	}
	$reg= $voc.$car.$ori.$fue;
	return $reg;
}
*/
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.1//EN" "http://www.w3.org/TR/xhtml11/DTD/xhtml11.dtd">
<html xmlns="http://www.w3.org/1999/xhtml" xml:lang="es">
<head>
	<meta http-equiv="content-type" content="text/html; charset=iso-8859-1" />	
	
	
	<title><?php echo "Fallo_".$id; ?></title>
	<link rel="stylesheet" type="text/css" href="css/ventana.css" media="screen"/>
	<script language="javascript" type="text/javascript" src="funciones/cookies.js"></script>
	<script language="javascript" type="text/javascript" src="funciones/menu.js"></script>
	<style>
	.Estilo1 {font-size:xx-small;}
    </style>
</head>

<body>
	
	<div id="container">		
		<div id="main">	
			<div id="descarga"><a href="funciones/falloword.php?id=<?php echo $id; ?> " target="_self">DESCARGAR</a></div>		
			<div id="sonDatos"><?php //echo bien($datos); ?></div>
			<hr />			
			<div id="esTexto"><?php //echo bien($texto); ?></div>
		</div><!--main-->
		
		<div id="footer">				
	    <span class="Estilo1">Integramente Desarrollado por: Ing. Amira Eluani - Informática Documental</span>
		</div>
	</div><!--container-->

</body>

</html>
