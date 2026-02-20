// written by Dean Edwards, 2005
// with input from Tino Zijdel, Matthias Miller, Diego Perini

// http://dean.edwards.name/weblog/2005/10/add-event/



function addEvent(element, type, handler){
	if(element.addEventListener){element.addEventListener(type, handler, false);
	}else{
		// assign each event handler a unique ID
		if(!handler.$$guid) handler.$$guid = addEvent.guid++;
		// create a hash table of event types for the element
		if(!element.events) element.events = {};
		// create a hash table of event handlers for each element/event pair
		var handlers = element.events[type];
		if(!handlers){
			handlers = element.events[type] = {};
			// store the existing event handler (if there is one)
			if(element["on" + type]){handlers[0] = element["on" + type]; }
		}
		// store the event handler in the hash table
		handlers[handler.$$guid] = handler;
		// assign a global event handler to do all the work
		element["on" + type] = handleEvent;
	}
};
// a counter used to create unique IDs
addEvent.guid = 1;

function removeEvent(element, type, handler){
	if(element.removeEventListener){
		element.removeEventListener(type, handler, false);
	}else{
		// delete the event handler from the hash table
		if(element.events && element.events[type]){
			delete element.events[type][handler.$$guid];
		}
	}
};

function handleEvent(event){
	var returnValue = true;
	// grab the event object (IE uses a global event object)
	event = event || fixEvent(((this.ownerDocument || this.document || this).parentWindow || window).event);
	// get a reference to the hash table of event handlers
	var handlers = this.events[event.type];
	// execute each event handler
	for(var i in handlers){
		this.$$handleEvent = handlers[i];
		if(this.$$handleEvent(event) === false){
			returnValue = false;
		}
	}
	return returnValue;
};

function fixEvent(event){
	// add W3C standard event methods
	event.preventDefault = fixEvent.preventDefault;
	event.stopPropagation = fixEvent.stopPropagation;
	return event;
};
fixEvent.preventDefault = function(){
	this.returnValue = false;
};
fixEvent.stopPropagation = function(){
	this.cancelBubble = true;
};


// ---  MIS EVENTOS   ---   //










/*
function cancelarEvento(evt) {
  var eventReference = (typeof evt !== "undefined")? evt : event;
  if (eventReference.stopPropagation) {
    eventReference.stopPropagation();
  }
  else {
    eventReference.cancelBubble = true;
  }
}
*/

function vaTipo(elEvento){	
	var evento = window.event || elEvento;
	var tecla = evento.charCode || evento.keyCode;//alert("la tecla pulsada es: " + tecla);
	if(tecla==13){document.getElementById('tipo').focus(); }
	return;
}

/*
function vaLanzador(elEvento){	
	var evento = window.event || elEvento;
	var tecla = evento.charCode || evento.keyCode;//alert("la tecla pulsada es: " + tecla);
	if(tecla==13){document.getElementById('lanzador').focus(); }
	return;
}
*/
/*
function vaMagistrados(elEvento){	
	alert("si"); return;
	var evento = window.event || elEvento;
	var tecla = evento.charCode || evento.keyCode;//alert("la tecla pulsada es: " + tecla);
	if(tecla==13){document.getElementById('magistrados').focus(); }
	return;
}
*/
/*
function vaOrigen(elEvento){	
	var evento = window.event || elEvento;
	var tecla = evento.charCode || evento.keyCode;//alert("la tecla pulsada es: " + tecla);
	if(tecla==13){document.getElementById('origen').focus(); }
	return;
}
*/
/*
function vaObservaciones(elEvento){	
	var evento = window.event || elEvento;
	var tecla = evento.charCode || evento.keyCode;//alert("la tecla pulsada es: " + tecla);
	if(tecla==13){document.getElementById('observaciones').focus(); }
	return;
}
*/
/*
function vaBotonF(elEvento){	
	var evento = window.event || elEvento;
	var tecla = evento.charCode || evento.keyCode;
	//alert("la tecla pulsada es: " + tecla);
	if(tecla==13){
		document.getElementById('botonF').focus();
	}
	return;
}
*/

function existeAntes(elEvento){		
	var evento = window.event || elEvento;
	var origen = (typeof evento.target !== "undefined")? evento.target : evento.srcElement; 
	var dato = origen.value; //alert(dato); return;	
	
	var divCar = document.getElementById('divCar');
	if(divCar){
		var visible = divCar.style.display;
		if(visible=="none"){return; }
	}else{alert("no divCar"); }
	
	
	if(dato!=""){
		document.getElementById('datosFallo').style.display = "none";
		var sonFallos = document.getElementById('sonFallos');
		removeChildrenRecursively(sonFallos);
		document.getElementById('sonFallos').style.display = "block";
		sonFallos.innerHTML = "Espere..."
		var parametros = "funcion=buscarF";
		parametros+= "&expediente=" + encodeURIComponent(dato);
		ajax = crearInstancia();   
		if(ajax){
			ajax.abort();
			var url = "funciones/buscar.php";
			ajax.open("POST",url,true);  
			ajax.onreadystatechange=function(){
				if(ajax.readyState==4 && ajax.status==200){
					var resp = ajax.responseText; resp = resp.trim();
					if(resp!=""){						
						document.getElementById('sonFallos').innerHTML = resp;						
					}else{//(resp!="")
						document.getElementById('datosFallo').style.display = "block";
						document.getElementById('sonFallos').style.display = "none";
						document.getElementById('caratula').focus();
						habilitaBotonF();
						return;
					}//(resp!="")
				}//(ajax.readyState==4 && ajax.status==200)
			}//function()
			ajax.setRequestHeader("Content-Type", "application/x-www-form-urlencoded; charset=UTF-8");
			ajax.send(parametros);  
		}//ajax
		
	}else{
		var elemento = origen.id;
		//alert("\nIngresar " + elemento + "\n");
		document.getElementById(elemento).focus();
		return false;
	}				
}

/*
function entrar(elEvento){
	var evento = window.event || elEvento;
	var tecla = evento.charCode || evento.keyCode;
	alert("la tecla pulsada es: " + tecla);
	//var datosFallo = document.getElementById
	//if(tecla == 13){document.getElementById('boton').focus(); }
	//return (tecla <= 13 || (tecla >= 48 && tecla <= 57));		
}
*/
