// JavaScript Document

function verF(id){
	var parametros = "funcion=verF";
	parametros += "&id_fallo=" + id;
	
	ajax = crearInstancia();   
	if(ajax){
		ajax.abort();
		var url = "funciones/buscarFS.php";
		ajax.open("POST",url,true); 
		ajax.onreadystatechange=function(){
		if(ajax.readyState==4 && ajax.status==200){
			var resp = ajax.responseText; //alert(resp);
			/*document.getElementById('esFallo').innerHTML = resp;
			document.getElementById('sonDatosF').style.display = "none";*/
			
			
		}//(ajax.readyState==4 && ajax.status==200)
		}//function()
		ajax.setRequestHeader("Content-Type", "application/x-www-form-urlencoded; charset=UTF-8");
		ajax.send(parametros);   
		return;
	}else{alert("No se pudo crear la instancia");}  	
	
}

function buscarExpte(e){
	var parametros = "funcion=buscaFS";
	parametros+= "&numero=" + encodeURIComponent(e);
	var tribunal= document.getElementById('tribunal').innerHTML;
	if(tribunal==""){alert("\nERROR GRAVE: no existe tribunal.\n"); return;	}
	else{parametros+= "&tribunal=" + encodeURIComponent(tribunal); }
	
	ajax = crearInstancia();   
	if(ajax){
		ajax.abort();
		var url = "funciones/buscarFS.php";
		ajax.open("POST",url,true); 
		ajax.onreadystatechange=function(){
		if(ajax.readyState==4 && ajax.status==200){
			var resp = ajax.responseText; //alert(resp);
			var r = resp.split("@@");
//			cierraT(); //tesauro.js
//			limpiarS();
			if(r[0]!=""){
				document.getElementById('esFallo').style.display = "block";
				document.getElementById('esFallo').innerHTML = r[0];
				/*document.getElementById('sonSumarios').style.display = "block";
				document.getElementById('sonSumarios').innerHTML = r[1];
				document.getElementById('menuS').style.display = "block";*/
			}
			
		}//(ajax.readyState==4 && ajax.status==200)
		}//function()
		ajax.setRequestHeader("Content-Type", "application/x-www-form-urlencoded; charset=UTF-8");
		ajax.send(parametros);   
		return;
	}else{alert("No se pudo crear la instancia");}  		
	
}

function buscar(n){
	document.getElementById('siguiente').innerHTML = n;
	buscarFS()
}
//Buscar Fallos y Sumarios Asociados
function buscarFS(){
	var parametros = "funcion=armarFS";
	var tribunal= document.getElementById('tribunal').innerHTML;
	if(tribunal==""){alert("\nERROR GRAVE: no existe tribunal.\n"); return;	}
	parametros+= "&tribunal=" + encodeURIComponent(tribunal);		
	var voces = document.getElementById('vocesB').value;
	parametros+= "&voces=" + encodeURIComponent(voces);	
	var caratula = document.getElementById('caratulaB').value;
	parametros+= "&caratula=" + encodeURIComponent(caratula);	
	var next_p = document.getElementById('siguiente').innerHTML;	
	parametros+= "&next_p=" + encodeURIComponent(next_p);		
	var encontrados = document.getElementById('encontrados').innerHTML;	
	parametros+= "&encontrados=" + encodeURIComponent(encontrados);	
	//var sql = document.getElementById('esSql').innerHTML;	
	//if(sql!=""){parametros+= "&sql=" + encodeURIComponent(sql);	}
	
	ajax = crearInstancia();   
	if(ajax){
		ajax.abort();
		var url = "funciones/buscarFS.php";
		ajax.open("POST",url,true); 
		ajax.onreadystatechange=function(){
		if(ajax.readyState==4 && ajax.status==200){
			var resp = ajax.responseText; //alert(resp);
			document.getElementById('esFallo').style.display = "block";
			document.getElementById('encontrados').innerHTML = encontrados;
			document.getElementById('esFallo').innerHTML = resp;
			
		}//(ajax.readyState==4 && ajax.status==200)
		}//function()
		ajax.setRequestHeader("Content-Type", "application/x-www-form-urlencoded; charset=UTF-8");
		ajax.send(parametros);   
		return;
	}else{alert("No se pudo crear la instancia");}  		
	
}

function buscarF(){
	var parametros = "funcion=buscarF";	
	parametros+="&accion=listar";
	var tribunal = document.getElementById('tribunal').innerHTML;
	if(tribunal==""){alert("\nERROR FATAL: Tribunal no especificado.\nReiniciar Navegador.\n");
		return;
	}else{parametros+="&tribunal=" + encodeURIComponent(tribunal);}	
	
	var fecha = document.getElementById('fecha').value;
	if(fecha==""){alert("\nERROR: Ingresar Fecha.\n");
		document.getElementById('lanzador').focus;
		return;
	}else{parametros+="&fecha=" + encodeURIComponent(fecha);}
	
	ajax = crearInstancia();   
	if(ajax){
		ajax.abort();
		var url = "funciones/buscarF.php";
		ajax.open("POST",url,true); 
		ajax.onreadystatechange=function(){
		if(ajax.readyState==4 && ajax.status==200){
			var resp = ajax.responseText; //alert(resp);
			document.getElementById('esFallo').innerHTML = resp;
			document.getElementById('sonDatosF').style.display = "none";
			
			
		}//(ajax.readyState==4 && ajax.status==200)
		}//function()
		ajax.setRequestHeader("Content-Type", "application/x-www-form-urlencoded; charset=UTF-8");
		ajax.send(parametros);   
		return;
	}else{alert("No se pudo crear la instancia");}  	
		
}

function editaF(){
	var idF = document.getElementById('idF').innerHTML;
	if(idF>0){
		document.getElementById('esFallo').style.display = "none";
		document.getElementById('sonSumarios').style.display = "none";
		document.getElementById('sonDatosF').style.display = "block";		
		editarF(idF); 
		
	}
	else{alert("\nERROR GRAVE: id_fallo sin valor.\n"); return; }
}

function editarF(idF){	
	var parametros = "funcion=buscarF";
	var tribunal = document.getElementById('tribunal').innerHTML;
	if(tribunal==""){alert("\nERROR FATAL: Tribunal no especificado.\nReiniciar Navegador.\n");
		return;
	}else{parametros+="&tribunal=" + encodeURIComponent(tribunal);}	
	parametros+="&accion=editar";
	parametros+= "&id_fallo="+ idF;
	ajax = crearInstancia();   
	if(ajax){
		ajax.abort();
		var url = "funciones/buscarF.php";
		ajax.open("POST",url,true); 
		ajax.onreadystatechange=function(){
		if(ajax.readyState==4 && ajax.status==200){
			var resp = ajax.responseText; //alert(resp);
			if(resp!=""){// $id."@@".$tr."@@".$fe."@@".$nu."@@".$ca."@@".$ju."@@".$ub."@@".$ww."@@".$al."@@".$ip;
				
				var babmF = document.getElementById('babmF');
				babmF.value = "Grabar";
				eval('babmF.onclick= function(){abmF("m")}');
				r=resp.split("@@");
				document.getElementById('idF').innerHTML = r[0];
				document.getElementById('fecha').value = r[2];
				document.getElementById('numero').value = r[3];
				document.getElementById('caratula').value = r[4];
				document.getElementById('juez').value = r[5];	
				document.getElementById('ubicacion').value = r[6];	
				document.getElementById('www').value = r[7];
				
		
			}//(resp!="")
			
		}//(ajax.readyState==4 && ajax.status==200)
		}//function()
		ajax.setRequestHeader("Content-Type", "application/x-www-form-urlencoded; charset=UTF-8");
		ajax.send(parametros);   
		return;
	}else{alert("No se pudo crear la instancia");}  		
	
}