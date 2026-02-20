// JavaScript Document
function vaMail(){
	//var doctrina = document.getElementById('sonDoctrinas').innerHTML;
	//var fallos = document.getElementById('sonFallos').innerHTML;
	//var parametros = "doctrina=" + doctrina;
	//parametros += "&fallos=" + fallos;
	var fecha = document.getElementById('hFecha').value;
	var parametros = "funcion=vaMail";
	parametros += "&fecha=" + fecha;
		
	ajax = crearInstancia();	
	if(ajax){
		var url = "funciones/correo.php";	
		//alert(parametros);	
		ajax.onreadystatechange=eContesta;	
		ajax.open("POST",url,true);		
		ajax.send(parametros);		
	}else{alert("No se pudo crear la instancia");}				
}

function eContesta(){
	if(XMLHttp.readyState == 1){
		XMLHttp.setRequestHeader('Content-Type','application/x-www-form-urlencoded; charset=UTF-8');
	}
	if (XMLHttp.readyState == 4){
		resp = XMLHttp.responseText;		
		re= resp.replace(/\n/g, "");
		alert(re);		
		switch(resp){
			case "1": alert("Correo Enviado Exitosamente.\n"); break;
			case "0": alert("ERROR: Correo No Enviado.\n"); break;
			case "-1": alert("No Existen FALLOS ni DOCTRINA Cargados.\n");
		}
	}
}
