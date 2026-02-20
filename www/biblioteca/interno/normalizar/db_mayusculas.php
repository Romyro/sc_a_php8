<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN" "http://www.w3.org/TR/html4/loose.dtd">
<html>
<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<title>May&uacute;sculas DB</title>

<script language="javascript" type="text/javascript" src="funciones/ajax.js"></script>

<style>
body{width:90%; margin:10px auto; padding:0; }

</style>
</head>

<body>
<div id="Respuesta"></div><!--Respuesta-->


<script language="javascript" type="text/javascript">
sonMayusculas();
//crearDiccionario();


function sonMayusculas(){
	//$('Respuesta').innerHTML = "Buscando...";
	var parametros = "funcion=sonMayusculas";
	ajax = crearInstancia();   
	if(ajax){
		ajax.abort();
		var url = "funciones/db_mayusculas.php";
		ajax.open("POST",url,true);  
		ajax.onreadystatechange=function(){
			if(ajax.readyState==4 && ajax.status==200){
				var resp = ajax.responseText; 
				document.getElementById('Respuesta').innerHTML = resp;
			}//(ajax.readyState==4 && ajax.status==200)
		}//function()
		ajax.setRequestHeader("Content-Type", "application/x-www-form-urlencoded; charset=UTF-8");
		ajax.send(parametros); 
		return; 
	}//ajax	
}

function crearDiccionario(){
	//$('Respuesta').innerHTML = "Buscando...";
	var parametros = "funcion=crearDiccionario";
	ajax = crearInstancia();   
	if(ajax){
		ajax.abort();
		var url = "funciones/db_mayusculas.php";
		ajax.open("POST",url,true);  
		ajax.onreadystatechange=function(){
			if(ajax.readyState==4 && ajax.status==200){
				var resp = ajax.responseText; 
				document.getElementById('Respuesta').innerHTML = resp;
			}//(ajax.readyState==4 && ajax.status==200)
		}//function()
		ajax.setRequestHeader("Content-Type", "application/x-www-form-urlencoded; charset=UTF-8");
		ajax.send(parametros);
		return;  
	}//ajax	
}

</script>

</body>
</html>
