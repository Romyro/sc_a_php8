// JavaScript Document
function leerCookie(c_name){
	var i,x,y,ARRcookies=document.cookie.split(";");
	for (i=0;i<ARRcookies.length;i++){
		x=ARRcookies[i].substr(0,ARRcookies[i].indexOf("="));
  		y=ARRcookies[i].substr(ARRcookies[i].indexOf("=")+1);
	  	x=x.replace(/^\s+|\s+$/g,"");
  		if (x==c_name){
			return unescape(y);
		}
	}
}

function checkCookie(){
	var username = "";
	username=leerCookie("usuario");
  	if(username!=null && username!=""){
		//alert("Welcome again " + username);
		return username;
	}else{
		return false;
  		/*username=prompt("Please enter your name:","");
 		 if (username!=null && username!=""){
			 setCookie("username",username,365);
    	}*/
  	}
}
/*
function leerCookie2(){	
	var loguin = false;
	var variableCookie = unescape(document.cookie);
	if(variableCookie){
		
		var matrizValores = variableCookie.split("; ");
		var long = matrizValores.length;
		//alert(variableCookie);
		//alert(long);
		var i;
		for(i=0;i<long;i++){
			//alert(matrizValores[i]);
			parCookie = matrizValores[i].split("=");
			nombre = parCookie[0];
			valor = parCookie[1];
			//alert(nombre);
			//alert(valor);
			switch(nombre){
				case "usuario":
					if(valor==""){
						loguin = false;
					}else{loguin=true;}
				break;
				//case "libre": document.getElementById('tLibre').value = valor; break;
			}			
		}
	}
	//var loguin = true;
	return loguin;
}

//http://copstone.com/2010/03/cookies-con-php-y-javascript/

//function grabarCookie(nombre, valor, duracionMin){
//var cadena = nombre + "=" + encodeURIComponent(valor);
*/
//http://www.w3schools.com/js/js_cookies.asp

function grabarCookie(c_name,value,exdays){
	var exdate=new Date();
	exdate.setDate(exdate.getDate() + exdays);
	var c_value=escape(value) + ((exdays==null) ? "" : "; expires="+exdate.toUTCString());
	document.cookie=c_name + "=" + c_value;
	document.getElementById('f1').action = "index.php";
	document.getElementById('f1').submit();
	return;
}



function grabarCookie2(c,duracionMin){
	Cadena = c.split(";");
	var usuario = encodeURIComponent(Cadena[0]); //usuario
	document.cookie = escape("usuario" + "=" + usuario);
//	var tribunal = encodeURIComponent(Cadena[1]); //tribunal
//	document.cookie = escape("tribunal" + tribunal);
	//var cadena = usuario + ";" + tribunal;
	//Las cookies tienen una duración. Si no se especifica nada la cookie será válida mientras el navegador esté abierto.
	//siempre expresado en segundos 60 días = 51840000
	/*if (duracionMin != "0"){
		var fecha = new Date();
		var duracionMili = duracionMin * 60 * 1000;
		fecha.setTime(fecha.getTime() + duracionMili);
		cadena += "; expires=" + fecha.toGMTString();
	}*/
	//document.cookie = escape(cadena);
	//document.getElementById('f1').action = "index.php";
	//document.getElementById('f1').submit();
	//return;
}
/*
function leerCookie(){
	var obj = new Object();
	var lineas = document.cookie.split(";");
	for (var i=0; i<lineas.length; i++){
		var partes = lineas[i].split("=");
		var nombre = partes[0];
		var valor = decodeURIComponent(partes[1]).replace("'", "\\'");
		if (nombre.length > 0){eval("obj." + nombre + "='" + valor + "'"); }
	}
	return obj;
}
	*/ 

/*

function leerCookie(){	
	var loguin = false;
	var variableCookie = unescape(document.cookie);
	if(variableCookie){
		
		
		var matrizValores = variableCookie.split("; ");
		var long = matrizValores.length;
		//alert(variableCookie);
		//alert(long);
		var i;
		for(i=0;i<long;i++){
			//alert(matrizValores[i]);
			parCookie = matrizValores[i].split("=");
			nombre = parCookie[0];
			valor = parCookie[1];
			//alert(nombre);
			//alert(valor);
			switch(nombre){
				case "usuario":
					if(valor==""){
						loguin = false;
					}else{loguin=true;}
				break;
				//case "libre": document.getElementById('tLibre').value = valor; break;
			}			
		}
	}
	//var loguin = true;
	return loguin;
}


/*
//cookies: http://www.quirksmode.org/js/cookies.html#doccookie
function createCookie(name,value,days) {
	if(days){
		var date = new Date();
		date.setTime(date.getTime()+(days*24*60*60*1000));
		var expires = "; expires="+date.toGMTString();
	}
	else var expires = "";
	document.cookie = name+"="+value+expires+"; path=/";
}

function readCookie(name) {
	var nameEQ = name + "=";
	var ca = document.cookie.split(';');
	for(var i=0;i < ca.length;i++) {
		var c = ca[i];
		while (c.charAt(0)==' ') c = c.substring(1,c.length);
		if (c.indexOf(nameEQ) == 0) return c.substring(nameEQ.length,c.length);
	}
	return null;
}

function eraseCookie(name) {
	createCookie(name,"",-1);
}
*/