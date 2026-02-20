<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN" "http://www.w3.org/TR/html4/loose.dtd">
<html>
<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<title>Documento sin t&iacute;tulo</title>
</head>

<body>
<input name="entrada" type="text" id="entrada">
<input name="salida" type="text" id="salida">
<input name="aceptar" type="button" value="aceptar" onClick="sinAcentos()">
</body>
</html>
<script language="javascript" type="text/javascript">

function sinAcentos(){
	var cadena = document.getElementById('entrada').value;
	cadena = cadena.replace(/[á|Á]/g,"A");
	cadena = cadena.replace(/[é|É]/g,"E");
	cadena = cadena.replace(/[í|Í]/g,"I");
	cadena = cadena.replace(/[ó|Ó]/g,"O");
	cadena = cadena.replace(/[ú|Ú]/g,"U");
	document.getElementById('salida').value = cadena;
	//cadena = cadena.replace(/[áéíóúÁÉÍÓÚ]/g,"1");
	//alert(cadena);
	//var acentos=/[áéíóúÁÉÍÓÚ]/g;
	//return t.replace(acentos,function($1){
		//return eval("uni"+$1.charCodeAt(0));});
}
</script>