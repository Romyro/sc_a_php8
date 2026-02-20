// JavaScript Document



function estaFallo(){
	var tabla=document.getElementById('tabla').value;
	if(tabla!="sc"){
		var sTribunal=document.getElementById('sTribunal').value;
	}
	var sala=document.getElementById('hSala').value;
	var instancia=document.getElementById('hBreve').value;
	var circunscripcion=document.getElementById('hCircunscripcion').value;
	var juzgado=document.getElementById('hJuzgado').value;
	var fecha=document.getElementById('fecha').value;
	var expediente=document.getElementById('txtExpediente').value;
	
	var parametros = "tabla="+tabla;
	parametros+= "&sala="+sala;
	parametros+= "&instancia="+instancia;
	parametros+= "&circunscripcion="+circunscripcion;
	parametros+= "&juzgado="+juzgado;
	parametros+= "&fecha="+fecha;
	parametros+= "&expediente="+expediente;
	parametros+= "&funcion=estaFallo";
	
	XMLHttp = crearInstancia();
	if(XMLHttp){
		var url = "funciones/fallos.php?"+ parametros;	
		//alert(url);
		XMLHttp.open("GET",url,true);
		XMLHttp.onreadystatechange=eEstaFallo;
		XMLHttp.send(null);		
	}else{alert("No se pudo crear la instancia");}
}
	
function eEstaFallo(){
	if(XMLHttp.readyState==4){
		resp = XMLHttp.responseText;
		re = resp.replace(/\n/g, "");
		re = re.replace(/\'/g, "\"");
		alert(resp);
		var re = re.split("@");
		var cant = re[0];
		query = re[1];
		//alert(query);	
		
		if(cant==1){
			//var nombre = "query";
			//grabarCookie(nombre,query);
			document.getElementById('query').value = query;
			document.f2.action = "existefallo.php"
			document.f2.submit();
		}else{
			if(cant==0){
				document.form.action = "nuevofallo.php"
				document.form.submit();
			}
		}
		
	}
}


function buscarFallo(query){
	query = query.replace(/\"/g, "\'");
	query = query.replace(/\s\s/g, "");
	var parametros = "query="+query;
	parametros += "&funcion=buscarFallo";
	
	XMLHttp = crearInstancia();
	if(XMLHttp){
		var url = "funciones/fallos.php?"+ parametros;	
		alert(url);
		
		XMLHttp.open("GET",url,true);
		XMLHttp.onreadystatechange=eBuscarFallo;
		XMLHttp.send(null);		
		
	}else{alert("No se pudo crear la instancia");}
}
	
function eBuscarFallo(){
	if(XMLHttp.readyState==4){
		resp = XMLHttp.responseText;
		//alert("resp:\n" + resp);		
		//$id."@".$fallo."@".$fecha."@".$expediente."@".$actor."@".$demandado."@".$objeto."@".$magistrados."@".$tribunal."@".$t."@".$libro."@".$fojas."@".$existefallo;		
		re = resp.replace(/\r/g, "");
		re = re.replace(/\n/g, "");
		//alert(re);			
		var re = re.split("@");
		var id = re[0];
		if(id!="0" && id!="00"){
			var fallo = re[1];		
			var fecha = re[2];		
			var expediente = re[3];	
			var actor = re[4];
			var demandado = re[5];
			var objeto = re[6];
			var caratula = expediente + " - " + actor;
			if(demandado!=""){caratula = caratula + "  " + demandado;}
			if(objeto!=""){caratula = caratula + "  " + objeto;}
			var magistrados = re[7];
			var tribunal = re[8];		
			var tipo = re[9];	
			if(tipo!=""){
				caratula+= " -"+tipo+"-";
			}
			var libro = re[10];
			var fojas = re[11];
			var existefallo = re[12];	
			var fcompleto = re[13];
			var mensaje = re[14];
			
			if(libro!="A000" && libro!="S000" && libro!=""){
				var ubicacion = "L"+libro + "-" +fojas;
			}else{
				var ubicacion = "&nbsp;No Informada por el Tribunal de Origen.&nbsp;";		
			}
			
			var otros;
			otros = tipo;
			otros = otros + "&nbsp;&nbsp;" + ubicacion;
			var otros = otros + "&nbsp;&nbsp;<span class='gris'>Id:&nbsp;</span>"+ id;
			otros = otros + "&nbsp;&nbsp;<span class='gris'>Fallo:&nbsp;</span>"+ fallo;
			var final;
			inicio = '<p class="dato">';
			cuerpo = '<label>' + caratula + '</label><br>';
			cuerpo+= '<label class="gris">Fecha: </label>' + fecha + '<br>';
			cuerpo+= '<label class="gris">Magistrados: </label>' + magistrados + '<br>';
			cuerpo+= '<label class="gris">Tribunal: </label>' + tribunal + '<br>';
			cuerpo+= '<label class="gris">Ubicación: </label>' + ubicacion + '<br>';
			cuerpo+= '<label class="gris">Fallo: </label>' + fallo + ' - ';
			cuerpo+= '<label class="gris">Id: </label>' + id + '<br>';
			
			if(existefallo=='s'){
				cuerpo+= '<div id=fallo>' + fcompleto + '</div>';
			}else{
				if(existefallo=='v' || existefallo=="m"){
					cuerpo+= mensaje+"<br>";
					cuerpo+= '<div id=fallo>' + fcompleto + '</div>';
				}else{
					///no hay fallo cargado;
				}
			}
				
				
			fin = '</p><hr>';
			cuerpo = inicio + cuerpo + fin;			
			document.getElementById('elFallo').innerHTML = cuerpo;		
			
		}else{
			if(id=="0"){
				alert("no existe. cargar.\n");
			}else{
				if(id=="00"){alert("error");}
			}
		}
	}
}

function grabaFallo(){
	
	var fecha = document.getElementById('txtFecha').value;
	var expediente = document.getElementById('txtExpediente').value;
	var actor = document.getElementById('txtActor').value;
	var demandado = document.getElementById('txtDemandado').value;
	var objeto = document.getElementById('txtObjeto').value;
	var magistrados = document.getElementById('txtMagistrados').value;
	var instancia = document.getElementById('hBreve').value;
	var sala = document.getElementById('hSala').value;
	var circunscripcion = document.getElementById('hCircunscripcion').value;
	var tipo = document.getElementById('sTipo').value;
	var libro = document.getElementById('txtLibro').value;
	var fojas = document.getElementById('txtFojas').value;
	var tabla = document.getElementById('tabla').value;
	var tribunal = document.getElementById('txtTribunal').value;
	
	var parametros = "expediente="+ expediente;
	parametros += "&fecha="+fecha;
	
	parametros += "&actor="+ actor;
	parametros += "&demandado="+ demandado;
	parametros += "&objeto="+ objeto;
	parametros += "&magistrados="+ magistrados;
	parametros += "&instancia="+ instancia;
	parametros += "&sala="+ sala;
	parametros += "&circunscripcion="+ circunscripcion;
	parametros += "&tipo="+ tipo;
	parametros += "&libro="+ libro;
	parametros += "&fojas="+ fojas;
	parametros += "&tribunal="+ tribunal;
	parametros += "&tabla=" + tabla;
	parametros += "&funcion=grabaFallo";
	
	
	ajax = crearInstancia();
	
	if(ajax){
		var url = "funciones/fallos.php";	
		//alert(url);	
		ajax.onreadystatechange=eGrabaFallo;	
		ajax.open("POST",url,true);		
		ajax.send(parametros);		
		
	}else{alert("No se pudo crear la instancia");}
}
	
function eGrabaFallo(){
	if(ajax.readyState==1){
		ajax.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");

	}
	
	if(ajax.readyState==4){
		resp = ajax.responseText;
		re = resp.replace(/\r/g, "");
		re = re.replace(/\n/g, "");
		//alert("resp:\n" + resp);
		if(re!="0"){
			alert("GRABACION EXITOSA.\n");
			document.getElementById('query').value =re;
			document.f1.action = "existefallo.php";
			document.f1.submit();
		}else{
			alert("ERROR AL GRABAR FALLO.\n");
			document.getElementById('query').value ="";
		}		
	}
}

/*
function validarUsuario() {
 XMLHttp = crearInstancia();

 if (XMLHttp) {
  usuario = document.form.usuario.value;
  clave = document.form.clave.value;

  url="funciones/login.php?usuario=" + usuario + "&clave=" + clave;
 // alert(url);
  XMLHttp.open("GET",url,true)
  XMLHttp.onreadystatechange=cambiaEstado 
  XMLHttp.send(null)
 } else {
  alert('No se pudo crear la instancia');
 }
}

function cambiaEstado() { 
 var respuesta;
 var r;
 if (XMLHttp.readyState==4) { 
 	//alert(XMLHttp.responseText);
	if (XMLHttp.responseText == 1) {
		var usuario = document.getElementById('usuario').value;
		var nombre = "usuario";
		grabarCookie(nombre,usuario);
		respuesta = "Bienvenido !";;
		document.getElementById('loguin').style.visibility = "hidden";	
		armarMenu();
		
		document.getElementById('derecha').innerHTML = "";
		
		
		return;
	} else if (XMLHttp.responseText == 2) {
		respuesta = "Complete Usuario y Password";		
		document.getElementById('loguin').style.visibility = "visible";
		//document.getElementById('mmenu').style.visibility = "hidden";
	} else {
		respuesta = "Usuario / Password Incorrectos";	
	}
	document.getElementById('respuesta').innerHTML=respuesta;
 } 

}
*/