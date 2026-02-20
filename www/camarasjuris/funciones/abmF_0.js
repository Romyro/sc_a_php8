// JavaScript Document

function abmF(o){// o = a:alta, m:modificacion
	var parametros = "";
	if(o=="m"){
		parametros+="funcion=modificar";	
		var idF = document.getElementById('idF').innerHTML;
		if(idF==""){alert("\nERROR FATAL: id_fallo no especificado.\nReiniciar Navegador.\n");
			return;
		}else{parametros+="&id_fallo=" + encodeURIComponent(idF);}
	}//(o=="m")
	
	if(o=="a"){parametros+="funcion=alta"; }	
	
	var tribunal = document.getElementById('tribunal').innerHTML;
	if(tribunal==""){alert("\nERROR FATAL: Tribunal no especificado.\nReiniciar Navegador.\n");
		return;
	}else{parametros+="&tribunal=" + encodeURIComponent(tribunal);}
	
	var fecha = document.getElementById('fecha').value;
	if(fecha==""){alert("\nERROR: Ingresar Fecha.\n");
		document.getElementById('lanzador').focus;
		return;
	}else{parametros+="&fecha=" + encodeURIComponent(fecha);}
	
	var numero = document.getElementById('numero').value;
	if(numero==""){alert("\nERROR: Ingresar Numero.\n");
		document.getElementById('numero').focus;
		return;
	}else{parametros+="&numero=" + encodeURIComponent(numero);}
		
	var caratula = document.getElementById('caratula').value;
	if(numero==""){alert("\nERROR: Ingresar Carátula.\n");
		document.getElementById('caratula').focus;
		return;
	}else{parametros+="&caratula=" + encodeURIComponent(caratula);}
	
	var juez = document.getElementById('juez').value;
	parametros+="&juez=" + encodeURIComponent(juez);
	
	var ubicacion = document.getElementById('ubicacion').value;
	parametros+="&ubicacion=" + encodeURIComponent(ubicacion);
		
	var www = document.getElementById('www').value;			
	parametros+="&www=" + encodeURIComponent(www);		
	
	document.getElementById('sonDatosF').style.display = "none";	
	//alert(parametros); //return;
	ajax = crearInstancia();   
	if(ajax){
		ajax.abort();
		var url = "funciones/abmF.php";
		ajax.open("POST",url,true); 
		ajax.onreadystatechange=function(){
		if(ajax.readyState==4 && ajax.status==200){						
			var resp = ajax.responseText; //alert(resp);
			if(resp!=""){
				document.getElementById('titulo').style.display = "none";
				document.getElementById('esFallo').style.display = "block";
				document.getElementById('sonSumarios').style.display = "block";
				document.getElementById('menuS').style.display = "block";
				document.getElementById('losSumarios').style.display = "block";
				var r = resp.split("@@");						
				document.getElementById('elFallo').innerHTML = r[0];
				if(r[1]!=""){document.getElementById('losSumarios').innerHTML = r[1]; }
					
			}else{//(resp!="")
				document.getElementById('sonDatosF').style.display = "block";				
				alert("\nERROR al grabar/modificar.\n");
			}//(resp!="")
			
			
		}//(ajax.readyState==4 && ajax.status==200)
		}//function()
		ajax.setRequestHeader("Content-Type", "application/x-www-form-urlencoded; charset=UTF-8");
		ajax.send(parametros);   
		return;
	}else{alert("No se pudo crear la instancia");}  		
}


function eliminaF(){
	var mensaje = "Seguro qué desea eliminar el Fallo indicado?.\n";	
	if(confirm(mensaje)){//alert("si"); 
		var parametros = "funcion=eliminar";		
		var idF = document.getElementById('idF').innerHTML;		
		
		if(idF>0){parametros+="&id_fallo=" + encodeURIComponent(idF);		
		}else{alert("\nERROR GRAVE: id_fallo sin valor.\n"); return; }
		
		ajax = crearInstancia();   
		if(ajax){
			ajax.abort();
			var url = "funciones/abmF.php";
			ajax.open("POST",url,true); 
			ajax.onreadystatechange=function(){
			if(ajax.readyState==4 && ajax.status==200){
				var resp = ajax.responseText; alert(resp);
				var r = resp.split("@@");
				if(r[0]==1){
					alert("\nFALLO ELIMINADO.\n"); 
					menu("a");
				}else{
					alert("\nERROR: EL FALLO NO SE HA ELIMINADO.\n");
				}
			}//(ajax.readyState==4 && ajax.status==200)
			}//function()
			ajax.setRequestHeader("Content-Type", "application/x-www-form-urlencoded; charset=UTF-8");
			ajax.send(parametros);   
			return;
		}else{alert("No se pudo crear la instancia");}  			
		
	}else{alert("\nNOOO!!!!\n"); return; } 
}