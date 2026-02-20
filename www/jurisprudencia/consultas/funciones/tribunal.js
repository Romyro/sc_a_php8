// JavaScript Document

function tribunal(){
	
	var tipo = document.getElementById('tabla').value;
	
	if(tipo!=""){
		if(tipo=="SC"){
			document.getElementById('sonJuzgados').innerHTML = '<span class="tri_sc">Suprema Corte de Justicia de Mendoza</span>';
		}else{
			document.getElementById('botonera1').style.display = "none";
			var parametros = "funcion=tribunal";
			parametros += "&tipo=" + tipo;//alert(parametros);	
			ajax = crearInstancia();	
			if(ajax){
				ajax.abort();
				var url = "funciones/tribunal.php";				
				ajax.onreadystatechange=eTribunal;	
				ajax.open("POST",url,true);		
				ajax.setRequestHeader("Content-Type", "application/x-www-form-urlencoded; charset=UTF-8");
				ajax.send(parametros);		
			}else{alert("No se pudo crear la instancia");}
		}
	}	
}

function eTribunal(){
	if(ajax.readyState==4 && ajax.status==200){
		resp = ajax.responseText;
		document.getElementById('sonJuzgados').innerHTML = resp;
		document.getElementById('botonera1').style.display = "block";
		return;
	}
}

//function tribunales(){
//	var parametros = "funcion=tribunales";
//	ajax = crearInstancia();		
//	if(ajax){
//		ajax.abort();
//		var url = "funciones/tribunal.php";				
//		ajax.onreadystatechange=eTribunales;	
//		ajax.open("POST",url,true);		
//		ajax.setRequestHeader("Content-Type", "application/x-www-form-urlencoded; charset=UTF-8");
//		ajax.send(parametros);		
//	}else{alert("No se pudo crear la instancia");}
//}
//
//function eTribunales(){
//	if(ajax.readyState==4 && ajax.status==200){
//	  resp = ajax.responseText;
//	  document.getElementById('todosJuzgados').innerHTML = resp;	
//	}		
//}

