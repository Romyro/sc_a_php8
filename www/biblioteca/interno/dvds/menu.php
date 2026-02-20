<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Strict//EN" "http://www.w3.org/TR/xhtml2/DTD/xhtml1-strict.dtd">
<html xmlns="http://www.w3.org/1999/xhtml" xml:lang="en">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=UTF-8" />
<title>MENU</title>
<script language="javascript" type="text/javascript">
var monthNames = new makeArray(12);
monthNames[0] = "Enero";
monthNames[1] = "Febrero";
monthNames[2] = "Marzo";
monthNames[3] = "Abril";
monthNames[4] = "Mayo";
monthNames[5] = "Junio";
monthNames[6] = "Julio";
monthNames[7] = "Agosto";
monthNames[8] = "Septiembre";
monthNames[9] = "Octubre";
monthNames[10] = "Noviembre";
monthNames[11] = "Diciembre";

// Array de los días
var dayNames = new makeArray(7);
dayNames[0] = "Domingo";
dayNames[1] = "Lunes";
dayNames[2] = "Martes";
dayNames[3] = "Mi&eacute;rcoles";
dayNames[4] = "Jueves";
dayNames[5] = "Viernes";
dayNames[6] = "S&aacute;bado";

var now = new Date();
var year = now.getYear();

if (year < 2000) year = year + 1900;
function makeArray(len)
{
	for (var i = 0; i < len; i++) this[i] = null;
	this.length = len;
}	


</script>

<style type="text/css">


body {text-align:center; font-family:verdana, arial, helvetica, sans-serif; font-size:11px; font-weight:bold; /*font-size:76%*/ color:#000; padding:0; border:0; margin:0; background:#F3F5F7; text-align:center;}

#fecha{
margin-top:30px;
text-align:center;
font-size:10px;
font-weight:bold;
color:#FFFFFF;
}

a {color:#000; text-align:left;}
a:visited {color:#111;}
a:active {color:#222;}
a:hover {
	font-weight:bold;
	color:#FFFFFF;
	text-decoration:none;
	text-align:right;
}


#menu dl {width: 150px; margin: 0 auto; padding: 0 0 10px 0; background: #69c url(imagenes/bottom.gif) no-repeat bottom left;}
#menu dt {margin:0; padding: 10px; font-size: 1.4em; font-weight:bold; color: #fff; border-bottom:1px solid #fff; background: #69c url(imagenes/top.gif) no-repeat top left;}
#menu dd {margin:0; padding:0; color: #fff; font-size: 1em; border-bottom:1px solid #fff; background: #47a;}
#gallery a, #gallery a:visited {color:#fff; text-decoration:none; display:block; padding:5px 5px 5px 20px;
background: url(imagenes/arrow.gif) no-repeat 10px 10px; width:125px;
}
#gallery a:hover {background: #258 url(imagenes/arrowr.gif) no-repeat 11px 10px; color:#9cf;}

ol li {font-size:11px;}

</style>


</head>

<body onload="mueveReloj()">
<div id="menu">
<dl id="gallery">
	<dt>-  VIDEOS  -</dt>
	<dd><a href="buscar.php" target="principal" title="Consultar">&nbsp;Consultar</a></dd>
	<dd><a href="prestar.php" target="principal" title="Prestar">&nbsp;Prestar</a></dd>
	<dd><a href="devolver.php" target="principal" title="Devolver">&nbsp;Devolver</a></dd>
	<dd><a href="cargar.php" target="principal" title="Cargar">&nbsp;Cargar</a></dd>
	<dd><a href="modificar.php" target="principal" title="Modificar">&nbsp;Modificar</a></dd>
	<dd><a href="agregarcopia.php" target="principal" title="Agregar Copia">&nbsp;Agregar Copia</a></dd>
	<dd><a href="borrar.php" target="principal" title="Borrar">&nbsp;Borrar</a></dd>
	<dd><a href="todos.php" target="principal" title="Ver Todos">&nbsp;Ver Todos</a></dd>
	<dd style="height:120px; "><br />
			<div id="fecha">
			<script language="JavaScript">
			<!--
				document.write( dayNames[now.getDay()] + " " + now.getDate() + " de " + monthNames[now.getMonth()] + " " +" de " + year);
			// -->
			</script>
			</div><!--fecha--> 	<br />
			<div id="capareloj" style="font-size:10px; color:#ffffff; font-family:verdana,arial,helvetica; font-weight:bold;"></div>
	</dd>
</dl>
</div>





</body>
</html>
<script language="javascript" type="text/javascript">
function mueveReloj(){
    momentoActual = new Date()
    hora = momentoActual.getHours()
	if (hora<10) hora = "0" + hora
    minuto = momentoActual.getMinutes()
	if (minuto<10) minuto = "0" + minuto
    segundo = momentoActual.getSeconds()
	if (segundo<10) segundo = "0" + segundo
    horaImprimible = hora + " : " + minuto + " : " + segundo
    cambiaTexto(horaImprimible)
	setTimeout("mueveReloj()",1000) 
} 

function cambiaTexto(nuevaHora){
	xInnerHtml('capareloj',nuevaHora)	
}

/* relojdhtml.js compiled from X 4.0 with XC 0.27b. Distributed by GNU LGPL. For copyrights, license, documentation and more visit Cross-Browser.com */
var xOp7Up,xOp6Dn,xIE4Up,xIE4,xIE5,xNN4,xUA=navigator.userAgent.toLowerCase();if(window.opera){var i=xUA.indexOf('opera');if(i!=-1){var v=parseInt(xUA.charAt(i+6));xOp7Up=v>=7;xOp6Dn=v<7;}}else if(navigator.vendor!='KDE' && document.all && xUA.indexOf('msie')!=-1){xIE4Up=parseFloat(navigator.appVersion)>=4;xIE4=xUA.indexOf('msie 4')!=-1;xIE5=xUA.indexOf('msie 5')!=-1;}else if(document.layers){xNN4=true;}xMac=xUA.indexOf('mac')!=-1;function xGetElementById(e){if(typeof(e)!='string') return e;if(document.getElementById) e=document.getElementById(e);else if(document.all) e=document.all[e];else e=null;return e;}function xInnerHtml(e,h){if(!(e=xGetElementById(e)) || !xStr(e.innerHTML)) return null;var s = e.innerHTML;if (xStr(h)) {e.innerHTML = h;}return s;}function xStr(s){for(var i=0; i<arguments.length; ++i){if(typeof(arguments[i])!='string') return false;}return true;}



</script>
