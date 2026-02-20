// JavaScript Document
function menu(o){	//o: j=jurisprudencia; i=indeminzaciones
	//limpiarTodo();
	limpiar("f");
	limpiar("s");
	limpiar("i");
	ocultarTodo();
	var botonF = document.getElementById('babmF');	
	if(o=="j"){//Cargar - Alta
		document.getElementById('titulo').innerHTML = "JURISPRUDENCIA";
		document.getElementById('sonDatosF').style.display = "block";			
		botonF.value = "Grabar";
		eval('botonF.onclick= function(){abmF("a")}');
		document.getElementById('numero').focus();
	}//(o=="a")
	if(o=="i"){		
		document.getElementById('titulo').innerHTML = "INDEMNIZACIONES";
		document.getElementById('sonIndemniza').style.display = "block";		
		document.getElementById('sonDatosI').style.display = "block";		
		document.getElementById('numeroI').focus();
	}
	
}
function buscarExpte(e){
	var parametros = "funcion=buscaFS";
	parametros+= "&numero=" + encodeURIComponent(e);
	var tribunal= document.getElementById('tribunal').innerHTML;
	if(tribunal==""){alert("\nERROR GRAVE: no existe tribunal.\n"); return;	}
	else{parametros+= "&tribunal=" + encodeURIComponent(tribunal); }
	var fecha = document.getElementById('fecha').value;
	parametros+= "&fecha=" + encodeURIComponent(fecha); 
	ajax = crearInstancia();   
	if(ajax){
		ajax.abort();
		var url = "funciones/buscarFS.php";
		ajax.open("POST",url,true); 
		ajax.onreadystatechange=function(){
		if(ajax.readyState==4 && ajax.status==200){
			var resp = ajax.responseText; //alert(resp); return;
			var r = resp.split("@@");
			if(r[0]!=""){
				document.getElementById('sonDatosF').style.display = "none";
				document.getElementById('esFallo').style.display = "block";
				document.getElementById('sonSumarios').style.display = "block";
				document.getElementById('elFallo').innerHTML = r[0];
				document.getElementById('losSumarios').innerHTML = r[1];
			}else{
				var f = document.getElementById('fecha').value;
				if(f==""){document.getElementById('fecha').focus(); }
				else{
					document.getElementById('caratula').focus();
					return true; 
				}
			}
			
		}//(ajax.readyState==4 && ajax.status==200)
		}//function()
		ajax.setRequestHeader("Content-Type", "application/x-www-form-urlencoded; charset=UTF-8");
		ajax.send(parametros);   
		return;
	}else{alert("No se pudo crear la instancia");}  		
	
}


function buscarExpteI(e){
	var parametros = "funcion=buscaI";
	parametros+= "&numero=" + encodeURIComponent(e);
	var tribunal= document.getElementById('tribunal').innerHTML;
	if(tribunal==""){alert("\nERROR GRAVE: no existe tribunal.\n"); return;	}
	else{parametros+= "&tribunal=" + encodeURIComponent(tribunal); }
	var fecha = document.getElementById('fechaI').value;
	parametros+= "&fecha=" + encodeURIComponent(fecha); 
	ajax = crearInstancia();   
	if(ajax){
		ajax.abort();
		var url = "funciones/buscarI.php";
		ajax.open("POST",url,true); 
		ajax.onreadystatechange=function(){
		if(ajax.readyState==4 && ajax.status==200){
			var resp = ajax.responseText; //alert(resp); return;			
			var r = resp.split("@@");
			if(r[0]!=""){				
				document.getElementById('laIndemniza').style.display = "block";
				document.getElementById('sonDatosI').style.display = "none";
				document.getElementById('esIndemnizaF').innerHTML = r[0];
				
			}
			
			if(r[0]=="" && r[1]!=""){
				document.getElementById('fechaI').value = r[2];
				document.getElementById('numeroI').value = r[3];
				document.getElementById('caratulaI').value = r[4];
				document.getElementById('wwwI').value = r[5];
				document.getElementById('casoI').focus();
			}//(r[0]=="" && r[1]!="")
			
		}//(ajax.readyState==4 && ajax.status==200)
		}//function()
		ajax.setRequestHeader("Content-Type", "application/x-www-form-urlencoded; charset=UTF-8");
		ajax.send(parametros);   
		return;
	}else{alert("No se pudo crear la instancia");}  		
	
}