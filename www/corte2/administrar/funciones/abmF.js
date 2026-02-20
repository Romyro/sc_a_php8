// JavaScript Document
function abmF(o){// o = a:alta, m:modificacion
	var parametros = "";
	if(o=="m"){
		parametros+="funcion=modificar";	
		var idF = $('idF').innerHTML;
		var falloensc = $('falloensc').innerHTML; 
		if(idF==""){
			alert("\nERROR FATAL: id_fallo no especificado.\nReiniciar Navegador.\n"); return;
		}else{
			parametros+="&id_fallo=" + encodeURIComponent(idF);
			parametros+="&falloensc=" + encodeURIComponent(falloensc);
		}
	}//(o=="m")
	
	if(o=="a"){parametros+="funcion=alta"; }	
	
	var tribunal = $('tribunal').innerHTML;
	if(tribunal==""){
		alert("\nERROR FATAL: Tribunal no especificado.\nReiniciar Navegador.\n"); return;
	}else{parametros+="&tribunal=" + encodeURIComponent(tribunal);}
	
	var tipo = $('tipo').value;
	if(tipo=="0"){alert("\nERROR: Seleccionar Tipo de Resolución.\n");
		$('tipo').focus(); return;		
	}else{parametros+="&tipo=" + encodeURIComponent(tipo);}
	
	var expediente = $('expediente').value;
	expediente = expediente.trim();
	if(expediente==""){alert("\nERROR: Ingresar Expediente.\n");
		$('expediente').focus(); return;		
	}else{parametros+="&expediente=" + encodeURIComponent(expediente);}
	
	var fecha = $('fecha').value;
	if(fecha==""){alert("\nERROR: Ingresar Fecha.\n");
		$('fecha').focus; return;
	}else{//(fecha=="")
		//validar fecha
		var ff = fecha.split("/");
		if(ff.length!=3){
			alert("\nERROR: Ingresar Fecha con Formato dd/mm/aaaa.\n");
			$('fecha').focus; return;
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
			$('fecha').value = dd+"/"+mm+"/"+aa; 
			var fecha = $('fecha').value;
			if(fe==false){
				mensaje = "\n" + mensaje;
				alert(mensaje);
				$('fecha').focus();
				return;
			}						
		}//(ff.length!=3)	
		parametros+="&fecha=" + encodeURIComponent(fecha);
	}//(fecha=="")
		
	var caratula = $('caratula').value;
	caratula = caratula.trim();
	caratula = caratula.toUpperCase();	
	if(caratula==""){
		alert("\nERROR: Ingresar Carátula.\n");
		$('caratula').focus(); return;
	}else{
		$('caratula').value = caratula;
		parametros+="&actor=" + encodeURIComponent(caratula);
	}
	
	var juez = $('juez').value; juez = juez.trim();
	if(juez==""){
		alert("\nERROR: Ingresar Magistrado/s.\n");
		$('juez').focus(); return;		
	}else{
		juez = juez.toUpperCase();
		$('juez').value = juez;
		parametros+="&juez=" + encodeURIComponent(juez);
	}
	
	var libro = $('libro').value;
	libro = libro.trim();
	$('libro').value = libro;
	parametros+="&libro=" + encodeURIComponent(libro);
	
	var fojas = $('fojas').value;
	fojas = fojas.trim();
	$('fojas').value = fojas;
	parametros+="&fojas=" + encodeURIComponent(fojas);
		
	var www = $('www').value;		
	www = www.trim();
	$('www').value = www;
	parametros+="&www=" + encodeURIComponent(www);		
	//alert(parametros); return;
	$('babmF').disabled = true;
	ajax = crearInstancia();   
	if(ajax){
		ajax.abort();
		var url = "funciones/abmF.php";
		ajax.open("POST",url,true); 
		ajax.onreadystatechange=function(){
		if(ajax.readyState==4 && ajax.status==200){						
			var resp = ajax.responseText; //alert(resp);
			var r = resp.split("@@"); //$esFallo."@@".$sonSumarios;
			$('babmF').disabled = false;
			if(r[0]!=""){
				$('sonDatosF').style.display = "none";	
				$('esFallo').style.display = "block";
				$('sonSumarios').style.display = "block";
				$('menuS').style.display = "block";
				$('losSumarios').style.display = "block";									
				$('elFallo').innerHTML = r[0];
				if(r[1]!=""){$('losSumarios').innerHTML = r[1]; }					
			}		
		}//(ajax.readyState==4 && ajax.status==200)
		}//function()
		ajax.setRequestHeader("Content-Type", "application/x-www-form-urlencoded; charset=UTF-8");
		ajax.send(parametros);   
		return;
	}else{alert("No se pudo crear la instancia");}  		
}


function eliminaF(){
	var mensaje = "Eliminar Fallo y Sumarios?.\n";	
	if(confirm(mensaje)){//alert("si"); 
		var parametros = "funcion=eliminar";		
		var idF = $('idF').innerHTML;				
		if(idF>0){parametros+="&id_fallo=" + encodeURIComponent(idF);		
		}else{alert("\nERROR GRAVE: id_fallo sin valor.\n"); return; }
		var falloensc = $('falloensc').innerHTML;
		if(falloensc>0){parametros+="&falloensc=" + encodeURIComponent(falloensc);		
		}else{
			//alert("\nERROR GRAVE: falloensc sin valor.\n"); return;
		}
		alert(parametros); return;
		ajax = crearInstancia();   
		if(ajax){
			ajax.abort();
			var url = "funciones/abmF.php";
			ajax.open("POST",url,true); 
			ajax.onreadystatechange=function(){
			if(ajax.readyState==4 && ajax.status==200){
				var resp = ajax.responseText; //alert(resp);
				//$corte_f."@@".$corte_s."@@".$sc_f."@@".$sc_s; 
				var r = resp.split("@@");
				var msg = "";
				if(r[0]==0){msg+="\nERROR: Fallo No Eliminado."; }
				//if(r[2]==0){msg+="\nERROR: Fallo No Eliminado de la Base Externa."; }
				if(r[0]>0){msg+="\nFallo Eliminado Exitosamente."; }
				//if(r[2]>0){msg.="\nFallo Eliminado Exitosamente."; }
				msg+="\n";
				alert(msg);
				if(r[0]>0){					
					$('f1').action = "index.php"; 
					$('f1').submit();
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
	var idF = $('idF').innerHTML;
	if(idF>0){
		$('esFallo').style.display = "none";
		$('sonSumarios').style.display = "none";
		$('sonDatosF').style.display = "block";		
		editarF(idF); 		
	}else{alert("\nERROR GRAVE: id_fallo sin valor.\n"); return; }
}

function editarF(idF){	
	var parametros = "funcion=editarF"; 
	/*var tribunal = $('tribunal').innerHTML;
	if(tribunal==""){
		alert("\nERROR FATAL: Tribunal no especificado.\nReiniciar Navegador.\n"); return;
	}else{parametros+="&tribunal=" + encodeURIComponent(tribunal);}	
	*/
	parametros+="&accion=editar";
	parametros+= "&id_fallo="+ idF;
	//alert(parametros); return;
	ajax = crearInstancia();   
	if(ajax){
		ajax.abort();
		var url = "funciones/abmF.php";
		ajax.open("POST",url,true); 
		ajax.onreadystatechange=function(){
		if(ajax.readyState==4 && ajax.status==200){
			var resp = ajax.responseText; //alert(resp); return;
			if(resp!=""){//$id."@@".$ti."@@".$fe."@@".$nu."@@".$ca."@@".$ju."@@".$li."@@".$fo."@@".$ww."@@". $sa."@@".$ip."@@".$falloensc;				
				var babmF = $('babmF');
				babmF.value = "Grabar";
				eval('babmF.onclick= function(){abmF("m")}');
				r=resp.split("@@");
				$('idF').innerHTML = r[0];
				$('tipo').value = r[1];
				$('fecha').value = r[2];
				$('expediente').value = r[3];
				$('caratula').value = r[4];
				$('juez').value = r[5];	
				var libro = r[6].replace(/^[AS]/ig,""); 
				$('libro').value = libro;	
				$('fojas').value = r[7];
				$('ubicacion').value = "L" + r[6] + "-" + r[7];
				$('www').value = r[8];	
				$('falloensc').innerHTML = r[11];
			}//(resp!="")			
		}//(ajax.readyState==4 && ajax.status==200)
		}//function()
		ajax.setRequestHeader("Content-Type", "application/x-www-form-urlencoded; charset=UTF-8");
		ajax.send(parametros);   
		return;
	}else{alert("No se pudo crear la instancia");}  			
}