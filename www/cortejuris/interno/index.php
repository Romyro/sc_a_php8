<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN" "http://www.w3.org/TR/html4/loose.dtd">
<html>
<head>
<?php include('funciones/ip.php'); $ip = getRealIpAddr(); ?>
<title>JURISPRUDENCIA</title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<meta http-equiv="expires" cuerpo="-1" >
<meta http-equiv= "pragma" cuerpo="no-cache" >
<meta name="language" cuerpo="ES">

<link rel="stylesheet" href="css/base.css" type="text/css" media="all" >

<script language="javascript" type="text/javascript" src="funciones/cookies.js"></script>
<script language="javascript" type="text/javascript" src="funciones/loguin.js"></script>
<script language="javascript" type="text/javascript" src="funciones/jueces.js"></script>		
</head>

<body>
<div id="contenedor">
	<div id="top"><h1><span id="nombreTri"></span></h1></div>
	<div id="datosTop"><span id="tribunal">Tribunal</span>&nbsp;&nbsp;|&nbsp;&nbsp;<span id="ip"><?php echo $ip ?></span>&nbsp;&nbsp;</div>
	<div id="menuh">
		<ul><li><a href="/cortejuris/interno/jurisprudencia.php" title="Jurisprudencia" target="_self" >Jurisprudencia</a></li>
			<!--<li><a href="/cortejuris/interno/jurisprudencia.php" title="Indemnizaciones" target="_self">Indemnizaciones</a></li>-->
			<li><a href="/cortejuris/externo/index.php" title="Consultar" target="_blank">Consultas</a></li>
			<li><a href="http://www.jus.mendoza.gov.ar/jurisprudencia/tesauro/tesauro.php" title="Tesauro" target="_blank">Tesauro</a></li>		
		</ul>
	</div><!--menuh-->

	<div id="cuerpo"><form action="loguin.php" method="post" id="f1" name="form"></form></div>
	<div id="pie"></div>
</div><!--contenedor-->
<script language="javascript" type="text/javascript">
window.onload = function (){	
	var estado = checkCookie();
	if(estado=="false" || estado==false){
		document.getElementById('f1').action = "loguin.php";
		document.getElementById('f1').submit();
	}else{
		var e = estado.split("|");
		var usuario = e[0];
		var tribunal = e[1];
		var T = tribunal.split("=");
		var tri = T[1];
		verTribunal(tri); //jueces.js		
	}
}
</script>
</body>
</html>
