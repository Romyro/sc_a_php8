<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN"
"http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml" lang="en" xml:lang="en">
<head>
	<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
	<meta http-equiv="Expires" content="0">
	<meta http-equiv="Pragma" content="no-cache">
	<meta http-equiv="cache-control" value="no-cache, no-store, must-revalidate">
	<meta http-equiv="Expires" content="Mon, 01 Jan 1990 00:00:01 GMT">
	<title>ACENTOS</title>
	
	<link href="css/estilo.css" rel="stylesheet" type="text/css" media="screen" />
	<link href="css/menu.css" rel="stylesheet" type="text/css" media="screen" />
	<script language="javascript" type="text/javascript" src="funciones/ajax.js"></script>
	<script language="javascript" type="text/javascript" src="funciones/menu.js"></script>
    
</head>
<body>
<div id="cuerpo">
	<div id="header"></div>
	<div id="contenedor">
		<div id="izquierda">&nbsp;</div><!--izquierda-->		
		<div id="derecha">
			<table width="100%"  border="1" cellspacing="0" cellpadding="0">
			  <tr>
				<td width="9%"><label class="te">Texto</label></td>
				<td width="91%">
					<textarea name="texto" rows="10" id="texto" class="area"></textarea>
				</td>
			  </tr>
			 
			  <tr>
				<td colspan="2" align="center">
					<input name="b1" type="button" id="b1" class="boton" value="Aceptar - Post" onclick="busca1()" />
					<input name="b2" type="button" id="b2" class="boton" value="Aceptar - Get" onclick="busca2()" />
					<input name="b3" type="button" id="b3" class="boton" value="JS No Obstructivo" />
				</td>
			  </tr>
			</table>
			
			<div id="esRespuesta"></div>
		
		</div><!--derecha-->
	</div><!--contenedor-->
	<div id="footer">PIE</div>
</div><!--cuerpo-->

</body>
</html>

<script language="javascript" type="text/javascript">

window.onload = mensaje;

function mensaje(){
	var o = document.getElementById('b3');
	o.onclick = function(){alert("HOLA");}
}


function busca1(){
	var cadena = document.getElementById('texto').value;	
	if(cadena!=""){
		var parametros = "funcion=busca1";
		parametros+= "&cadena=" + encodeURIComponent(cadena);
   		ajax = crearInstancia();   
    	if(ajax){
                ajax.abort();
                var url = "funciones/acentos.php";
                ajax.onreadystatechange=eBusca1;
                ajax.open("POST",url,true);       
                ajax.send(parametros);       
    	}else{alert("No se pudo crear la instancia");}   
	}else{
		alert("Ingresar Texto");
	}
}    


function eBusca1(){//método POST
    if(ajax.readyState==1){
        ajax.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
    }
    if(ajax.readyState==4){
        if(ajax.status==200){
            respuesta = ajax.responseText;
            resp =decodeURIComponent(respuesta);
			//resp =respuesta;
            re = resp.replace(/\n/g, "");
     		re = re.replace(/\\/g, "");
            re = re.split("@@");
            var valor1 = re[0];
            var valor2 = re[1];
			document.getElementById('esRespuesta').innerHTML = valor1;
        }
    }
}


function busca2(){ //método GET
	var cadena = document.getElementById('texto').value;	
	if(cadena!=""){
		ajax = crearInstancia();   
		if(ajax){
			ajax.abort();
			var parametros = "funcion=busca2";
			parametros+= "&cadena=" + encodeURIComponent(cadena);
			var url = "funciones/acentos.php?" + parametros;
			ajax.onreadystatechange=eBusca2;
			ajax.open("GET",url,true);       
			ajax.send(null);       
		}else{alert("No se pudo crear la instancia");}    
	}   
}

function eBusca2(){//método GET
    if(ajax.readyState==4){
        if(ajax.status==200){
            resp = ajax.responseText; 
			resp = decodeURIComponent(resp);
           	re = resp.replace(/\n/g, "");
     		re = re.replace(/\\/g, "");
            re = re.split("@@");
			valor1= re[0];
			document.getElementById('esRespuesta').innerHTML = valor1;
        }
    }
}

	

</script>
