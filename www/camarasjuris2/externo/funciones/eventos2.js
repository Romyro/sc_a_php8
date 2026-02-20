// JavaScript Document
function soloNumeros(elEvento){
	var evento = window.event || elEvento; //alert(evento);
	var tecla = evento.charCode || evento.keyCode; //alert("tecla: " + tecla);
//	var o = (typeof evento.target !== "undefined")? evento.target : evento.srcElement;
//	var origen = o.id;	
//	var eventReference = (typeof elEvento !== "undefined")? elEvento : event;
    if (tecla==8) return true; 
    patron = /\d/; // Solo acepta n˙meros
    te = String.fromCharCode(tecla); 
	var a = patron.test(te); 
	if(a==false){alert("\nError: Ingresar Solo N˙meros.\n"); }
    return patron.test(te); 
}

function cbiaCota(elEvento){
	var evento = window.event || elEvento;
	var c = $F('cota');
	if(c!="0"){
		$('lanzador').disabled = false; $('lanzador').focus(); }
	else{
		$('fecha').value = ""; $('lanzador').disabled = true; }
}

function veLanzador(elEvento){
	var cota = $F('cota');	
	if(cota!="0"){
		var f = $F('fecha');
		if(f==""){
			$('cota').value="0"; $('lanzador').disabled = true;	}
		else{$('lanzador').disabled = false; }
	}else{$('lanzador').disabled = true; }
}

function cbiaUbica(elEvento) {
	var u = $F('ubica');
	if(u=="0"){ 
		$('libro').value = ""; $('libro').disabled = true;  
		$('fojas').value = ""; $('fojas').disabled = true;
	}else{
		$('libro').disabled = false; $('fojas').disabled = false;
		$('libro').focus();
	}  
}

function dejaLibro(elEvento){	
	var l = $F('libro');	
	if(l==0){$('libro').value = ""; }	
}

function cbiaNorma(elEvento){
	var evento = window.event || elEvento; //alert(evento);
	var o = (typeof evento.target !== "undefined")? evento.target : evento.srcElement;
	var origen = o.id;	
	var nor = $('norma').value; //alert(nor);
	var n = nor.split("_");
	var sigla = n[0];
	var nomb = n[1];	
	var nume = n[2];
	
	if(sigla!=0){$('articulo').value = ""; $('articulo').disabled = false; }
	
	if(sigla==0){		
		$('numero').value = ""; $('numero').disabled = true;
		$('articulo').value = ""; $('articulo').disabled = true; 		
	}
	
	if(nume==0 && sigla != "LEY"){
		$('numero').value = ""; $('numero').disabled = false; 
		$('articulo').value = ""; $('articulo').disabled = false; $('numero').focus();
	}else{
		if(nume==0 && sigla=="LEY"){ $('numero').value = ""; $('numero').disabled = false; $('numero').focus(); }
		if(nume>0){$('numero').value = nume; $('numero').disabled = true; $('articulo').focus(); }
	}
	
	if(sigla=="CON" || sigla=="CONM"){
		$('numero').value = ""; $('numero').disabled = true;		
		$('articulo').value = ""; $('articulo').focus();
	}		
}

function soloLetras(elEvento){
	var evento = window.event || elEvento; //alert(evento);
	var tecla = evento.charCode || evento.keyCode; 
    if (tecla==8) return true; //Tecla de retroceso (para poder borrar) 
 	patron =/[A-Za-zÒ—\s]/; //acepta letras, espacios y letras Ò y —;     
    te = String.fromCharCode(tecla);
    return patron.test(te); 
}

function soloLetYNum(elEvento){
	var evento = window.event || elEvento; //alert(evento);
	var tecla = evento.charCode || evento.keyCode; 
    if (tecla==8) return true; //Tecla de retroceso (para poder borrar) 
 	patron = /[Ò—,\s\w]/ //acepta letras, espacios, numeros y Ò y —;     
    te = String.fromCharCode(tecla);
    return patron.test(te); 
}