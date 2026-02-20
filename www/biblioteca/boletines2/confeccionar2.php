<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN" "http://www.w3.org/TR/html4/loose.dtd">
<html>
<head>
<meta http-equiv="Content-type" content="text/html; charset=utf-8" />
<title>Texto para Boletín</title>
<script language="javascript" type="text/javascript" src="/biblioteca/boletines2/funciones/ajax.js"></script>
<style>
*{font-family:Arial, Helvetica, sans-serif; font-size:16px; margin:0; padding:0; }
html{width:100%; }
body{width:98%; margin:0 auto; background-color:#FFFFFF; }
#contenedor{width:98%; margin:0.5% 0.5%; padding:0.5% 0.5%; }
#top, #cuerpo, #pie{border:1px solid #000000; padding:5px; margin:5px; }
#respuesta{margin:15px 0; }

</style>
</head>
<body>
<div id="contenedor">
<div id="top">TOP</div>
<div id="cuerpo">
	<div id="datos"><label>Base de Datos: </label>
	  <select id="tabla">
        <option value="SC1">SALA UNO</option>
        <option value="1CC1">1CC1</option>
		<option value="1CC2">1CC2</option>
		<option value="1CC3">1CC3</option>
		<option value="1CC4">1CC4</option>
		<option value="1CC5">1CC5</option>
		<option value="1CF1">1CF1</option>
		<option value="2CC1">2CC1</option>
      </select> <label>Número: </label><input id="numero" type="text"> <input id="busca" type="button" value="Buscar"><input id="limpia" type="button" value="Limpiar">
    </div>
	<div><xmp>
		<div style='font-size:12px; font-weight:normal; margin:10px 0 25px 0; font-style:italic; '> </div>
	</xmp></div>
	<div id="respuesta"></div>
	
</div><!--cuerpo-->

<div id="pie">PIE</div>

</div><!--contenedor-->
</body>
</html>


<script type="text/javascript" language="javascript">


window.onload=function(){
	$('numero').focus();
	$('busca').onclick = buscar;
	$('limpia').onclick = function(){
		$('numero').value = ""; 
		$('numero').focus();
		$('respuesta').innerHTML = "";
	}
}

function $(element) {
	var element = document.getElementById(element);
  	return element;
}

function buscar(){
	var tabla = $('tabla').value;
	var num = $('numero').value.trim();
	if(num==""){ $('numero').focus(); return; }
	var parametros = "funcion=buscar2&tabla=" + tabla;
	parametros+= "&num=" + num;
	//alert(parametros);	//return;
	ajax = crearInstancia();   
	if(ajax){
		ajax.abort();
		var url = "funciones/confeccionar.php";
		ajax.open("POST",url,true);   
		ajax.onreadystatechange=function(){
		if(ajax.readyState==4 && ajax.status==200){  
			resp =ajax.responseText; //alert(resp); return;
			resp = resp.trim();
			$('respuesta').innerHTML = resp;
			//re = resp.replace(/\n/g, "");  //reemplazar saltos de página
			//re = re.replace(/\\/g, ""); //reemplazar slash delante de comillas
			
		}//(ajax.readyState==4 && ajax.status==200)
		}//function
		ajax.setRequestHeader("Content-Type", "application/x-www-form-urlencoded; charset=UTF-8");
		ajax.send(parametros);   
	}//(ajax)			
}
</script>
</body>
</html>
