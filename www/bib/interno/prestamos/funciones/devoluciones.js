
function buscarDev(idC,apellido,inventario,accion){
	
	//if(accion == "listaApe"){$('esRespuesta').innerHTML = "Buscando...." }
	
	var parametros = "funcion=buscarDev";
	parametros+= "&idC=" + encodeURIComponent(idC);	
	parametros+= "&apellido=" + encodeURIComponent(apellido);
	parametros+= "&inventario=" + encodeURIComponent(inventario);
	parametros+= "&accion=" + encodeURIComponent(accion);
	
	abortarAjax();
	ajax = crearInstancia();   
	if(ajax){
		ajax.abort();
		var url = "funciones/devoluciones.php";
		ajax.open("POST",url,true); 
		ajax.onreadystatechange=function(){
		if(ajax.readyState==4 && ajax.status==200){
			var resp = ajax.responseText; 
			$('esRespuesta').innerHTML = resp;
		}//(ajax.readyState==4 && ajax.status==200)
		}//function()
		ajax.setRequestHeader("Content-Type", "application/x-www-form-urlencoded; charset=UTF-8");
		ajax.send(parametros);   
		return;
	}//else{alert("No se pudo crear la instancia");} 

}

function eligeC(idC){
	var accion = "eligeC";
	buscarDev(idC,"","",accion);
}


function devolver(idP,idC,inventario){
	var accion = "devolverU";
	devolverUni(idP,idC,inventario,accion);
}

function renovar(idP,idC,inventario){
	var accion = "renovarU";
	devolverUni(idP,idC,inventario,accion);
}



function devolverUni(idP,idC,inventario,accion){
	var parametros = "funcion=devolverUni";
	parametros+= "&idP=" + encodeURIComponent(idP);	
	parametros+= "&idC=" + encodeURIComponent(idC);
	parametros+= "&inventario=" + encodeURIComponent(inventario);
	parametros+= "&accion=" + encodeURIComponent(accion);
	
	abortarAjax();
	ajax = crearInstancia();   
	if(ajax){
		ajax.abort();
		var url = "funciones/devoluciones.php";
		ajax.open("POST",url,true); 
		ajax.onreadystatechange=function(){
		if(ajax.readyState==4 && ajax.status==200){
			var resp = ajax.responseText; //$bP."@@".$aH."@@".$aP;
			//$('esRespuesta2').innerHTML = resp;
			var r = resp.split("@@");
			if(r[0] == 1 && r[1] == 1){
			  if(accion == "devolverU"){
				  alert("\nDevolución exitosa.\n");
				  buscarDev(idC,'','','eligeC');
			  } // accion == "devolverU"
			  
			  if(accion == "renovarU"){
				  if(r[2]==1){
				  	alert("\nRenovación exitosa.\n");
				  	buscarDev(idC,'','','eligeC');
				  }
			  } // accion == "renovarU"
			  
			  
			} // r[0] == 1 && r[1] == 1
			
		}//(ajax.readyState==4 && ajax.status==200)
		}//function()
		ajax.setRequestHeader("Content-Type", "application/x-www-form-urlencoded; charset=UTF-8");
		ajax.send(parametros);   
		return;
	}//else{alert("No se pudo crear la instancia");} 
}





