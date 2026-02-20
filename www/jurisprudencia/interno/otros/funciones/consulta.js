function consultar(){
	document.getElementById('procesando').style.display = 'block';
	document.getElementById('esRespuesta').style.display = 'none';
	document.getElementById('esCantidad').innerHTML = '';
	document.getElementById('esRegistro').innerHTML = '';
	var mostrar = document.getElementById('mostrar').value;
	var desde = document.getElementById('desde').value;
	var libre = document.getElementById('libre').value;
	var voces = document.getElementById('voces').value;		
	var materia = document.getElementById('sMateria').value;	
	var expediente = document.getElementById('expediente').value;
	var caratula = document.getElementById('caratula').value;
	var circunscripcion = document.getElementById('circ').value;
	var instancia = document.getElementById('breve').value;
	var parametros = "";

	parametros = "funcion=consultar";
	parametros+= "&mostrar=" + encodeURIComponent(mostrar);
	parametros+= "&desde=" + encodeURIComponent(desde);
	parametros+= "&circunscripcion=" + encodeURIComponent(circunscripcion);
	parametros+= "&instancia=" + encodeURIComponent(instancia);
	if(libre!=""){parametros+= "&libre=" + encodeURIComponent(libre);}
	if(voces!=""){parametros+= "&voces=" + encodeURIComponent(voces);}
	if(materia!="0"){parametros+= "&materia=" + encodeURIComponent(materia);}
	if(expediente!=""){parametros+= "&expediente=" + encodeURIComponent(expediente);}
	if(caratula!=""){parametros+= "&caratula=" + encodeURIComponent(caratula);}
	
	//alert(parametros);
	ajax = crearInstancia();	
	if(ajax){
		ajax.abort();
		url = "funciones/consulta.php";			
		ajax.onreadystatechange=eConsultar;					
		ajax.open("POST",url,true);		
		ajax.setRequestHeader("Content-Type", "application/x-www-form-urlencoded; charset=UTF-8");
		ajax.send(parametros);		
	}else{alert("No se pudo crear la instancia");}			
	
}

function eConsultar() { 
 	var respuesta;
  	if(ajax.readyState==1){//ajax.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
	}
  	if(ajax.readyState==4){
		if(ajax.status==200){//alert(ajax.responseText);
			var respuesta = ajax.responseText; //alert(respuesta);			
			//$total."@@".$encontrados."@@".$registro."@@".$query;	
			respuesta = respuesta.replace(/\n/g, "");
			respuesta = respuesta.replace(/\r/g, "");
			var re = respuesta.split("@@");
			var total = re[0];  //alert("total: " + total);
			var encontrados = re[1]; //alert("encontrados: " + encontrados);
			var registro = re[2]; //alert("registro: " + registro);
			var query = re[3]; //alert("query: " + query);
			
			var desde = document.getElementById('desde').value;
			var d = parseInt(desde);
			d = d+1;
			document.getElementById('total').value = total;
			document.getElementById('encontrados').value = encontrados;
			document.getElementById('procesando').style.display = 'none';
			if(total>0){				
				document.getElementById('esRespuesta').style.display = "block"
				var mensaje = "Mostrando: " + d + " de " + total;					
				var mensaje = d + " de " + total;	
				document.getElementById('esCantidad').innerHTML = mensaje;
				document.getElementById('esRegistro').innerHTML = registro;
				document.getElementById('esSql').innerHTML = query;
				navega();
			}else{//(total>0)
				document.getElementById('esRespuesta').style.display = "none"
				document.getElementById('sonDatos').style.display = "block"
				var mensaje = "No Existen Coincidencias.";
				alert(mensaje)
			}//(total>0)
			document.getElementById('esCantidad').innerHTML = mensaje;
			document.getElementById('esRegistro').innerHTML = registro;
			document.getElementById('esSql').innerHTML = query;
		}
	}
}


