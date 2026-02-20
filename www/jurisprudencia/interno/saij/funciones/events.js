// JavaScript Document
// teclas: 
// 8=Borra Uno Hacia Atr·s; 9=Tabulador; 13=Enter;
// 32=Espacio; 35=Fin; 36=Inicio; 37=Flecha Atr·s; 38=Flecha Arriba; 39=Flecha Adelante; 40=Flecha Abajo; 

function soloLetras(event){ //alert(event.type);
	var evento = window.event || event; 
	var tecla = evento.charCode || evento.keyCode;  //alert("tecla: " + tecla); // return;	
	var chCode = ('charCode' in evento) ? evento.charCode : evento.keyCode; 
	var te = String.fromCharCode(tecla); //alert(te); //return;
	var o = (typeof evento.target !== "undefined")? evento.target : evento.srcElement;
	var id = o.id;	//alert(id); return;*/	
	var patron = /^[A-Za-z·¡È…ÌÕÛ”˙⁄Ò—@]+$/;	
	if(tecla==35 || tecla==36 || tecla==37 || tecla==39 || tecla==13 || tecla==9 || tecla==8 || tecla==32){return true; }
	return patron.test(te);
}

function soloNumeros(event){ //alert(event.type);
	var evento = window.event || event; 
	var tecla = evento.charCode || evento.keyCode;  //alert("tecla: " + tecla);  return;	
	var chCode = ('charCode' in evento) ? evento.charCode : evento.keyCode; 
	var te = String.fromCharCode(tecla); //alert(te); return;
	var o = (typeof evento.target !== "undefined")? evento.target : evento.srcElement;
	var id = o.id;	//alert(id); return;
	var patron = /^[0-9]+$/;	
	if(tecla==35 || tecla==36 || tecla==37 || tecla==39 || tecla==9 || tecla==8 || tecla==46 || tecla==13){return true; }	
	return patron.test(te);	
}

function letrasyNumeros(event){ //alert(event.type);
	var evento = window.event || event; 
	var tecla = evento.charCode || evento.keyCode;  //alert("tecla: " + tecla);  return;	
	var chCode = ('charCode' in evento) ? evento.charCode : evento.keyCode; 
	var te = String.fromCharCode(tecla); //alert(te); return;
	var o = (typeof evento.target !== "undefined")? evento.target : evento.srcElement;
	var id = o.id;	//alert(id); return;
	var patron = /^[0-9A-Za-z·¡È…ÌÕÛ”˙⁄Ò—]+$/;	
	if(tecla==35 || tecla==36 || tecla==37 || tecla==39 || tecla==9 || tecla==8 || tecla==46 || tecla==13 || tecla==32){return true; }	
	return patron.test(te);	
}

function sonAa(){
	var inicio = 2013;
	hoy = new Date();
	var aa = hoy.getYear();
	if(aa < 2000){aa += 1900;}
	var i = inicio;
	var s = $('aa');
	for(i=inicio;i<aa+1; i++){
		var option = document.createElement("option");
		option.text = i;
		option.value = i;
		s.add(option);
	} 
	s.selectedIndex = s.options.length - 1;
	return;
}

