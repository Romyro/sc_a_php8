<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN" "http://www.w3.org/TR/html4/loose.dtd">
<html>
<head>

<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">

<script language="javascript" src="funciones/ajax.js" type="text/javascript"></script>
<title>Reparaciones</title>
</head>

<body>
<div id="contenedor">
	<p>Modifica las ubicaciones cargadas por las Cámaras
	   <br>Lee campo cc_fallos.ubicacion, analiza y si corresponde carga los datos en
	   <br>cc_fallos.tipo, cc_fallos.libro y cc_fallos.fojas	
	</p>
	
	<div id="esRespuesta">
	
	</div>
	
	

</div><!--id="contenedor"-->
<script>
leer();
function leer(){
	var parametros = "funcion=leer"; //alert("p: "+parametros);	
	ajax = crearInstancia();   	
	if(ajax){
		ajax.abort();
		var url = "funciones/ubicacion.php";
		ajax.open("POST",url,true); 
		ajax.onreadystatechange=function(){
		if(ajax.readyState==4 && ajax.status==200){
			var res = ajax.responseText; //alert(res); return;
			if(res!=""){//echo $can."@@".$m."@@".$n."@@".$nm;
				var r = res.split("@@");
				var salida = "<br>Registros encontrados: " + r[0];
				salida+= "<br>Registros modificados: " + r[1];
				salida+= "<br>Registros sin modificar: " + r[2];
				salida+= "<hr>Listado sin modificar<br> " + r[3];
				$('esRespuesta').innerHTML = salida;
				
				
				//var esSql = re[0];
				//var encontrados = r[1];
				
			}													
		}//(ajax.readyState==4 && ajax.status==200)
		}//function()
		ajax.setRequestHeader("Content-Type", "application/x-www-form-urlencoded; charset=UTF-8");
		ajax.send(parametros);   
		return;
	}//else{alert("No se pudo crear la instancia");}  
}

</script>
</body>
</html>
