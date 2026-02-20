
function buscaV(idP,idC,inventario,campo,orden,accion){
	
	//if(accion == "listaApe"){$('esRespuesta').innerHTML = "Buscando...." }
	
	var parametros = "funcion=buscaV";
	parametros+= "&idP=" + encodeURIComponent(idP);	
	parametros+= "&idC=" + encodeURIComponent(idC);	
	parametros+= "&inventario=" + encodeURIComponent(inventario);
	parametros+= "&campo=" + encodeURIComponent(campo);
	parametros+= "&orden=" + encodeURIComponent(orden);
	parametros+= "&accion=" + encodeURIComponent(accion);
	
	abortarAjax();
	ajax = crearInstancia();   
	if(ajax){
		ajax.abort();
		var url = "funciones/deudores.php";
		ajax.open("POST",url,true); 
		ajax.onreadystatechange=function(){
		if(ajax.readyState==4 && ajax.status==200){
			var resp = ajax.responseText; 
			$('esTabla').innerHTML = resp;
		}//(ajax.readyState==4 && ajax.status==200)
		}//function()
		ajax.setRequestHeader("Content-Type", "application/x-www-form-urlencoded; charset=UTF-8");
		ajax.send(parametros);   
		return;
	}//else{alert("No se pudo crear la instancia");} 

}



