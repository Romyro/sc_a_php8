// JavaScript Document

function abmI(o,idI){// o = a:alta, m:modificacion si o=m, entonces tiene que venir el idI 
	var parametros = "";
	/*
	if(o=="m"){
		parametros+="funcion=modificar";	
		var idF = document.getElementById('idF').innerHTML;
		if(idF==""){alert("\nERROR FATAL: id_fallo no especificado.\nReiniciar Navegador.\n"); return;			
		}else{parametros+="&id_fallo=" + encodeURIComponent(idF);}
	}//(o=="m")
	*/
	if(o=="a"){parametros+="funcion=alta"; }	
	if(o=="m"){
		parametros+="funcion=modifica";
		if(idI<1){
			alert("\nERROR GRAVE: idI no especificado.\n"); 
			return;
		}else{parametros+= "&id_indemniza=" + encodeURIComponent(idI); }
	}
		
	
	var tribunal = document.getElementById('tribunal').innerHTML;
	if(tribunal==""){alert("\nERROR FATAL: Tribunal no especificado.\nReiniciar Navegador.\n"); return;
	}else{parametros+="&tribunal=" + encodeURIComponent(tribunal);}
	
	var idF = document.getElementById('idF').innerHTML;
	parametros+="&id_fallo=" + encodeURIComponent(idF);
	var edad = document.getElementById('edad').value;
	parametros+="&edad=" + encodeURIComponent(edad);
	var sexo = document.getElementById('sexo').value;
	parametros+="&sexo=" + encodeURIComponent(sexo);
	var capacitacion = document.getElementById('capacitacion').value;
	parametros+="&capacitacion=" + encodeURIComponent(capacitacion);
	var ocupacion = document.getElementById('ocupacion').value;
	parametros+="&ocupacion=" + encodeURIComponent(ocupacion);
	var e_civil = document.getElementById('estadocivil').value;	
	parametros+="&e_civil=" + encodeURIComponent(e_civil);
	var hijos = document.getElementById('hijos').value;
	parametros+="&hijos=" + encodeURIComponent(hijos);
	var monto = document.getElementById('monto').value;
	parametros+="&monto=" + encodeURIComponent(monto);
	var porcentaje = document.getElementById('porcentaje').value;
	parametros+="&porcentaje=" + encodeURIComponent(porcentaje);	
	var lesion = document.getElementById('tipolesion').value;	
	parametros+="&lesion=" + encodeURIComponent(lesion);
	var secuelas = document.getElementById('secuelas').value;
	parametros+="&secuela=" + encodeURIComponent(secuelas);
	var lugar = document.getElementById('lugar').value;
	parametros+="&lugar=" + encodeURIComponent(lugar);
	var especifico = document.getElementById('especifico').value;
	parametros+="&especifico=" + encodeURIComponent(especifico);
	var observaciones = document.getElementById('observaciones').value; observaciones = observaciones.trim();
	parametros+="&observaciones=" + encodeURIComponent(observaciones);
	//alert(parametros);

	ajax = crearInstancia();   
	if(ajax){
		ajax.abort();
		var url = "funciones/abmI.php";
		ajax.open("POST",url,true); 
		ajax.onreadystatechange=function(){
		if(ajax.readyState==4 && ajax.status==200){
			var resp = ajax.responseText; //alert(resp); // return;
			if(resp=="" || resp=="0"){alert("\nERROR al grabar.\n"); }
			else{
				limpiarI(); //indemniza.php
				document.getElementById('sonDatosI').style.display = "none";
				document.getElementById('esRespuestaI').style.display = "block";
				document.getElementById('esRespuestaI').innerHTML = resp;
			}			
				
		}//(ajax.readyState==4 && ajax.status==200)
		}//function()
		ajax.setRequestHeader("Content-Type", "application/x-www-form-urlencoded; charset=UTF-8");
		ajax.send(parametros);   
		return;
	}//else{alert("No se pudo crear la instancia");}  		
		
	
}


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
		dato+= "&tribunal=" + tribunal; alert(tribunal); alert(dato);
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

/*function editarI(idI){	
	var parametros = "funcion=buscarI";
	var tribunal = document.getElementById('tribunal').innerHTML;
	if(tribunal==""){alert("\nERROR FATAL: Tribunal no especificado.\nReiniciar Navegador.\n");
		return;
	}else{parametros+="&tribunal=" + encodeURIComponent(tribunal);}	
	parametros+="&accion=editar";
	parametros+= "&id_indemniza="+ idF;
	/*ajax = crearInstancia();   
	if(ajax){
		ajax.abort();
		var url = "funciones/buscarF.php";
		ajax.open("POST",url,true); 
		ajax.onreadystatechange=function(){
		if(ajax.readyState==4 && ajax.status==200){
			var resp = ajax.responseText; //alert(resp);
			if(resp!=""){// $id."@@".$tr."@@".$fe."@@".$nu."@@".$ca."@@".$ju."@@".$ub."@@".$ww."@@".$al."@@".$ip;
				
				var babmF = document.getElementById('babmF');
				babmF.value = "Modificar";
				eval('babmF.onclick= function(){abmF("m")}');
				r=resp.split("@@");
				document.getElementById('idF').innerHTML = r[0];
				document.getElementById('fecha').value = r[2];
				document.getElementById('numero').value = r[3];
				document.getElementById('numero').disabled = "true";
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
	
}*/