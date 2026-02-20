// JavaScript Document
function buscaMat(){
	var parametros = "funcion=buscaMat"
	ajax = crearInstancia();	
	if(ajax){
		var url = "funciones/materias.php";	//alert(parametros);	
		ajax.onreadystatechange=eBuscaMat;	
		ajax.open("POST",url,true);		
		ajax.setRequestHeader("Content-Type", "application/x-www-form-urlencoded; charset=UTF-8");
		ajax.send(parametros);		
	}else{alert("No se pudo crear la instancia");}
}

function eBuscaMat(){
	if(ajax.readyState==4){
		if(ajax.status==200){
			var resp = ajax.responseText;
			document.getElementById('sonMaterias').innerHTML = resp;
		}
	}
}