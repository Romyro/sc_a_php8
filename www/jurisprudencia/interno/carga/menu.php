<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN"
"http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml" lang="en" xml:lang="en">
<head>
	<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
	<meta http-equiv="Expires" content="0" />
	<meta http-equiv="Pragma" content="no-cache" />
	<meta http-equiv="cache-control" value="no-cache, no-store, must-revalidate" />
	<meta http-equiv="Expires" content="Mon, 01 Jan 1990 00:00:01 GMT" />
	<title>JURISPRUDENCIA: MEN&Uacute; DE CARGA</title>
	
	<link href="css/estilos.css" rel="stylesheet" type="text/css" media="screen" />
	<link href="css/menu.css" rel="stylesheet" type="text/css" media="screen" />
	<script language="javascript" type="text/javascript" src="funciones/ajax.js"></script>
	<script language="javascript" type="text/javascript" src="funciones/menu.js"></script>
	<script language="javascript" type="text/javascript" src="funciones/cookies.js"></script>
	    
</head>
<body>
<div id="cuerpo">
	<div id="titulo">JURISPRUDENCIA: MEN&Uacute; PRINCIPAL</div>
	<div id="contenedor">
		<form action="" method="get" name="f1" id="f1"></form>
		
		<div id="izquierda">Cargando Men&uacute;...</div><!--izquierda-->
		
		<div id="derecha">
		
		</div><!--derecha-->
	</div><!--contenedor-->

	<!--
    <div id="footer">
		- Inform&aacute;tica Documental -	
	</div>
    -->

</div><!--cuerpo-->

</body>
</html>
<script language="javascript" type="text/javascript">


var estado = leerCookie();
//alert(estado);

if(estado==false){
	document.f1.action="../index.php";
	document.f1.submit();
}else{
	menu();//setTimeout('instancias()',500); //tribunal.js
}



</script>
