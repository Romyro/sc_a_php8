// JavaScript Document

function setEditorial(accion,dato){
	
	if($('ManejaEditorial')){cancelaEditorial();}
	var Campos = ["nombre"]; //nombre de la Editorial
	var Botones = ["grabar","limpiar","cancelar"];
 	var fieldset = document.createElement("fieldset");
	fieldset.id = "ManejaEditorial";
    var legend = document.createElement("legend");
    legend.innerHTML = "Editorial";
    fieldset.appendChild(legend);
	var i = 0;
	//for(i=0;i<Campos.length;i++){
		var input = document.createElement("INPUT");
   		input.setAttribute("type", "text");
   		input.setAttribute("value", "");
		//input.id = Campos[i];
		input.id = "nombre"
		var label = document.createElement("LABEL");
		var text = document.createTextNode("Editorial");
		label.setAttribute("for", "nombre");
		label.appendChild(text);
		fieldset.appendChild(label);
		fieldset.appendChild(input);
	//}
	
	var br = document.createElement("BR");
  	fieldset.appendChild(br);
	for(i=0;i<Botones.length;i++){
		var input = document.createElement("INPUT");
   		input.setAttribute("type", "button");
   		input.setAttribute("value", Botones[i].capitalize());
		input.id = Campos[i] + "_editorial";
		input.className = "boton";
		if(Botones[i]=="grabar"){eval('input.onclick= function(){abmEditorial(accion)}'); }		
		if(Botones[i]=="limpiar"){eval('input.onclick= function(){limpiaEditorial()}'); }		
		if(Botones[i]=="cancelar"){eval('input.onclick= function(){cancelaEditorial()}'); }		
		fieldset.appendChild(input);
	}
	borraHijos($('listaEditoriales'));
	$('listaEditoriales').appendChild(fieldset);
	
	if(dato!=""){$('nombre').value = dato; }
	$('nombre').focus();

}


function cancelaEditorial(){
	var fieldset = $("ManejaEditorial");
   	fieldset.parentNode.removeChild(fieldset);
	return;	
}


function eligeE(id,editorial){
	$('sEditorial').innerHTML = editorial;
	$('editorial').value = editorial;
	borraHijos($('listaEditoriales'));
	$('editorial').focus();
}

function buscaEditorial(accion,dato){
	var parametros = "funcion=buscaEditorial";
	parametros+= "&accion=" + accion;
	parametros+= "&editorial=" + dato;
	abortarAjax();
	ajax = crearInstancia();   
	if(ajax){
		var url = "funciones/editoriales.php";
		ajax.open("POST",url,true); 
		ajax.onreadystatechange=function(){
		if(ajax.readyState==4 && ajax.status==200){
			//$can."@@".$e
			var resp = ajax.responseText; //alert(resp); //return;
			resp = resp.trim();
			var r = resp.split("@@");
			if(accion=="listar"){			
				if(r[0]==0){
					var enlace = ""
					enlace='<a ';
					enlace+= 'onclick="setEditorial(\'altaEdit\',\'' + dato + '\')">';
					enlace+= 'Agregar Editorial</a>';
					$('listaEditoriales').innerHTML = enlace;
				}else{$('listaEditoriales').innerHTML = r[1]; }
			}
			
		}//(ajax.readyState==4 && ajax.status==200)
		}//function()
		ajax.setRequestHeader("Content-Type", "application/x-www-form-urlencoded; charset=UTF-8");
		ajax.send(parametros);   
		return;
	}else{alert("No se pudo crear la instancia");} 	
}

function limpiaEditorial(){}
// fin editoriales


/*
function invisibleE(){
	$('dEdi').style.display = "none";
	$('dBotE').style.display = "none";	
	$('coincidencias').style.display = "none";
	return;	
}

function visibleE(){
	$('dEdi').style.display = "block";
	$('dBotE').style.display = "block";	
	$('coincidencias').style.display = "block";
	return;
}

function borraE(){
	$('editorial').value = "";
	borraHijos($('coincidencias'));
	borraHijos($('listaEditoriales'));
	return;
	
}

function verTodosE(){
	borraE();
	$('dEdi').style.display = "none";
	$('dBotE').style.display = "none";	
	$('coincidencias').style.display = "block";
	$('tituloppal').innerHTML = "EDITORIALES | Buscar Todas";
	buscarEditorial("","todos");
}

function busqueda(){
	borraE();
	visibleE();
	$('tituloppal').innerHTML = "EDITORIAL | Buscar";
	var boton = $('abmEditorial');
	boton.value = "Buscar";
	eval('boton.onclick= function(){buscaE()}');
	$('editorial').focus();
	return;
	
}

function buscaE(){
	var datos = "";
	var editorial = $('editorial').value; editorial = editorial.trim();	
	if(editorial!=""){datos = "editorial=" + editorial;
	}else{alert("\nINGRESE ALGÚN DATO.\n"); return;	}
	buscarEditorial(datos,"busca");	
	
}

function buscarEditorial(datos,accion){//alert(datos); //return;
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
	//alert(parametros); // return;
	$('listaEditoriales').innerHTML = '<span class="busca">Buscando...</span>';
	abortarAjax();
	ajax2 = crearInstancia();   
	if(ajax2){
		var url = "funciones/editoriales.php";
		ajax2.open("POST",url,true); 
		ajax2.onreadystatechange=function(){
		if(ajax2.readyState==4 && ajax2.status==200){
			//$can."@@".$e
			var resp = ajax2.responseText; //alert(resp); //return;
			resp = resp.trim();
			var r = resp.split("@@");
			$('coincidencias').innerHTML = 'Coincidencias: <span id="cantidad">' + r[0] + '</span>';			
			if(accion=="todos" || accion=="busca"){$('listaEditoriales').innerHTML = r[1]; }			
		}//(ajax.readyState==4 && ajax.status==200)
		}//function()
		ajax2.setRequestHeader("Content-Type", "application/x-www-form-urlencoded; charset=UTF-8");
		ajax2.send(parametros);   
		return;
	}else{alert("No se pudo crear la instancia");} 	
	
}

function edita(id,edit){
	if(edit!=""){
		$('dEdi').style.display = "block";
		$('dBotE').style.display = "block";			
		$('editorial').value = edit.trim();
		var boton = $('abmEditorial');
		boton.value = "Modificar";
		eval('boton.onclick= function(){abmE("m","'+ id+ '")}')//editoriales.js				
	}
	return;
}

function actualiza(o){//o = a:alta, m:modificacion; b:borra	
	borraE();
	visibleE();
	var boton = $('abmEditorial');		
	switch(o){
		case "a": boton.value = "Grabar";
			$('tituloppal').innerHTML = "EDITORIALES | Cargar";
			eval('boton.onclick= function(){abmE("a","")}');//editoriales.js		
		break;
		case "m": boton.value = "Modificar";
			$('tituloppal').innerHTML = "EDITORIALES | Modificar";
		break;
		case "b": boton.value = "Eliminar";
			$('tituloppal').innerHTML = "EDITORIALES | Eliminar";
		break;		
	}
	$('editorial').focus();
	return;
	
}
*/
function abmEditorial(accion,idE){//o = a:alta, m:modificacion; idE=id_editorial
	if(!$('nombre')){alert("\nError de Programa.\n"); return; }	
	var editorial = $('nombre').value.trim().toUpperCase();
	if(editorial==""){$('nombre').focus(); return; }
	else{$('nombre').value = editorial; }
	
	var parametros = "funcion=abmEditorial";
	parametros+= "&accion=" + accion;
	parametros+= "&editorial=" + encodeURIComponent(editorial);	
	abortarAjax();
	ajax = crearInstancia();   
	if(ajax){
		ajax.abort();
		var url = "funciones/editoriales.php";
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

/**
function borra(idE,edit){
	var msg = "\nEliminará a " + edit + "\n";
	var r = confirm(msg);
	if(r==false){alert("\nNOOOOO!!!\n"); } 
	else{
		var parametros = "funcion=elimina&id_editorial=" + idE; //alert(parametros); //return;
		abortarAjax();
		ajax = crearInstancia();   
		if(ajax){
			ajax.abort();
			var url = "funciones/editoriales.php";
			ajax.open("POST",url,true); 
			ajax.onreadystatechange=function(){
			if(ajax.readyState==4 && ajax.status==200){
				//$afectados."@@".$autor
				var resp = ajax.responseText; // alert(resp);  // return;
				if(resp==1){
					//buscar el que borré
					var id="e" + idE;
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
					alert("\nEditorial Eliminada.\n");
				}else{alert("\nERROR: Editorial No Eliminada.\n"); }				
			}//(ajax.readyState==4 && ajax.status==200)
			}//function()
			ajax.setRequestHeader("Content-Type", "application/x-www-form-urlencoded; charset=UTF-8");
			ajax.send(parametros);   
			return;
		}//else{alert("No se pudo crear la instancia");}  					
	}
}
*/