// JavaScript Document
function materia(){
	var parametros = "funcion=materia"
	ajax = crearInstancia();	
	if(ajax){
		var url = "funciones/materia.php";	
		//alert(parametros);	
		ajax.onreadystatechange=eMateria;	
		ajax.open("POST",url,true);		
		ajax.setRequestHeader("Content-Type", "application/x-www-form-urlencoded; charset=UTF-8");
		ajax.send(parametros);		
	}else{alert("No se pudo crear la instancia");}
}

function eMateria(){
	//if(ajax.readyState==1){
		//ajax.setRequestHeader("Content-Type", "application/x-www-form-urlencoded; charset=UTF-8");
	//}
	
	if(ajax.readyState==4){
		resp = ajax.responseText;
		resp = resp.replace(/\n/g, "");
		resp = resp.replace(/\r/g, "");
		//alert(resp);
		//re = resp.replace(/\r/g, "");
		//re = re.split("@");
		document.getElementById('sonMaterias').innerHTML = resp;		
	}
}

function cbiaMat(){
	document.getElementById('voces').focus();
}