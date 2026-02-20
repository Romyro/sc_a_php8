function busca(){
	document.getElementById('esRespuesta').style.display = "none";
	document.getElementById('procesando').style.display = "block";
	var mostrar = document.getElementById('mostrar').value;
	var desde = document.getElementById('desde').value;
	var libre = document.getElementById('tLibre').value;
	var tesauro = document.getElementById('tTesauro').value;	
	var tribunal = document.getElementById('sTribunal').value;//alert("trib: "+tribunal);
	if(tribunal!="0"){
		var re = tribunal.split("@");
		var instancia = re[0]; //alert("instancia: "+instancia);
		var circunscripcion = re[1];//alert("circ: "+circunscripcion);
	}
	var cota = document.getElementById('cota').value; //alert(cota);
	var fecha = document.getElementById('tFecha').value;
	var parametros = "";
	parametros = "funcion=generaSql";
	parametros+= "&mostrar=" + mostrar;
	parametros+= "&desde=" + desde;
	if(libre!=""){parametros+= "&libre=" + encodeURIComponent(libre);}
	if(tesauro!=""){parametros+= "&tesauro=" + encodeURIComponent(tesauro);}
	if(tribunal!="0"){
		if(instancia!=""){parametros+= "&instancia=" + encodeURIComponent(instancia);}
		if(circunscripcion!=""){parametros+= "&circunscripcion=" + encodeURIComponent(circunscripcion);}
	}
	if(cota!="0"){parametros+= "&cota=" + encodeURIComponent(cota);
		if(fecha!=""){parametros+= "&fecha=" + encodeURIComponent(fecha);}
	}
	//alert(parametros);
	ajax = crearInstancia();	
	if(ajax){
		ajax.abort();
		var url = "funciones/simple.php";	
		ajax.onreadystatechange=eBusca;	
		ajax.open("POST",url,true);		
		ajax.send(parametros);		
	}else{alert("No se pudo crear la instancia");}			
}

function eBusca() { 
 	var respuesta;
  	if(ajax.readyState==1){ajax.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');}
  	if(ajax.readyState==4){
		if(ajax.status==200){
			//alert(ajax.responseText);
			//$total."@@".$encontrados."@@".$registro."@@".$sql
			respuesta = ajax.responseText;//alert(respuesta);
			document.getElementById('procesando').style.display = "none";
			re = respuesta.split("@@"); //return;
			var total = re[0]; total = parseInt(total);//alert(total);
			var encontrados = re[1]; //alert(decr);
			var sumario = re[2];			
			var sql = re[3];
			document.getElementById('esSql').innerHTML = sql;
			document.getElementById('total').value = total;
			document.getElementById('encontrados').value = encontrados;
			if(total > 0){
				document.getElementById('esRespuesta').style.display = "block";				
				document.getElementById('esFila').innerHTML = sumario;
				var desde = document.getElementById('desde').value;
				var d = parseInt(desde);
				d = d+1;
				var mensaje = d + " de " + total;				
				navega();
			}else{//(total>0)
				var mensaje = "No Existen Coincidencias.";
				//document.getElementById('esRespuesta').style.display = "none";				
				document.getElementById('esFila').innerHTML = "";
			}//(total>0)
			document.getElementById('esCantidad').innerHTML = mensaje;
		}
	}
}

function consultar(){
	busca();
}