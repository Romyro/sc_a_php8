<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN" "http://www.w3.org/TR/html4/loose.dtd">
<html>
<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<title>Pasar a Base cc_fallos</title>
<script language="javascript" type="text/javascript" src="/camarasjuris/union/ajax.js"></script>
</head>

<body style="width:700px; padding:0; margin:0 auto; ">
<div style="margin:10px 5px; padding:0; ">
	<form action="" method="get">
	  <label>Id Fallo:</label><br><input type="text" id="id_fallo"><br>
	  <label>N&uacute;mero de Expediente:</label><br><input type="text" id="numero"><br>
	  <label>Tribunal:</label><br><input type="text" id="tribunal"><br>
	  <label>Fecha:</label><br><input type="text" id="fecha"><br>
	  <input type="button" id="enviar" value="Buscar" onClick="busca()">
	  <input type="button" id="borrar" value="Borrar" onClick="borra()">  
	</form>
	<div id="respuesta">
	</div>

</div>
<script type="text/javascript">
function borra(){
	document.getElementById('id_fallo').value = "";
	document.getElementById('numero').value = "";
	document.getElementById('tribunal').value = "";
	document.getElementById('fecha').value = "";
	document.getElementById('id_fallo').focus();
	document.getElementById('respuesta').innerHTML = "";
}

function busca(){
	var bien = 0;
	var parametros = "funcion=buscaenCam";
	var id_fallo = document.getElementById('id_fallo').value;
	parametros+= "&id_fallo=" + id_fallo;	
	var numero = document.getElementById('numero').value;
	parametros+= "&numero=" + numero;		
	var tribunal = document.getElementById('tribunal').value;	
	parametros+= "&tribunal=" + tribunal;	
	var fecha = document.getElementById('fecha').value;	
	parametros+= "&fecha=" + fecha;	
	
	if(id_fallo>0){bien=1; }
    else{
		bien=0;
		if(numero>0 && tribunal!=""){bien=1; }
		else{alert("Ingresar Valores Válidos"); return; }
	}//(id_fallo>0)
	
	if(bien==1){
		alert(parametros);
		ajax = crearInstancia();   
		if(ajax){
			ajax.abort();
			var url = "funciones.php";
			ajax.open("POST",url,true); 
			ajax.onreadystatechange=function(){
			if(ajax.readyState==4 && ajax.status==200){						
				var resp = ajax.responseText; //alert(resp);
				//var r = resp.split("@@");				
				document.getElementById('respuesta').innerHTML = resp;
				
			}//(ajax.readyState==4 && ajax.status==200)
			}//function()
			ajax.setRequestHeader("Content-Type", "application/x-www-form-urlencoded; charset=UTF-8");
			ajax.send(parametros);   
			return;
		}else{alert("No se pudo crear la instancia");} 
	}//(bien=01)
}

</script>
</body>
</html>
