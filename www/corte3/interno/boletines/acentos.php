<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN" "http://www.w3.org/TR/html4/loose.dtd">
<html>
<head>
<!--<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />-->
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<title>Documento sin t&iacute;tulo</title>
<script language="javascript" type="text/javascript" src="funciones/ajax.js"></script>
</head>

<body>
<input name="texto" type="text" id="texto">
<input name="boton" type="button" id="btn" value="Aceptar">
<div id="acentos"></div>
</body>
</html>

<script language="javascript" type="text/javascript">
window.onload = function(){
	//document.getElementById('btn').onclick = helloWorld;
	b = document.getElementById('btn');
	b.onclick = acentos;
}

function acentos(){
	var texto = document.getElementById('texto').value;
	alert(texto);
	
	var parametros = "texto=" + texto;
	parametros += "&funcion=graba";			
	ajax = crearInstancia();	
	if(ajax){
		var url = "funciones/acentos.php";	
		//alert(parametros);	
		ajax.onreadystatechange=function(){
			if(ajax.readyState==1){ajax.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");}
			if(ajax.readyState==4){
					resp = ajax.responseText;
					re = resp.replace(/\n/g, "");
					alert(re);
					//document.getElementById('acentos').innerHTML = re;
			}//ajax.readyState==4
		}//function
		ajax.open("POST",url,true);		
		ajax.send(parametros);		
	}//ajax	
}
	
</script>
