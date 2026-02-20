// JavaScript Document
// tabulador = 9, enter = 13, espacio = 32
// borrar: retroceso = 8, suprimir = 46, 
// flechas: izquiera = 37, arriba = 38, derecha = 39, abajo = 40
// punto = 46; OJO IGUAL QUE SUPRIMIR ????
function soloNumeros(event){
	var evento = window.event || event; //alert(evento);
	var tecla = evento.charCode || evento.keyCode; //alert("tecla: " + tecla); return;
	var o = (typeof evento.target !== "undefined")? evento.target : evento.srcElement;
	var origen = o.id;	//alert(origen); return;
	if(tecla==8 || tecla==37 || tecla==39 || tecla==9){return true; }
	if(tecla==13){
		if(origen=="numero"){$('caratula').focus(); }	
		if(origen=="libro"){$('fojas').focus(); }
		if(origen=="fojas"){$('tipo').focus(); }			
	}else{
		patron = /^[0123456789]+$/;
		te = String.fromCharCode(tecla);
		return patron.test(te);
	} 
}

function letnumsinacento(event){//incluye espacio
	var evento = window.event || event; //alert(evento);
	var tecla = evento.charCode || evento.keyCode; // alert("tecla: " + tecla); return;
	var o = (typeof evento.target !== "undefined")? evento.target : evento.srcElement;
	var origen = o.id;	//alert(origen); return;
	if(tecla==8 || tecla==37 || tecla==39 || tecla==32 || tecla==46 || tecla==9){return true; }
	if(tecla==13){
		if(origen=="voces"){buscaVoz(); } //tesauro.js
		if(origen=="caratula"){$('juez').focus(); }
	}else{
		patron = /^[0-9A-Za-zÒ—\s]+$/;
		te = String.fromCharCode(tecla);
		return patron.test(te);		
	}	
}


function letras(event){ //sin espacios
	var evento = window.event || event; //alert(evento);
	var tecla = evento.charCode || evento.keyCode;  //alert("tecla: " + tecla); return;
	var o = (typeof evento.target !== "undefined")? evento.target : evento.srcElement; 
	var origen = o.id;	//alert(origen); return;
	if(tecla==37 || tecla==39 || tecla==46 || tecla==8 ){return true; }
	if(tecla==13 || tecla==9){
		if(origen=="juez"){$('cota').focus();}		
	}else{
		patron =/[A-Za-z·¡È…ÌÕÛ”˙⁄Ò—]/; //sin espacios
		//patron =/[A-Za-z·¡È…ÌÕÛ”˙⁄Ò—\s]/; //con espacios
		te = String.fromCharCode(tecla); 
		return patron.test(te);		
	} 
}

/*
function blurNumero(event){
	var e = $('numero').value;
	if(e!=""){buscarExpte(e); }	
}
*/
/*
function blurTipo(event){
	var t = $('tipo').value;
	if(t=="0"){
		$('tipo').value = "S";
		//alert("\nSeleccionar Tipo de ResoluciÛn.\n");
		window.setTimeout(function(){document.getElementById('tipo').focus();}, 0);
	}
}
*/
/*
function blurUbica(event){
	var tipo = $('tipo').value;
	var libro = $('libro').value;
	var fojas = $('fojas').value;
	if(libro!=""){
		var l = libro.length;		
		while(l<3){libro = "0" + libro; l++; }		
	}
	if(fojas!=""){
		var l = fojas.length;		
		while(l<3){fojas = "0" + fojas; l++; }
	}
	if(tipo=="A"){u="LA"; }
	else{u="LS"; }
	
	libro = $('libro').value = libro;
	fojas = $('fojas').value = fojas;
	if(libro==""){libro="000"; }
	if(fojas==""){fojas="000"; }
	$('ubicacion').value = u + libro + "-" + fojas;	
}
*/


/*

function letrasynumeros(event){
	var evento = window.event || event; //alert(evento);
	var tecla = evento.charCode || evento.keyCode; // alert("tecla: " + tecla); return;
	var o = (typeof evento.target !== "undefined")? evento.target : evento.srcElement;
	var origen = o.id;	//alert(origen); return;
	if(tecla==8 || tecla==37 || tecla==39 || tecla==46 || tecla==32 || tecla==9){return true; }
	if(tecla==13 || tecla==9){
		if(origen=="caratula"){$('juez').focus(); return; }		
		if(origen=="juez"){$('ubicacion').focus(); return; }		
		if(origen=="ubicacion"){$('www').focus(); return; }		
		if(origen=="www"){$('babmF').focus(); return; }	
	}else{
		patron = /^[0-9A-Za-z·¡È…ÌÕÛ”˙⁄Ò—]+$/;
		te = String.fromCharCode(tecla);
		return patron.test(te);		
	}	
}
*/


/*

*/
/*
function blurFecha(elEvento){
	var evento = window.event || elEvento; //alert(evento);
	var tecla = evento.charCode || evento.keyCode; //alert("tecla: " + tecla); return;
	//var eventReference = (typeof elEvento !== "undefined")? elEvento : event;
	var origen = (typeof evento.target !== "undefined")? evento.target : evento.srcElement; 
	var e = document.getElementById('numero').value;
		if(e!=""){
			buscarExpte(e);				
		}//(e != "")
}

*/
/*
function valeFecha(elEvento){
	var evento = window.event || elEvento; //alert(evento);
	var tecla = evento.charCode || evento.keyCode; //alert("tecla: " + tecla); return;
	//var eventReference = (typeof elEvento !== "undefined")? elEvento : event;
	var origen = (typeof evento.target !== "undefined")? evento.target : evento.srcElement; 	
    if((tecla!=8 && (tecla < 47 || tecla > 57)) && tecla!=13 && tecla!=32 && tecla!=37 && tecla!=39 &&  tecla!=45) {
        return false
    }//else{status=""; return true}	
	if(tecla==13){
		var e = document.getElementById('numero').value;
		if(e!=""){
			buscarExpte(e);				
		}//(e != "")
	}
}

*/
/*
function stopEvent(elEvento) {
    if(!elEvento){elEvento = window.event; }
    if(elEvento.stopPropagation){elEvento.stopPropagation();
    }else{limpiar("f"); elEvento.cancelBubble = true;  }
}


*/

