// JavaScript Document
//function abmI(o,idH){// o = a:alta, m:modificacion si o=m, entonces tiene que venir el idH
function abmI(o){
	var parametros = "";
	if(o=="a"){parametros+="funcion=alta"; 	}	
	if(o=="modifica"){parametros+="funcion=modifica";}
	//id_fallo
	var idf = document.getElementById('idF').innerHTML;
	if(idf==""){{alert("\nERROR FATAL: id_fallo no especificado.\nReiniciar Navegador.\n"); return;
	}else{parametros+="&id_fallo=" + encodeURIComponent(idf);}
	//tribunal	
	var tribunal = document.getElementById('tribunal').innerHTML;
	if(tribunal==""){alert("\nERROR FATAL: Tribunal no especificado.\nReiniciar Navegador.\n"); return;
	}else{parametros+="&tribunal=" + encodeURIComponent(tribunal);}
	//¿existen los hechos?
	var he = document.getElementById('elHecho').innerHTML; he = he.trim();
	
	if(he!=""){
		var hechos = document.getElementById('hechos').value; 
		hechos = hechos.trim();
		if(hechos!=""){
			var uno = hechos.charAt(0);
			uno = uno.toUpperCase();
			hechos = hechos.replace(hechos.charAt(0),uno);
			document.getElementById('hechos').value = hechos;		
			parametros+= "&hechos=" + encodeURIComponent(hechos);			
		}else{
			alert("\nERROR: Ingresar Hechos.\n");
			document.getElementById('hechos').focus();
			return;
		}
	}
	
	
	
	
	/*
	var caracter = document.getElementById('caracter').value;
	if(caracter=="Seleccionar"){
		alert("\nERROR: Seleccionar Caracter.\n");
		document.getElementById('caracter').focus();
		return;
	}
	parametros+="&caracter=" + encodeURIComponent(caracter);
	
	var reclamante = document.getElementById('reclamante').value; 
	reclamante = reclamante.trim();	
	if(reclamante!=""){		
		var uno = reclamante.charAt(0);
		uno = uno.toUpperCase();
		reclamante = reclamante.replace(reclamante.charAt(0),uno);
		document.getElementById('reclamante').value = reclamante;		
		parametros+="&reclamante=" + encodeURIComponent(reclamante);
	}else{
		//if(he=="" && hechos==""){
			alert("\nERROR: Ingresar Reclamante.\n");
			document.getElementById('reclamante').focus();
			return;
		//}
	}//(reclamante!="")
	
	
	
	var edad = document.getElementById('edad').value;
	parametros+="&edad=" + encodeURIComponent(edad);
	
	var sexo = document.getElementById('sexo').value;
	if(sexo=="Seleccionar"){sexo="";}
	parametros+="&sexo=" + encodeURIComponent(sexo);
	
	var capacitacion = document.getElementById('capacitacion').value;
	if(capacitacion=="Seleccionar"){capacitacion="";}
	parametros+="&capacitacion=" + encodeURIComponent(capacitacion);
	
	var ocupacion = document.getElementById('ocupacion').value; ocupacion = ocupacion.trim();
	if(ocupacion!=""){
		var uno = ocupacion.charAt(0);
		uno = uno.toUpperCase();
		ocupacion = ocupacion.replace(ocupacion.charAt(0),uno);
		document.getElementById('ocupacion').value = ocupacion;		
	}
	parametros+="&ocupacion=" + encodeURIComponent(ocupacion);
		
	var e_civil = document.getElementById('estadocivil').value;	
	if(e_civil=="Seleccionar"){e_civil="";}
	parametros+="&e_civil=" + encodeURIComponent(e_civil);
	
	var lesion = document.getElementById('tipolesion').value;	
	if(lesion=="Seleccionar"){lesion="";}
	parametros+="&lesion=" + encodeURIComponent(lesion);
		
	var lugar = leerLosLugares();
	parametros+="&lugar=" + encodeURIComponent(lugar);
	var rubroL = leerLosRubrosL();
	parametros+="&rubroL=" + encodeURIComponent(rubroL);
				
	var observaciones = document.getElementById('observaciones').value; observaciones = observaciones.trim();
	if(observaciones!=""){
		var uno = observaciones.charAt(0);
		uno = uno.toUpperCase();
		observaciones = observaciones.replace(observaciones.charAt(0),uno);
		document.getElementById('observaciones').value = observaciones;		
	}
	parametros+="&observaciones=" + encodeURIComponent(observaciones);
	*/
	alert(parametros); return;
	
	/*if(o=="m"){
		parametros+="funcion=modificaH";
		if(idH<1){
			alert("\nERROR GRAVE: idH no especificado.\n"); 
			return;
		}else{
			parametros+= "&id_indemniza=" + encodeURIComponent(idH); 
			
		}
	}		*/
	
		//alert(parametros); return;

	ajax = crearInstancia();   
	if(ajax){
		ajax.abort();
		var url = "funciones/abmI.php";
		ajax.open("POST",url,true); 
		ajax.onreadystatechange=function(){
		if(ajax.readyState==4 && ajax.status==200){
			var resp = ajax.responseText; // alert(resp);  return;
			if(resp==""){alert("\nERROR al grabar.\n"); }
			else{//($esH."@@".$esR)
				var r = resp.split("@@");
				if(r[0]!=""){
					document.getElementById('elHecho').style.display = "block";
					document.getElementById('elHecho').innerHTML = r[0]; 
					document.getElementById('hechos').value = "";
					document.getElementById('dHecI').style.display = "none";
					//document.getElementById('botoneraI').style.display = "none";
				}
				if(r[1]!=""){
					document.getElementById('losReclamantes').style.display = "block";
					document.getElementById('losReclamantes').innerHTML = r[1]; 
					limpiarI();
					document.getElementById('sonLesiones').style.display = "none";
					document.getElementById('botoneraI').style.display = "none";
				}
			}			
				
		}//(ajax.readyState==4 && ajax.status==200)
		}//function()
		ajax.setRequestHeader("Content-Type", "application/x-www-form-urlencoded; charset=UTF-8");
		ajax.send(parametros);   
		return;
	}//else{alert("No se pudo crear la instancia");}  			
}


/*
function eliminaI(idI){
	var parametros = "funcion=eliminar";	
	//alert("idI: "+ idI);
var mensaje = "Seguro qué desea eliminar la Indemnización indicada?.\n";	
	if(idI<1){alert("\nERROR GRAVE: idI no especificado.\n"); return; }
	var idF = ""; 
	idF = document.getElementById('idF').innerHTML; //alert("idF= " + idF);
	if(idF==""){alert("\nERROR GRAVE: idF no especificado.\n"); return; }
	else{parametros+= "&id_fallo=" + idF; }
	
	if(confirm(mensaje)){
		//alert("si"); //return;
			//var parametros = "funcion=eliminar";			
		parametros+="&id_indemniza=" + encodeURIComponent(idI);						
		ajax = crearInstancia();   
		if(ajax){
			ajax.abort();
			var url = "funciones/abmI.php";
			ajax.open("POST",url,true); 
			ajax.onreadystatechange=function(){
			if(ajax.readyState==4 && ajax.status==200){
				var resp = ajax.responseText; //alert(resp);
				var r = resp.split("@@");
				if(r[0]==1){
					alert("\nELIMINACION EXITOSA.\n"); 
					document.getElementById('esRespuestaI').innerHTML = r[1];
					if(r[1]==""){
						
					}
				}else{
					alert("\nERROR: LA INDEMNIZACION NO SE HA ELIMINADO.\n");
				}
			}//(ajax.readyState==4 && ajax.status==200)
			}//function()
			ajax.setRequestHeader("Content-Type", "application/x-www-form-urlencoded; charset=UTF-8");
			ajax.send(parametros);   
			return;
		}else{alert("No se pudo crear la instancia");}  					
	}else{alert("\nNOOO!!!!\n"); return; }
}

function editaI(idI){
	if(idI>0){
		var dato = "";
		//dato = "funcion=buscarI";
		var tribunal = document.getElementById('tribunal').innerHTML;
		if(tribunal==""){alert("\nERROR FATAL: Tribunal no especificado.\nReiniciar Navegador.\n"); return; }
		dato+= "&tribunal=" + tribunal; //alert(tribunal); alert(dato);
		dato+= "&id_indemniza="+ idI;
		dato+= "&accion=editar";
	 	if(dato!=""){
			var b_abm = document.getElementById('b_abm');
			b_abm.value = "Modificar";
			eval('b_abm.onclick= function(){abmI("m","'+idI+'")}');
			buscaI(dato);
		}
	}
	else{alert("\nERROR GRAVE: id_indemniza sin valor.\n"); return; }
}

// Eliminar Hechos
function eliminarHechos(idH){
	var reclam = document.getElementById('losReclamantes').innerHTML;
	if(reclam!=""){
		var mensaje = "\nERROR: No se puede eliminar el hecho.\n";
		mensaje+= "Se encuentra asociado a uno o más reclamantes.\n"
		alert(mensaje);
		return;
	}
	
	mensaje = "\nEliminará el Hecho Indicado.\n";
	if(confirm(mensaje)){
		var parametros = "funcion=eliminaH";		
		if(idH>0){
			parametros+="&id_indemniza=" + encodeURIComponent(idH);		
			var idF = document.getElementById('idF').innerHTML;		
			if(idF>0){parametros+="&id_fallo=" + encodeURIComponent(idF);		
			}else{alert("\nERROR GRAVE: id_fallo sin valor.\n"); return; }
		}else{alert("\nERROR GRAVE: id_reclamante sin valor.\n"); return; }
		
		//alert(parametros); return;
		ajax = crearInstancia();   
		if(ajax){
			ajax.abort();
			var url = "funciones/abmI.php";
			ajax.open("POST",url,true); 
			ajax.onreadystatechange=function(){
			if(ajax.readyState==4 && ajax.status==200){
				var resp = ajax.responseText; //alert(resp); 
				var r = resp.split("@@");
				if(r[0]==1){
					var nodo = document.getElementById('elHecho');
					borraHijos(nodo);
					alert("\nHECHO ELIMINADO.\n"); 					
					document.getElementById('b_agregarI').focus();
					document.getElementById('losReclamantes').innerHTML = r[1];
				}else{alert("\nERROR: EL HECHO NO SE HA ELIMINADO.\n"); }
			}//(ajax.readyState==4 && ajax.status==200)
			}//function()
			ajax.setRequestHeader("Content-Type", "application/x-www-form-urlencoded; charset=UTF-8");
			ajax.send(parametros);   
			return;
		}else{alert("No se pudo crear la instancia");}  	
		
		
	}else{alert("\nNOOO!!!!\n"); return; } 	
}


// Eliminar Recurrente
function eliminaRe(idR){//alert(idR);
	var mensaje = "Eliminará el Reclamante Indicado.\n";	
	if(confirm(mensaje)){//alert("si"); 
		var parametros = "funcion=eliminaR";		
		if(idR>0){
			parametros+="&id_reclamante=" + encodeURIComponent(idR);		
			var idF = document.getElementById('idF').innerHTML;		
			if(idF>0){parametros+="&id_fallo=" + encodeURIComponent(idF);		
			}else{alert("\nERROR GRAVE: id_fallo sin valor.\n"); return; }
		}else{alert("\nERROR GRAVE: id_reclamante sin valor.\n"); return; }
		//alert(parametros); return;
		ajax = crearInstancia();   
		if(ajax){
			ajax.abort();
			var url = "funciones/abmI.php";
			ajax.open("POST",url,true); 
			ajax.onreadystatechange=function(){
			if(ajax.readyState==4 && ajax.status==200){
				var resp = ajax.responseText; //alert(resp); 
				var r = resp.split("@@");
				if(r[0]==1){
					alert("\nRECLAMANTE ELIMINADO.\n"); 
					document.getElementById('losReclamantes').innerHTML = r[1]
				}else{
					alert("\nERROR: EL RECLAMANTE NO SE HA ELIMINADO.\n");
				}
			}//(ajax.readyState==4 && ajax.status==200)
			}//function()
			ajax.setRequestHeader("Content-Type", "application/x-www-form-urlencoded; charset=UTF-8");
			ajax.send(parametros);   
			return;
		}else{alert("No se pudo crear la instancia");}  				
	}else{alert("\nNOOO!!!!\n"); return; } 	
}

// Editar Hechos
function editarHechos(idH){	
	var parametros = "funcion=buscarH";
	var tribunal = document.getElementById('tribunal').innerHTML;
	if(tribunal==""){alert("\nERROR FATAL: Tribunal no especificado.\nReiniciar Navegador.\n");
		return;
	}else{parametros+="&tribunal=" + encodeURIComponent(tribunal);}	
	parametros+="&accion=editar";
	parametros+= "&id_indemniza="+ idH; alert(parametros);
	ajax = crearInstancia();   
	if(ajax){
		ajax.abort();
		var url = "funciones/buscarH.php";
		ajax.open("POST",url,true); 
		ajax.onreadystatechange=function(){
		if(ajax.readyState==4 && ajax.status==200){
			var resp = ajax.responseText; //alert(resp);
			if(resp!=""){
				document.getElementById('hechos').value = resp;	
				document.getElementById('elHecho').style.display = "none";
				document.getElementById('losReclamantes').style.display = "none";
				document.getElementById('botoneraI').style.display = "block";
				document.getElementById('sonHechosI').style.display = "block";
				var boton = document.getElementById('b_abm');
				boton.value = "Modificar";
				eval('boton.onclick= function(){abmI("m",'+idH+')}')//abmI(o,idH)
			}//(resp!="")			
		}//(ajax.readyState==4 && ajax.status==200)
		}//function()
		ajax.setRequestHeader("Content-Type", "application/x-www-form-urlencoded; charset=UTF-8");
		ajax.send(parametros);   
		return;
	}else{alert("No se pudo crear la instancia");}  			
	
}
*/