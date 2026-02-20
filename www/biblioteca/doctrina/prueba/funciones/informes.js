// JavaScript Document
function cbiaCampo(){
	var opcion = document.getElementById('sCampo').value;
	if(opcion=="faltan"){
		document.getElementById('desde').value = "";
		document.getElementById('hasta').value = "";
		document.getElementById('desde').disabled = true;
		document.getElementById('hasta').disabled = true;
		document.getElementById('bBuscar').disabled = true;
		noexiste(); 
	}else{		
		document.getElementById('desde').value = "";
		document.getElementById('hasta').value = "";
		document.getElementById('desde').disabled = false;
		document.getElementById('hasta').disabled = false;
		document.getElementById('bBuscar').disabled = false;
		document.getElementById('desde').focus();
		borrar();
	}
	return;
}




//***************************************************************
// VALIDAR
//***************************************************************
function validar(){
	borrar();
	var campo = document.getElementById('sCampo').value;
	var desde = document.getElementById('desde').value;
	desde = desde.trim();	
	if(desde==""){
		alert("\nERROR: Completar Desde.\n");
		document.getElementById('desde').focus();
		return
	}else{
		var d = desde/desde;
		
		if(!(desde>0 && d==1)){
			alert("\nERROR: Ingresar Un Número Válido.\n");
			document.getElementById('desde').focus();
			return;	
		}
	}
	
	var hasta = document.getElementById('hasta').value;
	hasta = hasta.trim();	
	if(hasta==""){
		alert("\nERROR: Completar Hasta.\n");
		document.getElementById('hasta').focus();
		return
	}else{
		var h = hasta/hasta;
		
		if(!(hasta>0 && h==1)){
			alert("\nERROR: Ingresar Un Número Válido.\n");
			document.getElementById('hasta').focus();
			return;	
		}
	}	
	
	var resta = hasta - desde;	
	if(resta<=0){
		alert("\nERROR: Hasta debe ser MAYOR que Desde.\n");
		document.getElementById('hasta').focus();
		return;	
	}else{
		buscar(campo,desde,hasta);
	}
	
}

//***************************************************************
// BUSCAR
//***************************************************************
function buscar(campo,desde,hasta){
		
	var parametros = "funcion=buscar";
	parametros+= "&campo=" + encodeURIComponent(campo);
	parametros+= "&desde=" + encodeURIComponent(desde); //desde el año que se indique
	parametros+= "&hasta=" + encodeURIComponent(hasta);
	//alert(parametros); return;
	document.getElementById('listado').innerHTML = "Buscando...";
	ajax = crearInstancia();   
    if(ajax){
	  ajax.abort();
	  var url = "funciones/informes.php";
	  ajax.open("POST",url,true);   
	  ajax.onreadystatechange=function(){//ajax.readyState==2 || 
		if(ajax.readyState==4 && ajax.status==200){  
			var resp =ajax.responseText; //alert(resp);	//return;
			if(resp!=""){ 
				//document.getElementsByTagName('tbody').innerText = "";
				document.getElementById('listado').innerHTML = resp;
				if(campo=="inventario" || campo=="ubicacion"){
					initTableWidget('myTable',730,300,Array('N','S','S',false,'N','S',false));
				}
			}else{
				document.getElementById('listado').innerHTML = "Sin Coincidencias";
			}
			
		}
	  }//function
	  ajax.setRequestHeader("Content-Type", "application/x-www-form-urlencoded; charset=UTF-8");
	  ajax.send(parametros);   
	}//(ajax)
	return;
}

function borrar(){
	document.getElementById('listado').innerHTML = "";
	return;
}

//*******************************************************
// BUSCAR VACIOS
//*******************************************************
function noexiste(){		
	var parametros = "funcion=noexiste";
	document.getElementById('listado').innerHTML = "Procesando...";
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
				document.getElementById('listado').innerHTML = resp;
				
			}else{
				document.getElementById('listado').innerHTML = "Sin Coincidencias";
			}
			
		}
	  }//function
	  ajax.setRequestHeader("Content-Type", "application/x-www-form-urlencoded; charset=UTF-8");
	  ajax.send(parametros);   
	}//(ajax)
	return;
}

