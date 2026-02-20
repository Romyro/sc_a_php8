// JavaScript Document

function soloNumeros(elEvento){
	var evento = window.event || elEvento; //alert(evento);
	var tecla = evento.charCode || evento.keyCode; //alert("tecla: " + tecla);
	var origen = (typeof evento.target !== "undefined")? evento.target : evento.srcElement;
	var or = origen.id;	
//	var eventReference = (typeof elEvento !== "undefined")? elEvento : event;
    if (tecla===8 || tecla===37 || tecla===39 || tecla===45 || tecla===47) return true;
	if(tecla===13){
		if(or=="numero"){document.getElementById('caratula').focus(); return; }
	}//(tecla===13)
	if(tecla===38){
		if(or=="numero"){document.getElementById('autor').focus(); return; }
	}
	if(tecla===40){
		if(or=="numero"){document.getElementById('caratula').focus(); return; }
	}
	
    patron = /\d/; // Solo acepta números
    te = String.fromCharCode(tecla); 
	var a = patron.test(te); 
	if(a==false){alert("\nError: Ingresar Solo Números.\n"); }
    return patron.test(te); 
	
}

function salto(elEvento){
	var evento = window.event || elEvento; //alert(evento);
	var tecla = evento.charCode || evento.keyCode; //alert("tecla: " + tecla);
	var origen = (typeof evento.target !== "undefined")? evento.target : evento.srcElement;
	var or = origen.id;	
	var tipo = document.getElementById('tipo').innerHTML;
//	var eventReference = (typeof elEvento !== "undefined")? elEvento : event;
    if (tecla===8 || tecla===37 || tecla===39) return true;
	if(tecla===13 || tecla===40 ){
		if(tipo=="FALLOS"){			
			if(or=="caratula"){document.getElementById('voces').focus(); return; }
			if(or=="voces"){document.getElementById('origen').focus(); return; }
			if(or=="origen"){document.getElementById('editorial').focus(); return; }
			if(or=="editorial"){document.getElementById('enlace').focus(); return; }		
		}
		if(tipo=="DOCTRINA"){
			if(or=="titulo"){document.getElementById('autor').focus(); return; }
			if(or=="autor"){document.getElementById('editorial').focus(); return; }
			if(or=="editorial"){document.getElementById('enlace').focus(); return; }
		}
	}//(tecla===13)
	
	if(tecla===38){
		if(tipo=="FALLOS"){
			if(or=="enlace"){document.getElementById('editorial').focus(); return; }
			if(or=="editorial"){document.getElementById('origen').focus(); return; }
			if(or=="origen"){document.getElementById('voces').focus(); return; }
			if(or=="voces"){document.getElementById('caratula').focus(); return; }
			if(or=="caratula"){document.getElementById('numero').focus(); return; }
			if(or=="numero"){document.getElementById('lanzador').focus(); return; }
			//if(or=="titulo"){document.getElementById('lanzador').focus(); return; }
			//if(or=="autor"){document.getElementById('titulo').focus(); return; }
		}
		if(tipo=="DOCTRINA"){
			if(or=="enlace"){document.getElementById('editorial').focus(); return; }
			if(or=="editorial"){document.getElementById('autor').focus(); return; }
			if(or=="autor"){document.getElementById('titulo').focus(); return; }
			if(or=="titulo"){document.getElementById('lanzador').focus(); return; }
		}
	}
}