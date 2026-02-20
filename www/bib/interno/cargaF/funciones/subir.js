
function subirF(idF,accion,origen){
	var parametros;
	
	parametros = "funcion=subirF";	 
	parametros+= "&idF=" + encodeURIComponent(idF);
	parametros+= "&accion=" + encodeURIComponent(accion);
	abortarAjax();
	ajax = crearInstancia();   
	if(ajax){
		ajax.abort();
		var url = "funciones/subir.php";
		ajax.open("POST",url,true); 
		ajax.onreadystatechange=function(){
		if(ajax.readyState==4 && ajax.status==200){
			var resp = ajax.responseText; 
			//$('esRespuesta').innerHTML = resp;
			var r = resp.split("_");
			
			if(r[0] == 1 && r[1] == 1){
				buscaF(idF,'','','','','','','','','','','','',origen);
			}
				
			return;
		}//(ajax.readyState==4 && ajax.status==200)
		}//function()
		ajax.setRequestHeader("Content-Type", "application/x-www-form-urlencoded; charset=UTF-8");
		ajax.send(parametros);   
		return;
	}//else{alert("No se pudo crear la instancia");} 

}

