// JavaScript Document
var vector = new Array();
var vOtro = new Array();
var vTipo = new Array();
var vLibros = new Array();
vLibro = ["dInv", "dAut", "dTit", "dEdi", "dEdicion", "dAa", "dTom", "dPags", "dUbi", "dIsbn", "dTemOb","dObsOb", "dOri"];
var vRevista = new Array();
vRevista = ["dInv", "dRev", "dEdi", "dAa", "dTom", "dUbi", "dNumR", "dIsbn", "dTemOb", "dObsOb", "dOri"];

function inicio(){
	limpiarTitulo();
	limpiarFormularios();
}

function verFormulario(vTipo,vOtro){
	document.getElementById('sonDatosOb').style.display="block";
	var longitud = vOtro.length; //alert(longitud);	
	for(i=0;i<longitud;i++){
		var elemento = vOtro[i];
		document.getElementById(elemento).style.display = "none"
	}//for(i=0;i<longitud;i++)
	var longitud = vTipo.length; //alert(longitud);	
	for(i=0;i<longitud;i++){
		var elemento = vTipo[i];
		document.getElementById(elemento).style.display = "block"
	}//for(i=0;i<longitud;i++)
	
}

function actualizaOb(accion,tipo){//accion='A':alta; accion='B':baja; accion='M':modificacion
						 		  //tipo='L'=>libro; tipo='R'=>revista		
	var tit;
	var boton1 = document.getElementById('bObra');
	var boton2 = document.getElementById('bLimpiaOb');
	//var boton3 = document.getElementById('bCancelaOb');
	
	inicio();			
	if(tipo=="L"){tit = "libro"; vector = vLibro;  vOtro = vRevista;
	}else{if(tipo=="R"){tit = "revista"; vector = vRevista; vOtro = vLibro;}}
	
	if(accion=="A"){ 		
		document.getElementById('esTitulo').innerHTML = "ALTA de " + tit.toUpperCase();
		verFormulario(vector,vOtro);
		boton1.value = "Grabar";		
		boton1.onclick = altaOb;
		boton2.value = "Limpiar";
		eval('boton2.onclick= function(){limpiaOb(tit)}');
	}
	
}

function altaOb(){
	alert("grabar");
}
// --- LIMPIAR
function limpiarTitulo(){
	document.getElementById('esTitulo').innerHTML = "";
}

function limpiaOb(tit){
	alert(tit);
	
}

function limpiarFormularios(){
	limpiarInputs();
	limpiarAreas();	
}

function limpiarInputs(){
	var inputs = document.getElementsByTagName('input');
	var long = inputs.length;
	for(i=0;i<long;i++){inputs[i].value = ""; }
}

function limpiarAreas(){
	var areas = document.getElementsByTagName('textarea');
	var long = areas.length; 
	for(i=0;i<long;i++){areas[i].value = ""; }
}


/*function inicio(){
	limpiarTitulo();
	limpiarFormularios();
	styleDisplay('none','sonDatosOb', 'true')
					//valor=true=>incluye padre; valor=false=>no incluye padre
	styleDisplay('none','esTemario', 'true')
}

// --- LIMPIAR
function limpiarFormularios(){
	limpiarInputs();
	limpiarAreas();	
}

function limpiarTitulo(){
	document.getElementById('esTitulo').innerHTML = "";
}

function limpiarInputs(){
	var inputs = document.getElementsByTagName('input');
	var long = inputs.length;
	for(i=0;i<long;i++){
		inputs[i].value = "";
	}
}

function limpiarAreas(){
	var areas = document.getElementsByTagName('textarea');
	var long = areas.length; 
	for(i=0;i<long;i++){
		areas[i].value = "";
	}
}

function styleDisplay(estado, padre, valor){//valor=true=>incluye padre; valor=false=>no incluye padre
alert(padre); alert(estado); alert(valor);
	padre = document.getElementById(padre);
	var divs = padre.getElementsByTagName('div');	
	var long = divs.length; 	
	for(i=0;i<long;i++){divs[i].style.display = estado;	}	
	if(valor=="true"){padre.style.display = estado; }	
	return;
}

function actualizaOb(accion,tipo){//accion='A':alta; accion='B':baja; accion='M':modificacion
								 //tipo='L'=>libro; tipo='R'=>revista								  
	inicio();	
	boton1 = document.getElementById('bUnidades');
	boton2 = document.getElementById('bLimpiaU');
	boton3 = document.getElementById('bCancelaU');
	
	if(accion=="A"){
		styleDisplay('block', 'sonDatosU', 'true');			
		styleDisplay('none', 'dInv', 'true');		
		formulario(accion,tipo);
		boton1.onclick = altaU;
		boton1.value = "Grabar";		
	}else{
		document.getElementById('sonDatosU').style.display = "block";
		styleDisplay('block', 'dInv', 'true');		
		styleDisplay('block', 'espacio1', 'true');		
		styleDisplay('block', 'espacio2', 'true');	
		var titulo="";
		if(accion=="M"){
			titulo="MODIFICAR LIBRO / REVISTA"; 					
			boton1.onclick = editaU;
			boton1.value = "Buscar - Modificar";
		}
		if(accion=="B"){
			titulo="ELIMINAR LIBRO / REVISTA"; 				
			boton1.onclick = borraU;
			boton1.value = "Buscar - Borrar";
		}
		document.getElementById('esTitulo').innerHTML = titulo;
		document.getElementById('inventario').focus();
	}	
	
	boton2.value = "Limpiar";
	boton3.value = "Cancelar";
	document.getElementById('botonesU').style.display = "block";
	return;
}

function formulario(a,t){//a="A":alta; a="M":modificación; t='L'=>libro; t='R'=>revista
	var titulo = ""; 
	if(a=="A"){titulo = "CARGAR "; }
	if(a=="M"){titulo = "MODIFICAR "; }
	
	switch(t){
		case "L": 
			titulo+= "LIBRO"; 
			document.getElementById('dRev').style.display = "none";
			document.getElementById('dNumR').style.display = "none";			
			document.getElementById('apellidoA').focus();
		break;
		case "R": 
			titulo+= "REVISTA"; 
			document.getElementById('dEdicion').style.display = "none";
			document.getElementById('dAut').style.display = "none";
			document.getElementById('dTit').style.display = "none";
			document.getElementById('dPags').style.display = "none";
			document.getElementById('revista').focus();
		break;
	}
	document.getElementById('esTitulo').innerHTML = titulo;
	return;
}

function altaU(){
	alert("altaU");
}

function editaU(){
	buscarI('M');
}

function borraU(){
	alert("borraU");
}
*/