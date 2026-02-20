function validar(){
	var busqueda = $('sBusqueda').value;
	var formato = $('sUbica').value;
	var forma = $('sForma').value;
	var dato = $('dato').value.trim();
	var aaaa = $('sA').value;
	var titulo = $('tit').value.trim().toUpperCase();
	var apellido = $('ape').value.trim().toUpperCase();
	
	
	 if(busqueda=="todo"){
	 	$('dato').value = "";
		if(titulo == "" || apellido == ""){
			alert("\nIngresar Datos.\n");
			$('tit').focus();
			return;
		}else{
			$('tit').value = titulo;
			$('ape').value = apellido;
		}
	 }else{
	 	$('tit').value = "";
		$('ape').value = "";
		if(dato==""){
			alert("\nIngresar Dato.\n");
			$('dato').focus();
			return;
		}else{
			if(busqueda!="inventario" && busqueda!= "ubicacion"){dato = dato.toUpperCase(); }
			$('dato').value = dato; 
		}
	 }
	
	
	
	buscar(busqueda,formato,forma,dato,aaaa,titulo,apellido);
}
/*
function auxilia(busqueda,formato,forma,dato,aaaa){
	$('sBusqueda').value = busqueda;
	$('sUbica').value = formato;
	$('sForma').value = forma;
	$('dato').value = dato;
	$('sA').value = aaaa;
	buscar(busqueda,formato,forma,dato,aaaa,'','');
}
/*
function rebuscar2(d){
alert("si");
alert(d);
}
*/
function rebuscar(busqueda,formato,forma,dato,aaaa,titulo,apellido){
	//alert(busqueda); //return;
	limpiar();
	$('sBusqueda').value = busqueda;
	
	$('sUbica').value = formato;
	$('sForma').value = forma;
	$('dato').value = dato;
	$('sA').value = aaaa;
	$('tit').value = titulo;
	$('ape').value = apellido;
	
	cambiaBusqueda('');
	
	buscar(busqueda,formato,forma,dato,aaaa,titulo,apellido);
}


function buscar(busqueda,formato,forma,dato,aaaa,titulo,apellido){
	
	$('esRespuesta').innerHTML = "Buscando...."
	var parametros = "funcion=buscar";
	parametros+= "&busqueda=" + encodeURIComponent(busqueda);
	parametros+= "&formato=" + encodeURIComponent(formato);	
	parametros+= "&forma=" + encodeURIComponent(forma);	
	parametros+= "&dato=" + encodeURIComponent(dato);
	parametros+= "&aaaa=" + encodeURIComponent(aaaa);
	parametros+= "&titu=" + encodeURIComponent(titulo);
	parametros+= "&apel=" + encodeURIComponent(apellido);
	
	abortarAjax();
	ajax = crearInstancia();   
	if(ajax){
		ajax.abort();
		var url = "funciones/consultar.php";
		ajax.open("POST",url,true); 
		ajax.onreadystatechange=function(){
		if(ajax.readyState==4 && ajax.status==200){
			var resp = ajax.responseText; 
			var r = resp.split("@@");	
			$('esRespuesta').innerHTML = r[0]; 
			preparaCookie(busqueda,formato,forma,dato,aaaa,titulo,apellido,r[1]);
			
			return;
		}//(ajax.readyState==4 && ajax.status==200)
		}//function()
		ajax.setRequestHeader("Content-Type", "application/x-www-form-urlencoded; charset=UTF-8");
		ajax.send(parametros);   
		return;
	}//else{alert("No se pudo crear la instancia");} 

}

function loTiene(idC){
	buscarCliente(idC);	
	borraHijos($('modalBody'));
	$('modalHeader').innerHTML = "Usuario";
	$('esModal').style.display = "block";
}


function buscarCliente(idC){
	var parametros = "funcion=buscarCliente";
	parametros+= "&idC=" + encodeURIComponent(idC);
	abortarAjax();
	ajax = crearInstancia();   
	if(ajax){
		ajax.abort();
		var url = "funciones/consultar.php";
		ajax.open("POST",url,true); 
		ajax.onreadystatechange=function(){
		if(ajax.readyState==4 && ajax.status==200){
			var resp = ajax.responseText; 
			
			$('modalBody').innerHTML = resp; //return;
		}//(ajax.readyState==4 && ajax.status==200)
		}//function()
		ajax.setRequestHeader("Content-Type", "application/x-www-form-urlencoded; charset=UTF-8");
		ajax.send(parametros);   
		return;
	}//else{alert("No se pudo crear la instancia");} 
	
	
}

function verDuplicados(inventario){
	var parametros = "funcion=verDuplicados";
	parametros+= "&inventario=" + encodeURIComponent(inventario);
	abortarAjax();
	ajax = crearInstancia();   
	if(ajax){
		ajax.abort();
		var url = "funciones/consultar.php";
		ajax.open("POST",url,true); 
		ajax.onreadystatechange=function(){
		if(ajax.readyState==4 && ajax.status==200){
			var resp = ajax.responseText; 
			
			$('modalBody').innerHTML = resp; //return;
		}//(ajax.readyState==4 && ajax.status==200)
		}//function()
		ajax.setRequestHeader("Content-Type", "application/x-www-form-urlencoded; charset=UTF-8");
		ajax.send(parametros);   
		return;
	}//else{alert("No se pudo crear la instancia");} 
}

function verTemas(inventario){
	var parametros = "funcion=verTemas";
	parametros+= "&inventario=" + encodeURIComponent(inventario);
	abortarAjax();
	ajax = crearInstancia();   
	if(ajax){
		ajax.abort();
		var url = "funciones/consultar.php";
		ajax.open("POST",url,true); 
		ajax.onreadystatechange=function(){
		if(ajax.readyState==4 && ajax.status==200){
			//var resp = ajax.responseText; 
			
			$('modalBody').innerHTML = resp; //return;
		}//(ajax.readyState==4 && ajax.status==200)
		}//function()
		ajax.setRequestHeader("Content-Type", "application/x-www-form-urlencoded; charset=UTF-8");
		ajax.send(parametros);   
		return;
	}//else{alert("No se pudo crear la instancia");} 

}