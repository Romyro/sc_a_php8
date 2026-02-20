<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN" "http://www.w3.org/TR/html4/loose.dtd">
<html>
<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<title>FECHAS</title>
<script language="javascript" type="text/javascript" src="/biblioteca/interno/axo1/funciones/ajax.js"></script>
<style>
*{margin:0; padding:0; font-family:Arial, Helvetica, sans-serif; }
body{width:98%; margin:5px auto; }
#top, #cuerpo, #pie{margin:10px 0; padding:5px; border:1px solid #000000; }
#cuerpo{font-size:15px; }


</style>
</head>

<body>
<div id="top">TOP</div>
<div id="cuerpo">
  <div id="contenido">
		<h4>Expresiones Regulares - Fechas</h4>
		<p><a href="http://sergiorazza.blogspot.com.ar/2010/07/validacion-de-fechas-con-expresiones_11.html" title="fechas" target="_blank">http://sergiorazza.blogspot.com.ar/2010/07/validacion-de-fechas-con-expresiones_11.html</a>
</p>
<p>&nbsp;</p>
		<p><b>Formato (MM/dd/yyyy):</b><br>
([1-9]|1[012])[- /.]([1-9]|[12][0-9]|3[01])[- /.](19|20)\d\d<br>
<br>
<b>Formato (dd/MM/yyyy):</b><br>
(0[1-9]|[12][0-9]|3[01])[- /.](0[1-9]|1[012])[- /.](19|20)\d\d<br>
<br>
Por supuesto estas validaciones son muy b&aacute;sicas, y no contempla la cantidad de d&iacute;as del mes as&iacute; como tampoco el manejo de a&ntilde;os bisiestos, por ello, para validaciones mas estrictas podemos usar las siguientes expresiones regulares bastante mas complejas:<br>
<br>
<b>Formato (MM/dd/yyyy):</b><br>
^(?:(?:(?:0?[13578]|1[02])(\/|-)31)|(?:(?:0?[1,3-9]|1[0-2])(\/|-)(?:29|30)))(\/|-)(?:[1-9]\d\d\d|\d[1-9]\d\d|\d\d[1-9]\d|\d\d\d[1-9])$|^(?:(?:0?[1-9]|1[0-2])(\/|-)(?:0?[1-9]|1\d|2[0-8]))(\/|-)(?:[1-9]\d\d\d|\d[1-9]\d\d|\d\d[1-9]\d|\d\d\d[1-9])$|^(0?2(\/|-)29)(\/|-)(?:(?:0[48]00|[13579][26]00|[2468][048]00)|(?:\d\d)?(?:0[48]|[2468][048]|[13579][26]))$<br>

<br>
<b>Formato (dd/MM/yyyy):</b><br>
^(?:(?:0?[1-9]|1\d|2[0-8])(\/|-)(?:0?[1-9]|1[0-2]))(\/|-)(?:[1-9]\d\d\d|\d[1-9]\d\d|\d\d[1-9]\d|\d\d\d[1-9])$|^(?:(?:31(\/|-)(?:0?[13578]|1[02]))|(?:(?:29|30)(\/|-)(?:0?[1,3-9]|1[0-2])))(\/|-)(?:[1-9]\d\d\d|\d[1-9]\d\d|\d\d[1-9]\d|\d\d\d[1-9])$|^(29(\/|-)0?2)(\/|-)(?:(?:0[48]00|[13579][26]00|[2468][048]00)|(?:\d\d)?(?:0[48]|[2468][048]|[13579][26]))$	</p>
<p>&nbsp;</p>
		<p><b>Formato dd/mm/yyyy</b><br>
		  ^(0?[1-9]|[12][0-9]|3[01])[\/](0?[1-9]|1[012])[\/](19|20)\d{2}$<br>
	</p>
<p>&nbsp;</p>
		<p><b>Formato yyyy/mm/dd</b><br>(19|20)\d{2}[-/.](0[1-9]|1[012])[-/.](0[1-9]|[12][0-9]|3[01])</p>         
<p>&nbsp;</p>  
	<div id="ejemplo">
		<label>Fecha: </label><input id="fecha" type="text" >
	
	</div><!--ejemplo-->
  </div><!--contenido-->
</div><!--cuerpo-->
<div id="pie">PIE</div>

<script language="javascript" type="text/javascript">
window.onload = function(){	
	$('fecha').onclick = formaFecha;
	//$('fecha')
}


function formaFecha(event){ //alert(event.type);
	var evento = window.event || event; 
	var tecla = evento.charCode || evento.keyCode;  //alert("tecla: " + tecla); // return;	
	var chCode = ('charCode' in evento) ? evento.charCode : evento.keyCode; 
	var te = String.fromCharCode(tecla); //alert(te); //return;
	var o = (typeof evento.target !== "undefined")? evento.target : evento.srcElement;
	var id = o.id;	//alert(id); return;*/	
	var te = $('fecha').value;
	var patron = /^(0[1-9]|[12][0-9]|3[01])[\/](0[1-9]|1[012])[\/]((20[01][0-9])|(199[0-9]))$/;
	if(tecla==35 || tecla==36 || tecla==37 || tecla==39 || tecla==13 || tecla==9 || tecla==8 || tecla==32){return true; }
	else{
		alert(patron.test(te));
		return patron.test(te);
	}
}
</script>
</body>
</html>
