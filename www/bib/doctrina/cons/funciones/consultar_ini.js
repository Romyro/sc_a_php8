$(document).ready(function(){	
	$("#sBusqueda").change(function(){cambiaBusqueda();});
	$("#botBus").click(function(){validar(); });
	
	$("#dato").on({
		keypress: function(event){valeDato(event); },
		keyup: function(event){
			var busqueda = $("#sBusqueda").val();
			if(busqueda == "ubicacion"){this.value = String(this.value || '').toUpperCase();}		
		}
	});

	$("#tit").on({
		keypress: function(event){
			//var evento = window.event || event; 
			//var tecla = evento.charCode || evento.keyCode;
			var regex = new RegExp("^[0-9a-zA-ZáéíóúÁÉÍÓÚÑñ \s]+$");
			var str = String.fromCharCode(!event.charCode ? event.which : event.charCode);
			var keyCode = (event.which) ? event.which : event.keyCode 
        	if (regex.test(str)) {
            	return true;
        	}else{
				if(keyCode==13){
					var tit = $('#tit').val().trim(); //$('#tit').val(tit);
					if(tit!=""){validar();}
				}else{
					event.preventDefault();
					return false;
				}
        	}
			/*
			if(regex.test(tecla)){return true; }
			else{
				if(tecla==13){
					var tit = $('#tit').val().trim(); //$('#tit').val(tit);
					if(tit!=""){validar();}
				}
				evento.preventDefault();
				return false;				
			}			
			*/
		}
	});

	$("#ape").on({
		keypress: function(event){
			var evento = window.event || event; 
			var tecla = evento.charCode || evento.keyCode;
			if(tecla==13){
				var ape = $('#ape').val().trim();
				$('#ape').val(ape);
				if(ape!=""){validar();}
			}		
		}
	});
	
	armaAa();
	limpiar();
	cambiaBusqueda();
  
});

 

function limpiar(){
	$('#sBusqueda').val("todo");
	
	$('#sUbica').prop("disabled", false);
	$('#sUbica').val("todo");	
	$('#sForma').prop("disabled", false);
	$('#sForma').val("no");
	//$('botBusW').disabled = false;
	
	$('#tit').val("");
	$('#ape').val("");
	//$('editorial').value = "";
	
	$('#sA').prop("disabled", false);
	$('#sA').val("0");
	$('#dato').val("");
	
	$('#uno').css("display","none");
	$('#dos').css("display","block");
	
	//borraHijos($('esRespuesta'));
	$('#esRespuesta').empty();
	
	$('#tit').focus();
}


function armaAa(){	
	var hoy = new Date();
	var aa = hoy.getFullYear();
	for(var i=aa; i>1935; i--){
		var x = $("<option>");
		x.attr("value", i);
		//x.setAttribute("value", i);
		var t = document.createTextNode(i);
		x.append(t);
		//document.getElementById("sA").appendChild(x);
		$("#sA").append(x);
	}
	return;
}


function cambiaBusqueda(){
	var busqueda = $('#sBusqueda').val();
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
	
	$('#sForma').val(valor);
	$('#sForma').prop("disabled",inhabil);
	
	$('#dato').val("");
	$('#ape').val("");
	$('#tit').val("");
	
	if(busqueda=="inventario" || busqueda == "ubicacion"){
		$('#sA').val("0");
		$('#sUbica').val("todo");		
		$('#sA').prop("disabled",true);		
		$('#sUbica').prop("disabled",true); 
		$('#uno').css("display", "block");		
		$('#dos').css("display", "none");
		$('#dato').focus();
		
	}else{				
		$('#sA').prop("disabled",false);
		$('#sUbica').prop("disabled",false);		
		$('#uno').css("display", "none");		
		$('#dos').css("display", "block");		
		$("#tit").focus();	
	}
	
	return;
	
	
}


function valeDato(event){ //alert(event.type);
	var evento = window.event || event; 
	var tecla = evento.charCode || evento.keyCode; // alert("tecla: " + tecla); // return;	
	//var chCode = ('charCode' in evento) ? evento.charCode : evento.keyCode; 
	var te = String.fromCharCode(tecla); //alert(tecla); return;
	//var o = (typeof evento.target !== "undefined")? evento.target : evento.srcElement;
	//var id = o.id;	//alert(id); return;
	//var patron = /^[0-9A-Za-záÁéÉíÍóÓúÚñÑ]+$/;
	var busqueda = $('#sBusqueda').val();
	var patron = "";
	
	if(busqueda=="inventario"){patron = /^[0123456789]+$/; }	
	if(busqueda == "ubicacion"){patron = /^L[0-9]+|[0-9]+$/i; }	
	
	
	if(tecla==35 || tecla==36 || tecla==37 || tecla==39 || tecla==9 || tecla==8 || tecla==32 || tecla == 76 || tecla == 108){return true; }
	if(tecla==13){
		var dato = $('#dato').val().trim();
		if(dato!=""){validar(); }
	}
	if(patron.test(te)==false){evento.preventDefault();}
}


function validar(){
	var busqueda = $('#sBusqueda').val();
	var formato = $('#sUbica').val();
	var forma = $('#sForma').val();
	var dato = $('#dato').val().trim();
	var aaaa = $('#sA').val();
	var titulo = $('#tit').val().trim().toUpperCase();
	var apellido = $('#ape').val().trim().toUpperCase();
	var editorial = ""; //$('editorial').value.trim().toUpperCase(); alert(editorial); 
	
	 if(busqueda=="todo"){
	 	$('#dato').val("");
		if(titulo == "" && apellido == "" && editorial == ""){
			alert("\nIngresar Datos.\n");
			return;
		}else{
			$('#tit').val(titulo);
			$('#ape').val(apellido);
			//$('editorial').value = editorial;
		}
	 }else{
	 	$('#tit').val("");
		$('#ape').val("");
		//$('editorial').value = "";
		if(dato==""){
			alert("\nIngresar Dato.\n");
			$('#dato').focus();
			return;
		}else{			
			//if(busqueda!="inventario" && busqueda!= "ubicacion"){dato = dato.toUpperCase(); }
			//$('dato').value = dato; 
		}
	 }
	
	
	buscar(busqueda,formato,forma,dato,aaaa,titulo,apellido,editorial);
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
	//$('#esRespuesta').append(prueba); return; 

	var enlace = "";
	
	var e_formato = "";
	var e_forma = "";
	var e_dato = "";
	var e_aaaa = "";
	var e_titulo = "";
	var e_apellido = "";
	var e_editorial = "";
	var e_can = "";
	var e_txt = "";
		
	if(titulo != ""){
		titulo = titulo.replace(/\'/g, "\\\'").replace(/\"/g, "\\\"");
		e_titulo = 'Título / Tema: ' + titulo;
	}
	
	if(apellido != ""){
		apellido = apellido.replace(/\'/g, "\\\'").replace(/\"/g, "\\\"");
		e_apellido = 'Autor: ' + apellido; 
	}	
	
	if(editorial != ""){
		editorial = apellido.replace(/\'/g, "\\\'").replace(/\"/g, "\\\"");
		e_editorial = 'Editorial : ' + editorial; 
	}
	
	
	if ( busqueda == "todo" ) {
				
		if ( e_titulo != "" ) { e_txt+= e_titulo; }
		
		if ( e_apellido != "" ) { 
			if ( e_txt != "" ) { e_txt+= " | "; }
			e_txt+= e_apellido; 
		}
		if ( e_editorial != "" ) { 
			if ( e_txt != "" ) { e_txt+= " | "; }
			else { e_txt+= e_editorial; }
		}
		
		if ( forma == "igual" ) { e_txt+= ' | Coincidencia exacta'; }
		
		if ( formato == "libros" ) {
			if ( forma == "igual" ) { e_txt+= ' en Libros'; }
			else { e_txt+= ' | en Libros'; }
		}
		if ( formato == "revistas" ) { 
			if ( forma == "igual" ) { e_txt+= ' en Revistas'; }
			else { e_txt+= ' | en Revistas';  }
		}
		
		if ( aaaa > 0 ) { e_txt+= ' | Desde: ' + aaaa; } 
			
	} else { // busqueda == "todo"
		if ( busqueda == "inventario" ) { e_txt = "Inventario: "; }
		if ( busqueda == "ubicacion" ) { e_txt = "Ubicación: "; }
		e_txt+= dato;
	} // busqueda == "todo"
	
	enlace = '<div onclick="';
	enlace+= 'rebuscar(\'' + busqueda + '\',\'' + formato + '\',\'' + forma + '\',\'' + dato + '\',\'' + aaaa + '\',\'' + titulo + '\',\'' + apellido + '\',\'' + editorial + '\')" class="row enlace">';		
		enlace+= '<div class="c95">';
			enlace+= '<i class="fas fa-play"></i>';
			enlace+= '<span class="eti">' + e_txt + '</span>';
		enlace+= '</div>'; // class="c95"
		enlace+= '<div class="c05">';
			enlace+= '<span class="eti">' + can + '</span>';			
		enlace+= '</div>'; // class="c05"
	enlace+= '</div>';	// class="row enlace"	
			
	$("#listaBus").prepend(enlace);		
	
	return;	
	
}



