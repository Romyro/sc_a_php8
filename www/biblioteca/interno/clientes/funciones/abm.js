// JavaScript Document
function abm(o){
	//Leer y Validar datos	
	var tipo = $('tipodoc').value.trim();
	var dni = $('dni').value.trim();
	var apellido = $('apellido').value.trim().toUpperCase();
	var nombre = $('nombre').value.trim().toUpperCase();
	var cargo = $('cargo').value.trim().toUpperCase();	
	var categoria = $('categoria').value;	
	var dom_lab = $('dom_lab').value.trim().toUpperCase();
	var tel_lab = $('tel_lab').value.trim();
	var mail_lab = $('mail_lab').value.trim(); 
	var dom_part = $('dom_part').value.trim().toUpperCase();	
	var telf_part = $('telf_part').value.trim();
	var telm_part = $('telm_part').value.trim();
	var mail_part = $('mail_part').value.trim();
	var observaciones = $('observaciones').value.trim();	
	var msg = "\n";
	var todo = true;
	
	if(dni==""){
		msg+= "Ingresar Documento.\n";
		todo = false;
	}

	if(apellido==""){
		msg+="Ingresar Apellido.\n"; 
		todo = false;	
	}else{$('apellido').value = apellido; }


	if(nombre==""){
		msg+= "Ingresar Nombre.\n"; 
		todo = false;		
	}else{$('nombre').value = nombre; }
	
	if(categoria=="0"){msg+= "Seleccionar Categoría.\n"; todo = false; }
		
				
	if(categoria!="R"){//R=otros
		if(cargo==""){
			msg+= "Ingresar Cargo.\n"; 
			todo = false;		
		}else{$('cargo').value = cargo; }
	}
	
	if(categoria!="J" && categoria!="R"){//R=otros
		if(dom_lab==""){msg+= "Ingresar Domicilio Laboral.\n"; todo=false; }		
		if(tel_lab==""){msg+= "Ingresar Telefono Laboral.\n"; todo=false; }	
		if(mail_lab==""){msg+= "Ingresar Email Laboral.\n"; todo=false; }	
	}//(categoria!="J")
	
	if(categoria=="J" || categoria=="R"){//R=otros
		if(dom_part==""){msg+="Ingresar Domicilio Particular.\n"; todo=false; }
		if(telf_part=="" && telm_part==""){msg+= "Ingresar algún Teléfono Particular.\n"; todo=false; }		
	}//(categoria=="J")
	
	if(todo==false){
		alert(msg); 
		return;
	}
	
	$('dom_lab').value = dom_lab;
	$('tel_lab').value = tel_lab;	
	$('dom_part').value = dom_part;
	$('telf_part').value = telf_part;
	$('telm_part').value = telm_part;
	$('mail_part').value = dom_lab;
	
	var id = $('idC').innerHTML;	
		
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
				$('accion').innerHTML = "buscaTodo";			
				$('sonDatos').style.display = "none";
				$('esListado').style.display = "none";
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
	$('sonDatosC').innerHTML = "";
	abortarAjax();//ajax.js
	var parametros = "funcion=buscaDni";
	parametros+= "&dni=" + encodeURIComponent(dni);					
		ajax = crearInstancia();   
		if(ajax){
			ajax.abort();
			var url = "funciones/buscar.php";
			ajax.open("POST",url,true); 
			ajax.onreadystatechange=function(){
			  if(ajax.readyState==4 && ajax.status==200){
				var resp = ajax.responseText; 
				resp = resp.replace(/^\s+|\s+$/ig,""); // Reemplazar blancos al inicio y final
				if(resp==""){
					$('busqueda').innerHTML= "sinCoincidencias"
					resp="NO EXISTEN COINCIDENCIAS"; 	
				}else{
						$('busqueda').innerHTML = "conCoincidencias";
						$('busqueda').focus();
				}
				$('esListado').style.display = "block";
				$('esListado').innerHTML = resp;				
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
	$('botonera').appendChild(boton);
	
	var botLimpia=document.createElement('input');
	botLimpia.type = "button";
	botLimpia.value = "Limpiar";
	botLimpia.onclick = limpiaDatos; //index.php
	botLimpia.className = 'button';	
	$('botonera').appendChild(botLimpia);
	return;	
}


function buscaTodo(id){
	abortarAjax();//ajax.js
	var parametros = "funcion=buscaTodo";
	parametros+= "&id=" + encodeURIComponent(id);					
		ajax = crearInstancia();   
		if(ajax){
			ajax.abort();
			var url = "funciones/buscar.php";
			ajax.open("POST",url,true); 
			ajax.onreadystatechange=function(){
			  if(ajax.readyState==4 && ajax.status==200){
				var resp = ajax.responseText; //alert(resp); return;
				if(resp==""){resp="ERROR"; $('busqueda').innerHTML = "sinCoincidencias"; }
				else{$('busqueda').innerHTML = "conCoincidencias"; }
				$('sonDatosC').innerHTML = resp;				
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
	$('esCantidad').innerHTML = "";
	$('esCantidad').style.display = "none";
	$('accion').innerHTML = "edita";
	$('idC').innerHTML = id;
	abortarAjax();//ajax.js
	var parametros = "funcion=edita";
	parametros+= "&id=" + encodeURIComponent(id);					
		ajax = crearInstancia();   
		if(ajax){
			ajax.abort();
			var url = "funciones/buscar.php";
			ajax.open("POST",url,true); 
			ajax.onreadystatechange=function(){
			  if(ajax.readyState==4 && ajax.status==200){
				var resp = ajax.responseText; //alert(resp); return;
				resp = resp.trim();
				var re = resp.split("@@");		
				$('sonDatos').style.display = "block";
				$('apellido').value = re[1];
				$('nombre').value = re[2];
				$('tipodoc').value = re[3];
				$('dni').value = re[4];
				$('cargo').value = re[5];				
				$('dom_lab').value = re[6];
				$('tel_lab').value = re[7];
				$('mail_lab').value = re[8];
				$('dom_part').value = re[9];
				$('telf_part').value = re[10];
				$('telm_part').value = re[11];
				$('mail_part').value = re[12];
				$('observaciones').value = re[13];			
				$('categoria').value = re[14];
				if(resp==""){resp="ERROR"; }
			  }//(ajax.readyState==4 && ajax.status==200)
			}//function()
			ajax.setRequestHeader("Content-Type", "application/x-www-form-urlencoded; charset=UTF-8");
			ajax.send(parametros);   
		    return;
		}else{alert("No se pudo crear la instancia");}  	
}