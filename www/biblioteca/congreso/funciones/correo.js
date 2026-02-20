// JavaScript Document
function vaMail(){
	//alert("hola");
	var fecha = document.getElementById('hFecha').value;
	var parametros = "funcion=vaMail";
	parametros += "&fecha=" + fecha;
		
	ajax = crearInstancia();	
	if(ajax){
		var url = "funciones/correo.php?"+parametros;	
		//alert(parametros);	
		ajax.onreadystatechange=eeContesta;	
		ajax.open("GET",url,true);		
		ajax.send(null);		
	}else{alert("No se pudo crear la instancia");}				
}

function eeContesta(){
	/*if(XMLHttp.readyState == 1){
		XMLHttp.setRequestHeader('Content-Type','application/x-www-form-urlencoded; charset=UTF-8');
	}*/
	if(ajax.readyState==4){
		resp = ajax.responseText;		//alert(resp);
		re= resp.replace(/\n/g, "");
		re = parseInt(re);
		//alert(re);		
		switch(re){
			case 1: alert("Correo Enviado Exitosamente.\n"); break;
			case 0: alert("ERROR: Correo No Enviado.\n"); break;
			default: alert("No Existen FALLOS ni DOCTRINA Cargados.\n"); break;
		}
	}
}
