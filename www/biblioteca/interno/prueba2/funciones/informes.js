// JavaScript Document
function cbiaCampo(){
	var opcion = document.getElementById('sCampo').value;
	//alert(opcion);
	if(opcion=="faltan"){
		document.getElementById('desde').value = "";
		document.getElementById('hasta').value = "";
		document.getElementById('desde').disabled = true;
		document.getElementById('hasta').disabled = true;
		document.getElementById('bBuscarI').disabled = true;
		noexiste(); 
	}else{		
		document.getElementById('desde').value = "";
		document.getElementById('hasta').value = "";
		document.getElementById('desde').disabled = false;
		document.getElementById('hasta').disabled = false;
		document.getElementById('bBuscarI').disabled = false;
		if(document.getElementById('desde').style.display == "block"){
			document.getElementById('desde').focus();
		}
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
		return;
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
		/*alert("\nERROR: Completar Hasta.\n");
		document.getElementById('hasta').focus();
		return;*/
	   //document.getElementById('hasta').value = desde;
	   var hasta = desde;
	}else{
		var hasta = document.getElementById('hasta').value;
		var h = hasta/hasta;
		
		if(!(hasta>0 && h==1)){
			alert("\nERROR: Ingresar Un Número Válido.\n");
			document.getElementById('hasta').focus();
			return;	
		}
	}	
	
	var resta = hasta - desde;	
	if(resta<0){
		alert("\nERROR: Hasta debe ser MAYOR o IGUAL que Desde.\n");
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
	document.getElementById('esListadoI').style.display = "block";
	var parametros = "funcion=buscar";
	parametros+= "&campo=" + encodeURIComponent(campo);
	parametros+= "&desde=" + encodeURIComponent(desde); //desde el año que se indique
	parametros+= "&hasta=" + encodeURIComponent(hasta);
	//alert(parametros); return;
	document.getElementById('esListadoI').innerHTML = "Buscando...";
	ajax = crearInstancia();   
    if(ajax){
	  ajax.abort();
	  var url = "funciones/informes.php";
	  ajax.open("POST",url,true);   
	  ajax.onreadystatechange=function(){//ajax.readyState==2 || 
		if(ajax.readyState==4 && ajax.status==200){  
			var resp =ajax.responseText; //alert(resp);	//return;
			resp = resp.trim();			
			if(resp!=""){ 
				document.getElementById('esListadoI').innerHTML = resp;				
			}else{
				document.getElementById('esListadoI').innerHTML = "Sin Coincidencias";
			}
			
		}
	  }//function
	  ajax.setRequestHeader("Content-Type", "application/x-www-form-urlencoded; charset=UTF-8");
	  ajax.send(parametros);   
	}//(ajax)
	return;
}

function borrar(){
	document.getElementById('esListadoI').innerHTML = "";
	document.getElementById('esContenidoI').innerHTML = "";
	document.getElementById('esBusquedaI').style.display = "none";
	return;
}

//*******************************************************
// BUSCAR VACIOS
//*******************************************************
function noexiste(){		
	var parametros = "funcion=noexiste";
	document.getElementById('esBusquedaI').style.display = "none";
	document.getElementById('esListadoI').style.display = "block";
	document.getElementById('esListadoI').innerHTML = "Procesando...";
	ajax = crearInstancia();   
    if(ajax){
	  ajax.abort();
	  var url = "funciones/noexiste.php";
	  ajax.open("POST",url,true);   
	  ajax.onreadystatechange=function(){//ajax.readyState==2 || 
		if(ajax.readyState==4 && ajax.status==200){  
			var resp =ajax.responseText; //alert(resp);	//return;
			if(resp!=""){ 
				document.getElementById('esListadoI').innerHTML = resp;				
			}else{
				document.getElementById('esListadoI').innerHTML = "Sin Coincidencias";
			}
			
		}
	  }//function
	  ajax.setRequestHeader("Content-Type", "application/x-www-form-urlencoded; charset=UTF-8");
	  ajax.send(parametros);   
	}//(ajax)
	return;
}

function mostrar(campo,valor){		
	
	desdeI = document.getElementById('desde').value;	
	hastaI = document.getElementById('hasta').value;	
	campoI = campo;
	valorI = valor;
	
	var parametros = "funcion=mostrar";
	parametros+= "&campo=" + encodeURIComponent(campo);	
	parametros+= "&valor=" + encodeURIComponent(valor);	
	document.getElementById('esListadoI').style.display = "none";
	document.getElementById('esBusquedaI').style.display = "block";
	document.getElementById('esContenidoI').innerHTML = "Procesando...";
	ajax = crearInstancia();   
    if(ajax){
	  ajax.abort();
	  var url = "funciones/mostrar.php";
	  ajax.open("POST",url,true);   
	  ajax.onreadystatechange=function(){//ajax.readyState==2 || 
		if(ajax.readyState==4 && ajax.status==200){  
			var resp =ajax.responseText; //alert(resp);	//return;
			if(resp!=""){ 
				document.getElementById('esContenidoI').innerHTML = resp;		
				var indice = document.getElementById('esIndice').innerHTML;
				if(indice==""){document.getElementById('esIndice').style.display = "none"; }
				else{document.getElementById('esIndice').style.display = "block"; }
			}else{
				document.getElementById('esContenidoI').innerHTML = "Sin Coincidencias";
			}			
		}
	  }//function
	  ajax.setRequestHeader("Content-Type", "application/x-www-form-urlencoded; charset=UTF-8");
	  ajax.send(parametros);   
	}//(ajax)
	return;
}

function editarInf(inv,vtana){
	pedirInv('modU');
	document.getElementById('inv').value = inv;
	editarU();
	ver_vtana = vtana;
	return;
}

function cerrarI(){//cierra y limpia el contenido de esBusquedaI	
	
	var hijos = document.getElementById("esContenidoI").hasChildNodes();
	if(hijos==true){	
		var  node = document.getElementById("esContenidoI");
		removeChildrenRecursively(node);
	}
	document.getElementById('esBusquedaI').style.display = "none";
	document.getElementById('esListadoI').style.display = "block";
		
	return;
}



function removeChildrenRecursively(node){
	if (!node) return;
	while(node.hasChildNodes()){
		removeChildrenRecursively(node.firstChild);
		node.removeChild(node.firstChild);
	}
}