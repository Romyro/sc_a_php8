<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN" "http://www.w3.org/TR/html4/loose.dtd">
<html><head>
    <meta http-equiv="content-type" content="text/html; charset=utf-8">
    <title>TESAURO</title>
	<script type="text/javascript" src="funciones/ajax.js"></script>
</head>

<div id="contenedor">
	<h1>TESAURO</h1>
	<label>Buscar Agregados Distintos</label>&nbsp;&nbsp;
	<input id="bBusca" type="button" value="Buscar" onClick="buscar()">
	<div id="respuesta"></div>
</div>
<!--contenedor-->	
<script language="javascript" type="text/javascript">
function buscar(){
	var parametros = "funcion=busca";
	ajax = crearInstancia();   
	if(ajax){
	  ajax.abort();
	  var url = "funciones/actualiza.php";
	  ajax.open("POST",url,true);   
	  ajax.onreadystatechange=function(){
	  	  if(ajax.readyState==4 && ajax.status==200){
			  var resp = ajax.responseText;  //alert(resp); return
			  document.getElementById('respuesta').innerHTML = resp;
			 // resp = resp.replace(/\n/g, '');			  
		  }//(ajax.readyState==4 && ajax.status==200)
	  }//function()
	  ajax.setRequestHeader("Content-Type", "application/x-www-form-urlencoded; charset=UTF-8");
	  ajax.send(parametros);   
	  return;
	}//if(ajax)	
}

</script>
</body>
</html>

