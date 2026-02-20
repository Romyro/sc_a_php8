<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN"
"http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml" lang="en" xml:lang="en">
<head>
	<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
	<meta http-equiv="Expires" content="0" />
	<meta http-equiv="Pragma" content="no-cache" />
	<meta http-equiv="cache-control" value="no-cache, no-store, must-revalidate" />
	<meta http-equiv="Expires" content="Mon, 01 Jan 1990 00:00:01 GMT" />
	<title>JURISPRUDENCIA: FALLO COMPLETO</title>
	
	<link href="css/estilo.css" rel="stylesheet" type="text/css" media="screen" />
	<script language="javascript" type="text/javascript" src="funciones/ajax.js"></script>
	<script language="javascript" type="text/javascript" src="funciones/cookies.js"></script>
	<script language="javascript" type="text/javascript" src="funciones/fallos.js"></script>
    
</head>
<body>
<div id="cuerpo">
<div id="titulo">FALLO COMPLETO</div>
	<div id="contenedor">
	</div><!--contenedor-->

	<!--<div id="footer">- Inform&aacute;tica Documental -	</div>-->

</div><!--cuerpo-->
</body>
</html>

<script language="javascript" type="text/javascript">

function changeIframeSrc(id, url) {
    var el = document.getElementById(id);
    if (el && el.src) {
        el.src = url;
        return false;
    }
    return true;
}



//var estado = leerCookie();//alert(estado);


if(estado==false){
//	document.f1.action="../index.php";
//	document.f1.submit();
}else{
	accionFIni = '<?php echo $_GET["accionF"]; ?>';
	document.getElementById('accionF').value = "acotarF";	
	var accionS = '<?php echo $_GET["accionS"]; ?>';
	document.getElementById('accionS').value = accionS;
	var fallo = '<?php echo $_GET["fallo"]; ?>';
	document.getElementById('fallo').value = fallo;	
	var sTribunal = '<?php echo $_GET["sTribunal"]; ?>';
	document.getElementById('sTribunal').value = sTribunal;	
	buscaF(); //fallos.js
}

</script>
