// JavaScript Document

function buscaJ(dato){
	var parametros = "";	
	var Dato = dato.split("&");
	var lonD = Dato.length; //alert(lonD);
	for(i=0;i<lonD;i++){
		var par = Dato[i];
		var Par = par.split("=");
		parametros+= "&"+Par[0]+ "=" +encodeURIComponent(Par[1]);
	} //alert(parametros); return;
	if(parametros==""){alert("\nERROR INGESAR ALGÚN DATO.\n"); return; }
	else{var parametros = "funcion=buscaFS" + parametros; }
	ajax = crearInstancia();   
	if(ajax){
		ajax.abort();
		var url = "funciones/buscarFS.php";
		ajax.open("POST",url,true); 
		ajax.onreadystatechange=function(){
		if(ajax.readyState==4 && ajax.status==200){
			var resp = ajax.responseText; //alert(resp);
			var r = resp.split("@@");
			if(r[0]!=""){
				if(document.getElementById('sonDatosF')){document.getElementById('sonDatosF').style.display = "none"; }
				if(document.getElementById('esFallo')){document.getElementById('esFallo').style.display = "block"; }
				if(document.getElementById('sonSumarios')){document.getElementById('sonSumarios').style.display = "block"; }
				if(document.getElementById('elFallo')){document.getElementById('elFallo').innerHTML = r[0]; }
				if(document.getElementById('losSumarios')){document.getElementById('losSumarios').innerHTML = r[1];}
				if(document.getElementById('sonDatosI')){					
					buscaI(dato + "&accion=ver"); // buscarI.js
				}
			}else{
				var f = document.getElementById('fecha').value;
				if(f==""){document.getElementById('fecha').focus(); }
				else{document.getElementById('caratula').focus(); return true; }
			}			
		}//(ajax.readyState==4 && ajax.status==200)
		}//function()
		ajax.setRequestHeader("Content-Type", "application/x-www-form-urlencoded; charset=UTF-8");
		ajax.send(parametros);   
		return;
	}else{alert("No se pudo crear la instancia");}  		
}
/*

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
			var resp = ajax.responseText; //alert(resp);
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
*/