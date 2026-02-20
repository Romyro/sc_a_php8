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
	$query = "SELECT * FROM bol_doctrinas WHERE id_doctrina = $id";		
	$result = $db->Execute($query) or die("ERROR en: $query." . $db->ErrorMsg());
	
	if($result->RecordCount()==0){
		$datos = "";		
		$texto = "";
	}else{//$result->RecordCount()=0
		$id = $result->fields['id_doctrina'];
		$titulo = $result->fields['doc_titulo'];		
		$autor = $result->fields['doc_autor'];
		$fuente = $result->fields['doc_fuente'];	
		$texto = $result->fields['doc_texto'];	
		$datos = verDoc($titulo,$autor,$fuente);		
		$datos = "<b>".$datos."</b>";
	}//$result->RecordCount()=0		
	$db->Close();
	
function verDoc($titulo,$autor,$fuente){
	$tit= $titulo."<br>";
	//$tit="<li style='position:relative; margin-left:14px;'><strong>".strtoupper($titulo)."</strong><br></li>";
	$aut=strtolower($autor);
	$aut="<span style='color:#666666; ' >&nbsp;&nbsp;-Por: ".ucwords($autor)."</span><br>";
	//$aut="<dd><span style='color:#666666; font-weight:bold;' >-Por: ".ucwords($autor)."</span><br>";
	$fue="<span style='color:#666666;'>&nbsp;&nbsp;-Fuente: ".$fuente."</span><br>";	
	//$fue="<dd><span style='color:#999999;' >-Fuente: ".$fuente."</span><br>";	
	$reg=$tit.$aut.$fue."";
	//$reg="<dl>".$tit.$aut.$fue;
	return $reg;
}

function bien($cadena){
$que = array('ñ','Ñ','á','é','í','ó','ú','Á','É','Í','Ó','Ú','â','Â','ä','Ä','ê','Ê','ë','Ë','î','Î','ï','Ï','ô','Ô','ö','Ö','û','Û','ü','Ü','"','¿','¡','º','°','ª');
$por = array('&ntilde;','&Ntilde;','&aacute;','&eacute;','&iacute;','&oacute;','&uacute;','&Aacute;','&Eacute;','&Iacute;','&Oacute;','&Uacute;','&acirc;','&Acirc;','&auml;','&Auml;','&ecirc;','&Ecirc;','&euml;','&Euml;','&icirc;','&Icirc;','&iuml;','&Iuml;','&ocirc;','&Ocirc;','&ouml;','&Ouml;','&ucirc;','&Ucirc;','&uuml;','&Uuml;','&quot;','&iquest;','&iexcl;','&ordm;','&deg;','&ordf;');	
 return  str_replace($que,$por,$cadena);
}
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.1//EN" "http://www.w3.org/TR/xhtml11/DTD/xhtml11.dtd">
<html xmlns="http://www.w3.org/1999/xhtml" xml:lang="es">
<head>
	<meta http-equiv="content-type" content="text/html; charset=iso-8859-1" />	
	
	
	<title><?php echo "Doct_".$id; ?></title>
	<link rel="stylesheet" type="text/css" href="css/ventana.css" media="screen"/>
	<script language="javascript" type="text/javascript" src="funciones/menu.js"></script>
	<script language="javascript" type="text/javascript" src="funciones/diario.js"></script>
	
	<style>
	.Estilo1 {font-size:xx-small;}
    </style>
</head>

<body>
	
	<div id="container">		
		<div id="main">		
			<div id="desc"></div>		
			<div id="descarga">
				<a href="/biblioteca/boletines2/funciones/doctrinaword.php?id=<?php echo $id; ?> " target="_self">DESCARGAR</a>		
			</div>
			<div id="sonDatos"><?php echo bien($datos); ?></div>
			<hr />			
			<div id="esTexto"><?php echo bien($texto); ?></div>
		</div><!--main-->
		
		<div id="footer">			
	    <span class="Estilo1">Integramente Desarrollado por: Ing. Amira Eluani - Informática Documental</span>
		</div>
	</div><!--container-->
	
</body>

</html>
