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

function menuResponsive(){
	var tn = $("esTopnav");
  	if(tn.className === "topnav"){tn.className += " responsive"; }
	else{tn.className = "topnav"; }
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
	var dato = "";
	dato = $('dato').value.trim();
	var aaaa = $('sA').value;
	var titulo = "";
	titulo = $('tit').value.trim().toUpperCase();
	var apellido = "";
	apellido = $('ape').value.trim().toUpperCase();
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
		
	buscar(busqueda,formato,forma,dato,aaaa,titulo,apellido,editorial);
}

// ** COOKIES
/*
function armarAntes(galletas){	
	var enlace = "";
	var A = galletas.split("|");
	var lA = A.length; //alert(lA); //return;
	var i=0;
	for(i=0; i<lA; i++){
		var linea = A[i]; //alert(linea); return;
		var L = linea.split("_");
		// busqueda + "_" + formato + "_" + forma + "_" + dato + "_" + aaaa + "_" + titulo + "_" + apellido + "_" + editorial + "_" + can;
		var txt = "";
		var T = ["","","","",""];
		
		
//		T[0] = titulo;
//		T[1] = autor;
//		T[2] = editorial;
		  
		
		
		if(L[0]=="todo"){			
			
			if(L[5].trim() != ""){ // txt+= "Titulo: " + L[5]; 
				T[0] = "Título / Tema: " + L[5];				
			}
			if(L[6].trim() != ""){
				T[1] = "Autor: " + L[6];
				//if(txt != ""){txt+= " | "; }
				//txt+= "Autor: " + L[6];
			}	
			if(L[7].trim() != ""){
				//txt+= "Editorial: " + L[7]; 
				T[2] = "Editorial " + L[7];
			}		
			var j = 0;
			for(j=0; j < T.length; j++){
				if(T[j]!=""){
					if(txt != ""){txt+= " | "; }
					txt+= T[j];
				}
			}
			if(L[1] != "" && L[1] != "todo"){txt+= " | en " + L[1].capitalizar(); }				
			if(L[2] != "no"){txt+= " | Coincidencia exacta"; }
			if(L[4] > 0){txt+= " | Desde " + L[4]; }
			
		}else{txt+= L[0].capitalizar() + ":  " + L[3]; }
		

		enlace+= '<div class="row enlace" ';
		  enlace+= 'onClick="rebuscar(\'';
		  enlace+= L[0] + '\',\'' + L[1] + '\',\'' + L[2] + '\',\'';
		  enlace+= addslashes(L[3]) + '\',\'' + L[4] + '\',\'' + addslashes(L[5]) + '\',\'' + addslashes(L[6]);
		  enlace+=  '\',\'' + addslashes(L[7]);
		  enlace+= '\')" ';
		enlace+= '>';
		  enlace+= '<div class="c95">';
			enlace+= '<span class="eti">' + txt + "</span>";
		  enlace+= '</div>';
		  enlace+= '<div class="c05 cen">';
			if(L[8]>0){enlace+= '<span class="eti">' + L[8] + '</span>'; }
			else{enlace+= '<span class="eti cero">' + L[8] + '</span>'; } 	
		  enlace+= '</div>';
		enlace+= '</div>';		
						
	} // for i;
	
	return enlace;
}
*/
/*
function preparaCookie(busqueda,formato,forma,dato,aaaa,titulo,apellido,editorial,can){		
	var name = '_busquedas';	// Nombre de la cookie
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
	
//	$('esRespuesta').innerHTML = prueba; return; 
		
	// Ver si hay valores guardados en la cookie
	var antes = getCookie(name);  //alert(antes); return;
	var base = busqueda + "_" + formato + "_" + forma + "_" + dato + "_" + aaaa + "_" + titulo + "_" + apellido + "_" + editorial + "_" + can;
	
	if(antes==null || antes==""){valor = base;}
	else{valor = base + "|" + antes; } 	
		
	var expires=null;
	//now.setTime(now.getTime() + 1000 * 60 * 60 * 24 * 365)
	//var son = 1000 * 60 * 60 * 24 * 365 ;//en un año
	
	setCookie(name, valor, expires);	
	
	var listado = $('listaBus').innerHTML;
	var enlace = armarAntes(base);
	$('listaBus').innerHTML = enlace + listado;
	
	return;		
}


function setCookie(name, value, expires) {
	var d = new Date();
	if((expires == null) || (expires == "")){		
		d.setTime(d.getTime() + (24*60*60*1000));		
	}else{d.setTime(d.getTime() + (expires *24*60*60*1000));}		
	
	var e = "expires="+ d.toUTCString();
  //var d = new Date();
  //d.setTime(d.getTime() + (exdays*24*60*60*1000));
 //var eexpires=" + expires.toGMTString()

//var todo = name + "=" + value + ";" + e + ";path=/";
//alert(todo);

  document.cookie = name + "=" + value + ";" + expires + ";path=/";
  
  
  
  
//  document.cookie = name + "=" + escape(value);  
// ((expires == null) ? "" : "; expires=" + expires.toGMTString()) + "; path=/" + "; SameSite=Lax";
}
*/
/*
function getCookie(name){
  var cname = name + "=";               
  var dc = document.cookie;             
  if (dc.length > 0) {              
    begin = dc.indexOf(cname);       
    if (begin != -1) {           
      begin += cname.length;       
      end = dc.indexOf(";", begin);
      if (end == -1) end = dc.length;
        return unescape(dc.substring(begin, end));
    } 
  }
  return null;
}
*/

// ** Fin cookies