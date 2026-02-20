function validar(){
	var busqueda = $('sBusqueda').value;
	var forma = $('sForma').value;
	var dato = $('dato').value.trim();
	var aaaa = $('sA').value;
	var titulo = $('tit').value.trim();
	var apellido = $('ape').value.trim();
	
	
	 if(busqueda=="todo" || busqueda=="sala" || busqueda=="bibli"){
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
		}else{$('dato').value = dato; }
	 }
	
	buscar(busqueda,forma,dato,aaaa,titulo,apellido);
}

function auxilia(busqueda,forma,dato,aaaa){
	$('sBusqueda').value = busqueda;
	$('sForma').value = forma;
	$('dato').value = dato;
	$('sA').value = aaaa;
	buscar(busqueda,forma,dato,aaaa,'','');
}

function buscar(busqueda,forma,dato,aaaa,titulo,apellido){
	
	$('esRespuesta').innerHTML = "buscando...."
	var parametros = "funcion=buscar";
	parametros+= "&busqueda=" + encodeURIComponent(busqueda);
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
			$('esRespuesta').innerHTML = resp; return;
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