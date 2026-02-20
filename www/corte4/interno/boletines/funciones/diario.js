// JavaScript Document

function validaFecha(){
	var fecha = document.getElementById('fecha').value;
	if(fecha==""){
		alert("ERROR: Ingresar Fecha.\n");
		document.getElementById('fecha').focus();
		return;
	}else{
		var parametros = "fecha=" + fecha;
		parametros += "&funcion=buscaDiario";			
		ajax = crearInstancia();	
		if(ajax){
			var url = "funciones/diario.php";	
			//alert(parametros);	
			ajax.onreadystatechange=function(){
				if(ajax.readyState==1){ajax.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");}
				if(ajax.readyState==4){
					resp = ajax.responseText;
					re = resp.replace(/\n/g, "");
					//alert(re);
					switch(re){
						case "0": alert("No Existe Boletín Diario En La Fecha Indicada.\n"); break;
						case "1":
							document.f1.action="diario.php";
							document.f1.submit();
							break;
						case "2": alert("ERROR: Dos Boletines Diarios Con Igual Fecha.\n"); break;
						case "-1": alert("ERROR: No se pudo leer la tablar bob_diarios.\n"); break;
						default: alert("ERROR DESCONOCIDO");
					}//switch
				}//ajax.readyState==4
			}//function
			ajax.open("POST",url,true);		
			ajax.send(parametros);		
		}else{alert("No se pudo crear la instancia");}
	}
}

function buscaDiario(fecha){//Verifica que en bol_diario este el boletín de la fecha
	//alert(fecha);
	var parametros = "fecha=" + fecha;
	parametros += "&funcion=buscaDiario";
	
	ajax = crearInstancia();	
	if(ajax){
		var url = "funciones/diario.php";	
		//alert(parametros);	
		ajax.onreadystatechange=eBuscaDiario;	
		ajax.open("POST",url,true);		
		ajax.send(parametros);		
	}else{alert("No se pudo crear la instancia");}
}

function eBuscaDiario(){
	if(ajax.readyState==1){
		ajax.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");
	}
	
	if(ajax.readyState==4){
		resp = ajax.responseText;
		//alert(resp);
		//re = resp.replace(/\r/g, "");
		re = resp.replace(/\n/g, "");
		document.getElementById('hEstaDia').value = re;
		veDia();
	}
}

function veDia(){
	var estaDia = document.getElementById('hEstaDia').value;
	var fecha = document.getElementById('fecha').value;
	var tabla = document.getElementById('tabla').value;
	var accion = document.getElementById('accion').value;
	
	//alert(estaDia);
	estaDia = parseInt(estaDia);
	if(estaDia==0){
		grabaDia(fecha);
	}
	if(estaDia==1 && tabla=="doctrinas"){
		var fecha = document.getElementById('fecha').value;
		var titulo = document.getElementById('txtTitulo').value;
		var autor = document.getElementById('txtAutor').value;
		var fuente = document.getElementById('txtFuente').value;
		updateRTEs();
		var texto = document.RTEDemo.rte1.value;	
		if(accion=="graba"){grabaDoctrina(fecha,titulo,autor,fuente,texto)}
		if(accion=="modifica"){
			var id = document.getElementById('id').value;
			//alert("id: "+id)
			modificaDoctrina(id,fecha,titulo,autor,fuente,texto)
		}
	}
	if(estaDia==1 && tabla=="fallos"){
		//alert("línea 70");
		var fecha = document.getElementById('fecha').value; //obligatorio
		var numero = document.getElementById('txtNumero').value; //no obligatorio
		var caratula = document.getElementById('txtCaratula').value; //obligatorio
		var voces = document.getElementById('txtVoces').value; //obligatorio
		var origen = document.getElementById('txtOrigen').value; //obligatorio
		var fuente = document.getElementById('txtFuente').value; //obligatorio
		updateRTEs();
		var texto = document.RTEDemo.rte1.value;//obligatorio
		if(accion=="graba"){grabaFallo(fecha,numero,caratula,voces,origen,fuente,texto)};
		if(accion=="modifica"){
			var id = document.getElementById('id').value;
			//alert("id: "+id)
			modificaFallo(id,fecha,numero,caratula,voces,origen,fuente,texto);
		}
	}
	if(estaDia>1){alert("ERROR en tabla bol_diarios.\nMás de un Registro con fecha " + fecha +"\n"); }
	if(estaDia<0){alert("ERROR al leer tabla bol_diarios.\n");}
	
}

function grabaDia(fecha){
	//alert(fecha);
	var parametros = "fecha=" + fecha;
	parametros += "&funcion=grabaDia";
	
	ajax = crearInstancia();	
	if(ajax){
		var url = "funciones/diario.php";	
		//alert(parametros);	
		ajax.onreadystatechange=eGrabaDia;	
		ajax.open("POST",url,true);		
		ajax.send(parametros);		
	}else{alert("No se pudo crear la instancia");}
}

function eGrabaDia(){
	if(ajax.readyState==1){
		ajax.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");
	}
	
	if(ajax.readyState==4){
		resp = ajax.responseText;		
		//re = resp.replace(/\r/g, "");
		re = resp.replace(/\n/g, "");
		//alert(re);
		if(re=="1"){
			var fecha = document.getElementById('fecha').value;
			var titulo = document.getElementById('txtTitulo').value;
			var autor = document.getElementById('txtAutor').value;
			var fuente = document.getElementById('txtFuente').value;
			updateRTEs();
			var texto = document.RTEDemo.rte1.value;	
			grabaDoctrina(fecha,titulo,autor,fuente,texto)
		}else{
			alert("ERROR al leer tabla bol_diarios.\n");
		}
	}
}

function verDiario(fecha){
	//alert("fecha: "+fecha);
	armaDoctrina(fecha);
	setTimeout('armaFallos(fecha)', 200);	
	return;
}

function verificaDiario(){
	var fecha = document.getElementById('fecha').value;
	var parametros = "fecha=" + fecha;
	parametros += "&funcion=verificaDia";
	
	ajax = crearInstancia();	
	if(ajax){
		var url = "funciones/diario.php";	
		//alert(parametros);	
		ajax.onreadystatechange=eVerificaDia;	
		ajax.open("POST",url,true);		
		ajax.send(parametros);		
	}else{alert("No se pudo crear la instancia");}	
}

function eVerificaDia(){
	if(ajax.readyState==1){
		ajax.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");
	}
	
	if(ajax.readyState==4){
		resp = ajax.responseText;		
		//re = resp.replace(/\r/g, "");
		re = resp.replace(/\n/g, "");
		//echo $diario."@".$registros;
		//alert(re);
		re = re.split("@");
		var diario = re[0];
		var registros = re[1];
		//alert("Registros: "+registros);
		if(diario=="0"){//no queda doctrina ni fallos para la fecha; borrar la entrada en bol_diario
			if(registros==1){//borró la entrada correctamente
				var msg = "NO HAY DOCTRINA NI FALLOS EN LA FECHA INDICADA.\n";
				msg += "NO SE CREARA EL BOLETIN DEL DIA CORRESPONDIENTE.\n";				
			}else{
				var msg = "NO HAY DOCTRINA NI FALLOS EN LA FECHA INDICADA.\n";
				msg += "ERROR AL BORRAR en tabla bol_diarios.\n";			
			}			
			alert(msg);
		}else{//diario=="0"				
		}//diario=="0"			
	}
	return;
}

