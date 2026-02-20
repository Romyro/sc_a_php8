// JavaScript Document

function cargarH(){
	document.getElementById('sonHechosI').style.display = "block";
	document.getElementById('botoneraI').style.display = "block";
	document.getElementById('lanzadorI').focus();
	var boton = document.getElementById('b_abm');
	eval('boton.onclick= function(){abmH("a")}');	
}

function abmH(o,idH){//o = a:alta, m:modificacion; idH=id_indemniza tabla indemniza. Si o="m"; entonces sii idH > 0
	var parametros = "";
	if(o=="a"){parametros+="funcion=alta"; }
	if(o=="m"){parametros+="funcion=modifica"; }
	var idf = document.getElementById('idF').innerHTML;
	//id_fallo
	if(idf==""){alert("\nERROR FATAL: id_fallo no especificado.\nReiniciar Navegador.\n"); return;
	}else{parametros+="&id_fallo=" + encodeURIComponent(idf);}
	//tribunal	
	var tribunal = document.getElementById('tribunal').innerHTML;
	if(tribunal==""){alert("\nERROR FATAL: Tribunal no especificado.\nReiniciar Navegador.\n"); return;
	}else{parametros+="&tribunal=" + encodeURIComponent(tribunal);}
	
	var fecha = document.getElementById('fechaI').value; 
	if(fecha==""){
		alert("\nERROR: Ingresar Fecha del Hecho.\n");
		document.getElementById('lanzadorI').focus();
		return;
	}else{parametros+= "&fecha=" + encodeURIComponent(fecha); }
	
	var hechos = document.getElementById('hechos').value; hechos = hechos.trim();
	if(hechos==""){
		alert("\nERROR: Ingresar Hechos.\n");
		document.getElementById('hechos').focus();
		return;
	}else{
		var uno = hechos.charAt(0);
		uno = uno.toUpperCase();
		hechos = hechos.replace(hechos.charAt(0),uno);
		document.getElementById('hechos').value = hechos;		
		parametros+= "&hechos=" + encodeURIComponent(hechos);			
	}	//alert(parametros);
	
	if(o=="m"){
		if(idH>0){parametros+= "&id_indemniza=" + encodeURIComponent(idH); }
		else{
			alert("\nERROR GRAVE: id_indemniza no especificado.\n");
			return;
		}
	}
	ajax = crearInstancia();   
	if(ajax){
		ajax.abort();
		var url = "funciones/abmH.php";
		ajax.open("POST",url,true); 
		ajax.onreadystatechange=function(){
		if(ajax.readyState==4 && ajax.status==200){
			var resp = ajax.responseText; // alert(resp); // return;
			if(resp==""){alert("\nERROR: Los Hechos NO se han grabado.\n"); }
			else{
				document.getElementById('hechos').value = "";
				document.getElementById('fechaI').value = "";
				document.getElementById('sonHechosI').style.display = "none";
				document.getElementById('botoneraI').style.display = "none";
				document.getElementById('elHecho').style.display = "block";
				document.getElementById('elHecho').innerHTML = resp;
				var boton = document.getElementById('b_agregarI');
				boton.value = "Agregar Reclamantes";
				eval('boton.onclick= function(){abmR("a")}');	
			}				
		}//(ajax.readyState==4 && ajax.status==200)
		}//function()
		ajax.setRequestHeader("Content-Type", "application/x-www-form-urlencoded; charset=UTF-8");
		ajax.send(parametros);   
		return;
	}//else{alert("No se pudo crear la instancia");}  		
	
}

// Editar Hechos
function editarHechos(idH){	//alert(idH);
	var parametros = "funcion=buscarH";
	var idf = document.getElementById('idF').innerHTML;
		if(idf==""){alert("\nERROR FATAL: id_fallo no especificado.\nReiniciar Navegador.\n"); return;
	}else{parametros+="&id_fallo=" + encodeURIComponent(idf);}
	//tribunal	
	var tribunal = document.getElementById('tribunal').innerHTML;
	if(tribunal==""){alert("\nERROR FATAL: Tribunal no especificado.\nReiniciar Navegador.\n"); return;
	}else{parametros+="&tribunal=" + encodeURIComponent(tribunal);}
	parametros+="&accion=editar";
	parametros+= "&id_indemniza="+ idH;	
	//alert(parametros);
	ajax = crearInstancia();   
	if(ajax){
		ajax.abort();
		var url = "funciones/buscarH.php";
		ajax.open("POST",url,true); 
		ajax.onreadystatechange=function(){
		if(ajax.readyState==4 && ajax.status==200){
			var resp = ajax.responseText; //alert(resp); //return;
			//$he."@@".$fe;					
			if(resp!=""){
				var r = resp.split("@@");
				document.getElementById('hechos').value = r[0];	
				document.getElementById('fechaI').value = r[1];
				document.getElementById('elHecho').style.display = "none";
				document.getElementById('losReclamantes').style.display = "none";
				document.getElementById('botoneraI').style.display = "block";
				document.getElementById('sonHechosI').style.display = "block";
				var boton = document.getElementById('b_abm');
				boton.value = "Modificar Hechos";
				eval('boton.onclick= function(){abmH("m",' + idH + ')}');
			}//(resp!="")			
		}//(ajax.readyState==4 && ajax.status==200)
		}//function()
		ajax.setRequestHeader("Content-Type", "application/x-www-form-urlencoded; charset=UTF-8");
		ajax.send(parametros);   
		return;
	}else{alert("No se pudo crear la instancia");}  		
}

function eliminarHechos(idH){
	var mensaje = "\nDesea Eliminar los Hechos Indicados?.\n";	
	if(confirm(mensaje)){//alert("si"); 
		var parametros = "funcion=elimina";		
		if(idH>0){parametros+="&id_indemniza=" + encodeURIComponent(idH); 
		}else{alert("\nERROR FATAL: id_indemniza no especificado.\nReiniciar Navegador.\n"); return; }
		//id_fallo
		var idf = document.getElementById('idF').innerHTML;
		if(idf==""){alert("\nERROR FATAL: id_fallo no especificado.\nReiniciar Navegador.\n"); return;
		}else{parametros+="&id_fallo=" + encodeURIComponent(idf);}
		//tribunal	
		var tribunal = document.getElementById('tribunal').innerHTML;
		if(tribunal==""){alert("\nERROR FATAL: Tribunal no especificado.\nReiniciar Navegador.\n"); return;
		}else{parametros+="&tribunal=" + encodeURIComponent(tribunal);}		
		ajax = crearInstancia();   
		if(ajax){
			ajax.abort();
			var url = "funciones/abmH.php";
			ajax.open("POST",url,true); 
			ajax.onreadystatechange=function(){
			if(ajax.readyState==4 && ajax.status==200){
				var resp = ajax.responseText; //alert(resp);
				//var r = resp.split("@@");
				if(resp=="1"){
					alert("\HECHOS ELIMINADOS.\n"); 
					elHecho = document.getElementById('elHecho');
					borraHijos(elHecho);	
					elHecho.style.display = "none";
					document.getElementById('losReclamantes').style.display = "none";
					var boton = document.getElementById('b_agregarI');
					boton.value = "Agregar Hechos";
					eval('boton.onclick= function(){cargarH()}');
				}else{
					alert("\nERROR: LOS HECHOS NO SE HAN ELIMINADO.\n");
				}
			}//(ajax.readyState==4 && ajax.status==200)
			}//function()
			ajax.setRequestHeader("Content-Type", "application/x-www-form-urlencoded; charset=UTF-8");
			ajax.send(parametros);   
			return;
		}else{alert("No se pudo crear la instancia");}  			
		
	}else{alert("\nNOOO!!!!\n"); return; } 
}

//function abmI(o,id){// o = a:alta, m:modificacion si o=mH, entonces tiene que venir el id idH
/*function abmI(o,id){ //alert(o); alert(id);
	var parametros = "";
	var idf = document.getElementById('idF').innerHTML;
	//id_fallo
	if(idf==""){alert("\nERROR FATAL: id_fallo no especificado.\nReiniciar Navegador.\n"); return;
	}else{parametros+="id_fallo=" + encodeURIComponent(idf);}
	//tribunal	
	var tribunal = document.getElementById('tribunal').innerHTML;
	if(tribunal==""){alert("\nERROR FATAL: Tribunal no especificado.\nReiniciar Navegador.\n"); return;
	}else{parametros+="&tribunal=" + encodeURIComponent(tribunal);}
	//funcion
	
	if(o=="mH"){
		parametros+="&funcion=modificaH"; 
		if(id && id>0){parametros+="&id_indemniza=" + id; }
			
	}
	if(o=="a"){parametros+="&funcion=alta"; }//o==a
	//¿existen los hechos?
		var elHe = document.getElementById('elHecho').innerHTML; elHe = elHe.trim();
		if(elHe=="" || o=="mH"){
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
	
	//alert(parametros);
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
					document.getElementById('botoneraI').style.display = "none";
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
*/