// JavaScript Document
function soloLetras(event){ //alert(event.type);
	var evento = window.event || event; 
	var tecla = evento.charCode || evento.keyCode; //alert("tecla: " + tecla);  return;	
	var chCode = ('charCode' in evento) ? evento.charCode : evento.keyCode; 
	var te = String.fromCharCode(tecla); //alert(te); //return;
	var o = (typeof evento.target !== "undefined")? evento.target : evento.srcElement;
	var id = o.id;	//alert(id); return;*/	
	var patron = /^[A-Za-z·¡È…ÌÕÛ”˙⁄Ò—@]+$/;	
	if(tecla==37 || tecla==39 || tecla==13 || tecla==9 || tecla==8 || tecla==32 || tecla==46){return true; }
	return patron.test(te);
}

function soloNumeros(event){ //alert(event.type);
	var evento = window.event || event; 
	var tecla = evento.charCode || evento.keyCode; //alert("tecla: " + tecla);  //return;	
	var chCode = ('charCode' in evento) ? evento.charCode : evento.keyCode; 
	//alert(chCode); return;
	var te = String.fromCharCode(tecla); //alert(te); return;
	var o = (typeof evento.target !== "undefined")? evento.target : evento.srcElement;
	var id = o.id;	//alert(id); return;
	var trib = $('tribunal').innerHTML; //alert(trib); return;
	if(trib=="1CF1" || id=="fecha"){var patron = /^[0-9\/]+$/; }
	else{var patron = /^[0-9]+$/; }
	if(tecla==37 || tecla==39 || tecla==9 || tecla==8 || tecla==46 || tecla==13){return true; }	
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
	if(tecla==37 || tecla==39 || tecla==9 || tecla==8 || tecla==46 || tecla==13 || tecla==32 || tecla==46){return true; }	
	return patron.test(te);	
}

function salta(event){
	var evento = window.event || event; 
	var tecla = evento.charCode || evento.keyCode;  //alert("tecla: " + tecla);  return;	
	var chCode = ('charCode' in evento) ? evento.charCode : evento.keyCode; 
	var te = String.fromCharCode(tecla); //alert(te); return;
	var o = (typeof evento.target !== "undefined")? evento.target : evento.srcElement;
	var id = o.id;	//alert(id); return;
	if(tecla==13 || tecla==40){
		if(id=="fecha"){			
			var patron = /^(0?[1-9]|[12][0-9]|3[01])[\/](0?[1-9]|1[012])[\/](19|20)\d{2}$/; 
			var v = patron.test($('fecha').value); 
			if(v==true){$('caratula').focus(); return; }
			else{
				var msg = "\nERROR en la Fecha.\n";
				msg+= "El formato debe ser: \"dd/mm/aaaa\"\n";
				//alert(msg);
				$('fecha').focus();
				return;
			}
		}//(id=="fecha")
		if(id=="caratula"){$('juez').focus(); }
		if(id=="juez"){$('ubicacion').focus(); }
		if(id=="ubicacion"){$('www').focus(); }
		if(id=="www"){$('babmF').focus(); }
	}
	return;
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

function eBuscaIni(event){
	var evento = window.event || event; 
	var tecla = evento.charCode || evento.keyCode;  //alert("tecla: " + tecla);  return;	
	var chCode = ('charCode' in evento) ? evento.charCode : evento.keyCode; 
	var te = String.fromCharCode(tecla); //alert(te); return;
	var o = (typeof evento.target !== "undefined")? evento.target : evento.srcElement;
	var id = o.id;
	if(tecla==13 || tecla==40){
		var numero = $('numero').value;
		var tribunal = $('tribunal').innerHTML;
		var fecha = $('fecha').value;
		if(numero!="" && tribunal!=""){
			if(id=="numero"){var accion = "buscaIniN"; }
			buscarF("",tribunal,fecha,numero,"","",accion);
		}
	}//(tecla==13 || tecla==40)		
}
