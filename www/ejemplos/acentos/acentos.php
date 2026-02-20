<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN" "http://www.w3.org/TR/html4/loose.dtd">
<html>
<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<script language="javascript" type="text/javascript" src="funciones/ajax.js"></script>

<script language="javascript">
/*

String.prototype.signos = function(){
	//comillas
	//var c = /(\u2018|\u2019|\u201A|\u201B|\u201C|\u201D|\u201E|\u201F|\u2032|\u2033|\u2034|\u2035|\u2036|\u2037)/g;
	var c = /(\u2018|\u2019|\u201A|\u201B|\u201C|\u201D|\u201E|\u201F|\u2032|\u2033|\u2034|\u2035|\u2036|\u2037)/g;
	var s = this.replace(c,'"'); alert(s);
	var cc = /(\u02B9|\u02BA|\u02BB|\u02BC|\u02BD|\u02BE|\u02BF)/g;
	s = this.replace(cc,'"');
	//lineas -
	var l = /(\u2010|\u2011|\u2012|\u2013|\u2014|\u2015)/g;
	s = s.replace(l,'-');
	// &hellip; tres punto ...
	s = s.replace(/\u2026/g,'...')
	//VACIAR href de links
	//s = s.replace(/href=\"(.*)\"/g,'href=""');
	return s;
}
*/

</script>
<title>Documento sin t&iacute;tulo</title>
</head>

<body>
<textarea id="texto">acci&oacute;n</textarea>
<input id="bEnviar" type="button" value="Grabar" class="boton" onClick="signos()">
<div id="sale"></div>



<script language="javascript" type="text/javascript">
function grabar(){
	var texto = $('texto').value;
	var t = texto.signos();
	$('sale').innerHTML = t; return;
	
}



function signos(){
	var tex = $("texto").value;
	var c = /(\u2018|\u2019|\u201A|\u201B|\u201C|\u201D|\u201E|\u201F)/g;
	var t = tex.replace(c,'"'); //alert(s);+
	$('sale').innerHTML = t;
}
</script>
</body>


</html>
