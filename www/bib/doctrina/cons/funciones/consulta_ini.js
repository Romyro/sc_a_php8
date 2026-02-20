//  ** EVENTOS
if(window.addEventListener){
	window.addEventListener("load", armaAa); 
	window.addEventListener("load", cambiaBusqueda); 
	window.addEventListener("load", limpiar);
}else if(window.attachEvent){
	window.attachEvent("onload", armaAa); 
	window.attachEvent("onload", cambiaBusqueda); 	 
	window.attachEvent("onload", limpiar); 
}



function limpiar(){
	$('sBusqueda').value = "todo";
	
	$('sUbica').disabled = false;
	$('sUbica').value = "todo";	
	$('sForma').disabled = false;
	$('sForma').value = "no";
	//$('botBusW').disabled = false;
	
	$('tit').value = "";
	$('ape').value = "";
	//$('editorial').value = "";
	
	$('sA').disabled = false;
	$('sA').value = "0";
	$('dato').value = "";
	
	$('uno').style.display = "none";
	$('dos').style.display = "block";
	
	borraHijos($('esRespuesta'));
}


function armaAa(){	
	var hoy = new Date();
	var aa = hoy.getFullYear();
	for(var i=aa; i>1935; i--){
		var x = document.createElement("OPTION");
		x.setAttribute("value", i);
		var t = document.createTextNode(i);
		x.appendChild(t);
		document.getElementById("sA").appendChild(x);
	}
	return;
}


function cambiaBusqueda(event){
	var busqueda = $('sBusqueda').value;
	var valor = "no";
	var inhabil = false;
	var formato = "todo";
	
	switch (busqueda) {
	  case "todo": valor = "no"; inhabil = false; formato = "todo"; break;
	  case "autor": valor = "no"; inhabil = false; formato = "todo"; break;
	  case "titulo": valor = "no"; inhabil = false; formato = "todo"; break;
	  case "inventario": valor = "igual"; inhabil = true; formato = "todo"; break;
	  case "ubicacion": valor = "igual"; inhabil = true; formato = "libros"; break; 
	}//switch
	
	if(busqueda=="todo"){
		$('dato').value = "";
		$('uno').style.display = "none";
		$('dos').style.display = "block";
	}else{
		$('ape').value = "";
		$('tit').value = "";
		//$('editorial').value = "";		
		$('uno').style.display = "block";
		$('dos').style.display = "none";
	}
	
	if(busqueda=="inventario" || busqueda == "ubicacion"){
		var dato = $('dato').value.trim();
		if(isNaN(dato)==true){$('dato').value = ""; }
		$('sA').value = '0';
		$('sA').disabled = true;
		//$('botBusW').disabled = true;		
	}else{
		$('sA').disabled = false;	
		//$('botBusW').disabled = false;		
	}
	
	$('sForma').value = valor;
	$('sForma').disabled = inhabil;
	$('sUbica').value = formato;
	
	if(busqueda=="ubicacion" || busqueda == "inventario"){$('sUbica').disabled = true; }
	else{$('sUbica').disabled = false;} 
	
	$('dato').focus();
}


function valeDato(event){ //alert(event.type);
	var evento = window.event || event; 
	var tecla = evento.charCode || evento.keyCode; // alert("tecla: " + tecla); // return;	
	//var chCode = ('charCode' in evento) ? evento.charCode : evento.keyCode; 
	var te = String.fromCharCode(tecla); //alert(tecla); return;
	//var o = (typeof evento.target !== "undefined")? evento.target : evento.srcElement;
	//var id = o.id;	//alert(id); return;
	//var patron = /^[0-9A-Za-záÁéÉíÍóÓúÚñÑ]+$/;
	var busqueda = $('sBusqueda').value;
	var patron = "";
	
	if(busqueda=="inventario"){patron = /^[0123456789]+$/; }	
	if(busqueda == "ubicacion"){patron = /^L[0-9]+|[0-9]+$/i; }	
	
	if(tecla==35 || tecla==36 || tecla==37 || tecla==39 || tecla==9 || tecla==8 || tecla==32 || tecla == 76 || tecla == 108){return true; }
	if(tecla==13){
		var dato = $('dato').value.trim();
		if(dato!=""){validar(); }
	}
	if(patron.test(te)==false){evento.preventDefault();}
}


function validar(){
	var busqueda = $('sBusqueda').value;
	var formato = $('sUbica').value;
	var forma = $('sForma').value;
	var dato = $('dato').value.trim();
	var aaaa = $('sA').value;
	var titulo = $('tit').value.trim().toUpperCase();
	var apellido = $('ape').value.trim().toUpperCase();
	var editorial = ""; //$('editorial').value.trim().toUpperCase(); alert(editorial); 
	
	 if(busqueda=="todo"){
	 	$('dato').value = "";
		if(titulo == "" && apellido == "" && editorial == ""){
			alert("\nIngresar Datos.\n");
			return;
		}else{
			$('tit').value = titulo;
			$('ape').value = apellido;
			//$('editorial').value = editorial;
		}
	 }else{
	 	$('tit').value = "";
		$('ape').value = "";
		//$('editorial').value = "";
		if(dato==""){
			alert("\nIngresar Dato.\n");
			$('dato').focus();
			return;
		}else{			
			//if(busqueda!="inventario" && busqueda!= "ubicacion"){dato = dato.toUpperCase(); }
			//$('dato').value = dato; 
		}
	 }
		
	preparaEnlace(busqueda,formato,forma,dato,aaaa,titulo,apellido,editorial,15)
	//buscar(busqueda,formato,forma,dato,aaaa,titulo,apellido,editorial); // consultar.js
}


function preparaEnlace(busqueda,formato,forma,dato,aaaa,titulo,apellido,editorial,can){ // preparaCookieE E de externo
	//var name = '_busquedasE';	// Nombre de la cookie _busquedasE E de externo
	var valor = "";	
	var prueba = "busqueda: " + busqueda + "<br>";
	prueba+= "formato: " + formato + "<br>";
	prueba+= "forma: " + forma + "<br>";
	prueba+= "dato: " + dato + "<br>";
	prueba+= "aaaa: " + aaaa + "<br>";
	prueba+= "titulo: " + titulo + "<br>";
	prueba+= "apellido: " + apellido + "<br>";
	prueba+= "editorial: " + editorial + "<br>";
	prueba+= "can: " + can + "<br>";
	//$('#esRespuesta').append(prueba); //return; 
	var base = "";
	
	if(titulo != ""){
		titulo = titulo.replace(/\'/g, "\\\'").replace(/\"/g, "\\\"");
	}
	if(apellido != ""){
		apellido = apellido.replace(/\'/g, "\\\'").replace(/\"/g, "\\\"");
	}
	
	
	
	if(busqueda != ""){
		base+= busqueda
		
		if(typeof formato === "undefined"){base+= "_"; }
		else{base+= "_" + formato; }
		
		if(typeof forma === "undefined"){base+= "_no"; }
		else{base+= "_" + forma; }
		
		if(typeof dato === "undefined"){base+= "_"; }
		else{base+= "_" + dato; }
		
		if(typeof aaaa === "undefined"){base+= "_"; }
		else{base+= "_" + aaaa; }
		
		if(typeof titulo === "undefined"){base+= "_"; }
		else{base+= "_" + titulo; }
		
		if(typeof apellido === "undefined"){base+= "_"; }
		else{base+= "_" + apellido; }
		
		if(typeof editorial === "undefined"){base+= "_"; }		
		else{base+= "_" + editorial; }
		
		
		if(typeof can === "undefined"){base+="_0"; }
		else{base+= "_" + can; }
		
	}
	
	
	//$('#esRespuesta').html(base); 
	//var base = busqueda + "_" + formato + "_" + forma + "_" + dato + "_" + aaaa + "_" + titulo + "_" + apellido + "_" + editorial + "_" + can;
	//$('#esRespuesta').append(base); //return; 
	// Ver si hay valores guardados en la cookie
	var antes = Cookies.get(cookie_name); //alert(antes); //return;
	
	if(antes==null || antes==""){valor = base;}
	else{valor = base + "|" + antes; } 	
		
	//var expires=null;
	//now.setTime(now.getTime() + 1000 * 60 * 60 * 24 * 365)
	//var son = 1000 * 60 * 60 * 24 * 365 ;//en un año
	
	//setCookie(name, valor, expires);	
	Cookies.remove(cookie_name);
	
	Cookies.set(cookie_name,valor);	
	
	armarAntes(Cookies.get(cookie_name));
	
	
	/*var listado = $('#listaBus').html();
	var enlace = armarAntes(base);
	$('#listaBus').html(enlace + listado);*/
	
	return;		
}



