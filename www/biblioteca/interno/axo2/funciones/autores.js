// JavaScript Document
function setAutor(destino,accion,dato){
	if($('ManejaAutor')){cancelaAutor();}
	var Campos = ["apellido","nombre"];
	var Botones = ["grabar","limpiar","cancelar"];
 	var fieldset = document.createElement("fieldset");
	fieldset.id = "ManejaAutor";
    var legend = document.createElement("legend");
    legend.innerHTML = "Autor";
    fieldset.appendChild(legend);
	var i = 0;
	for(i=0;i<Campos.length;i++){
		var input = document.createElement("INPUT");
   		input.setAttribute("type", "text");
   		input.setAttribute("value", "");
		input.id = Campos[i];
		var label = document.createElement("LABEL");
		var text = document.createTextNode(Campos[i].capitalize());
		label.setAttribute("for", Campos[i]);
		label.appendChild(text);
		fieldset.appendChild(label);
		fieldset.appendChild(input);
	}
	
	var br = document.createElement("BR");
  	fieldset.appendChild(br);
	for(i=0;i<Botones.length;i++){
		var input = document.createElement("INPUT");
   		input.setAttribute("type", "button");
   		input.setAttribute("value", Botones[i].capitalize());
		//input.id = Campos[i] + "_autor";
		input.className = "setautor";
		if(Botones[i]=="grabar"){eval('input.onclick= function(){abmAutor(accion,destino)}'); }		
		if(Botones[i]=="limpiar"){eval('input.onclick= function(){limpiaAutor()}'); }		
		if(Botones[i]=="cancelar"){eval('input.onclick= function(){cancelaAutor()}'); }		
		fieldset.appendChild(input);
	}
	//var br document.createElement("br");
	if(destino=="autor"){
		borraHijos($('listaAutor'));
		$('listaAutor').appendChild(fieldset);
	}
	if(destino=="indice"){
		borraHijos($('listaAutorI'));
		$('listaAutorI').appendChild(fieldset);
	}
	if(destino=="director"){
		borraHijos($('listaAutorD'));
		$('listaAutorD').appendChild(fieldset);
	}
	if(destino=="coordinador"){
		borraHijos($('listaAutorC'));
		$('listaAutorC').appendChild(fieldset);
	}	
	if(dato!=""){$('apellido').value = dato; }
	$('apellido').focus();

}

function limpiaAutor(){
	$('apellido').value = "";
	$('nombre').value = "";
	return;
}

function cancelaAutor(){
	var fieldset = $("ManejaAutor");
   	fieldset.parentNode.removeChild(fieldset);
	return;	
}

function buscarA(dato,accion,destino){
	//alert(destino); return;
	if($('uautores')){//alert("si está"); 
		var neo="";
		switch(destino){
			case "director": neo="listaAutorD"; break;			
			case "coordinador": neo="listaAutorC"; break;
			case "autor": neo="listaAutor"; break;
			case "indice": neo="listaAutorI"; break;
		}		
		//buscar padre
		var p = $('uautores').parentNode.id
		if(p!=neo){borraHijos($(p)); }		
	}
	
	var parametros = "funcion=buscarA";
	parametros+= "&apellido=" + dato;
	parametros+= "&accion=" + accion;
	parametros+= "&destino=" + destino;
	abortarAjax();
	ajax = crearInstancia();   
	if(ajax){
		var url = "funciones/autores.php";
		ajax.open("POST",url,true); 
		ajax.onreadystatechange=function(){
		if(ajax.readyState==4 && ajax.status==200){//$can."@@".$e			
			var resp = ajax.responseText; //alert(resp); //return;
			resp = resp.trim();
			var r = resp.split("@@");			
			if(accion=="listarA"){
				if(r[0]==0){
					var enlace = ""
					enlace = '<a class="agrega" onclick="setAutor(\''+ destino + '\',\'altaA\',\'' + dato + '\')">';
					enlace+= 'Agregar Autor</a>';
					if(destino=="autor"){$('listaAutor').innerHTML = enlace; }
					if(destino=="indice"){$('listaAutorI').innerHTML = enlace; }
					if(destino=="director"){$('listaAutorD').innerHTML = enlace; }
					if(destino=="coordinador"){$('listaAutorC').innerHTML = enlace; }
				}else{
					if(destino=="autor"){$('listaAutor').innerHTML = r[1];}
					if(destino=="director"){$('listaAutorD').innerHTML = r[1];}
					if(destino=="coordinador"){$('listaAutorC').innerHTML = r[1];}
					if(destino=="indice"){$('listaAutorI').innerHTML = r[1];}
				}//(r[0]==0)				
			}//(accion=="listarA")
			
		}//(ajax.readyState==4 && ajax.status==200)
		}//function()
		ajax.setRequestHeader("Content-Type", "application/x-www-form-urlencoded; charset=UTF-8");
		ajax.send(parametros);   
		return;
	}else{alert("No se pudo crear la instancia");} 	
}

function eligeA(id_autor,apenom,destino){
	//Obtenemos el elemento a eliminar
	var eL = "l_" + id_autor;
	if($(eL)){
		eL = $(eL);
		var padre = eL.parentNode;
		padre.removeChild(eL); //return;
	}
	var eA = apenom;
	var eLI = document.createElement("li");
	if(destino=="autor"){
		var eUL = $('sAutor');	
		eLI.id = "a_" + id_autor;		
	}
	if(destino=="director"){
		eA+= ' (Director)';
		var eUL = $('sAutorD');	
		eLI.id = "d_" + id_autor;		
	}
	if(destino=="coordinador"){		
		eA+= ' (Coordinador)';
		var eUL = $('sAutorC');	
		eLI.id = "c_" + id_autor;		
	}
	if(destino=="indice"){
		var eUL = $('sAutorI');	
		eLI.id = "in_" + id_autor;		
	}
	if($(eLI.id)){return; }
	eA+= ' <a onclick="noEligeA(\''+id_autor+'\',\''+apenom+'\',\''+destino+'\')" class="cerrar">X</a>'; 	
	eLI.innerHTML = eA;
	eUL.appendChild(eLI);
	return;
}


function noEligeA(id_autor,apenom,destino){	
	var idLI = "";
	if(destino=="autor"){idLI = "a_" + id_autor; }	
	if(destino=="director"){idLI = "d_" + id_autor; }	
	if(destino=="coordinador"){idLI = "c_" + id_autor; }	
	if(destino=="indice"){idLI = "in_" + id_autor;}	
	var LI = $(idLI);
	var padre = LI.parentNode;
	padre.removeChild(LI);		
	if(destino=="autor"){var a = $('autor').value.trim(); }
	if(destino=="director"){var a = $('director').value.trim(); }
	if(destino=="coordinador"){var a = $('coordinador').value.trim(); }
	if(destino=="indice"){var a = $('in_autor').value.trim(); }
	buscarA(a,"listarA",destino);
}

function abmAutor(accion,destino){
	if(!$('apellido') || !$('nombre') ){
		alert("\nError de Programa.\n");
		return;
	}
	var apellido = $('apellido').value.trim().toUpperCase();
	if(apellido==""){$('apellido').focus(); return; }
	else{$('apellido').value = apellido}
	var nombre = $('nombre').value.trim().toUpperCase();
	if(nombre==""){$('nombre').focus(); return; }
	else{$('nombre').value = nombre}
	
	var parametros = "funcion=abmAutor";
	parametros+= "&accion=" + accion;
	parametros+= "&apellido=" + encodeURIComponent(apellido);	
	parametros+= "&nombre=" + encodeURIComponent(nombre);	
	parametros+= "&destino=" + encodeURIComponent(destino);	
	//alert(parametros); return;	
	abortarAjax();
	ajax = crearInstancia();   
	if(ajax){
		ajax.abort();
		var url = "funciones/autores.php";
		ajax.open("POST",url,true); 
		ajax.onreadystatechange=function(){
		if(ajax.readyState==4 && ajax.status==200){
			//$can."@@".$afe."@@".$neo
			//$can=0 el autor no existía en axo_autores
			var resp = ajax.responseText;  //alert(resp);   return;
			var r = resp.split("@@");
			if(r[0]==0){}
			if(r[1]==1){
				if(destino=="autor" || destino=="indice" || destino=="director" || destino=="coordinador"){
					var id = r[2].trim(); //alert(id); return;
					var apenom = apellido + ", " + nombre;
					cancelaAutor();
					eligeA(id,apenom,destino)
				}//destino=="indice"
			}//r[1]==1
					
		}//(ajax.readyState==4 && ajax.status==200)
		}//function()
		ajax.setRequestHeader("Content-Type", "application/x-www-form-urlencoded; charset=UTF-8");
		ajax.send(parametros);   
		return;
	}//else{alert("No se pudo crear la instancia");}  
}

function leerAutores(origen){	
	var elegidos="";
	// Obtener el ul con id "origen"
	var ul = document.getElementById(origen);	
	// Obtener todos los li de ul
	var lis = ul.getElementsByTagName('li');
	// Recorrer el array de lis para tomar el valor de cada uno
	for(var i=0; i<lis.length; i++){
		var cadena = lis[i].innerHTML;
		var Vec = cadena.split("<");
		var apenom = Vec[0].trim();
		if(elegidos==""){elegidos = apenom; }
		else{elegidos+= " - " + apenom; }	 		
	}//for
	//alert(elegidos)
	return elegidos;
}


/*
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
*/

/*******************************************************************/
/*function verTodosA(){
	borraA();
	$('dApe').style.display = "none";
	$('dNom').style.display = "none";
	$('dBotA').style.display = "none";	
	$('coincidenciasA').style.display = "block";
	$('tituloppal').innerHTML = "AUTORES | Buscar Todos";
	buscarAutor("","todos");
}

function busqueda(){
	borraA();
	visibleA();
	$('tituloppal').innerHTML = "AUTORES | Buscar";
	var boton = $('abmAutor');
	boton.value = "Buscar";
	eval('boton.onclick= function(){buscaA()}');
	$('apellido').focus();
	return;
}

function buscaA(){
	var datos = "";
	var nombre = $('nombre').value; nombre = nombre.trim();
	var apellido = $('apellido').value; apellido = apellido.trim();	
	if(nombre!="" || apellido!=""){
		datos = "apellido=" + apellido;
		datos+= "&nombre=" + nombre;
	}else{alert("\nINGRESE ALGÚN DATO.\n"); return;	}
	buscarAutor(datos,"busca");	
}

function buscarAutor(datos,accion){//alert(datos); //return;
	var parametros = "funcion=busca&accion=" + accion;	
	if(datos!=""){
		var Datos = datos.split("&");
		var lonD = Datos.length; //alert(lonD);
		for(i=0;i<lonD;i++){
			var par = Datos[i];
			var Par = par.split("=");
			parametros+= "&"+Par[0]+ "=" +encodeURIComponent(Par[1]);
		} 	
	}//(datos!="")
	//alert(parametros);  return;
	$('listaAutores').innerHTML = '<span class="busca">Buscando...</span>';
	abortarAjax();
	ajax2 = crearInstancia();   
	if(ajax2){
		var url = "funciones/autores.php";
		ajax2.open("POST",url,true); 
		ajax2.onreadystatechange=function(){
		if(ajax2.readyState==4 && ajax2.status==200){
			//$can."@@".$a
			var resp = ajax2.responseText; // alert(resp); //return;
			resp = resp.trim();
			var r = resp.split("@@");
			$('coincidenciasA').innerHTML = 'Coincidencias: <span id="cantidad">' + r[0] + '</span>';			
			if(accion=="todos" || accion=="busca" || accion=="paraElegir"){$('listaAutores').innerHTML = r[1]; }			
		}//(ajax.readyState==4 && ajax.status==200)
		}//function()
		ajax2.setRequestHeader("Content-Type", "application/x-www-form-urlencoded; charset=UTF-8");
		ajax2.send(parametros);   
		return;
	}else{alert("No se pudo crear la instancia");} 	
}

function edita(id,apenom){
	if(apenom!=""){
		$('dApe').style.display = "block";
		$('dNom').style.display = "block";
		$('dBotA').style.display = "block";	
		var Apenom = apenom.split(",");
		var apellido = Apenom[0];
		var nombre = Apenom[1];
		$('apellido').value = apellido.trim();
		$('nombre').value = nombre.trim();
		var boton = $('abmAutor');
		boton.value = "Modificar";
		eval('boton.onclick= function(){abmA("m","'+ id+ '")}')//autores.js		
	}
	return;
}

function actualiza(o){//o = a:alta, m:modificacion; b:borra	
	borraA();
	visibleA();
	var boton = $('abmAutor');		
	switch(o){
		case "a": boton.value = "Grabar";
			$('tituloppal').innerHTML = "AUTORES | Cargar";
			eval('boton.onclick= function(){abmA("a","")}');//autores.js		
		break;
		case "m": boton.value = "Modificar";
			$('tituloppal').innerHTML = "AUTORES | Modificar";
		break;
		case "b": boton.value = "Eliminar";
			$('tituloppal').innerHTML = "AUTORES | Eliminar";
		break;		
	}
	$('apellido').focus();
	return;
}

function abmA(o,idA){//o = a:alta, m:modificacion; neoA= agrega autor desde carga de ejemplar idA=id_autor 
	$('coincidenciasA').innerHTML = "";
	var parametros = "";
	if(o=="a"){
		parametros+= "funcion=alta&accion=alta";
		var lista = $('listaAutores').innerHTML; lista = lista.trim();
		if(lista!=""){return; }
	}		
	if(o=="m"){
		var accion="modifica";
		parametros+="funcion=modifica&id_autor=" + idA; 
		parametros+="&accion="+accion;
	}
	var apellido = $('apellido').value; apellido=apellido.trim(); 
	if(apellido==""){alert("\nERROR: Ingresar Apellido.\n");
		$('apellido').focus();
		return;
	}
	apellido=apellido.toUpperCase();
	$('apellido').value = apellido;
	parametros+= "&apellido=" + encodeURIComponent(apellido);		
	var nombre = $('nombre').value; 
	nombre = nombre.trim(); 
	if(nombre==""){alert("\nERROR: Ingresar Nombre.\n");
		$('nombre').focus();
		return;
	}
	nombre = nombre.capitalize();
	$('nombre').value = nombre;
	parametros+= "&nombre=" + encodeURIComponent(nombre);	
	//alert(parametros); //return;	
	abortarAjax();
	ajax = crearInstancia();   
	if(ajax){
		ajax.abort();
		var url = "funciones/autores.php";
		ajax.open("POST",url,true); 
		ajax.onreadystatechange=function(){
		if(ajax.readyState==4 && ajax.status==200){
			//$afectados."@@".$autor
			var resp = ajax.responseText;  //alert(resp);   return;
			var r = resp.split("@@");
			if(r[0]==0){alert("\nERROR: El Autor NO se ha grabado.\n"); }
			else{$('listaAutores').innerHTML = r[1]; }							
		}//(ajax.readyState==4 && ajax.status==200)
		}//function()
		ajax.setRequestHeader("Content-Type", "application/x-www-form-urlencoded; charset=UTF-8");
		ajax.send(parametros);   
		return;
	}//else{alert("No se pudo crear la instancia");}  				
}

function borra(idA,apenom){
	var msg = "\nEliminará a " + apenom + "\n";
	var r = confirm(msg);
	if(r==false){alert("\nNOOOOO!!!\n"); } 
	else{
		var parametros = "funcion=elimina&id_autor=" + idA; //alert(parametros); //return;
		abortarAjax();
		ajax = crearInstancia();   
		if(ajax){
			ajax.abort();
			var url = "funciones/autores.php";
			ajax.open("POST",url,true); 
			ajax.onreadystatechange=function(){
			if(ajax.readyState==4 && ajax.status==200){
				//$afectados."@@".$autor
				var resp = ajax.responseText; // alert(resp);  // return;
				if(resp==1){
					//buscar el que borré
					var id="a" + idA;
					if($(id)){
						var nodo = $(id);
						nodo.parentNode.removeChild(nodo);
						if($('cantidad')){
							var cantidad = $('cantidad').innerHTML;
							if(cantidad>1 || cantidad==1){cantidad = cantidad - 1;
								$('cantidad').innerHTML = cantidad;
							}							
						}
					}
					alert("\nAutor Eliminado.\n");
				}else{alert("\nERROR: Autor No Eliminado.\n"); }				
			}//(ajax.readyState==4 && ajax.status==200)
			}//function()
			ajax.setRequestHeader("Content-Type", "application/x-www-form-urlencoded; charset=UTF-8");
			ajax.send(parametros);   
			return;
		}//else{alert("No se pudo crear la instancia");}  					
	}
}
function invisibleA(){
	$('dApe').style.display = "none";
	$('dNom').style.display = "none";
	$('dBotA').style.display = "none";	
	$('coincidenciasA').style.display = "none";
	return;	
}

function visibleA(){
	$('dApe').style.display = "block";
	$('dNom').style.display = "block";
	$('dBotA').style.display = "block";	
	$('coincidenciasA').style.display = "block";
	return;
}

function borraA(){
	$('apellido').value = "";
	$('nombre').value = "";
	borraHijos($('coincidenciasA'));
	borraHijos($('listaAutores'));
	return;
}


*/