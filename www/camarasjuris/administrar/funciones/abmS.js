// JavaScript Document
function subirFS(idF,idS){
	var parametros = "funcion=subirFS"
	if(idF!="" && idS!="" && idF>0 && idS>0){
		parametros+= "&id_fallo=" +idF + "&id_sumario=" + idS;	
	}else{
		var msg = "\nERROR funcion subirFS.";
		msg+= "\nidF= " + idF;
		msg+= "\nidS= " + idS;
		alert(msg); return;
	}
	alert(parametros); //return;
	ajax = crearInstancia();   
	if(ajax){
		ajax.abort();
		var url = "funciones/subir.php";
		ajax.open("POST",url,true); 
		ajax.onreadystatechange=function(){
		if(ajax.readyState==4 && ajax.status==200){
			$('esGif').style.display = "none";
			var resp = ajax.responseText; //alert(resp); return;
//$canF."@@".$can2."@@".$m1."@@".$m2."@@".$fallo."@@".$canS."@@".$a."@@".$a2."@@".$a3."@@".sum;
	//$canF=0; //cantidad de registros después de leer cam_fallos
	//$can2=0; //el fallo existe en cc_fallos; valores: 0 / 1
	//$m1=0; //alta del fallo en cc_fallos; valores: 0 / 1
	//$m2=0; //actualiza cam_fallos.falloencc; valores: 0 / 1
	//$fallo=0; //número de fallo en cc_fallos.fallo
	//$canS=0; //cantidad de registros después de leer cam_sumarios
	//$a=0; //alta en cc_sumarios; valores: 0 / 1
	//$a2=0; //modifica cam_sumarios.sumencc valores: 0 / 1
	//$a3=0; //actualiza cc_fallos.relacionados; valores: 0 / 1
	//$nsum=0; //cc_sumarios.sumario recién dado de alta: número
//1@@0@@1@@1@@20000004875@@1@@1@@1@@1@@31342
			var msg = "";
			var r = resp.split("@@");			
			
			//Mensajes
			//r[0] cantidad de registros después de leer cam_fallos
			if(r[0]==0){
				msg+= "\nERROR al leer cam_fallos.";
				msg+= "\nRegistro cam.fallos.id_fallo = " + idF + " no encontrado.\n"
				alert(msg); return;
			}			
			if(r[0]>1){
				msg+= "\nERROR en la tabla cam_fallos.";
				msg+= "\ncam.fallos.id_fallo = " + idF + " devuelve " + r[0] + " registros.\n";
				alert(msg); return;
			}
			if(r[0]==1){//$canF=1	
				msg+= "\nExito al leer cam_fallos. Sólo un registro para id_fallo.";
			}			
			//r[1] Existe el fallo en cc_fallos valores: 0 / 1 
			if(r[1]==1){msg+= "\nFallo Existente en cc_fallos."; }
			if(r[1]==0){msg+= "\nFallo Inexistente en cc_fallos.\nSe dará de alta"; }
			//r[2] Alta del fallo en cc_fallos; valores: 0 / 1
			if(r[1]==0 && r[2]==0){msg+= "\nERROR al dar de alta en cc_fallos.\n"; alert(msg); return;	}			
			if(r[1]==0 && r[2]==1){msg+= "\nEXITO en Alta de fallo en cc_fallos"; }			
			//r[3] Actualiza cam_fallos.falloencc; valores: 0 / 1
			if(r[2]==1 && r[3]==0){msg+= "\nERROR al actualizar cam_fallos.falloencc.\n"; alert(msg); return; }
			if(r[2]==1 && r[3]==1){msg+= "\nEXITO en Modificacion de cam_fallos.falloencc"; }
			//r[4] Número cc_fallos.fallo de fallo grabado
			if(r[3]==1 && r[4]<1000){msg+= "\nERROR: cc_fallos.fallo a grabar = " + r[4] + ".\n"; alert(msg); return; }
			if(r[3]==1 && r[4]>1000){msg+= "\nINFORMACION: Alta cc_fallos.fallo = " + r[4]; }
			//r[5] cantidad de registros después de leer cam_sumarios
			if(r[4]>1000 && r[5]==0){msg+= "\nERROR al leer cam_sumarios.\nRegistro cam.sumarios.id_sumario = " + idS + " no encontrado.\n"; alert(msg); return;}			
			if(r[4]>1000 && r[5]>1){msg+= "\nERROR en la tabla cam_sumarios.\nDevuelve: " + r[5] + " registros con id_sumario: " + idS; alert(msg); return;}			
			if(r[4]>1000 && r[5]==1){msg+= "\nExito al leer cam_sumarios. Sólo un registro para id_sumario: " + idS + "\n"; }
			//r[6] Alta en cc_sumarios; valores: 0 / 1
			if(r[5]==1 && r[6]==0){msg+= "\nERROR en alta cc_sumarios.\n"; alert(msg); return; }
			if(r[5]==1 && r[6]==1){msg+= "\nEXITO en Alta de sumario en cc_sumarios"; }
			//r[7] Modifica cam_sumarios.sumencc valores: 0 / 1
			if(r[6]==1 && r[7]==0){msg+= "\nERROR al Modificar cam_sumario.sumencc"; }
			if(r[6]==1 && r[7]==1){msg+= "\nEXITO al Modificar cam_sumario.sumencc"; }			
			//r[8] actualiza cc_fallos.relacionados; valores: 0 / 1
			if(r[6]==1 && r[8]==0){msg+= "\nERROR al Actualizar cc_fallos.relacionados"; }
			if(r[6]==1 && r[8]==1){msg+= "\nEXITO al Actualizar cc_fallos.relacionados"; }	
			//r[9] Número de sumario grabado en cc_sumarios
			if(r[6]==1 && r[9]==0){msg+= "\nERROR el número de sumario grabado.\n"; }			
			if(r[6]==1 && r[9]>1000){msg+= "\nEXITO EN EL ALTA\ncc_sumario.sumario: " + r[9];}
			msg+= "\n";		
			
			alert(msg);
			
			
		}//(ajax.readyState==4 && ajax.status==200)
		}//function()
		ajax.setRequestHeader("Content-Type", "application/x-www-form-urlencoded; charset=UTF-8");
		ajax.send(parametros);   
		return;
	}else{alert("No se pudo crear la instancia");}  	
	
}


function editarS(idF,idS){//alert(idS + " "+ idF); return;
	if(idF==0 || idS==0){alert("\nERROR FATAL.\nReiniciar Navegador.\n"); return; }		
	$('esGif').style.display = "block";
	var parametros = "funcion=editarS&id_fallo=" +idF + "&id_sumario=" + idS;	
	ajax = crearInstancia();   
	if(ajax){
		ajax.abort();
		var url = "funciones/abmS.php";
		ajax.open("POST",url,true); 
		ajax.onreadystatechange=function(){
		if(ajax.readyState==4 && ajax.status==200){
			$('esGif').style.display = "none";
			var resp = ajax.responseText; //alert(resp); return;
			//$id_sumario."@@".$materia."@@".$voces."@@".$texto."@@" $sumencc."@@".$estado."@@".$id_fallo;			
			var r = resp.split("@@");			
			/*$('sonSumarios').style.display = "none";
			$('esFallo').style.display = "none";
			
			$('dIdS').style.display = "block";*/
			//mostrarSolo($('sonDatosS'));
			if(r[4]!=0 && r[4]!=""){
				$('esFS').innerHTML = '<p>SUMARIO SUBIDO A BASE EXTERNA. NO SE PUEDE MODIFICAR</p>';
			}else{
				$('sonDatosS').style.display = "block";
				var idS = r[0];
				var sumencc = r[4];
				var idF = r[6];
				$('idS').innerHTML = r[0] + ':' + r[4];
				$('materia').value = r[1];
				$('lasVoces').innerHTML = r[2];
				$('texto').value = r[3];
				var babmS = $('babmS');
				babmS.value = "Grabar Modificacion";
				eval('babmS.onclick= function(){modificarS(idS,sumencc,idF)}');
			}
		}//(ajax.readyState==4 && ajax.status==200)
		}//function()
		ajax.setRequestHeader("Content-Type", "application/x-www-form-urlencoded; charset=UTF-8");
		ajax.send(parametros);   
		return;
	}else{alert("No se pudo crear la instancia");}  	
}

function modificarS(idS,sumencc,idF){
	var parametros = "";
	if(idS==0 || idS=="" || idS<0){
		var msg = "\nERROR idS = id_sumario Desconocido";
		alert(msg); return;
	}
	if(sumencc>0){
		var msg = "\nEL SUMARIO NO SE MODIFICARÁ.\n";
		msg+= "EXISTE EN LA BASE DE DATOS EXTERNA.\n";
		alert(msg); return;
	}
	
	if(idF==0 || idF=="" || idF<0){
		var msg = "\nERROR idF = id_fallo Desconocido";
		alert(msg); return;
	}
	
	if(idS>0 && (sumencc==0 || sumencc=="") && idF>0){
		parametros+="funcion=modificarS";	
		parametros+="&id_sumario=" + encodeURIComponent(idS);
		parametros+="&sumencc=" + encodeURIComponent(sumencc);	
		parametros+="&id_fallo=" + encodeURIComponent(idF);
		
	}else{
		alert("\nERROR en funcion modificarS.\n"); return;
	}//(idS>0 && (sumencc==0 || sumencc=="") && idF>0)
	
	var materia = $('materia').value;
	if(materia=="0"){alert("\nERROR Seleccionar Materia.\n");
		$('materia').focus(); return;
	}else{parametros+="&materia=" + encodeURIComponent(materia);}
	
	var voces = $('lasVoces').innerHTML; voces = voces.trim();
	if(voces==""){alert("\nERROR Ingresar Voces.\n");
		$('voz').focus(); return;
	}else{var voces = leeSeleccion(); //alert(voces); return;
		if(voces==""){alert("\nERROR Ingresar Voces.\n"); $('voz').focus(); return; }
	}
	parametros+="&voces=" + encodeURIComponent(voces);
		
	var sumario = $('texto').value;
	sumario = sumario.trim();
	if(sumario==""){alert("\nERROR Ingresar Texto del Sumario.\n");
		$('texto').focus(); return;
	}else{parametros+="&sumario=" + encodeURIComponent(sumario); }	
	//alert(parametros); return;
	//$('babmS').disabled = true;
	ajax = crearInstancia();   
	if(ajax){
		ajax.abort();
		var url = "funciones/abmS.php";
		ajax.open("POST",url,true); 
		ajax.onreadystatechange=function(){
		if(ajax.readyState==4 && ajax.status==200){
			$('esGif').style.display = "none";
			var resp = ajax.responseText; //alert(resp); return;
//			$('babmS').disabled = false;
			if(resp=="" || resp=="0"){alert("\nERROR al grabar.\n"); }
			else{
				borraHijos($('losSumarios'));
				$('losSumarios').innerHTML = resp;				
				cancelarS();
			}	
				
		}//(ajax.readyState==4 && ajax.status==200)
		}//function()
		ajax.setRequestHeader("Content-Type", "application/x-www-form-urlencoded; charset=UTF-8");
		ajax.send(parametros);   
		return;
	}//else{alert("No se pudo crear la instancia");}  		
}

/*
function borrarS(idS){
	var mensaje = "Seguro qué desea eliminar el Sumario indicado?.\n";	
	if(confirm(mensaje)){//alert("si"); 
		var parametros = "funcion=borrar";		
		if(idS==""){alert("\nERROR FATAL: id_sumario no especificado.\nReiniciar Navegador.\n");
			return;
		}else{parametros+="&id_sumario=" + encodeURIComponent(idS);}	
		
		var id_fallo = $('idF').innerHTML;
		if(id_fallo==""){
			alert("\nERROR FATAL: id_fallo no especificado.\nReiniciar Navegador.\n"); return;
		}else{parametros+="&id_fallo=" + encodeURIComponent(id_fallo); }
		//alert(parametros); //return;
		ajax = crearInstancia();   
		if(ajax){
			ajax.abort();
			var url = "funciones/abmS.php";
			ajax.open("POST",url,true); 
			ajax.onreadystatechange=function(){
			if(ajax.readyState==4 && ajax.status==200){
				var resp = ajax.responseText; // alert(resp);
				if(resp=="s"){alert("\nERROR: No se pudo eliminar el sumario.\n"); }
				else{
					alert("\nSumario eliminado exitosamente.\n");
					if(resp=="a"){resp=""; }
					$('losSumarios').innerHTML = resp;
				}
			}//(ajax.readyState==4 && ajax.status==200)
			}//function()
			ajax.setRequestHeader("Content-Type", "application/x-www-form-urlencoded; charset=UTF-8");
			ajax.send(parametros);   
			return;
		}else{alert("No se pudo crear la instancia");}  	
	}else{alert("\nNOOO!!!!\n"); return; } 
		
}
*/


/*
function mantieneS(){
/*	$('menuS').style.display = "none";
	$('esFallo').style.display = "block";
	$('sonDatosS').style.display = "block";
	$('dVoces').style.display = "none";
	$('dSum').style.display = "none";
	$('dMantiene').style.display = "block";
	$('dModifica').style.display = "none";
	$('delTe').style.display = "none";
	$('dIdS').style.display = "none";
	$('botoneraS').style.display = "none";
	$('id_mantiene').focus();
	*/
//}


/*
function buscaS(id_sumario){	
/*	var opcion = ""; var arriba = 10;
	if(!id_sumario){
		opcion = "s"; //solo sumario
		var parametros = "funcion=buscaS";
		var id_sumario = $('id_mantiene').value;
		if(id_sumario==""){
			alert("\nERROR: Ingresar Número de Sumario.\n");
			$('id_mantiene').focus();
			return;		
		}		
	}else{
		opcion = "sf"; //sumario y fallo
		var parametros = "funcion=buscaSF";
		var i = "s" + id_sumario; 
		//alert(i);
		var arriba = $(i).style.marginTop;
		
	}
	
	parametros+= "&id_sumario=" + encodeURIComponent(id_sumario);
	
	ajax = crearInstancia();   
	if(ajax){
		ajax.abort();
		var url = "funciones/abmS.php";
		ajax.open("POST",url,true); 
		ajax.onreadystatechange=function(){
		if(ajax.readyState==4 && ajax.status==200){
			var resp = ajax.responseText; 			
			if(resp==""){
				alert("\nNO EXISTEN COINCIDENCIAS.\n");
				$('id_mantiene').focus();
			}else{
				if(opcion=="s"){
					//$id."@@".$id_fallo."@@".$todas."@@".$sumario."@@".$mantiene."@@".$modifica;
					var r = resp.split("@@");
					$('dSum').style.display = "block";
					$('botoneraS').style.display = "block";
					$('delTe').style.display = "block";
					$('elTe').innerHTML = r[2];
					$('texto').value = r[3];
					var boton = $('babmS');
					eval('boton.onclick= function(){abmS("a")}');
				}//(opcion=="s")
				if(opcion=="sf"){
					$('esFSasociado').style.top = arriba; //alert(arriba);
					$('esFSasociado').style.display = "block";
					$('esFSasociado').style.visibility = "visible";
					$('esAsociado').innerHTML = resp;	
				}//(opcion=="sf")
			}
				
		}//(ajax.readyState==4 && ajax.status==200)
		}//function()
		ajax.setRequestHeader("Content-Type", "application/x-www-form-urlencoded; charset=UTF-8");
		ajax.send(parametros);   
		return;
	}//else{alert("No se pudo crear la instancia");}  			
	*/
//}
