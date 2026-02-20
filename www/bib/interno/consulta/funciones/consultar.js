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
		if(titulo == "" && apellido == ""){
			alert("\nIngresar Datos.\n");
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


function rebuscar(busqueda,formato,forma,dato,aaaa,titulo,apellido){
	// alert(busqueda); return;
	limpiar();
	$('sBusqueda').value = busqueda;
	
	$('sUbica').value = formato;
	$('sForma').value = forma;
	$('dato').value = dato;
	$('sA').value = aaaa;
	$('tit').value = titulo;
	$('ape').value = apellido;
	cambiaBusqueda('');
	// PARCHE busqueda bases uni_webU y uni_webT 
	//if(dato < 1000000){ } 
	//Fin Parche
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

//		var url = "funciones/consultar.php";

		var url = "funciones/consultarW.php";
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


function verDupli(t,inv,rel){
	var destino = "du_" + inv;
	$(destino).innerHTML = inv + " " + rel;	
	
	var accion = "verDu";
	var parametros = "funcion=verDupli";
	parametros+= "&inv=" + encodeURIComponent(inv);	
	parametros+= "&rel=" + encodeURIComponent(rel);	
	parametros+= "&accion=" + encodeURIComponent(accion); 
	abortarAjax();
	ajax = crearInstancia();   
	if(ajax){
		ajax.abort();
		var url = "funciones/consultar.php";
		ajax.open("POST",url,true); 
		ajax.onreadystatechange=function(){
		if(ajax.readyState==4 && ajax.status==200){
			var resp = ajax.responseText; 
			$(destino).innerHTML = resp;
			
			t.classList.toggle("active");
			var content = $(destino);
    		if(content.style.maxHeight){content.style.maxHeight = null; } 
     		else{content.style.maxHeight = content.scrollHeight + "px"; } 	
			
			return;
		}//(ajax.readyState==4 && ajax.status==200)
		}//function()
		ajax.setRequestHeader("Content-Type", "application/x-www-form-urlencoded; charset=UTF-8");
		ajax.send(parametros);   
		return;
	}//else{alert("No se pudo crear la instancia");} 

}




function esTemario(t,inventario){
	var accion = "sonTemas";
	var parametros = "funcion=verTemario";
	parametros+= "&inventario=" + encodeURIComponent(inventario);	
	parametros+= "&accion=" + encodeURIComponent(accion);
	abortarAjax();
	ajax = crearInstancia();   
	if(ajax){
		ajax.abort();
		var url = "funciones/consultar.php";
		ajax.open("POST",url,true); 
		ajax.onreadystatechange=function(){
		if(ajax.readyState==4 && ajax.status==200){
			var resp = ajax.responseText; 
			var id = "t_" + inventario; //alert(id);return;
			$(id).innerHTML = resp;
			
			t.classList.toggle("active");
			var content = t.nextElementSibling; // alert(content); return;
			var content = $(id);
    		if(content.style.maxHeight){content.style.maxHeight = null; } 
     		else{content.style.maxHeight = content.scrollHeight + "px"; } 
	
			
			return;
		}//(ajax.readyState==4 && ajax.status==200)
		}//function()
		ajax.setRequestHeader("Content-Type", "application/x-www-form-urlencoded; charset=UTF-8");
		ajax.send(parametros);   
		return;
	}//else{alert("No se pudo crear la instancia");} 


}

function elEstado(t,idC,idP){
	var accion = "verC";
	var parametros = "funcion=verCliente";
	parametros+= "&idC=" + encodeURIComponent(idC);	
	parametros+= "&accion=" + encodeURIComponent(accion);
	abortarAjax();
	ajax = crearInstancia();   
	if(ajax){
		ajax.abort();
		var url = "funciones/consultar.php";
		ajax.open("POST",url,true); 
		ajax.onreadystatechange=function(){
		if(ajax.readyState==4 && ajax.status==200){
			var resp = ajax.responseText; 
			$(idP).innerHTML = resp;
			
			t.classList.toggle("active");
			var content = t.nextElementSibling; // alert(content); return;
			var content = $(idP);
    		if(content.style.maxHeight){content.style.maxHeight = null; } 
     		else{content.style.maxHeight = content.scrollHeight + "px"; } 
		
			return;
		}//(ajax.readyState==4 && ajax.status==200)
		}//function()
		ajax.setRequestHeader("Content-Type", "application/x-www-form-urlencoded; charset=UTF-8");
		ajax.send(parametros);   
		return;
	}//else{alert("No se pudo crear la instancia");} 
   
}
