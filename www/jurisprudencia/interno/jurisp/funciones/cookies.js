// JavaScript Document
function leerCookie(){
  var cname = "juris=";               
  var dc = document.cookie;             
  if (dc.length > 0) {              
    begin = dc.indexOf(cname);       
    if (begin != -1) {           
      begin += cname.length;       
      end = dc.indexOf(";", begin);
      if (end == -1) end = dc.length;
	  	var galleta = unescape(dc.substring(begin, end)); //toma la cookie correspondiente, en caso de que haya más de una generada por el sitio
		var matriz = galleta.split("&");
		var long = matriz.length;
		var i;
		for(i=0;i<long;i++){
			//alert(matrizValores[i]);
			parCookie = matriz[i].split("=");
			var variable = parCookie[0];
			var valor = parCookie[1];
			//document.getElementById(variable).value = valor;
		}
        //return unescape(dc.substring(begin, end));
    } 
	return true;
  }
  return false;
}


function leeCooki(){	
	var loguin = false;
	var variableCookie = unescape(document.cookie);
	if(variableCookie){		
		var matrizValores = variableCookie.split("&");
		var long = matrizValores.length;
		var i;
		for(i=0;i<long;i++){
			//alert(matrizValores[i]);
			parCookie = matrizValores[i].split("=");
			alert(parCookie);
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
			}			
		}
	}
	//var loguin = true;
	return loguin;
}


function grabarCookie(datos){	
	//alert(datos); return;

	var now = new Date();	
	var time = now.getTime();
	time += 3600 * 1000; //1 hora
	alert(time); //return;
	now.setTime(time);
	var nombre = "juris"; //nombre de la cookie
	document.cookie = nombre + "=" + escape(datos) + 
    '; expires=' + now.toUTCString();
	return true;	
    //d.setTime(d.getTime() + (1*1*60*60*1000));
	
	// var unahora =1*1*60*60*1000; alert(unahora); //return;
	 //(1*24*60*60*1000)=(dias*horas*minutos*segundos*1000)
}
