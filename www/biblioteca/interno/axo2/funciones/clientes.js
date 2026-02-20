// JavaScript Document
/*
function buscarUs(idUs,ape,nom,dni,accion){//buscar Usuario
	if($('buscando')){$('buscando').style.display = "block"; }
	if($('esRespuesta')){ $('esRespuesta').innerHTML = ""; }
	var parametros = "funcion=buscarUs";
	parametros+= "&id_usuario=" + encodeURIComponent(idUs); 	
	parametros+= "&apellido=" + encodeURIComponent(ape); 
	parametros+= "&nombre=" + encodeURIComponent(nom); 
	parametros+= "&dni=" + encodeURIComponent(dni); 
	parametros+= "&accion=" + encodeURIComponent(accion); 
	abortarAjax();
	ajax = crearInstancia();   
	if(ajax){
		ajax.abort();
		var url = "funciones/clientes.php";
		ajax.open("POST",url,true); 
		ajax.onreadystatechange=function(){
		if(ajax.readyState==4 && ajax.status==200){
			$('buscando').style.display = "none";
			var resp = ajax.responseText; //alert(resp); // return;
			var r = resp.replace(/\n/ig,"");	
			if(r==""){r = "Sin Coincidencias"; }
			else{r=resp; }
			$('esRespuesta').innerHTML = r; //return;
			if(accion=="paraPrestar"){
			}//(accion=="listarUs")
			//var r = resp.split("@@");			
		}//(ajax.readyState==4 && ajax.status==200)
		}//function()
		ajax.setRequestHeader("Content-Type", "application/x-www-form-urlencoded; charset=UTF-8");
		ajax.send(parametros);   
		return;
	}//else{alert("No se pudo crear la instancia");}  	
}
*/

/*
function abm(o){
	//Leer y Validar datos	
	var tipo = document.getElementById('tipodoc').value;
	var dni = document.getElementById('dni').value;
	if(dni==""){
		alert("\nERROR: Ingresar documento.\n");
		document.getElementById('dni').focus();
		return;
	}
	
	var apellido = document.getElementById('apellido').value;
	if(apellido==""){
		alert("\nERROR: Ingresar Apellido.\n");
		document.getElementById('apellido').focus();
		return;
	}else{
		apellido = apellido.trim(); 
		apellido = apellido.toUpperCase();
		document.getElementById('apellido').value = apellido;
	}
	
	var nombre = document.getElementById('nombre').value;
	if(nombre==""){
		alert("\nERROR: Ingresar Nombre.\n");
		document.getElementById('nombre').focus();
		return;
	}else{
		nombre = nombre.trim(); nombre = nombre.toUpperCase();
		document.getElementById('nombre').value = nombre;
	}
	
	var cargo = document.getElementById('cargo').value;	
	if(cargo==""){
		alert("\nERROR: Ingresar Cargo.\n");
		document.getElementById('cargo').focus();
		return;
	}else{
		cargo = cargo.trim(); cargo = cargo.toUpperCase();
		document.getElementById('cargo').value = cargo;
	}
	
	var categoria = document.getElementById('categoria').value;	
	
	var dom_lab = document.getElementById('dom_lab').value;
	if(dom_lab==""){
		alert("\nERROR: Ingresar Domicilio Laboral.\n");
		document.getElementById('dom_lab').focus();
		return;
	}else{
		dom_lab = dom_lab.trim(); dom_lab = dom_lab.toUpperCase();
		document.getElementById('dom_lab').value = dom_lab;
	}
	
	var tel_lab = document.getElementById('tel_lab').value;
	if(tel_lab==""){
		alert("\nERROR: Ingresar Telefono Laboral.\n");
		document.getElementById('tel_lab').focus();
		return;
	}else{
		tel_lab = tel_lab.trim(); 
		document.getElementById('tel_lab').value = tel_lab;
	}
	
	var mail_lab = document.getElementById('mail_lab').value; 
	
	var dom_part = document.getElementById('dom_part').value;
	if(dom_part==""){
		//alert("\nERROR: Ingresar Domicilio Particular.\n");
		//document.getElementById('dom_part').focus();
		//return;
	}else{
		dom_part = dom_part.trim(); dom_part = dom_part.toUpperCase();
		document.getElementById('dom_part').value = dom_part;
	}
	var telf_part = document.getElementById('telf_part').value;
	var telm_part = document.getElementById('telm_part').value;
	var mail_part = document.getElementById('mail_part').value;
	mail_part = mail_part.trim();
	if(mail_part!=""){
		mail_part = mail_part.toLowerCase();
		document.getElementById('mail_part').value = mail_part;
	}
	var observaciones = document.getElementById('observaciones').value;	
	
	if(mail_lab=="" && mail_part==""){
		alert("\nERROR: Ingresar, al menos, \nuna Dirección de Correo.\n");
		document.getElementById('mail_lab').focus();
		return;
	}	
	
	var id = document.getElementById('idC').innerHTML;	
		
	var parametros = "funcion=" + encodeURIComponent(o);
	if(id!="" && o=="modifica"){parametros+= "&id=" + encodeURIComponent(id); }
	parametros+= "&tipo=" + encodeURIComponent(tipo);
	parametros+= "&dni=" + encodeURIComponent(dni);
	parametros+= "&apellido=" + encodeURIComponent(apellido);
	parametros+= "&nombre=" + encodeURIComponent(nombre);
	parametros+= "&cargo=" + encodeURIComponent(cargo);
	parametros+= "&categoria=" + encodeURIComponent(categoria);
	parametros+= "&dom_lab=" + encodeURIComponent(dom_lab);
	parametros+= "&tel_lab=" + encodeURIComponent(tel_lab);
	parametros+= "&mail_lab=" + encodeURIComponent(mail_lab);
	parametros+= "&dom_part=" + encodeURIComponent(dom_part);
	parametros+= "&telf_part=" + encodeURIComponent(telf_part);
	parametros+= "&telm_part=" + encodeURIComponent(telm_part);
	parametros+= "&mail_part=" + encodeURIComponent(mail_part);	
	parametros+= "&observaciones=" + encodeURIComponent(observaciones);
	//alert(parametros);				
	ajax = crearInstancia();   
	if(ajax){
		ajax.abort();
		var url = "funciones/altas.php";
		ajax.open("POST",url,true); 
		ajax.onreadystatechange=function(){
		if(ajax.readyState==4 && ajax.status==200){
			var resp = ajax.responseText; //alert(resp);
			if(resp>0){
				document.getElementById('accion').innerHTML = "buscaTodo";			
				document.getElementById('sonDatos').style.display = "none";
				document.getElementById('esListado').style.display = "none";
				limpiaDatos();
				buscaTodo(resp);
			}else{
				if(resp==0){alert("\nERROR: Registro NO grabado.\n"); }
			}
		}//(ajax.readyState==4 && ajax.status==200)
		}//function()
		ajax.setRequestHeader("Content-Type", "application/x-www-form-urlencoded; charset=UTF-8");
		ajax.send(parametros);   
		return;
	}else{alert("No se pudo crear la instancia");}  	
}

function buscaDni(dni){
	document.getElementById('sonDatosC').innerHTML = "";
	abortarAjax();//ajax.js
	var parametros = "funcion=buscaDni";
	parametros+= "&dni=" + encodeURIComponent(dni);					
		ajax = crearInstancia();   
		if(ajax){
			ajax.abort();
			var url = "funciones/clientes.php";
			ajax.open("POST",url,true); 
			ajax.onreadystatechange=function(){
			  if(ajax.readyState==4 && ajax.status==200){
				var resp = ajax.responseText; 
				resp = resp.replace(/^\s+|\s+$/ig,""); // Reemplazar blancos al inicio y final
				if(resp==""){
					document.getElementById('busqueda').innerHTML= "sinCoincidencias"
					resp="NO EXISTEN COINCIDENCIAS"; 	
				}else{
						document.getElementById('busqueda').innerHTML = "conCoincidencias";
						document.getElementById('busqueda').focus();
				}
				document.getElementById('esListado').style.display = "block";
				document.getElementById('esListado').innerHTML = resp;				
			  }//(ajax.readyState==4 && ajax.status==200)
			}//function()
			ajax.setRequestHeader("Content-Type", "application/x-www-form-urlencoded; charset=UTF-8");
			ajax.send(parametros);   
		    return;
		}else{alert("No se pudo crear la instancia");}      
}

function botABM(){ //Crear botones para altas, bajas, modificaciones y limpiar 
	var boton=document.createElement('input');
	boton.type = "button";
	boton.value = "ABM";
	boton.className = 'button';
	boton.id = "bABM";
	document.getElementById('botonera').appendChild(boton);
	
	var botLimpia=document.createElement('input');
	botLimpia.type = "button";
	botLimpia.value = "Limpiar";
	botLimpia.onclick = limpiaDatos; //index.php
	botLimpia.className = 'button';	
	document.getElementById('botonera').appendChild(botLimpia);
	return;	
}


function buscaTodo(id){
	abortarAjax();//ajax.js
	var parametros = "funcion=buscaTodo";
	parametros+= "&id=" + encodeURIComponent(id);					
		ajax = crearInstancia();   
		if(ajax){
			ajax.abort();
			var url = "funciones/clientes.php";
			ajax.open("POST",url,true); 
			ajax.onreadystatechange=function(){
			  if(ajax.readyState==4 && ajax.status==200){
				var resp = ajax.responseText; //alert(resp); return;
				if(resp==""){resp="ERROR"; document.getElementById('busqueda').innerHTML = "sinCoincidencias"; }
				else{document.getElementById('busqueda').innerHTML = "conCoincidencias"; }
				document.getElementById('sonDatosC').innerHTML = resp;				
			  }//(ajax.readyState==4 && ajax.status==200)
			}//function()
			ajax.setRequestHeader("Content-Type", "application/x-www-form-urlencoded; charset=UTF-8");
			ajax.send(parametros);   
		    return;
		}else{alert("No se pudo crear la instancia");}      
}

function elimina(id){alert("\nEn Desarrollo.\n"); return; }

function edita(id){
	limpiaDatos();
	inicio();
	displayCampos("b");
	selecciona("modifica");
	document.getElementById('esCantidad').innerHTML = "";
	document.getElementById('esCantidad').style.display = "none";
	document.getElementById('accion').innerHTML = "edita";
	document.getElementById('idC').innerHTML = id;
	abortarAjax();//ajax.js
	var parametros = "funcion=edita";
	parametros+= "&id=" + encodeURIComponent(id);					
		ajax = crearInstancia();   
		if(ajax){
			ajax.abort();
			var url = "funciones/clientes.php";
			ajax.open("POST",url,true); 
			ajax.onreadystatechange=function(){
			  if(ajax.readyState==4 && ajax.status==200){
				var resp = ajax.responseText; //alert(resp); return;
				var re = resp.split("@@");		
				document.getElementById('sonDatos').style.display = "block";
				document.getElementById('apellido').value = re[1];
				document.getElementById('nombre').value = re[2];
				document.getElementById('tipodoc').value = re[3];
				document.getElementById('dni').value = re[4];
				document.getElementById('cargo').value = re[5];				
				document.getElementById('dom_lab').value = re[6];
				document.getElementById('tel_lab').value = re[7];
				document.getElementById('mail_lab').value = re[8];
				document.getElementById('dom_part').value = re[9];
				document.getElementById('telf_part').value = re[10];
				document.getElementById('telm_part').value = re[11];
				document.getElementById('mail_part').value = re[12];
				document.getElementById('observaciones').value = re[13];				
				if(resp==""){resp="ERROR"; }
			  }//(ajax.readyState==4 && ajax.status==200)
			}//function()
			ajax.setRequestHeader("Content-Type", "application/x-www-form-urlencoded; charset=UTF-8");
			ajax.send(parametros);   
		    return;
		}else{alert("No se pudo crear la instancia");}  	
}
*/