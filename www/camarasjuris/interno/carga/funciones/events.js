// JavaScript Document
// teclas: 
// 8=Borra Uno Hacia Atr·s; 9=Tabulador; 13=Enter;
// 32=Espacio; 35=Fin; 36=Inicio; 37=Flecha Atr·s; 38=Flecha Arriba; 39=Flecha Adelante; 40=Flecha Abajo;
// 46=Punto "."; 47=Barra "/";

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
	var tr = $("tribunal").innerHTML;
	if(tr=="1CF1"){var patron = /^[0-9\/]+$/; }
	else{var patron = /^[0-9]+$/;	}
	if(tecla==35 || tecla==36 || tecla==37 || tecla==39 || tecla==9 || tecla==8 || tecla==13){return true; }	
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

function salta(event){
	var evento = window.event || event; 
	var tecla = evento.charCode || evento.keyCode; // alert("tecla: " + tecla);  return;	
	var chCode = ('charCode' in evento) ? evento.charCode : evento.keyCode; 
	var te = String.fromCharCode(tecla); //alert(te); //return;
	var o = (typeof evento.target !== "undefined")? evento.target : evento.srcElement;
	var id = o.id;	//alert(id); return;*/	
	if(tecla==13 || tecla==9){
		//if(id=="numero"){eNumero(event); $('lanzador').focus();  }
		if(id=="numero"){$('fecha').focus(); }
		if(id=="caratula"){$('juez').focus(); }
		if(id=="juez"){$('tipo').focus(); }		
		if(id=="tipo"){$('ubicacion').focus(); }
		if(id=="ubicacion"){$('www').focus(); }
		if(id=="www"){$('babmF').focus(); }
		if(id==="voz"){buscaVoz(); } //tesauro
	}
}

function blurTipo(event){
	var t = $('tipo').value;
	if(t=="0"){
		$('tipo').value = "S"; //alert("\nSeleccionar Tipo de ResoluciÛn.\n");
		window.setTimeout(function(){$('tipo').focus();}, 0);
	}
}

function eNumero(event){
	var evento = window.event || event; 
	var tecla = evento.charCode || evento.keyCode;  //alert("tecla: " + tecla); // return;	
	var chCode = ('charCode' in evento) ? evento.charCode : evento.keyCode; 
	var te = String.fromCharCode(tecla); //alert(te); //return;
	var o = (typeof evento.target !== "undefined")? evento.target : evento.srcElement;
	var id = o.id;	//alert(id); return;*/	
	var numero = $('numero').value; numero = numero.trim();	
	var tribunal = $('tribunal').innerHTML; //alert(tribunal); return;
	$('sonAnteriores').innerHTML = ""; 	
	$('esAntes').style.display = "none";
	var accion = "antes";	
	if(numero!="" && tribunal!=""){
		buscaFS("","",numero,"","","","","",tribunal,accion); //busquedas.js
	}	
}

function soloFecha(event){//se ejecuta cuando fecha pierde el foco
/*
	var patron = /^(0?[1-9]|[12][0-9]|3[01])[\/](0?[1-9]|1[012])[\/](19|20)\d{2}$/; 
	var v = patron.test(fecha); 
	if(v==true){//esta en el formato correcto
		//Comparar que no sea posterior a la fecha de hoy
		var hoy = new Date();
		hoy = new Date(hoy.getFullYear(),hoy.getMonth(),hoy.getDate()); //alert(hoy);
		var F = fecha.split("/");
		var fec = new Date(F[2],F[1]-1,F[0]); //alert(fec);
		if(hoy<fec){
			var msg = "\nERROR: Fecha del fallo\n";
			msg+= "NO DEBE ser posterior a la actual:\n";
			msg+= hoy.getDate() + "/" + (hoy.getMonth()+1) + "/" +hoy.getFullYear();
			msg+= "\n";
			alert(msg);
			$('fecha').focus();
			return;
		}
	}else{
		var msg = "\nERROR en la Fecha.\n";
		msg+= "El formato debe ser: \"dd/mm/aaaa\"\n";
		alert(msg);
		$('fecha').focus();
		return;
	}//(v==true)		
	*/
}

function eVerFecha(event){//se ejecuta cuando fecha pierde el foco
	var numero = $('numero').value;
	var tribunal = $('tribunal').innerHTML;
	var fecha = $('fecha').value;
	if(fecha==""){return; }
	//Validar Fecha
	var patron = /^(0?[1-9]|[12][0-9]|3[01])[\/](0?[1-9]|1[012])[\/](19|20)\d{2}$/; 
	var v = patron.test(fecha); 
	if(v==true){//esta en el formato correcto
		//Comparar que no sea posterior a la fecha de hoy
		var hoy = new Date();
		hoy = new Date(hoy.getFullYear(),hoy.getMonth(),hoy.getDate()); //alert(hoy);
		var F = fecha.split("/");
		var fec = new Date(F[2],F[1]-1,F[0]); //alert(fec);
		if(hoy<fec){
			var msg = "\nERROR: Fecha del fallo\n";
			msg+= "NO DEBE ser posterior a la actual:\n";
			msg+= hoy.getDate() + "/" + (hoy.getMonth()+1) + "/" +hoy.getFullYear();
			msg+= "\n";
			alert(msg);
			$('fecha').focus();
			return;
		}
		if(busFe==true){	
			if(numero!="" && tribunal!=""){
				buscarF("",tribunal,fecha,numero,"","","buscaIniF");
			}
		}//(busFe==true)		
	}//(v==true)	
	if(v==false){
		var msg = "\nERROR en la Fecha.\n";
		msg+= "El formato debe ser: \"dd/mm/aaaa\"\n";
		alert(msg);
		$('fecha').focus();
		return;
	}//(v==true)		
}