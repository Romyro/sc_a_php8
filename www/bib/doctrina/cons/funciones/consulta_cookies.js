// ** COOKIES
var cookie_name = '_busquedasE';

function armarAntes(galletas){
	var enlace = "";
	var A = galletas.split("|");
	var lA = A.length;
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
				//T[2] = "Editorial " + L[7];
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
		  enlace+= '<div class="c95"><i class="fas fa-play"></i> ';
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


function preparaCookie(busqueda,formato,forma,dato,aaaa,titulo,apellido,editorial,can){ // preparaCookieE E de externo
	var name = '_busquedasE';	// Nombre de la cookie _busquedasE E de externo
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
	//$('esRespuesta').innerHTML = prueba; //return; 
	var base = ""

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
	
	
	//$('esRespuesta').innerHTML = base; return; 
	var base = busqueda + "_" + formato + "_" + forma + "_" + dato + "_" + aaaa + "_" + titulo + "_" + apellido + "_" + editorial + "_" + can;
		
	// Ver si hay valores guardados en la cookie
	var antes = getCookie(name);  //alert(antes); return;
	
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
}


function getCookie(cname){
	var name = cname + "=";               
  	var decodedCookie = decodeURIComponent(document.cookie);
	var ca = decodedCookie.split(';');
  	for(var i = 0; i < ca.length; i++) {
    	var c = ca[i]; //alert(c); return;
    	while (c.charAt(0) == ' ') {c = c.substring(1);  }
		if (c.indexOf(name) == 0) {return c.substring(name.length, c.length); }
  	}
  	return "";

}

// ** Fin cookies