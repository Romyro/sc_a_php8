// JavaScript Document
 
function actualizaF(){		
	var accionF = document.getElementById('accionF').value;
	var id_fallo = document.getElementById('id_fallo').value;
	if(accionF=="eliminar"){
		var parametros = "funcion=actualizaF";
		parametros+= "&id_fallo=" + encodeURIComponent(id_fallo);
		parametros+= "&accionF=" + encodeURIComponent(accionF);
	}else{
		var circ = document.getElementById('circ').value;
		var breve = document.getElementById('breve').value;
		var fecha = document.getElementById('fecha').value;
		var numero = document.getElementById('numero').value;
		var caratula = document.getElementById('caratula').value;
		var magistrados = document.getElementById('magistrados').value;
		var sTipo = document.getElementById('sTipo').value;
		var origen = document.getElementById('origen').value;
		var observaF = document.getElementById('observaF').value;
		
		var parametros = "funcion=actualizaF";
		parametros+= "&id_fallo=" + encodeURIComponent(id_fallo);
		parametros+= "&accionF=" + encodeURIComponent(accionF);
		parametros+= "&circunscripcion=" + encodeURIComponent(circ);
		parametros+= "&instancia=" + encodeURIComponent(breve);
		parametros+= "&fecha=" + encodeURIComponent(fecha);
		parametros+= "&expediente=" + encodeURIComponent(numero);
		parametros+= "&caratula=" + encodeURIComponent(caratula);
		parametros+= "&magistrados=" + encodeURIComponent(magistrados);
		parametros+= "&tipo=" + encodeURIComponent(sTipo);
		parametros+= "&origen=" + encodeURIComponent(origen);
		parametros+= "&observaciones=" + encodeURIComponent(observaF);
	}
	
	ajax = crearInstancia();	
	if(ajax){
		ajax.abort();
		var url = "funciones/fallo.php";	
		//alert(parametros);	
		ajax.onreadystatechange=eActulizaF;	
		ajax.open("POST",url,true);		
		ajax.setRequestHeader("Content-Type", "application/x-www-form-urlencoded; charset=UTF-8");
		ajax.send(parametros);		
	}else{alert("No se pudo crear la instancia");}
}

function eActulizaF(){
	if(ajax.readyState==1){
		//ajax.setRequestHeader("Content-Type", "application/x-www-form-urlencoded; charset=UTF-8");
	}
	
	if(ajax.readyState==4){
		if(ajax.status==200){
			var resp = ajax.responseText; //alert(resp);
			var re = resp.replace(/\n/g, "");
			var re = re.replace(/\r/g, "");
			re = re.split("@@");
			var afectados = re[0]; afectados = parseInt(afectados);
			var id_fallo = re[1];
			var accionF = document.getElementById('accionF').value;
			var msg = "";
			
			if(accionF=="cargar"){
				switch(afectados){
					case 0: 
						msg = "\nEl Fallo no se ha grabado.\n"; 
						alert(msg);
						break;
					break;
					case 1: 
						msg = "\nFallo grabado correctamente.\n";
						alert(msg);
						document.getElementById('id_fallo').value = id_fallo;
						document.getElementById('f1').action = "datosFS.php";
						document.getElementById('f1').submit();
					break;
					default:
						msg = "\nERROR: El fallo no se ha grabado.\n";
						alert(msg);
					break;
				}				
			}//(accionF=="cargar")
			
			if(accionF=="modificar"){//(accionF=="modificar")
				switch(afectados){
					case 0: 
						msg = "\nEl Fallo no se ha modificado.\n"; 
						alert(msg);
						break;
					break;
					case 1: 
						msg = "\nFallo modificado correctamente.\n";
						alert(msg);
						document.getElementById('f1').action = "datosFS.php";
						document.getElementById('f1').submit();
					break;
					default:
						msg = "\nERROR: El fallo no se ha modificado.\n";
						alert(msg);
					break;
				}				
			}//(accionF=="modificar")
			
			if(accionF=="eliminar"){
				switch(afectados){
					case 0: 
						msg = "\nEl Fallo no se ha eliminado.\n"; 
						alert(msg);
						break;
					break;
					case 1: 
						msg = "\nFallo eliminado correctamente.\n";
						alert(msg);
						//document.getElementById('accionF').value = "buscar";
						document.getElementById('id_fallo').value = "";						
						buscaF();
					break;
					default:
						msg = "\nERROR: El fallo no se ha eliminado.\n";
						alert(msg);
					break;
				}				
				
			}//(accionF=="eliminar")
			
		}//(ajax.status==200)
	}//(ajax.readyState==4)
}

function buscaF(){	
	var parametros = "funcion=buscaF";
	
	var circ = document.getElementById('circ').value;
	parametros+= "&circunscripcion=" + encodeURIComponent(circ);
	
	var instancia = document.getElementById('breve').value;
	parametros+= "&instancia=" + encodeURIComponent(instancia);
	
	var accionF = document.getElementById('accionF').value;
	parametros+= "&accionF=" + encodeURIComponent(accionF);
	
	var accionS = document.getElementById('accionS').value;
	if(accionS!=""){parametros+="&accionS=" + encodeURIComponent(accionS);}
	
	var id_fallo = document.getElementById('id_fallo').value;
	if(id_fallo!=""){
		parametros+= "&id_fallo=" + encodeURIComponent(id_fallo);
	}
	
	if(document.getElementById('numero')){
		var numero = document.getElementById('numero').value;
		if(numero!=""){
			parametros+= "&expediente=" + encodeURIComponent(numero);
		}
	}//(document.getElementById('numero'))
	
	ajax = crearInstancia();	
	if(ajax){
		ajax.abort();
		var url = "funciones/fallo.php";	
		//alert(parametros);	
		ajax.onreadystatechange=eBuscaF;	
		ajax.open("POST",url,true);	
		ajax.setRequestHeader("Content-Type", "application/x-www-form-urlencoded; charset=UTF-8");
		ajax.send(parametros);		
	}else{alert("No se pudo crear la instancia");}
}

function eBuscaF(){
	if(ajax.readyState==1){
		//ajax.setRequestHeader("Content-Type", "application/x-www-form-urlencoded; charset=UTF-8");
	}
	
	if(ajax.readyState==4){
		if(ajax.status==200){
			var resp = ajax.responseText; //alert(resp);
			resp = resp.replace(/\n/g, "");
			var accionF = document.getElementById('accionF').value;
			var accionS = document.getElementById('accionS').value;
			var id_fallo = document.getElementById('id_fallo').value;
			//var re = resp.split("@@");
			if(resp==""){alert("Sin Coincidencias");}
			
			if(accionF=="buscar"){
				re = resp.split("@@");				
				document.getElementById('esFallo').innerHTML = re[0];				
				var relacionados = re[1];
				if(accionS=="buscar"){
					setTimeout('buscaS(id_fallo)',500); //sumario.js
					if(relacionados!="" ){						
					}else{//(relacionados!="")
						if(document.getElementById('cantS')){
							document.getElementById('cantS').innerHTML = "Sumarios: 0 ";
						}															
					}//(relacionados!="")
				}//(accionS=="buscar")
			}//(accionF=="buscar")
			
			if(accionF=="eliminar"){document.getElementById('sonFallos').innerHTML = resp;}
			
			if(accionF=="modificar"){
				if(id_fallo==""){
					document.getElementById('sonFallos').innerHTML = resp;
					
				}else{//if(id_fallo=="")
					if(id_fallo!=""){
						//$fec."@@".$exp."@@".$car."@@".$mag."@@".$tip."@@".$ori."@@".$obs
						var re = resp.split("@@");
						document.getElementById('fecha').value = re[0];
						document.getElementById('numero').value = re[1];
						document.getElementById('caratula').value = re[2];
						document.getElementById('magistrados').value = re[3];
						document.getElementById('sTipo').value = re[4];
						document.getElementById('origen').value = re[5];
						document.getElementById('observaF').value = re[6];						
					}//(id_fallo!="")
				}//(accionF=="modificar")				
			}			
		}
	}
}

function desRelacionaSF(id_fallo,sumario){
	var parametros = "funcion=desrelacionaFS";
	parametros+= "&id_fallo=" + encodeURIComponent(id_fallo);
	parametros+= "&sumario=" + encodeURIComponent(sumario);
	
	ajax = crearInstancia();	
	if(ajax){
		ajax.abort();
		var url = "funciones/fallo.php";	
		//alert(parametros);	
		ajax.onreadystatechange=eRelacionaSF;	
		ajax.open("POST",url,true);		
		ajax.setRequestHeader("Content-Type", "application/x-www-form-urlencoded; charset=UTF-8");
		ajax.send(parametros);		
	}else{alert("No se pudo crear la instancia");}
}


function relacionaSF(id_fallo,sumario){
	var parametros = "funcion=relacionaFs";
	parametros+= "&id_fallo=" + encodeURIComponent(id_fallo);
	parametros+= "&sumario=" + encodeURIComponent(sumario);
	
	ajax = crearInstancia();	
	if(ajax){
		ajax.abort();
		var url = "funciones/fallo.php";	
		//alert(parametros);	
		ajax.onreadystatechange=eRelacionaSF;	
		ajax.open("POST",url,true);		
		ajax.setRequestHeader("Content-Type", "application/x-www-form-urlencoded; charset=UTF-8");
		ajax.send(parametros);		
	}else{alert("No se pudo crear la instancia");}
}

function eRelacionaSF(){
	if(ajax.readyState==1){
		//ajax.setRequestHeader("Content-Type", "application/x-www-form-urlencoded; charset=UTF-8");
	}
	
	if(ajax.readyState==4){
		if(ajax.status==200){
			var resp = ajax.responseText; //alert(resp);
			resp = resp.replace(/\n/g, "");
			relaciona = resp;
		}
	}
}

function borraF(fallo){
	document.getElementById('accionF').value = "eliminar";
	document.getElementById('id_fallo').value = fallo;
	var mensaje = "Seguro qué desea eliminar el Fallo indicado.\n";
	mensaje+= "y los sumarios que se encuentren asociados?.\n";
	if(confirm(mensaje)){
		actualizaF();
	}else{alert("NOOO...");}	
}