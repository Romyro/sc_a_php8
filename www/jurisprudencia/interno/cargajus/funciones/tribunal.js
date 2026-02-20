// JavaScript Document
function buscaTri(){
	var tipo = document.getElementById('sInstancia').value;
	if(tipo!="0"){
		var parametros = "funcion=buscaTri";
		parametros += "&tipo=" + tipo;
		ajax = crearInstancia();	
		if(ajax){
			var url = "funciones/tribunal.php";	
			//alert(parametros);	
			ajax.onreadystatechange=eBuscaTri;	
			ajax.open("POST",url,true);		
			ajax.setRequestHeader("Content-Type", "application/x-www-form-urlencoded; charset=UTF-8");
			ajax.send(parametros);		
		}else{alert("No se pudo crear la instancia");}
	}else{//(tipo!="0")
		document.getElementById('sonJuzgados').innerHTML = "";		
	}//(tipo!="0")
}

function eBuscaTri(){
	if(ajax.readyState==4){
		resp = ajax.responseText;
		//alert(resp);//re = resp.replace(/\r/g, "");//re = re.split("@");
		document.getElementById('sonJuzgados').innerHTML = resp;			
	}
}

function seleccionaTri(){
	var tri = document.getElementById('sTri').value;	
	//alert("tri: "+tri);//return;
	if(tri!=""){
		document.getElementById('sTribunal').value = tri;
		//return;
		var parametros = "funcion=seleccionaTri";
		parametros += "&tri=" + tri;
		ajax = crearInstancia();	
		if(ajax){
			var url = "funciones/tribunal.php";	
			//alert(parametros);	
			ajax.onreadystatechange=eSeleccionaTri;	
			ajax.open("POST",url,true);	
			ajax.setRequestHeader("Content-Type", "application/x-www-form-urlencoded; charset=UTF-8");
			ajax.send(parametros);		
		}else{alert("No se pudo crear la instancia");}
	}else{//(tipo!="0")
	}		
}

function eSeleccionaTri(){
	if(ajax.readyState==4){
		resp = ajax.responseText;
		//alert(resp);//re = resp.replace(/\r/g, "");//re = re.split("@");
		document.getElementById('tribunal').value = resp;		
	}
}
