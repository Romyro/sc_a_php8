// JavaScript Document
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


function grabarCookie(nombre,valor){
	//alert(nombre);
	//alert(valor);
	document.cookie = escape(nombre+"=" + valor);
	document.getElementById('f1').action = "index.php";
	document.getElementById('f1').submit();
}
