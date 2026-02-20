//***************************************************************
// COMPORTAMIENTO AUTORES
//***************************************************************

function agregaAut(tipo){//tipo: aut=autor; coo=coordinador; dir=director, tem=temario	
	var ape = ""; var nom = ""; var apenom=""; var destino="";
	var msgA=""; var msgN=""; var mas="";
	
	switch(tipo){
		case "aut":
			ape="apellidoA";
			nom="nombreA";
			destino = "autor";
			msgA = "\nIngresar, previamente,\nApellido del Autor.\n";
			msgN = "\nIngresar, previamente,\nNombre del Autor.\n";
		break;
		
		case "coo":
			ape="apellidoC";
			nom="nombreC";
			mas="(Coordinador)";
			destino = "coordinador";			
			msgA = "\nIngresar, previamente,\nApellido del Coordinador.\n";
			msgN = "\nIngresar, previamente,\nNombre del Coordinador.\n";
		break;
		
		case "dir":
			ape="apellidoD";			
			nom="nombreD";
			mas="(Director)";
			destino = "director";			
			msgA = "\nIngresar, previamente,\nApellido del Director.\n";			
			msgN = "\nIngresar, previamente,\nNombre del Director.\n";
		break;
		
		case "tem":
			ape="apellidoT";
			nom="nombreT";
			destino = "autorT";
			msgA = "\nIngresar, previamente,\nApellido del Autor.\n";
			msgN = "\nIngresar, previamente,\nNombre del Autor.\n";
		break;		
	}
	
	var apellido = document.getElementById(ape).value;
	apellido = apellido.trim();
	var nombre = document.getElementById(nom).value;
	nombre = nombre.trim();
	if(apellido!=""){
		apellido = apellido.toUpperCase();
		document.getElementById(ape).value = apellido;
		apenom+= apellido;
		
		if(nombre!=""){
			nombre = nombre.capitalizar();
			document.getElementById(nom).value = nombre;
			apenom+= ", " + nombre;
			apenom+= " " + mas;
		}else{
			alert("\nIngresar Nombre.\n");
			document.getElementById(nom).focus();
			return;			
		}			
	}else{
		alert("\nIngresar Apellido.\n");
		document.getElementById(ape).focus();
		return;		
	}	
	if(apenom!=""){
		agrega(apenom, destino, tipo);	
	  	document.getElementById(ape).value="";
	  	document.getElementById(nom).value="";
		document.getElementById(ape).focus();
	}
}

function rearmarDivs(cad,tipo){//cad: cadena contiene autores, coordinadores, directores. tipo:rev  tipo:lib
	var vec = cad.split("--");
	var long = vec.length; //alert(long);
	var contiene = "";
	var autor = ""; 
	var coordinador = ""; var coo = "(Coordinador)";
	var director = ""; var dir = "(Director)";
	var estaC=""; estaD="";
	//alert(long);
	for(i=0;i<long;i++){
		var contiene = vec[i]; //alert(contiene);
		estaC = contiene.search(coo); //alert("C " + estaC);
		estaD = contiene.search(dir); //alert("D " + estaD);
		
		if(estaC >= 0){
			coordinador = contiene;
			coordinador = separar(contiene,'coordinador',tipo);
		}else{
			if(estaD >= 0){
				director = contiene;
				director = separar(contiene,'director',tipo);
			}else{
				if(contiene!=""){
					autor = contiene;
					autor = separar(contiene,'autor',tipo);
				}else{ return; }
			}
		}
	}
	//alert("autor: " + autor); //alert("coordinador: " + coordinador); //alert("director: " + director);
	return;
	
}

function separar(cont,destino,tipo){	
	var vec = cont.split("-");
	var long = vec.length;
	for (j=0;j<long;j++){
		apenom= vec[j];
		apenom = apenom.trim();
		agrega(apenom, destino, tipo);
	}
	return;
}

function agrega(apenom, destino, tipo) {	
	var ide = tipo + "_" + apenom;	
	if(document.getElementById(ide)){alert( destino  + " agregado");}
	else{
		//Agrega
		var dato = '<div id="' + ide + '">'+ apenom;
		dato+= '&nbsp;<span class="rojo"><a href="#" onclick="noelige(\''+ ide +'\')" />|X|</a></span>';		
		dato+= '</div>';
		var elige = document.getElementById(destino).innerHTML;
		if(elige==""){
			document.getElementById(destino).innerHTML = dato;
		}else{
			document.getElementById(destino).innerHTML = elige + dato;
		}
	}
	return;
}

function noelige(ide){
	 // Obtenemos el elemento
	 var el = document.getElementById(ide);
	 // Obtenemos el padre de dicho elemento
	 // con la propiedad "parentNode"
	 var padre = el.parentNode;
     // Eliminamos el hijo (el) del elemento padre
	 padre.removeChild(el);
}

function elegidos(elige){
	var elegidos="";
	// Obtener el elemento con id "elige"
	var el = document.getElementById(elige);	
	// Obtener todos los elementos con tag div que hayan
	var divs= el.getElementsByTagName('div');
	// Recorrer el array de elementos para tomar el valor de cada uno
	for (var i=0; i<divs.length; i++) {
		 var cadena = divs[i].innerHTML;
		 var vec = cadena.split("&nbsp;");
		 var apenom = vec[0];
		 apenom = apenom.trim(); //alert(apenom);
		 if(elegidos==""){
			 elegidos = apenom;
		 }else{elegidos+= " - " + apenom; }	 
	}		
	return elegidos;
}
