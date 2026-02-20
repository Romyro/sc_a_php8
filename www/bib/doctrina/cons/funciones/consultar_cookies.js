// ** COOKIES
var cookie_name = '_busquedasE';

function armarAntes(galletas){
//	alert("galletas: " + galletas); return;
	$("#listaBus").empty();

	var enlace = "";
	var A = [];
	A = galletas.split("|");
	var lA = A.length;
	var i=0;
	for(i=0; i<lA; i++){
		var linea = A[i]; //alert(linea); //return;
		var L =[];
		L = linea.split("_");
		// busqueda + "_" + formato + "_" + forma + "_" + dato + "_" + aaaa + "_" + titulo + "_" + apellido + "_" + editorial + "_" + can;
		var txt = "";
		var T = ["",""];		
//		T[0] = titulo;
//		T[1] = autor;
//		T[2] = editorial;	
		
		// autor
		if(L[5].trim() != ""){var str5 = L[5].replace(/\\/g, "");}
		if(L[6].trim() != ""){var str6 = L[6].replace(/\\/g, "");}
		
		
		
		if(L[0]=="todo"){			
			if(L[5].trim() != ""){T[0] = "Título / Tema: " + str5.trim(); }				
			if(L[6].trim() != ""){
				//str = str.replace(/\'/g, "\\\'").L[6].trim() != ""replace(/\"/g, "\\\"");
				//str = L[6].replace(/\\\''/g, "\'");				
				T[1] = "Autor: " + str6.trim(); 
			}						
			//if(L[7].trim() != ""){T[2] = "Editorial " + L[7];}								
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
		


		var div = $('<div onclick="rebuscar(\''+ L[0] + '\',\''+ L[1] + '\',\'' + L[2] +'\',\''+ L[3] +'\',\''+ L[4] +'\',\''+ L[5] +'\',\''+ L[6] +'\',\''+ L[7]+ '\')">');
		
		div.attr("class", "row enlace");
		//div.click(function(){rebuscar(L[0],L[1],L[2],L[3],L[4],L[5],L[6],L[7]); });
		
        var d_1 = $("<div>");
		d_1.attr("class", "c95");
		
		var ii = $("<i>");
		ii.attr("class", "fas fa-play");
		d_1.append(ii);
		
		var span = $("<span>");
		span.attr('class', 'eti');
		span.text(txt);		
		d_1.append(span);
		
		var d_2 = $("<div>");
		d_2.attr("class", "c05");
		var span = $("<span>");
		if(L[8]>0){span.attr("class", "eti"); }
		else{span.attr("class", "eti cero"); }
		span.text(L[8]);		
		d_2.append(span);
		
		div.append(d_1);
		div.append(d_2);
		
		$('#listaBus').append(div);
						
	} // for i;
	
	return;
}


function preparaCookie(busqueda,formato,forma,dato,aaaa,titulo,apellido,editorial,can){ // preparaCookieE E de externo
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

String.prototype.capitalizar = function() {
    return this.toLowerCase().replace(/(^|\s)([a-z])/g, function(m, p1, p2) { return p1 + p2.toUpperCase(); });
};
/*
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

*/
/*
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
*/
// ** Fin cookies