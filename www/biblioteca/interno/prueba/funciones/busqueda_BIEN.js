// JavaScript Document

//***************************************************************
// BUSCAR
//***************************************************************
function buscar(){
	var campo = document.getElementById('sBusqueda').value;
	var dato = document.getElementById('dato').value;
	dato = dato.trim();
	if(dato==""){
		alert("\nERROR: Ingresar Dato.\n");
		document.getElementById('dato').focus();
		return;
	}else{
		document.getElementById('dato').value = dato;
		var parametros = "funcion=buscar";
		parametros+= "&dato=" + encodeURIComponent(dato);
		parametros+= "&campo=" + encodeURIComponent(campo);
		
		ajax = crearInstancia();   
    	if(ajax){
	  		ajax.abort();
	  		var url = "funciones/busqueda.php";
	  		ajax.onreadystatechange=eBuscar;
	  		ajax.open("POST",url,true);       
	  		ajax.setRequestHeader("Content-Type", "application/x-www-form-urlencoded; charset=UTF-8");
	  		ajax.send(parametros);       
    	}else{alert("No se pudo crear la instancia");} 		
	}
}

function eBuscar(){
  if(ajax.readyState==4 && ajax.status==200){  
	resp =ajax.responseText; //alert(resp);
	re = resp.replace(/\n/g, "");  //reemplazar saltos de página
	if(re!=""){
		re = re.replace(/\\/g, ""); //reemplazar slash delante de comillas	
		re = re.split("@@");		
		document.getElementById('esCantidad').innerHTML = re[0] + " Resultados.";
		document.getElementById('esListado').innerHTML = re[1];
		//new Accordian('basic-accordian',5,'header_highlight');
	}else{
		limpiaBusqueda();
		document.getElementById('esCantidad').innerHTML = " Sin Coincidencias.";
	}
  }
}

function mostrar(inv){
	var parametros = "funcion=mostrar";
	parametros+= "&inventario=" + inv;
	ajax = crearInstancia();   
    if(ajax){
		ajax.abort();
		var url = "funciones/busqueda.php";
		ajax.onreadystatechange=eMostrar;
		ajax.open("POST",url,true);       
		ajax.setRequestHeader("Content-Type", "application/x-www-form-urlencoded; charset=UTF-8");
		ajax.send(parametros);       
    }else{alert("No se pudo crear la instancia");}
}

function eMostrar(){
  if(ajax.readyState==4 && ajax.status==200){  
	resp =ajax.responseText; //alert(resp);	
	//**********************************************
	// ACCORDION DE DOS PANELES - FUNCIONA BIEN
	//**********************************************
	 document.getElementById('esUnidad').innerHTML = resp;
	//new Accordian('basic-accordian',5,'header_highlight');	
	// FIN ACCORDION DE DOS PANELES
	//**********************************************
  }
}


function limpiaBusqueda(){
	limpiaEsCantidad();
	limpiaEsListado();
	return;
}

function limpiaEsCantidad(){
	document.getElementById('esCantidad').innerHTML="";
	return;
}

function limpiaEsListado(){
	document.getElementById('esListado').innerHTML="";
	return;
}