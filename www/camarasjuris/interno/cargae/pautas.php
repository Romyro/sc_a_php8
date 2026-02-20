<?php 
/*include('funciones/ip.php');
$ip="";
$ip = getRealIpAddr();
if($ip==""){header("Location: http://www.jus.mendoza.gov.ar"); exit; }
*/
?>
<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN" "http://www.w3.org/TR/html4/loose.dtd">
<html>
<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<meta http-equiv="expires" content="0" >
<meta http-equiv="Pragma" content="no-cache" >
<meta http-equiv="Cache-control" content="no-cache">

<link rel="stylesheet" href="css/base.css" type="text/css" media="all">
<link rel="stylesheet" href="css/estilos.css" type="text/css" media="all">
<!--
<script language="javascript" type="text/javascript" src="funciones/ajax.js"></script>
<script language="javascript" type="text/javascript" src="funciones/loguin.js"></script>
<script language="javascript" type="text/javascript" src="funciones/cookies.js"></script>
<script language="javascript" type="text/javascript" src="funciones/jueces.js"></script>-->
<title>PAUTAS</title>
<style>
#sonPautas{padding:20px; }
#sonPautas p{font-size:15px; text-indent:0px; margin:5px; padding:0;  }
#sonPautas p.pauta{font-weight:bold; margin:15px 5px 7px 5px; }
/*
td{background-color:transparent; border:1px solid #000000; }
.lateral{background-color:#808080; width:250px; }
.contenido{text-align:center; width:450px;}
.sup{margin:10px 0 0 0; padding:10px 10px 5px 10px; }
.inf{margin:1px 0 10px 0; padding:10px 0 0 0; border-top:1px solid #EAEAEA; text-align:center; }
label{font-family:Arial, Helvetica, sans-serif; font-size:12px; color:#EAEAEA; font-weight:bold; padding:0 0 0 2px; }
input{width:99.1%; margin:2px 0 10px 0; }
.inf input{width:45%; }*/
</style>

</head>
<body>

<div id="contenedor">
<div id="top">
	<h1 id="nombreTri"><span>PAUTAS PARA LA REDACCI&Oacute;N DE SUMARIOS</span></h1>
	<div id="datosTop" class="derecha"><span id="tribunal"></span>&nbsp;&nbsp;&nbsp;&nbsp;<span id="ip"><?php echo $ip; ?></span></div>
</div>
<div id="menuh"><a id="ancla" name="ancla"> </a>
	<ul><li><a href="index.php" title="Inicio" target="_self">Inicio</a></li>				
		<li><a href="carga.php" title="Carga" target="_self">Carga</a></li>
		<li><a href="consulta.php" title="Consultas" target="_self">Consultas</a></li>
		<li><a class="activo" href="pautas.php" title="Pautas" target="_self">Pautas de Sumarizaci&oacute;n</a></li>
	</ul>
</div><!--menuh-->


<div id="cuerpo">
	<div id="sonPautas">
		
		<p class="pauta">DOCTRINA &Uacute;NICA</p>
		<p>Cada sumario debe contener una sola doctrina. En consecuencia, se deben elaborar tantos sumarios como doctrinas surjan del fallo. Para elllo el elaborador del sumario, luego de leer la sentencia, debe desentra&ntilde;ar cada uno de los temas que se tratan, y una vez individualizados, redactar un sumario par cada uno de ellos. </p>
		<p class="pauta">AUTONOM&Iacute;A O AUTOSUFICIENCIA</p>
		<p>Los sumarios de jurisprudencia deben contener conceptos que se valgan por s&iacute; mismos sin necesidad de recurrir para su compresi&oacute;n a la lectura del fallo, o a otros sumarios del mismo. </p>
		<p class="pauta">GENERALIDAD</p>
		<p>Debe darse un sentido generalizado al contendio del sumario, de manera que no s&oacute;lo se adapte al caso concreto, sino que pueda ser aplicado a otros similares. </p>
		<p class="pauta">ABSTRACCI&Oacute;N</p>
		<p>Todo sumario jurisprudencial debe ser atemporal, aespacial y apersonal. Es decir, que para la elaboraci&oacute;n del mismo deben dejarse de lado los datos de tiempo, lugar y personas o cosas que fueron tratados en la sentencia, y que no guardan relaci&oacute;n directa e inmediata con la doctrina expresada en el sumario.<br>
	    La aplicaci&oacute;n de esta pauta depender&aacute; de cada rama del derecho, ya que existen algunas que presentan mayor grado de casuismo que otras, como es el derecho penal o el laboral.</p>
		<p class="pauta">HECHOS RELEVANTES</p>
		<p>En los sumarios de jurisprudencia no deben mencionarse los presupuestos de hecho descriptos en la sentencia, salvo que los mismos tengan relevancia jur&iacute;dica y su descripci&oacute;n contribuya a precisar la interpretaci&oacute;n judicial. Para determinar si los hechos son o no relevantes, cabe preguntarse si haciendo abstracci&oacute;n de ellos, el sumario pierde o no entidad o sentido jur&iacute;dico. </p>
		<p class="pauta">BREVEDAD Y CONSICI&Oacute;N</p>
		<p>La comprensi&oacute;n de un texto est&aacute; en directa relaci&oacute;n con la extensi&oacute;n de las frases utilizadas, por ello, &eacute;stas deben ser breves y concisas. </p>
		<p class="pauta">CLARIDAD Y CONCRECI&Oacute;N</p>
		<p>La informaci&oacute;n dada por el sumario debe ser expresada en forma sencilla, directa y utilizando un vocabulario jur&iacute;dico adecuado, permitiendo la compresi&oacute;n del mismo con la primera lectura. Para ello es fundamental que el sumario sea concreto, es decir, que se deben evitar las cuestiones que no son esenciales, dejando de lado todo lo accesorio.</p>
		<p class="pauta">FIDELIDAD</p>
		<p>El sumario correctamente confeccionado debe prescindir de todad interpretaci&oacute;n o apreciaci&oacute;n personal que desvirt&uacute;e lo expresado por el magistrado de la sentencia. </p>
		<p class="pauta">SUMARIO TEXTUAL</p>
		<p>Nada impide que un p&aacute;rrafo textual del fallo, se utilice como sumario, siempre que re&uacute;na la totalidad de las pautas para la redacci&oacute;n del mismo.</p>
		<p class="pauta">T&Iacute;TULOS</p>
		<p>El t&iacute;tulo que se asigne al sumario debe tener una perfecta correspondencia con el mismo. El t&iacute;tulo debe reflejar el contenido tem&aacute;tico del sumario, y no el de la sentencia.<br>
		Las voces que se utilicen en el t&iacute;tulo deben ordenarse de lo general a lo particular.</p>
	</div><!--sonPautas-->
	
</div><!--cuerpo-->

<br>&nbsp;<br>
<div id="pie"><p>Desarrollo, Diseño y Programación: <a href="mailto:aeluani@jus.mendoza.gov.ar">Ing. Amira Eluani</a></p></div><!--pie-->

</div><!--contenedor-->


<script language="javascript" type="text/javascript" >
/*
window.onload = function(){
	document.getElementById('usuario').onkeyup = salta;
	document.getElementById('clave').onkeyup = salta;
	var estado = checkCookie(); //alert(estado); 
	if(estado=="false" || estado==false){
		document.getElementById('cuerpo').style.display = "block";
		document.getElementById('usuario').focus();	
	}else{
		var e = estado.split("|");
		var usuario = e[0];
		var tribunal = e[1];
		var T = tribunal.split("=");
		var tri = T[1];
		document.getElementById('cuerpo').style.display = "none";
		//verTribunal(tri);	//jueces.js
		var ip = document.getElementById('ip').innerHTML;
		alert("BIENVENDIDO!!\nSu ip es: " + ip);
		document.getElementById('f1').action = "carga.php";
		document.getElementById('f1').submit();
	}
}

// teclas: 
// 8=Borra Uno Hacia Atrás; 9=Tabulador; 13=Enter;
// 32=Espacio; 35=Fin; 36=Inicio; 37=Flecha Atrás; 38=Flecha Arriba; 39=Flecha Adelante; 40=Flecha Abajo;
// 46=Punto "."; 47=Barra "/";
function salta(event){
	var evento = window.event || event; 
	var tecla = evento.charCode || evento.keyCode;  //alert("tecla: " + tecla); // return;	
	var o = (typeof evento.target !== "undefined")? evento.target : evento.srcElement;
	var id = o.id;	//alert(id); return;
	if(tecla==40 || tecla==13 || tecla==9){
		if(id=="usuario"){document.getElementById('clave').focus(); }
		if(id=="clave"){validarUsuario(); }
	}
	return;	
}
*/
</script>

</body>
</html>
