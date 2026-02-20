// JavaScript Document

function noexiste(){		
	var parametros = "funcion=noexiste";
	document.getElementById('sonDatos').innerHTML = "Procesando...";
	ajax = crearInstancia();   
    if(ajax){
	  ajax.abort();
	  var url = "funciones/noexiste.php";
	  ajax.open("POST",url,true);   
	  ajax.onreadystatechange=function(){//ajax.readyState==2 || 
		if(ajax.readyState==4 && ajax.status==200){  
			var resp =ajax.responseText; //alert(resp);	//return;
			if(resp!=""){ 
				//document.getElementsByTagName('tbody').innerText = "";
				document.getElementById('sonDatos').innerHTML = resp;
				
			}else{
				document.getElementById('sonDatos').innerHTML = "Sin Coincidencias";
			}
			
		}
	  }//function
	  ajax.setRequestHeader("Content-Type", "application/x-www-form-urlencoded; charset=UTF-8");
	  ajax.send(parametros);   
	}//(ajax)
	return;
}

