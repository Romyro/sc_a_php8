// JavaScript Document
//  --- INICIO
function inicio(){
	limpiarTodo();
	ocultarTodo();	
}

// --- LIMPIAR
function limpiarTodo(){
	var ti = document.getElementById('esTitulo');
	removeChildrenRecursively(ti);//Limpiar Titulo
	limpiarDatosFallo();	
	var divBotF = document.getElementById('divBotF');
	removeChildrenRecursively(divBotF);//Limpia botones de datosFallo
	limpiarDatosSumario();	
	var botS = document.getElementById('divBotS');
	removeChildrenRecursively(botS);//Limpia botones de datosSumario
	var fa = document.getElementById('sonFallos');
	removeChildrenRecursively(fa);//Limpia sonFallos	
	var su = document.getElementById('sonSumarios');
	removeChildrenRecursively(su);//Limpia sonSumarios
	return;
}

function limpiarDatosFallo(){
	if(document.getElementById('fecha')){document.getElementById('fecha').value = ""; }
	if(document.getElementById('expediente')){document.getElementById('expediente').value = ""; }
	if(document.getElementById('caratula')){document.getElementById('caratula').value = "";}
	if(document.getElementById('magistrados')){document.getElementById('magistrados').value = "";}
	if(document.getElementById('tipo')){document.getElementById('tipo').value = "Sentencia";}
	if(document.getElementById('origen')){document.getElementById('origen').value = "";}
	if(document.getElementById('observaciones')){document.getElementById('observaciones').value = "";}
	if(document.getElementById('id_fallo')){document.getElementById('id_fallo').value = "";}		
	return;
}

function limpiarDivBotF(){
	var nodo = document.getElementById('DivBotF');
	if(nodo){removeChildrenRecursively(nodo);}
	return;
}

function limpiarDatosSumario(){
	document.getElementById('materia').value = "DERECHO PENAL";
	document.getElementById('voces').value = "";
	document.getElementById('texto').value = "";	
	document.getElementById('sumario').value = "";	
}

function limpiarSonFallos(){
	var sonFallos = document.getElementById('sonFallos');
	removeChildrenRecursively(sonFallos);
	return;
}

// -- OCULTAR 
function ocultarTodo(){
	if(document.getElementById('datosFallo')){document.getElementById('datosFallo').style.display = "none"; }
	if(document.getElementById('divFec')){document.getElementById('divFec').style.display = "none";}
	if(document.getElementById('divExp')){document.getElementById('divExp').style.display = "none";}
	if(document.getElementById('divCar')){document.getElementById('divCar').style.display = "none";}
	if(document.getElementById('divMag')){document.getElementById('divMag').style.display = "none";}
	if(document.getElementById('divTip')){document.getElementById('divTip').style.display = "none";}
	if(document.getElementById('divOri')){document.getElementById('divOri').style.display = "none";}
	if(document.getElementById('divObs')){document.getElementById('divObs').style.display = "none";}
	if(document.getElementById('divIdF')){document.getElementById('divIdF').style.display = "none";}
	if(document.getElementById('datosSumario')){document.getElementById('datosSumario').style.display = "none";}
	if(document.getElementById('divMat')){document.getElementById('divMat').style.display = "none";}
	if(document.getElementById('divVoz')){document.getElementById('divVoz').style.display = "none";}
	if(document.getElementById('divTex')){document.getElementById('divTex').style.display = "none";}
	if(document.getElementById('divIdS')){document.getElementById('divIdS').style.display = "none";}
	if(document.getElementById('sonFallos')){document.getElementById('sonFallos').style.display = "none";}
	if(document.getElementById('sonSumarios')){document.getElementById('sonSumarios').style.display = "none";}	
	
	return;
	
}

function verDatosF(){	
	document.getElementById('datosFallo').style.display = "block";
	if(document.getElementById('divFec')){document.getElementById('divFec').style.display = "block";}
	if(document.getElementById('divExp')){document.getElementById('divExp').style.display = "block";}
	if(document.getElementById('divCar')){document.getElementById('divCar').style.display = "block";}
	if(document.getElementById('divMag')){document.getElementById('divMag').style.display = "block";}
	if(document.getElementById('divTip')){document.getElementById('divTip').style.display = "block";}
	if(document.getElementById('divOri')){document.getElementById('divOri').style.display = "block";}
	if(document.getElementById('divObs')){document.getElementById('divObs').style.display = "block";}
	if(document.getElementById('divIdF')){document.getElementById('divIdF').style.display = "block";}
	//if(document.getElementById('divB')){document.getElementById('divB').style.display = "block";}
}

// --  MOSTRAR SEGUN SELECCION MENU
function mostrar(v){ 
	limpiarTodo();
	ocultarTodo();
	var ti = document.getElementById('esTitulo');	
	if(!document.getElementById('botonF')){
		var botF = document.createElement("INPUT");	
		botF.type = "button";//bot1.setAttribute("type","button");//bot1.setAttribute("value","Grabar");
		botF.className = "boton";
		botF.id = "botonF";
	}else{alert("si existe"); }//(!document.getElementById('botonF'))
	switch(v){
		case "altaF":
			limpiarDivBotF();
			ti.appendChild(document.createTextNode("CARGAR DATOS DEL FALLOS"));
			verDatosF();			
			botF.value = "Grabar";		
			botF.onclick= function(){validar("a");}	
			botF.disabled = "disabled";
			elemento = document.getElementById('expediente');
			elemento.onblur = existeAntes;
			//document.getElementById('expediente').onblur = existeAntes;
		break;
		case "modificaF":		
			ti.appendChild(document.createTextNode("BUSCAR FALLO A MODIFICAR"));
			document.getElementById('datosFallo').style.display = "block";
			document.getElementById('divExp').style.display = "block";		
			botF.value = "Buscar";		
			botF.onclick=function(){validar("m");}	
		break;
		case "bajaF":		
			ti.appendChild(document.createTextNode("BUSCAR FALLO A ELIMINAR"));
			document.getElementById('datosFallo').style.display = "block";
			document.getElementById('divExp').style.display = "block";		
			botF.value = "Buscar";						
			botF.onclick=function(){validar("b");}	
		break;
		case "altaS":	
			ti.appendChild(document.createTextNode("BUSCAR FALLO PARA AGREGAR SUMARIO"));
			document.getElementById('datosFallo').style.display = "block";
			document.getElementById('divExp').style.display = "block";		
			botF.value = "Buscar";						
			botF.onclick=function(){alert("buscar Fallo para cargar SUMARIO");}					
			document.getElementById('expediente').focus();	
		break;
	}
		
	var bot2 = document.createElement("INPUT");
	bot2.id = "botLimpiarF";
	bot2.type = "button";
	bot2.value = "Limpiar";
	bot2.className = "boton";	
	bot2.onclick=function(){limpiarDatosFallo(); limpiarSonFallos(); document.getElementById('expediente').focus();	}
	
	document.getElementById('divBotF').style.display = "block";
	var divB = document.getElementById('divBotF');
	divB.appendChild(botF); 
	divB.appendChild(bot2);
	document.getElementById('expediente').focus();			
}

function validar(v){	
	var ex = document.getElementById('expediente').value;
	if(ex==""){
		alert("\nERROR: Ingresar Expediente.\n");
		document.getElementById('expediente').focus();
		return;
	}else{var parametros = "&expediente=" + encodeURIComponent(ex);	}
	
	switch(v){
		case "a":			
			var id = document.getElementById('id_fallo').value;		
			parametros+= "&id_fallo=" + encodeURIComponent(id); 
			
			var ti = document.getElementById('tipo').value;
			parametros+= "&tipo=" + encodeURIComponent(ti);
			
			var fe = document.getElementById('fecha').value;
			if(fe==""){
				alert("\nERROR: Ingresar Fecha.\n");
				return;
			}else{parametros+= "&fecha=" + encodeURIComponent(fe); }
			
			var ca = document.getElementById('caratula').value;
			ca = ca.trim();
			document.getElementById('caratula').value = ca;
			if(ca==""){
				alert("\nERROR: Ingresar Caratula.\n");
				document.getElementById('caratula').focus();
				return;
			}else{parametros+= "&caratula=" + encodeURIComponent(ca); }
			
			var ma = document.getElementById('magistrados').value; 
			ma = ma.trim();
			document.getElementById('magistrados').value = ma;
			if(ma==""){
				alert("\nERROR: Ingresar Magistrado/s.\n");
				document.getElementById('magistrados').focus();
				return;
			}else{parametros+= "&magistrados=" + encodeURIComponent(ma); }
			
			var or = document.getElementById('origen').value; 
			or = or.trim();
			document.getElementById('origen').value = or;
			parametros+= "&origen=" + encodeURIComponent(or);	
			
			var ob = document.getElementById('observaciones').value;
			ob = ob.trim();
			document.getElementById('observaciones').value = ob;
			parametros+= "&observaciones=" + encodeURIComponent(ob);		
			
			parametros+= "&funcion=actualizar";
			parametros+= "&accion=" + encodeURIComponent(v);		
			
			document.getElementById('datosFallo').style.display = "none";
			document.getElementById('sonFallos').style.display = "block";
			document.getElementById('sonFallos').innerHTML = "Procesando...";
			
			ajax = crearInstancia();   
			if(ajax){
			  ajax.abort();
			  var url = "funciones/actualizar.php";
			  ajax.open("POST",url,true);   
			  ajax.onreadystatechange=function(){
				if(ajax.readyState==4 && ajax.status==200){
					
					var resp = ajax.responseText; 
					document.getElementById('esTitulo').innerHTML = "FALLO"
					document.getElementById('sonFallos').innerHTML = resp;
				}//(ajax.readyState==4 && ajax.status==200)
	  		  }//function()
			  ajax.setRequestHeader("Content-Type", "application/x-www-form-urlencoded; charset=UTF-8");
			  ajax.send(parametros);  
			}//ajax
			  		
		break;
		case "m":		
			var campo = "expediente";
			var valor = ex;
			//document.getElementById('expediente').onblur = cancelarEvento;
			buscarF(campo,valor);
			
		break;		
		case "b":									
			parametros+= "&funcion=buscar";
			parametros+= "&accion=" + encodeURIComponent(v);	
		break;
		default: alert("ERROR: Funcion Validar"); break;
	}	
	
	//alert(parametros);
	//return;
}

function buscarF(campo,valor){
	//document.getElementById('caratula').value = car;
	//document.getElementById('caratula').readOnly = "readonly";
	//document.getElementById('magistrados').value = mag;
	//document.getElementById('origen').value = ori;	
	limpiarSonFallos();
	document.getElementById('datosFallo').style.display = "block";
	var parametros = "funcion=buscarF";
	parametros+= "&" + encodeURIComponent(campo) + "=" + encodeURIComponent(valor);
	//alert(parametros); return;
	
	ajax = crearInstancia();   
	if(ajax){
		ajax.abort();
		var url = "funciones/buscar.php";
		ajax.open("POST",url,true);  
		ajax.onreadystatechange=function(){
			if(ajax.readyState==4 && ajax.status==200){
				var resp = ajax.responseText; resp = resp.trim();				
				if(resp!=""){		
					document.getElementById('datosFallo').style.display = "none";
					document.getElementById('sonFallos').style.display = "block";				
					document.getElementById('sonFallos').innerHTML = resp;						
				}else{//(resp!="")
					alert("\nFallo Inexistente.\n");			
					document.getElementById('expediente').focus();
				}//(resp!="")
			}//(ajax.readyState==4 && ajax.status==200)
		}//function()
		ajax.setRequestHeader("Content-Type", "application/x-www-form-urlencoded; charset=UTF-8");
		ajax.send(parametros);  
	}//ajax	
}

function cancelarF(){
	document.getElementById('caratula').value = "";
	document.getElementById('caratula').readOnly = "";
	document.getElementById('magistrados').value = "";
	document.getElementById('origen').value = "";
	document.getElementById('datosFallo').style.display = "block";
	limpiarSonFallos();
	document.getElementById('sonFallos').style.display = "none";
	document.getElementById('caratula').focus();
    habilitaBotonF();
	return;
}

function habilitaBotonF(){
	var boton = document.getElementById('botonF');
	if(boton){
		var noHabilitado = boton.disabled; //alert(noHabilitado);
		if(noHabilitado==true){
			boton.disabled = false;
		}
	}else{alert("Error: No existe el boton id=botonF"); }
	return;
}

function noHabilBotonF(){ alert("entro");
	var boton = document.getElementById('botonF');
	if(boton){
		var noHabilitado = boton.disabled; alert(noHabilitado);
		if(noHabilitado==false){
			boton.disabled = true;
		}
	}else{alert("Error: No existe el boton id=botonF"); }
	limpiarSonFallos();
	return;
}