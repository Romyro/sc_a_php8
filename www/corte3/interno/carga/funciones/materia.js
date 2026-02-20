// JavaScript Document
function buscaMat(){
	var parametros = "funcion=buscaMat"
	ajax = crearInstancia();	
	if(ajax){
		var url = "funciones/materia.php";	
		//alert(parametros);	
		ajax.onreadystatechange=eBuscaMat;	
		ajax.open("POST",url,true);		
		ajax.send(parametros);		
	}else{alert("No se pudo crear la instancia");}
}

function eBuscaMat(){
	if(ajax.readyState==1){
		ajax.setRequestHeader("Content-Type", "application/x-www-form-urlencoded; charset=UTF-8");
	}
	
	if(ajax.readyState==4){
		resp = ajax.responseText;
		//alert(resp);
		//re = resp.replace(/\r/g, "");
		//re = re.split("@");
		document.getElementById('sonMaterias').innerHTML = resp;
		
	}
}