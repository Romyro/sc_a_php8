// JavaScript Document

var bd = "";

function crearInstancia(){
	XMLHttp = false;
	if(window.XMLHttpRequest){
		return new XMLHttpRequest();
	}else if(window.ActiveXObject){
			var versiones = ["Msxml2.XMLHTTP.7.0", "Msxml2.XMLHTTP.6.0", "Msxml2.XMLHTTP.5.0", "Msxml2.XMLHTTP.4.0", "Msxml2.XMLHTTP.3.0", "Msxml2.XMLHTTP", "Microsoft.XMLHTTP"];
			for(var i=0; i<versiones.length;i++){
				try{
					XMLHttp = new ActiveXObject(versiones[i]);
					if(XMLHttp){
						return XMLHttp;
						break;
					}
				}catch (e){};				
			}
	}
}


function buscaTribunal(bd){	
	switch(bd){
		case "sc":
			document.getElementById('etiquetaTrib').innerHTML = "<label>SALA:</label>&nbsp;";
			document.getElementById('tipoTrib').innerHTML = "SUPREMA CORTE DE JUSTICIA";
		break;
		case "cci":
			document.getElementById('etiquetaTrib').innerHTML = "<label>TRIBUNAL:</label>&nbsp;";
			document.getElementById('tipoTrib').innerHTML = "C&Aacute;MARAS CIVILES";
		break;
		case "ccr":
			document.getElementById('etiquetaTrib').innerHTML = "<label>TRIBUNAL:</label>&nbsp;";
			document.getElementById('tipoTrib').innerHTML = "C&Aacute;MARAS PENALES";
		break;
		case "lab":
			document.getElementById('etiquetaTrib').innerHTML = "<label>TRIBUNAL:</label>&nbsp;";
			document.getElementById('tipoTrib').innerHTML = "C&Aacute;MARAS LABORALES";
		break;
		case "tpm":
			document.getElementById('etiquetaTrib').innerHTML = "<label>TRIBUNAL:</label>&nbsp;";
			document.getElementById('tipoTrib').innerHTML = "TRIBUNALES PENALES DE MENORES";
		break;
		case "jco":
			document.getElementById('etiquetaTrib').innerHTML = "<label>JUZGADO:</label>&nbsp;";
			document.getElementById('tipoTrib').innerHTML = "JUZGADOS CORRECCIONALES";
		break;
		case "jci":
			document.getElementById('etiquetaTrib').innerHTML = "<label>JUZGADO:</label>&nbsp;";
			document.getElementById('tipoTrib').innerHTML = "JUZGADOS EN LO CIVIL";
		break;		
		default:
			error = "ERROR INTERNO: Cerrar el Navegador.\n";
			error = error + "Posteriormente Intentar de Nuevo.\n";
			//error = error + "\nComunicarse con Informática Documental.\n";
			alert(error);
			document.getElementById('tipoTrib').innerHTML = "ERROR TRIBUNAL";
			return;		
	}
	
	XMLHttp = crearInstancia();
		if(XMLHttp){
			var parametros = "bd=" + bd;
			XMLHttp.onreadystatechange=ebuscaTribunal;
			url = "funciones/buscatribunal.php?bd=" + bd;
			XMLHttp.open('GET', url, true);
			XMLHttp.send(null);						
		}	
}

function ebuscaTribunal(){
	//if(XMLHttp.readyState == 1){
	//	XMLHttp.setRequestHeader('Content-Type','application/x-www-form-urlencoded');}
	if(XMLHttp.readyState == 4){
		resp = XMLHttp.responseText;		
		resp = resp.replace(/\n/g, "");
		//alert(resp);			
		
		if(resp==""){
			alert("ERROR INTERNO al intentar leer Tribunales.\n");
			//document.getElementById('enviar').disabled = true;
			//document.getElementById('nuevo').disabled = false;
		}else{//alert("bien");
			document.getElementById('selecTrib').innerHTML = resp;
		}	
		
	}
}

function cbiaTribunal(){
	var id = document.getElementById('sTribunal').value;
	//alert(id);
	if(id!=0){
		XMLHttp = crearInstancia();
		if(XMLHttp){
			var url = "funciones/buscatribunal.php?id="+id+"&funcion=busTribunal";		
			XMLHttp.open("GET",url,true);
			XMLHttp.onreadystatechange=eBusTribunal;
			XMLHttp.send(null);		
		}else{alert("No se pudo crear la instancia");}
	}else{
		document.getElementById('hidInstancia').value = "";		
		document.getElementById('hidSala').value = "";
		document.getElementById('hidCircunscripcion').value = "";
		document.getElementById('hidTabla').value = "";
	}	
}

function eBusTribunal(){
	if(XMLHttp.readyState==4){
		resp = XMLHttp.responseText;
		resp = resp.replace(/\n/g, "");
		//alert("resp:\n" + resp);		
		var re = resp.split("@");
		var instancia = re[0];
		document.getElementById('hidInstancia').value = instancia;
		var sala = re[1];
		document.getElementById('hidSala').value = sala;
		var circunscripcion = re[2];
		document.getElementById('hidCircunscripcion').value = circunscripcion;
		var tabla = re[3];
		document.getElementById('hidTabla').value = tabla;
		return;
	}
}

function validar(bd){	
	document.getElementById('esFallo').innerHTML = "";	
	document.getElementById('esFallo').style.visibility = "hidden";	
	document.getElementById('esTexto').innerHTML = "";
	document.getElementById('esTexto').style.visibility = 'hidden';
	document.getElementById('esNuevo').style.top="-2000px";		
	document.RTEDemo.rte1.value = ""; //vaciar rte1
	document.getElementById('esElimina').style.visibility = 'hidden';
	document.getElementById('botBorra').style.visibility = 'hidden';
	document.getElementById('botOcultar').style.visibility = 'hidden';
	document.getElementById('cboMotivos').style.visibility = 'hidden';
//	updateRTEs();	
//	alert("rte1 = " + document.RTEDemo.rte1.value);
	var fecha = document.getElementById('txtFecha').value;
	var numero = document.getElementById('txtNumero').value;
	var tribunal = document.getElementById('sTribunal').value;
	var instancia = document.getElementById('hidInstancia').value;
	var sala = document.getElementById('hidSala').value;
	var circunscripcion = document.getElementById('hidCircunscripcion').value;
	var tabla = document.getElementById('hidTabla').value;

	if(fecha==""){
		alert("ERROR: Ingresar Fecha.\n");
		document.getElementById('txtFecha').focus();
		return;
	}else{
		//cambiar el formato de la fecha de dd/mm/aaaa aaaammdd
		fecha = fecha.split("/");
		var dd = fecha[0];
		var mm = fecha[1];
		var aa = fecha[2];
		fecha = aa+mm+dd;
		
		if(numero==""){
			alert("ERROR: Ingresar Número de Expediente.\n");
			document.getElementById('txtNumero').focus();
			return;
		}else{
			var patronNumero =/^(0|[1-9][0-9]*)$/;
			//var expediente = document.getElementById('expediente').value;
			var esNumero = patronNumero.test(numero);
			if(esNumero==false){
            	alert("ERROR: Expediente Es Un Número Sin Puntos.\n");
	            document.getElementById('txtNumero').focus();
	            return;
			}else{
				if(tribunal==0){
					alert("ERROR: Seleccionar Tribunal.\n");
					return;
				}else{
					if(instancia!="" && sala!="" && circunscripcion!="" && tabla!=""){
						buscaFallo(fecha, numero, instancia, sala, circunscripcion, tabla);						
					}else{
						error = "ERROR INTERNO: Cerrar el Navegador.\n";
						error = error + "Posteriormente Intentar de Nuevo.\n";
						alert(error);					
					}
				}
			}			
		}
	}
}

function buscaFallo(fecha, numero, instancia, sala, circunscripcion, tabla){
	XMLHttp = crearInstancia();
	if(XMLHttp){
		parametros = "fecha=" + fecha;		
		parametros = parametros + "&numero=" + numero;
		parametros = parametros + "&instancia=" + instancia;
		parametros = parametros + "&sala=" + sala;
		parametros = parametros + "&circunscripcion=" + circunscripcion;
		parametros = parametros + "&tabla=" + tabla;
		
		url = "funciones/buscaFallo.php";
		//alert(parametros);
		XMLHttp.onreadystatechange=eBuscaFallo
		XMLHttp.open('POST', url, true);		
		XMLHttp.send(parametros);				
	}		
}

function eBuscaFallo(){
	if(XMLHttp.readyState == 1){
		XMLHttp.setRequestHeader('Content-Type','application/x-www-form-urlencoded');
	}
	if (XMLHttp.readyState == 4){
		resp = XMLHttp.responseText;		
		resp = resp.replace(/\n/g, "");
		//alert("resp:\n" + resp);		
		
		var re = resp.split("@");		
		var esFallo = re[0];
		var esTexto = re[1];
		var id = re[2];
		var motivo = re[3];
		if(esFallo==""){alert("No Existen Coincidencias");}
		else{
			if(esFallo=="2"){
				alert("ERROR: Fallo Repetido.\nComuníquese con Informática Documental.\n");
			}else{//esFallo==1; tenemos un fallo
				document.getElementById('esFallo').style.visibility = "visible";		
				document.getElementById('esFallo').innerHTML = esFallo;		
				document.getElementById('hidIdFallo').value = id;
				if(esTexto!=""){// si el fallo tiene el texto cargado -no es vacío-
					document.getElementById('esElimina').style.visibility = 'visible';
					document.getElementById('esTexto').innerHTML = esTexto;				
					document.getElementById('esTexto').style.visibility = 'visible';
					document.getElementById('esNuevo').style.top="-2000px";	
					if(motivo=="s"){//fallo visible, se puede borrar u ocultar
						document.getElementById('botOcultar').style.visibility = 'visible';		
						document.getElementById('botBorra').style.visibility = 'visible';
					}else{//fallo oculto solamente se puede borrar
						document.getElementById('botOcultar').style.visibility = 'hidden';
						document.getElementById('botBorra').style.visibility = 'visible';
					}

					switch(motivo){
						case "v": alert("Fallo Oculto - Causa Penal.\n"); break;
						case "m": alert("Fallo Oculto - Causa con Menores.\n"); break;					
					}					
					
				}else{//el fallo no tiene texto cargado
					document.getElementById('esFallo').innerHTML += "<br>" + '<input name="botCarga" type="button" class="boton" id="botCarga" value="Cargar Fallo" onClick="cargaFallo()"></div>';				
					//alert("Texto del Fallo: Sin Cargar.\n");			
					//document.getElementById('esNuevo').style.top = '-265px';
				}
			}
		}		
	}
}

function cargaFallo(){
	var altura1 = document.getElementById('esTexto').offsetHeight;
	var altura2 = document.getElementById('esElimina').offsetHeight
	document.getElementById('esTexto').style.visibility = "hidden";
	altura = parseInt(altura1) + parseInt(altura2) + 4;
	//alert(altura);
	document.getElementById('esNuevo').style.top="-"+altura+"px";	
	
	document.RTEDemo.rte1.value = ""; //vaciar rte1	
	updateRTEs();	
	document.RTEDemo.rte1.value = "";
}

function grabaFallo(){
	updateRTEs();
	var contenido = document.RTEDemo.rte1.value;
	s = contenido;
	s = s.replace(/&nbsp;/g, ' ');
	s = s.replace(/\s+/gi, ' '); //sacar espacios repetidos dejando solo uno
	s = s.replace(/^\s+|\s+$/gi, ''); //sacar espacios blanco principio y final
	contenido = s;
	//alert(contenido);
	//document.RTEDemo.rte1.value = contenido;
	//document.getElementById('rte1').value = contenido;
	//updateRTEs();
	if(contenido==""){
		alert("ERROR. Ingresar Texto de la Resolución\n");
	}else{		
		id = document.getElementById('hidIdFallo').value;
		tabla = document.getElementById('hidTabla').value;
		if(XMLHttp){
			parametros = "id=" + id;		
			parametros = parametros + "&tabla=" + tabla;
			parametros = parametros + "&texto=" + contenido;			
			url = "funciones/grabaTexto.php";
			//alert(parametros);
			XMLHttp.onreadystatechange=eGrabaFallo
			XMLHttp.open('POST', url, true);		
			XMLHttp.send(parametros);				
		}				
	}	
}


function eGrabaFallo(){
	if(XMLHttp.readyState == 1){
		XMLHttp.setRequestHeader('Content-Type','application/x-www-form-urlencoded');}
	if (XMLHttp.readyState == 4){
		resp = XMLHttp.responseText;		
		resp = resp.replace(/\n/g, "");
		//alert("resp:\n" + resp);		
		if(resp == '1'){
			//grabación exitosa
			alert("Texto Grabado Correctamente.\n");
			updateRTEs();
			
			document.RTEDemo.rte1.value = ""; //vaciar rte1
			
			//document.getElementById('esNuevo').style.visibility = "hidden"; //ocultar rte1
			//mostrar texto grabado			
			var fecha = document.getElementById('txtFecha').value;
			var numero = document.getElementById('txtNumero').value;
			//var tribunal = document.getElementById('sTribunal').value;
			var instancia = document.getElementById('hidInstancia').value;
			var sala = document.getElementById('hidSala').value;
			var circunscripcion = document.getElementById('hidCircunscripcion').value;
			var tabla = document.getElementById('hidTabla').value;
			fecha = fecha.split("/");
			var dd = fecha[0]; var mm = fecha[1]; var aa = fecha[2];
			fecha = aa+mm+dd;
			buscaFallo(fecha, numero, instancia, sala, circunscripcion, tabla);
		}
	}
}

function elimina(n){
	//si n = 0 borra el texto del fallo
	//si n = 1 oculta el texto del fallo
	var id = document.getElementById('hidIdFallo').value;
	var tabla = document.getElementById('hidTabla').value;
	var motivo = "";
		////alert(id);
	if(n==1){
		motivo = document.getElementById('cboMotivos').value;
		alert("motivo: " + motivo);
		if(motivo=='0'){
			alert("ERROR: Seleccionar Motivo de Ocultamiento.\n");
			return;
		}
	}
	
	XMLHttp = crearInstancia();
	if(XMLHttp){
		var url = "funciones/eliminaTexto.php?id="+id+"&tabla="+tabla+"&oculta="+n+"&motivo="+motivo+"&funcion=elimina";		
		XMLHttp.open("GET",url,true);
		XMLHttp.onreadystatechange=eElimina;
		XMLHttp.send(null);		
	}else{alert("No se pudo crear la instancia");}	
}


function eElimina(){
	if(XMLHttp.readyState==4){
		resp = XMLHttp.responseText;
		resp = resp.replace(/\n/g, "");
		//alert("resp:\n" + resp);		
		var re = resp.split("@");
		var modifica = re[0];
		var elimina = re[1];
		
		if(modifica!=0){
			if(modifica == 1){
				if(elimina == 0){//borro fallo
					alert("Texto del Fallo Eliminado.\n");
					
				}
			}			
			validar(bd);
		}else{
			alert("ERROR: El Sistema No Responde.\n");
		}
	}
}

function verMotivos(){	
	document.getElementById('cboMotivos').style.visibility = 'visible';
	return;
}