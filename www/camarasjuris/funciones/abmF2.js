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
	
	var numero = document.getElementById('numero').value;
	numero = numero.trim();
	if(numero==""){alert("\nERROR: Ingresar Numero.\n");
		document.getElementById('numero').focus();
		return;
	}else{parametros+="&numero=" + encodeURIComponent(numero);}
	
	var fecha = document.getElementById('fecha').value;
	if(fecha==""){alert("\nERROR: Ingresar Fecha.\n");
		document.getElementById('fecha').focus;
		return;
	}else{//(fecha=="")
		//validar fecha
		var ff = fecha.split("/");
		if(ff.length!=3){
			alert("\nERROR: Ingresar Fecha con Formato dd/mm/aaaa.\n");
			document.getElementById('fecha').focus;
			return;
		}else{//(ff.length!=3)
			var hoy = new Date();
			var fe = true;
			var mensaje = "";
			var dd = ff[0]; dd = dd.replace(/^0/ig,""); //alert(dd); //return;
			var mm = ff[1]; mm = mm.replace(/^0/ig,""); 
			var aa = ff[2];
			// 1- validar día
			//dd = parseInt(dd);
			if(dd>0 && dd < 32){
				if(dd.length == 1){dd = '0' + String(dd);}
				else{dd = String(dd); };
				
			}else{
				mensaje+= "El DÍA debe ser menor a 31 y mayor a 0.\n";
				fe = false;				
			}
			//alert(dd); 
			
			if(mm >0 && mm<13){
				if(mm.length==1){mm ="0" + String(mm); }
				else{mm = String(mm); }				
			}else{
				mensaje+= "El MES debe ser menor a 12 y mayor a 0.\n";
				fe = false;		
			}			
			//alert(mm);
			var aa_hoy = hoy.getFullYear(); 
			if(aa>1980 && aa < aa_hoy + 1){
				aa = aa.toString();				
			}else{
				mensaje+= "El AÑO debe ser menor a " + aa_hoy + " y mayor a 1980.\n";
				fe = false;		
			}
			//alert(aa);
			document.getElementById('fecha').value = dd+"/"+mm+"/"+aa; 
			var fecha = document.getElementById('fecha').value;
			if(fe==false){
				mensaje = "\n" + mensaje;
				alert(mensaje);
				document.getElementById('fecha').focus();
				return;
			}			
			
		}//(ff.length!=3)	
		parametros+="&fecha=" + encodeURIComponent(fecha);
	}//(fecha=="")
		
	var caratula = document.getElementById('caratula').value;
	caratula = caratula.trim();
	caratula = caratula.toUpperCase();	
	if(caratula==""){
		alert("\nERROR: Ingresar Carátula.\n");
		document.getElementById('caratula').focus();
		return;
	}else{
		document.getElementById('caratula').value = caratula;
		parametros+="&caratula=" + encodeURIComponent(caratula);
	}
	
	var juez = document.getElementById('juez').value;
	juez = juez.trim();
	if(juez!=""){
		juez = juez.toUpperCase();
		document.getElementById('juez').value = juez;
	}
	parametros+="&juez=" + encodeURIComponent(juez);
	
	var ubicacion = document.getElementById('ubicacion').value;
	ubicacion = ubicacion.trim();
	ubicacion = ubicacion.toUpperCase();
	document.getElementById('ubicacion').value = ubicacion;
	parametros+="&ubicacion=" + encodeURIComponent(ubicacion);
		
	var www = document.getElementById('www').value;		
	www = www.trim();
	document.getElementById('www').value = www;
	parametros+="&www=" + encodeURIComponent(www);		
	//return;
	//alert(parametros); return;
	
	ajax = crearInstancia();   
	if(ajax){
		ajax.abort();
		var url = "funciones/abmF2.php";
		ajax.open("POST",url,true); 
		ajax.onreadystatechange=function(){
		if(ajax.readyState==4 && ajax.status==200){						
			var resp = ajax.responseText; //alert(resp);
			var r = resp.split("@@");	
			
			if(r[0]!=""){
				document.getElementById('sonDatosF').style.display = "none";	
				document.getElementById('titulo').style.display = "none";
				document.getElementById('esFallo').style.display = "block";
				document.getElementById('sonSumarios').style.display = "block";
				document.getElementById('menuS').style.display = "block";
				document.getElementById('losSumarios').style.display = "block";									
				document.getElementById('elFallo').innerHTML = r[0];
				if(r[1]!=""){document.getElementById('losSumarios').innerHTML = r[1]; }					
			}else{//(resp!="")
				//document.getElementById('sonDatosF').style.display = "block";				
				//alert("\nERROR al grabar/modificar.\n");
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
			var url = "funciones/abmF2.php";
			ajax.open("POST",url,true); 
			ajax.onreadystatechange=function(){
			if(ajax.readyState==4 && ajax.status==200){
				var resp = ajax.responseText; //alert(resp);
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