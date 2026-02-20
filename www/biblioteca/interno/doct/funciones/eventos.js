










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
