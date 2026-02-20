<?php
include("../adodb/adodb.inc.php"); 
include('../../Connections/conex.php');

$db = NewADOConnection("mysql"); 
$db-> Connect("$hostname", "$username", "$password", "$database") or die ("No es posible conectar!"); 
?>

<?php 
$id = $_GET[id];
$query = "SELECT * FROM bol_fallos WHERE id_fallo = 5811";		//echo $query; exit;
$result = $db->Execute($query) or die("ERROR en: $query." . $db->ErrorMsg());
if($result->RecordCount()==0){
	$datos = "";		
	$texto = "";
}else{//$result->RecordCount()=0
	$id = $result->fields['id_fallo'];	
	$numero = $result->fields['numero'];
	$caratula = $result->fields['caratula'];	
	$origen = $result->fields['origen'];
	$voces = $result->fields['voces'];
	$fuente = $result->fields['fuente'];
	global $texto;
	$texto = $result->fields['texto'];
	global $datos;
	$datos = verFal($numero,$caratula,$origen,$voces,$fuente);			
	
}//$result->RecordCount()=0		
$db->Close();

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
?>
	
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.1//EN" "http://www.w3.org/TR/xhtml11/DTD/xhtml11.dtd">
<html xmlns="http://www.w3.org/1999/xhtml" xml:lang="es">
<head>
	<meta http-equiv="content-type" content="text/html; charset=iso-8859-1" />	
	
	
	<title><?php echo "Fallo_".$id; ?></title>
	<link rel="stylesheet" type="text/css" href="css/ventana.css" media="screen"/>
	<script language="javascript" type="text/javascript" src="funciones/cookies.js"></script>
	<script language="javascript" type="text/javascript" src="funciones/menu.js"></script>
	<script language="javascript" type="text/javascript" src="funciones/ajax.js"></script>
	<style>
	.Estilo1 {font-size:xx-small;}
    </style>
	
</head>

<body>
	
	<div id="container">		
		<div id="main">
			<a href="/biblioteca/boletines/funciones/consulta.php?id=<?php echo $id; ?> " target="_self">DESCARGAR</a>			
			<div id="sonDatos"><?php echo bien($datos); ?></div>
			<hr />			
			<div id="esTexto"><?php echo bien($texto);  ?></div>			
			
			<input name="descarga" type="button" value="Descargar" onclick="esWord()" />
		</div><!--main-->
		
		<div id="footer">				
	    <span class="Estilo1">Integramente Desarrollado por: Ing. Amira Eluani - Informática Documental</span>
		</div>
	</div><!--container-->
	
	<script language="javascript" type="text/javascript">
	function esWord(){
		var parametros = "funcion=consultar";		
		var datos = document.getElementById('sonDatos').innerHTML;
		var texto = document.getElementById('esTexto').innerHTML;
		parametros+= "&datos=" + encodeURIComponent(datos);
		parametros+= "&texto=" + encodeURIComponent(texto);
	
		ajax = crearInstancia();   
		if(ajax){
			ajax.abort();
			var url = "funciones/consulta.php";
			ajax.open("POST",url,true); 					
			ajax.onreadystatechange=function(){
				if(ajax.readyState==4 && ajax.status==200){										
					var resp = ajax.responseText; 
					//'<?php echo ' + resp + '?>';
				}//(ajax.readyState==4 && ajax.status==200)
			}//function()
			ajax.setRequestHeader("Content-Type", "application/x-www-form-urlencoded; charset=UTF-8");
			ajax.send(parametros);   
			return;
		}else{alert("No se pudo crear la instancia");}  
		
	}	
	
	
	</script>
	
</body>

</html>
