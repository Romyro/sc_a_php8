// JavaScript Document
function modificarF(idF,falloencc){
	var parametros = "";
	if(idF==0 || idF=="" || idF<0){
		var msg = "\nERROR idF = id_fallo Desconocido";
		//msg+="\nEL FALLO NO SE MODIFICO.\n";
		alert(msg); return;
	}
	if(falloencc>0){
		var msg = "\nEL FALLO NO SE MODIFICARÁ.\n";
		msg+= "EXISTE EN LA BASE DE DATOS EXTERNA.\n";
		alert(msg); return;
	}
	
	if(idF>0 && (falloencc==0 || falloencc=="")){
		parametros+="funcion=modificarF";	
		parametros+="&id_fallo=" + encodeURIComponent(idF);
		parametros+="&falloencc=" + encodeURIComponent(falloencc);
	}else{
		alert("\nERROR en funcion modificarF.\n"); return;
	}//(idF>0 && (falloencc==0 || falloencc==""))
	
	var tribunal = $('tribunal').innerHTML;
	if(tribunal==""){
		alert("\nERROR FATAL: Tribunal no especificado.\nReiniciar Navegador.\n"); return;
	}else{parametros+="&tribunal=" + encodeURIComponent(tribunal);}
	
	
	var expediente = $('expediente').value;
	expediente = expediente.trim();
	if(expediente==""){alert("\nERROR: Ingresar Expediente.\n");
		$('expediente').focus(); return;		
	}else{parametros+="&expediente=" + encodeURIComponent(expediente);}
	
	var fecha = $('fecha').value;
	if(fecha==""){alert("\nERROR: Ingresar Fecha.\n");
		$('fecha').focus; return;
	}else{parametros+="&fecha=" + encodeURIComponent(fecha); }//(fecha=="")
		
	var caratula = $('caratula').value;
	caratula = caratula.trim();
	caratula = caratula.toUpperCase();	
	if(caratula==""){
		alert("\nERROR: Ingresar Carátula.\n");
		$('caratula').focus(); return;
	}else{
		$('caratula').value = caratula;
		parametros+="&caratula=" + encodeURIComponent(caratula);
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
			
	var ubicacion = $('ubicacion').value; ubicacion = ubicacion.trim();
	$('ubicacion').value = ubicacion;
	parametros+="&ubicacion=" + encodeURIComponent(ubicacion);		
	
	var www = $('www').value; www = www.trim();
	$('www').value = www;
	parametros+="&www=" + encodeURIComponent(www);		
	//alert(parametros); return;
	
	//$('babmF').disabled = true;
	ajax = crearInstancia();   
	if(ajax){
		ajax.abort();
		var url = "funciones/abmF.php";
		ajax.open("POST",url,true); 
		ajax.onreadystatechange=function(){
		if(ajax.readyState==4 && ajax.status==200){			
			//$esFallo			
			var resp = ajax.responseText; //alert(resp); //return;
			//var r = resp.split("@@"); 
			borraHijos($('esFallo'));
			$('esFallo').innerHTML = resp; 			
			limpiarFS('sonDatosF');//index.php
			$('tribunal').innerHTML = "";
			//$('babmF').disabled = false;
			//if(r[0]!=""){
				//$('sonDatosF').style.display = "none";	
				//$('esFallo').style.display = "block";
				//$('sonSumarios').style.display = "block";
				//$('menuS').style.display = "block";
				//$('losSumarios').style.display = "block";									
				//$('elFallo').innerHTML = r[0];
				//if(r[1]!=""){$('losSumarios').innerHTML = r[1]; }					
			//}		
		}//(ajax.readyState==4 && ajax.status==200)
		}//function()
		ajax.setRequestHeader("Content-Type", "application/x-www-form-urlencoded; charset=UTF-8");
		ajax.send(parametros);   
		return;
	}else{alert("No se pudo crear la instancia");}  		
}
/*``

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
*/
function editarF(idF){		
	//limpiarF(); //index.php
	limpiarFS('sonDatosF');
	$('tribunal').innerHTML = "";
	var parametros = "funcion=editarF"; 
	/*var tribunal = $('tribunal').innerHTML;
	if(tribunal==""){
		alert("\nERROR FATAL: Tribunal no especificado.\nReiniciar Navegador.\n"); return;
	}else{parametros+="&tribunal=" + encodeURIComponent(tribunal);}	
	*/
	parametros+="&accion=editarF";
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
			if(resp!=""){
				//$id_fallo."@@".$fecha."@@".$numero."@@".$caratula."@@";
				//$juez."@@".$ubicacion."@@".$www."@@".$tribunal."@@".$ip."@@".$falloencc;
				r=resp.split("@@");
				
				if(r[9]!=0 && r[9]!=""){
					$('esFS').innerHTML = '<p>FALLO SUBIDO A BASE EXTERNA NO SE PUEDE MODIFICAR</p>';
				}else{
					var idF = r[0];					
					$('idF').innerHTML = idF;
					$('fecha').value = r[1];
					$('expediente').value = r[2];
					$('caratula').value = r[3];
					$('juez').value = r[4];	
					$('ubicacion').value = r[5];
					$('www').value = r[6];	
					$('tribunal').innerHTML = r[7];
					var ip = r[8];
					var falloencc = r[9];
					
					var babmF = $('babmF');
					babmF.value = "Grabar Modificacion";
					eval('babmF.onclick= function(){modificarF(idF,falloencc)}');
				}
				
			}//(resp!="")			
		}//(ajax.readyState==4 && ajax.status==200)
		}//function()
		ajax.setRequestHeader("Content-Type", "application/x-www-form-urlencoded; charset=UTF-8");
		ajax.send(parametros);   
		return;
	}else{alert("No se pudo crear la instancia");}  			
}